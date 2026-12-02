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
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container">
    <a class="navbar-brand fw-semibold" href="?page=dashboard">Welcome to School Bursary and Financial Management System</a>
    
    <?php if(Auth::check()): ?>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    
    <div class="collapse navbar-collapse" id="mainNav">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <?php foreach(['dashboard'=>'Dashboard','students'=>'Students','fees'=>'Fees','payments'=>'Payments','income'=>'Other Income','expenses'=>'Expenses','activities'=>'Activities','reports'=>'Reports'] as $route=>$label): 
            $isActive = (($_GET['page'] ?? 'dashboard') === $route);
        ?>
        <li class="nav-item">
            <a class="nav-link <?= $isActive ? 'active' : '' ?>" href="?page=<?= e($route) ?>" <?= $isActive ? 'aria-current="page"' : '' ?>>
               <?= e($label) ?>
            </a>
        </li>
        <?php endforeach; ?>
        
        <?php if(Auth::user()['role']==='Administrator'): ?>
        <li class="nav-item"><a class="nav-link <?= (($_GET['page'] ?? '') === 'budgets') ? 'active' : '' ?>" href="?page=budgets">Budgets</a></li>
        <li class="nav-item"><a class="nav-link <?= (($_GET['page'] ?? '') === 'audit') ? 'active' : '' ?>" href="?page=audit">Audit Trail</a></li>
        <?php endif; ?>
      </ul>
      
      <!-- User Profile & Logout -->
      <div class="d-flex align-items-center gap-3 text-white mt-2 mt-lg-0">
          <div class="d-flex flex-column align-items-end text-end" style="line-height: 1.1; white-space: nowrap;">
              <span class="fw-bold" style="font-size: 0.85rem;">
                  <?= e(Auth::user()['name']) ?>
              </span>
              <span class="text-white-50" style="font-size: 0.7rem; text-transform: uppercase; letter-spacing: 0.5px;">
                  <?= e(Auth::user()['role']) ?>
              </span>
          </div>
          <form method="post" action="?page=logout" class="m-0">
              <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
              <button class="btn btn-sm btn-outline-light text-nowrap">Logout</button>
          </form>
      </div>
      
    </div>
    <?php endif; ?>
  </div>
</nav>
<main class="container py-4">
<?php if($flashMessage): ?><div class="alert alert-<?= e($flashMessage['type']) ?>" role="alert"><?= e($flashMessage['message']) ?></div><?php endif; ?>
