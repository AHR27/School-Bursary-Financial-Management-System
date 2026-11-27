<?php $pageTitle = 'Sign in'; require dirname(__DIR__) . '/layouts/header.php'; ?>
<div class="row justify-content-center">
 <div class="col-md-6 col-lg-5">
  <div class="card shadow-sm"><div class="card-body p-4">
   <h1 class="h3 mb-3">Sign in to SBFMS</h1>
   <form method="post" action="?page=login">
    <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
    <div class="mb-3"><label class="form-label" for="email">Email address</label>
     <input class="form-control" type="email" id="email" name="email" required autocomplete="username"></div>
    <div class="mb-3"><label class="form-label" for="password">Password</label>
     <input class="form-control" type="password" id="password" name="password" required autocomplete="current-password"></div>
    <button class="btn btn-primary w-100">Sign in</button>
   </form>
   <p class="mt-3 mb-0">New user? <a href="?page=register">Register here</a></p>
  </div></div>
 </div>
</div>
<?php require dirname(__DIR__) . '/layouts/footer.php'; ?>
