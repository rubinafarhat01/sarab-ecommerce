<?php
require __DIR__ . '/_auth.php';
$tables = require __DIR__ . '/../includes/tables.php';
$t = $_GET['t'] ?? '';
if (!isset($tables[$t])) { header('Location: index.php'); exit; }
$def = $tables[$t]; $pageTitle = $def['title'];
$id = (int)($_GET['id'] ?? 0);
$action = $_GET['a'] ?? 'list';

// options for fk / select fields
$fkMap = [];
foreach ($def['fields'] as $f) if ($f['type'] === 'fk') {
    $tbl = $tables[$f['table']] ?? null; // table name comes from our own config only
    foreach (db_all("SELECT id, `{$f['show']}` AS l FROM `{$f['table']}` ORDER BY id") as $r) $fkMap[$f['name']][$r['id']] = $r['l'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    if (isset($_POST['delete'])) {
        pdo()->prepare("DELETE FROM `$t` WHERE id = ?")->execute([(int)$_POST['delete']]);
        flash('Deleted.'); header("Location: manage.php?t=$t"); exit;
    }
    try {
        $vals = [];
        foreach ($def['fields'] as $f) {
            $n = $f['name'];
            if (!empty($f['readonly'])) continue;
            if ($f['type'] === 'image') $vals[$n] = upload_image($n, $_POST['old_' . $n] ?? '');
            elseif ($f['type'] === 'checkbox') $vals[$n] = isset($_POST[$n]) ? 1 : 0;
            elseif ($f['type'] === 'number') $vals[$n] = is_numeric($_POST[$n] ?? '') ? $_POST[$n] : 0;
            elseif ($f['type'] === 'fk') $vals[$n] = (int)($_POST[$n] ?? 0);
            elseif ($f['type'] === 'select') $vals[$n] = array_key_exists($_POST[$n] ?? '', $f['options']) ? $_POST[$n] : array_key_first($f['options']);
            else $vals[$n] = trim($_POST[$n] ?? '');
        }
        if ($id) {
            $set = implode(', ', array_map(function ($k) { return "`$k` = ?"; }, array_keys($vals)));
            pdo()->prepare("UPDATE `$t` SET $set WHERE id = ?")->execute(array_merge(array_values($vals), [$id]));
        } else {
            $cols = implode(', ', array_map(function ($k) { return "`$k`"; }, array_keys($vals)));
            pdo()->prepare("INSERT INTO `$t` ($cols) VALUES (" . implode(',', array_fill(0, count($vals), '?')) . ')')->execute(array_values($vals));
        }
        flash('Saved.'); header("Location: manage.php?t=$t"); exit;
    } catch (Exception $ex) {
        flash($ex->getMessage(), 'danger'); header('Location: manage.php?t=' . $t . ($id ? "&a=edit&id=$id" : '&a=add')); exit;
    }
}
require __DIR__ . '/_header.php';
$fieldBy = []; foreach ($def['fields'] as $f) $fieldBy[$f['name']] = $f;

if ($action === 'add' || $action === 'edit'):
    $row = $action === 'edit' ? db_one("SELECT * FROM `$t` WHERE id = ?", [$id]) : [];
    if ($action === 'edit' && !$row) { echo '<div class="alert alert-warning">Not found.</div>'; require __DIR__ . '/_footer.php'; exit; }
?>
<h3 class="mb-3"><?= $action === 'add' ? 'Add' : 'Edit' ?> - <?= e($def['title']) ?></h3>
<div class="card"><div class="card-body"><form method="post" enctype="multipart/form-data"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
<div class="row g-3">
<?php foreach ($def['fields'] as $f): $n = $f['name']; $v = $row[$n] ?? ($f['type'] === 'checkbox' ? 1 : ''); $ro = !empty($f['readonly']) ? 'readonly' : ''; ?>
 <div class="<?= $f['type'] === 'textarea' ? 'col-12' : 'col-md-6' ?>">
  <?php if ($f['type'] === 'checkbox'): ?>
    <div class="form-check mt-4"><input class="form-check-input" type="checkbox" name="<?= $n ?>" id="f<?= $n ?>" <?= $v ? 'checked' : '' ?>><label class="form-check-label" for="f<?= $n ?>"><?= e($f['label']) ?></label></div>
  <?php else: ?>
    <label class="form-label small fw-semibold"><?= e($f['label']) ?></label>
    <?php if ($f['type'] === 'textarea'): ?><textarea class="form-control" rows="4" name="<?= $n ?>" <?= $ro ?>><?= e($v) ?></textarea>
    <?php elseif ($f['type'] === 'image'): ?>
      <?php if ($v): ?><img class="prev" src="<?= e(asset($v)) ?>" alt=""><?php endif; ?>
      <input type="hidden" name="old_<?= $n ?>" value="<?= e($v) ?>"><input type="file" class="form-control form-control-sm" name="<?= $n ?>" accept="image/*">
    <?php elseif ($f['type'] === 'select'): ?><select class="form-select" name="<?= $n ?>"><?php foreach ($f['options'] as $ov => $ol): ?><option value="<?= e($ov) ?>" <?= (string)$v === (string)$ov ? 'selected' : '' ?>><?= e($ol) ?></option><?php endforeach; ?></select>
    <?php elseif ($f['type'] === 'fk'): ?><select class="form-select" name="<?= $n ?>"><?php foreach ($fkMap[$n] ?? [] as $ov => $ol): ?><option value="<?= $ov ?>" <?= (string)$v === (string)$ov ? 'selected' : '' ?>><?= e($ol) ?></option><?php endforeach; ?></select>
    <?php else: ?><input class="form-control" name="<?= $n ?>" value="<?= e($v) ?>" type="<?= $f['type'] === 'date' ? 'date' : ($f['type'] === 'number' ? 'number' : 'text') ?>" <?= $f['type'] === 'number' ? 'step="any"' : '' ?> <?= $ro ?>>
    <?php endif; ?>
  <?php endif; ?>
 </div>
<?php endforeach; ?>
</div>
<div class="mt-4"><button class="btn btn-danger px-4">Save</button> <a class="btn btn-light" href="manage.php?t=<?= $t ?>">Cancel</a></div>
</form></div></div>
<?php else:
    $rows = db_all("SELECT * FROM `$t` ORDER BY " . $def['order']);
?>
<div class="d-flex justify-content-between align-items-center mb-3"><h3 class="m-0"><?= e($def['title']) ?></h3>
<?php if (empty($def['no_add'])): ?><a class="btn btn-danger" href="manage.php?t=<?= $t ?>&a=add"><i class="fas fa-plus me-1"></i>Add new</a><?php endif; ?></div>
<div class="card"><div class="table-responsive"><table class="table table-hover align-middle mb-0">
<thead><tr><?php foreach ($def['list'] as $c): ?><th><?= e($fieldBy[$c]['label'] ?? ucwords(str_replace('_', ' ', $c))) ?></th><?php endforeach; ?><th style="width:150px"></th></tr></thead><tbody>
<?php foreach ($rows as $r): ?><tr>
<?php foreach ($def['list'] as $c): $ft = $fieldBy[$c]['type'] ?? 'text'; $v = $r[$c] ?? ''; ?>
  <td><?php if ($ft === 'image'): echo $v ? '<img class="thumb" src="' . e(asset($v)) . '" alt="">' : '';
        elseif ($ft === 'checkbox'): echo $v ? 'Yes' : 'No';
        elseif ($ft === 'fk'): echo e($fkMap[$c][$v] ?? $v);
        elseif ($ft === 'select'): echo e($fieldBy[$c]['options'][$v] ?? $v);
        else: echo e(cut($v, 60, true)); endif; ?></td>
<?php endforeach; ?>
  <td class="text-end"><a class="btn btn-sm btn-outline-primary" href="manage.php?t=<?= $t ?>&a=edit&id=<?= $r['id'] ?>"><?= !empty($def['no_add']) ? 'View' : 'Edit' ?></a>
  <form method="post" class="d-inline" onsubmit="return confirm('Delete this item?')"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><button class="btn btn-sm btn-outline-danger" name="delete" value="<?= $r['id'] ?>">Delete</button></form></td>
</tr><?php endforeach; ?>
<?php if (!$rows): ?><tr><td colspan="<?= count($def['list']) + 1 ?>" class="text-center text-muted py-4">Nothing here yet.</td></tr><?php endif; ?>
</tbody></table></div></div>
<?php endif; require __DIR__ . '/_footer.php';
