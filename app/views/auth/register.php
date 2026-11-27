<?php $pageTitle = 'Register'; require dirname(__DIR__) . '/layouts/header.php'; ?>
<div class="row justify-content-center"><div class="col-md-6 col-lg-5">
<div class="card shadow-sm"><div class="card-body p-4">
<h1 class="h3 mb-3">Create a user account</h1>
<form method="post" action="?page=register">
<input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
<div class="mb-3"><label class="form-label" for="full_name">Full name</label><input class="form-control" id="full_name" name="full_name" required maxlength="120"></div>
<div class="mb-3"><label class="form-label" for="email">Email address</label><input class="form-control" type="email" id="email" name="email" required maxlength="190"></div>
<div class="mb-3"><label class="form-label" for="password">Password (at least 10 characters)</label><input class="form-control" type="password" id="password" name="password" minlength="10" required></div>
<button class="btn btn-primary w-100">Create account</button>
</form>
<p class="mt-3 mb-0"><a href="?page=login">Return to sign in</a></p>
</div></div></div></div>
<?php require dirname(__DIR__) . '/layouts/footer.php'; ?>
