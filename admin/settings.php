<?php
require __DIR__ . '/_auth.php';
$pageTitle = 'Website Text & Images';
$meta = require __DIR__ . '/../includes/settings_meta.php';
$cur = [];
foreach (db_all('SELECT setting_key, setting_value FROM settings') as $r) $cur[$r['setting_key']] = $r['setting_value'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    try {
        $st = pdo()->prepare('INSERT INTO settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)');
        foreach ($meta as $m) {
            $k = $m['key'];
            if ($m['type'] === 'image') $v = upload_image('f_' . $k, $cur[$k] ?? '');
            elseif ($m['type'] === 'color') { $v = trim($_POST['f_' . $k] ?? ''); if (!preg_match('/^#[0-9a-fA-F]{6}$/', $v)) $v = $cur[$k] ?? theme_defaults()[substr($k, 6)] ?? '#000000'; }
            else $v = trim($_POST['f_' . $k] ?? ($cur[$k] ?? ''));
            $st->execute([$k, $v]);
        }
        flash('Saved. Open the website and refresh to see changes.');
    } catch (Exception $ex) { flash($ex->getMessage(), 'danger'); }
    header('Location: settings.php' . (isset($_POST['tab']) ? '#' . preg_replace('/\W/', '', $_POST['tab']) : '')); exit;
}
$byGroup = [];
foreach ($meta as $m) $byGroup[$m['group']][] = $m;
require __DIR__ . '/_header.php';
?>
<h3 class="mb-3">Website Text &amp; Images</h3>
<form method="post" enctype="multipart/form-data"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
<?php foreach ($byGroup as $g => $fields): ?>
<div class="card mb-3" id="<?= e(preg_replace('/\W/', '', $g)) ?>"><div class="card-header bg-white fw-bold"><?= e($g) ?></div><div class="card-body"><div class="row g-3">
<?php foreach ($fields as $f): $v = $cur[$f['key']] ?? ($f['type'] === 'color' ? (theme_defaults()[substr($f['key'], 6)] ?? '#000000') : ''); ?>
  <div class="<?= $f['type'] === 'textarea' ? 'col-12' : 'col-md-6' ?>"><label class="form-label small fw-semibold"><?= e($f['label']) ?></label>
  <?php if ($f['type'] === 'image'): ?>
    <?php if ($v): ?><img class="prev" src="<?= e(asset($v)) ?>" alt=""><?php endif; ?>
    <input type="file" class="form-control form-control-sm" name="f_<?= e($f['key']) ?>" accept="image/*">
  <?php elseif ($f['type'] === 'color'): ?>
    <input type="color" class="form-control form-control-color" name="f_<?= e($f['key']) ?>" value="<?= e($v) ?>">
  <?php elseif ($f['type'] === 'textarea'): ?>
    <textarea class="form-control" rows="3" name="f_<?= e($f['key']) ?>"><?= e($v) ?></textarea>
  <?php else: ?>
    <input class="form-control" name="f_<?= e($f['key']) ?>" value="<?= e($v) ?>">
  <?php endif; ?></div>
<?php endforeach; ?>
</div></div></div>
<?php endforeach; ?>
<div class="position-sticky bottom-0 py-3" style="background:#f4f5f7"><button class="btn btn-danger px-4"><i class="fas fa-save me-1"></i>Save all changes</button></div>
</form>
<?php require __DIR__ . '/_footer.php';
