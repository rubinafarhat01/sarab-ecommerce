<?php
require __DIR__ . '/_auth.php';
$pageTitle = 'Change password';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $a = db_one('SELECT * FROM admins WHERE id = ?', [$_SESSION['admin_id']]);
    $new = $_POST['new'] ?? '';
    if (!$a || !password_verify($_POST['old'] ?? '', $a['password_hash'])) flash('Current password is wrong.', 'danger');
    elseif (strlen($new) < 8 || $new !== ($_POST['new2'] ?? '')) flash('New password must be 8+ characters and match the repeat field.', 'danger');
    else { pdo()->prepare('UPDATE admins SET password_hash = ? WHERE id = ?')->execute([password_hash($new, PASSWORD_DEFAULT), $a['id']]); flash('Password changed.'); }
    header('Location: password.php'); exit;
}
require __DIR__ . '/_header.php';
?>
<h3 class="mb-3">Change password</h3>
<div class="card" style="max-width:460px"><div class="card-body"><form method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
<div class="mb-3"><label class="form-label">Current password</label><input type="password" name="old" class="form-control" required></div>
<div class="mb-3"><label class="form-label">New password</label><input type="password" name="new" class="form-control" required></div>
<div class="mb-3"><label class="form-label">Repeat new password</label><input type="password" name="new2" class="form-control" required></div>
<button class="btn btn-danger">Save</button></form></div></div>
<?php require __DIR__ . '/_footer.php';
