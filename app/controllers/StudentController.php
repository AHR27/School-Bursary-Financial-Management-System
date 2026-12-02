<?php
namespace App\Controllers;

use App\Core\Auth;
use App\Models\Student;

final class StudentController
{
    public function index(): void
    {
        Auth::requireLogin();
        $students = Student::allForUser(Auth::user(), trim($_GET['q'] ?? '')); 
        require dirname(__DIR__) . '/views/students/index.php';
    }

    public function create(): void
    {
        Auth::requireLogin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            \verify_csrf();
            $data = [
                'student_number' => trim($_POST['student_number'] ?? ''),
                'first_name' => trim($_POST['first_name'] ?? ''),
                'last_name' => trim($_POST['last_name'] ?? ''),
                'grade_id' => $_POST['grade_id'] ?? null,
                'class_id' => $_POST['class_id'] ?? null,
                'academic_year_id' => $_POST['academic_year_id'] ?? null
            ];

            if ($data['student_number'] === '' || $data['first_name'] === '' ||
                $data['last_name'] === '') {
                \remember_input($data);
                \flash('danger', 'Student number, first name and last name are required.');
                \redirect('?page=student-create'.(!empty($_POST['id'])?'&edit='.(int)$_POST['id']:''));
            }

            try {
                $editId=(int)($_POST['id'] ?? 0);
                if($editId){ if(!Student::update($editId,$data,Auth::user())) { http_response_code(403); exit('Not authorized to update this student.'); } \App\Core\Audit::log('UPDATE','students',$editId); \flash('success','Student record updated.'); }
                else { Student::create($data, (int)Auth::user()['id']); \App\Core\Audit::log('CREATE','students',(int)\App\Core\Database::connection()->lastInsertId()); \flash('success', 'Student record created.'); }
                \redirect('?page=students');
            } catch (\PDOException $ex) {
                \remember_input($data);
                \flash('danger', 'Unable to save the student. Check for a duplicate student number.');
                \redirect('?page=student-create'.(!empty($_POST['id'])?'&edit='.(int)$_POST['id']:''));
            }
        }

        $pdo = \App\Core\Database::connection();
        $oldInput=\old_input();
        $editRecord=null;
        if(isset($_GET['edit'])) { $editRecord=Student::find((int)$_GET['edit']); if(!$editRecord || (Auth::user()['role']!=='Administrator' && (int)$editRecord['created_by']!==(int)Auth::user()['id'])) { http_response_code(403); exit('Not authorized.'); } }
        $grades = $pdo->query("
            SELECT id, grade_name 
            FROM grades 
            ORDER BY 
                CAST(grade_name AS UNSIGNED) ASC, 
                grade_name ASC
        ")->fetchAll();
        $classes = $pdo->query("SELECT id, class_name, grade_id FROM classes ORDER BY class_name")->fetchAll();
        $years = $pdo->query("SELECT id, year_name FROM academic_years ORDER BY year_name DESC")->fetchAll();
        require dirname(__DIR__) . '/views/students/create.php';
    }

    public function delete(): void
    {
        Auth::requireLogin();
        \require_post();
        \verify_csrf();
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        if (!$id || !Student::delete((int)$id, Auth::user())) {
            http_response_code(403);
            exit('Record not found or you are not authorized to delete it.');
        }
        \App\Core\Audit::log('DEACTIVATE','students',(int)$id);
        \flash('success', 'Student record deactivated.');
        \redirect('?page=students');
    }
}
