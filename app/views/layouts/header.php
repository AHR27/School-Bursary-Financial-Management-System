<?php
use App\Core\Auth;
$flashMessage = get_flash();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle ?? 'SBFMS') ?> | School Bursary and Financial Management System</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/css/style.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-primary"><div class="container">
  <a class="navbar-brand fw-semibold" href="?page=dashboard">Welcome to School Bursary and Financial Management System</a>
  <?php if(Auth::check()): ?>
  <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
  <div class="collapse navbar-collapse" id="mainNav"><ul class="navbar-nav me-auto">
    <?php foreach(['dashboard'=>'Dashboard','students'=>'Students','fees'=>'Fees','payments'=>'Payments','income'=>'Other Income','expenses'=>'Expenses','activities'=>'Activities','reports'=>'Reports'] as $route=>$label): ?><li class="nav-item"><a class="nav-link" href="?page=<?= e($route) ?>"><?= e($label) ?></a></li><?php endforeach; ?>
    <?php if(Auth::user()['role']==='Administrator'): ?><li class="nav-item"><a class="nav-link" href="?page=budgets">Budgets</a></li><li class="nav-item"><a class="nav-link" href="?page=audit">Audit Trail</a></li><?php endif; ?>
  </ul><div class="d-flex align-items-center gap-3 text-white"><small><?= e(Auth::user()['name']) ?> · <?= e(Auth::user()['role']) ?></small>
    <form method="post" action="?page=logout" class="m-0"><input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>"><button class="btn btn-sm btn-outline-light">Logout</button></form>
  </div></div><?php endif; ?>
</div></nav>
<main class="container py-4">
<?php if($flashMessage): ?><div class="alert alert-<?= e($flashMessage['type']) ?>" role="alert"><?= e($flashMessage['message']) ?></div><?php endif; ?>
