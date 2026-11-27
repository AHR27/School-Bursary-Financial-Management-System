<?php
namespace App\Models;

use App\Core\Database;

final class Student
{
    public static function allForUser(array $user, string $search = ''): array
    {
        $sql = "SELECT s.*, g.grade_name, c.class_name
                FROM students s
                LEFT JOIN grades g ON g.id = s.grade_id
                LEFT JOIN classes c ON c.id = s.class_id
                WHERE s.is_active = 1";
        $params = [];
        if ($search !== '') { $sql .= " AND (s.student_number LIKE ? OR s.first_name LIKE ? OR s.last_name LIKE ?)"; $like='%'.$search.'%'; array_push($params,$like,$like,$like); }
        if ($user['role'] !== 'Administrator') {
            $sql .= " AND s.created_by = ?";
            $params[] = $user['id'];
        }
        $sql .= " ORDER BY s.last_name, s.first_name";
        $stmt = Database::connection()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function create(array $data, int $userId): void
    {
        $stmt = Database::connection()->prepare(
            "INSERT INTO students
             (student_number, first_name, last_name, grade_id, class_id, academic_year_id, created_by)
             VALUES (?, ?, ?, ?, ?, ?, ?)"
        );
        $stmt->execute([
            $data['student_number'], $data['first_name'], $data['last_name'],
            $data['grade_id'] ?: null, $data['class_id'] ?: null,
            $data['academic_year_id'] ?: null, $userId
        ]);
    }

    public static function find(int $id): ?array
    {
        $stmt = Database::connection()->prepare("SELECT * FROM students WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public static function update(int $id, array $data, array $user): bool
    {
        // Check ownership first. This also allows saving an unchanged form.
        $check=Database::connection()->prepare('SELECT COUNT(*) FROM students WHERE id=?'.($user['role']==='Administrator'?'':' AND created_by=?'));
        $check->execute($user['role']==='Administrator'?[$id]:[$id,(int)$user['id']]);
        if(!(int)$check->fetchColumn()) return false;
        $sql="UPDATE students SET student_number=?, first_name=?, last_name=?, grade_id=?, class_id=?, academic_year_id=? WHERE id=?";
        $params=[$data['student_number'],$data['first_name'],$data['last_name'],$data['grade_id'] ?: null,$data['class_id'] ?: null,$data['academic_year_id'] ?: null,$id];
        $stmt=Database::connection()->prepare($sql); $stmt->execute($params); return true;
    }

    public static function delete(int $id, array $user): bool
    {
        if ($user['role'] === 'Administrator') {
            $stmt = Database::connection()->prepare("UPDATE students SET is_active = 0 WHERE id = ?");
            $stmt->execute([$id]);
        } else {
            $stmt = Database::connection()->prepare(
                "UPDATE students SET is_active = 0 WHERE id = ? AND created_by = ?"
            );
            $stmt->execute([$id, $user['id']]);
        }
        return $stmt->rowCount() === 1;
    }
}
