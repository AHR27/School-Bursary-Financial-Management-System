<?php
$pageTitle='Students';
require dirname(__DIR__).'/layouts/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3"><h1 class="h2">Student Management</h1><a class="btn btn-primary" href="?page=student-create">Add student</a></div>
<form method="get" class="row g-2 mb-3"><input type="hidden" name="page" value="students"><div class="col-md-6"><label class="visually-hidden" for="q">Search students</label><input class="form-control" id="q" name="q" value="<?= e($_GET['q']??'') ?>" placeholder="Search student number or name"></div><div class="col-auto"><button class="btn btn-outline-primary">Search</button><a class="btn btn-outline-secondary" href="?page=students">Clear</a></div></form>
<div class="card shadow-sm"><div class="table-responsive"><table class="table table-striped mb-0"><thead><tr><th>Student No.</th><th>Name</th><th>Grade</th><th>Class</th><th>Actions</th></tr></thead><tbody>
<?php foreach($students as $student): ?><tr><td><?= e($student['student_number']) ?></td><td><?= e($student['first_name'].' '.$student['last_name']) ?></td><td><?= e($student['grade_name']??'—') ?></td><td><?= e($student['class_name']??'—') ?></td><td class="text-nowrap"><a class="btn btn-sm btn-outline-primary" href="?page=student-create&edit=<?= (int)$student['id'] ?>">Edit</a>
<form method="post" action="?page=student-delete" class="d-inline" onsubmit="return confirm('Deactivate this student?');"><input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id" value="<?= (int)$student['id'] ?>"><button class="btn btn-sm btn-outline-danger">Deactivate</button></form></td></tr><?php endforeach; ?>
<?php if(!$students): ?><tr><td colspan="5" class="text-center text-secondary py-4">No active students found.</td></tr><?php endif; ?>
</tbody></table></div></div>
<?php require dirname(__DIR__).'/layouts/footer.php'; ?>
