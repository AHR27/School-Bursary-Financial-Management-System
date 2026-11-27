<?php require dirname(__DIR__).'/layouts/header.php'; ?>
<h1 class="h2 mb-3">Audit Trail</h1><p class="text-secondary">Latest 200 recorded actions. Administrator access only.</p>
<div class="card"><div class="table-responsive"><table class="table table-striped mb-0"><thead><tr><th>Date</th><th>User</th><th>Action</th><th>Record</th><th>Details</th><th>IP</th></tr></thead><tbody>
<?php foreach($rows as $row): ?><tr><td><?= e($row['created_at']) ?></td><td><?= e($row['full_name']??'Former user') ?></td><td><?= e($row['action']) ?></td><td><?= e($row['entity_name'].' #'.$row['entity_id']) ?></td><td><?= e($row['details']??'') ?></td><td><?= e($row['ip_address']??'') ?></td></tr><?php endforeach; ?>
<?php if(!$rows): ?><tr><td colspan="6">No activity recorded yet.</td></tr><?php endif; ?></tbody></table></div></div>
<?php require dirname(__DIR__).'/layouts/footer.php'; ?>
