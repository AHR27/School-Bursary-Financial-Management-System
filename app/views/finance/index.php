<?php
use App\Core\Auth; require dirname(__DIR__).'/layouts/header.php'; ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <h1 class="h2 mb-0"><?= e($pageTitle) ?></h1>
  <a class="btn btn-outline-secondary" href="?page=dashboard">Back to dashboard</a>
</div>
<!-- Search and filtering is one of the two selected project enhancements. -->
<form class="row g-2 mb-3" method="get">
  <input type="hidden" name="page" value="<?= e($type) ?>">
  <div class="col-sm-8"><label class="visually-hidden" for="q">Search records</label><input class="form-control" id="q" name="q" value="<?= e($search) ?>" placeholder="Search this section..."></div>
  <div class="col-sm-4"><button class="btn btn-primary">Search</button> <a class="btn btn-outline-secondary" href="?page=<?= e($type) ?>">Clear</a></div>
</form>
<div class="row g-4">
 <div class="col-12 col-xl-5">
  <div class="card shadow-sm"><div class="card-body">
   <h2 class="h5"><?= $editRecord ? 'Update record' : 'Add new record' ?></h2>
   <form method="post" enctype="multipart/form-data">
    <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
    <input type="hidden" name="action" value="<?= $editRecord ? 'update' : 'create' ?>">
    <?php if($editRecord): ?><input type="hidden" name="id" value="<?= (int)$editRecord['id'] ?>"><?php endif; ?>
    <?php foreach($section['fields'] as $key=>$field): $value=$oldInput[$key] ?? ($editRecord[$key] ?? ''); $kind=$field[1]; ?>
      <div class="mb-3"><label class="form-label" for="<?= e($key) ?>"><?= e($field[0]) ?></label>
      <?php if($kind==='select' || $kind==='select_values'): ?>
        <select class="form-select" id="<?= e($key) ?>" name="<?= e($key) ?>" <?= in_array($key,['department_id','activity_id'],true)?'':'required' ?>>
          <option value="">Choose...</option>
          <?php $choices=$kind==='select' ? ($options[$field[2]] ?? []) : array_map(fn($x)=>['id'=>$x,'label'=>$x],$field[2]); foreach($choices as $choice): ?>
            <option value="<?= e((string)$choice['id']) ?>" <?= (string)$value===(string)$choice['id']?'selected':'' ?>><?= e($choice['label']) ?></option>
          <?php endforeach; ?>
        </select>
      <?php elseif($kind==='textarea'): ?><textarea class="form-control" id="<?= e($key) ?>" name="<?= e($key) ?>" rows="3"><?= e((string)$value) ?></textarea>
      <?php elseif($kind==='file'): ?><input class="form-control" type="file" id="<?= e($key) ?>" name="<?= e($key) ?>" accept=".pdf,.jpg,.jpeg,.png"><div class="form-text">PDF/JPG/PNG, maximum 2 MB. Upload a new file only when needed.</div>
      <?php else: ?><input class="form-control" type="<?= e($kind) ?>" id="<?= e($key) ?>" name="<?= e($key) ?>" value="<?= e((string)$value) ?>" <?= $kind==='number'?'min="0.01" step="0.01"':'' ?> <?= in_array($key,['amount','approved_amount','payment_date','expense_date','received_date','activity_name','budget_name','description'],true)?'required':'' ?>><?php endif; ?>
      </div>
    <?php endforeach; ?>
    <button class="btn btn-primary"><?= $editRecord?'Save changes':'Save record' ?></button>
    <?php if($editRecord): ?><a class="btn btn-outline-secondary" href="?page=<?= e($type) ?>">Cancel</a><?php endif; ?>
   </form>
  </div></div>
 </div>
 <div class="col-12 col-xl-7">
  <div class="card shadow-sm"><div class="card-body">
   <h2 class="h5">Records (maximum 200 shown)</h2>
   <?php if(!$rows): ?><p class="text-secondary mb-0">No records found. Add a record or change your search.</p><?php else: ?>
   <div class="table-responsive"><table class="table table-striped table-sm align-middle"><thead><tr><?php foreach(array_keys($rows[0]) as $column): if($column==='receipt_file') continue; ?><th><?= e(ucwords(str_replace('_',' ',$column))) ?></th><?php endforeach; ?><th>Actions</th></tr></thead><tbody>
   <?php foreach($rows as $row): ?><tr><?php foreach($row as $column=>$value): if($column==='receipt_file') continue; ?><td><?= e((string)$value) ?></td><?php endforeach; ?><td class="text-nowrap">
    <?php if($type==='expenses' && !empty($row['receipt_file'])): ?><a class="btn btn-sm btn-outline-secondary" href="?page=receipt&id=<?= (int)$row['id'] ?>">Receipt</a><?php endif; ?>
    <?php if($type!=='budgets' || Auth::user()['role']==='Administrator'): ?><a class="btn btn-sm btn-outline-primary" href="?page=<?= e($type) ?>&edit=<?= (int)$row['id'] ?>">Edit</a><?php endif; ?>
    <form method="post" class="d-inline" onsubmit="return confirm('Delete this record?');"><input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$row['id'] ?>"><button class="btn btn-sm btn-outline-danger">Delete</button></form>
   </td></tr><?php endforeach; ?>
   </tbody></table></div><?php endif; ?>
  </div></div>
 </div>
</div>
<?php require dirname(__DIR__).'/layouts/footer.php'; ?>
