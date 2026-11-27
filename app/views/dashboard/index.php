<?php
use App\Core\Auth; require dirname(__DIR__).'/layouts/header.php'; ?>
<h1 class="h2 mb-4">Financial Dashboard</h1>
<p class="text-secondary">Summary of <?= Auth::user()['role']==='Administrator'?'all system records':'your records' ?>. Figures are calculated from saved transactions.</p>
<div class="row g-3">
<?php $cards=['Active students'=>number_format($stats['students']),'Fees assessed'=>money($stats['fees']),'Fee payments'=>money($stats['payments']),'Outstanding fees'=>money($stats['outstanding']),'Other income'=>money($stats['other_income']),'Total income'=>money($stats['income']),'Total expenditure'=>money($stats['expenses']),'Net financial position'=>money($stats['net'])];
if(Auth::user()['role']==='Administrator'){ $cards['Approved budgets']=money($stats['budget']); $cards['Budget variance']=money($stats['variance']); }
foreach($cards as $label=>$value): ?>
<div class="col-12 col-sm-6 col-xl-3"><div class="card shadow-sm h-100"><div class="card-body"><div class="text-secondary small"><?= e($label) ?></div><div class="fs-3 fw-semibold"><?= e($value) ?></div></div></div></div>
<?php endforeach; ?>
</div>
<div class="card mt-4 shadow-sm"><div class="card-body"><h2 class="h5">Recommended workflow</h2><ol class="mb-3"><li>Add and maintain student records.</li><li>Assign fees to students for the academic year.</li><li>Record payments against the assigned fees.</li><li>Record other income and school expenses.</li><li>Review dashboard statistics and approved budgets.</li></ol><div class="d-flex flex-wrap gap-2"><a class="btn btn-primary" href="?page=students">Manage students</a><a class="btn btn-outline-primary" href="?page=fees">Assign fees</a><a class="btn btn-outline-primary" href="?page=payments">Record payment</a><a class="btn btn-outline-primary" href="?page=expenses">Record expense</a></div></div></div>
<?php require dirname(__DIR__).'/layouts/footer.php'; ?>