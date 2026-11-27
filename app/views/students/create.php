<?php
$pageTitle=$editRecord?'Edit Student':'Add Student';
require dirname(__DIR__).'/layouts/header.php';
?>
<h1 class="h2 mb-3"><?= e($pageTitle) ?></h1>
<div class="card shadow-sm"><div class="card-body"><form method="post" class="row g-3">
<input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>"><?php if($editRecord): ?><input type="hidden" name="id" value="<?= (int)$editRecord['id'] ?>"><?php endif; ?>
<div class="col-md-4"><label class="form-label" for="student_number">Student number</label><input class="form-control" id="student_number" name="student_number" required maxlength="30" value="<?= e($oldInput['student_number']??($editRecord['student_number']??'')) ?>"></div>
<div class="col-md-4"><label class="form-label" for="first_name">First name</label><input class="form-control" id="first_name" name="first_name" required maxlength="80" value="<?= e($oldInput['first_name']??($editRecord['first_name']??'')) ?>"></div>
<div class="col-md-4"><label class="form-label" for="last_name">Last name</label><input class="form-control" id="last_name" name="last_name" required maxlength="80" value="<?= e($oldInput['last_name']??($editRecord['last_name']??'')) ?>"></div>
<div class="col-md-4"><label class="form-label" for="grade_id">Grade</label><select class="form-select" id="grade_id" name="grade_id"><option value="">Choose...</option><?php foreach($grades as $g): ?><option value="<?= (int)$g['id'] ?>" <?= (string)($oldInput['grade_id']??($editRecord['grade_id']??''))===(string)$g['id']?'selected':'' ?>><?= e($g['grade_name']) ?></option><?php endforeach; ?></select></div>
<div class="col-md-4"><label class="form-label" for="class_id">Class</label><select class="form-select" id="class_id" name="class_id"><option value="">Choose...</option><?php foreach($classes as $c): ?><option value="<?= (int)$c['id'] ?>" <?= (string)($oldInput['class_id']??($editRecord['class_id']??''))===(string)$c['id']?'selected':'' ?>><?= e($c['class_name']) ?></option><?php endforeach; ?></select></div>
<div class="col-md-4"><label class="form-label" for="academic_year_id">Academic year</label><select class="form-select" id="academic_year_id" name="academic_year_id"><option value="">Choose...</option><?php foreach($years as $y): ?><option value="<?= (int)$y['id'] ?>" <?= (string)($oldInput['academic_year_id']??($editRecord['academic_year_id']??''))===(string)$y['id']?'selected':'' ?>><?= e($y['year_name']) ?></option><?php endforeach; ?></select></div>
<div class="col-12"><button class="btn btn-primary"><?= $editRecord?'Update student':'Save student' ?></button> <a class="btn btn-outline-secondary" href="?page=students">Cancel</a></div>
</form></div></div>
<?php require dirname(__DIR__).'/layouts/footer.php'; ?>
