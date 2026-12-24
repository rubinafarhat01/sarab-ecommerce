<?php
require_once __DIR__ . '/../includes/functions.php';
$count = (int)db_one('SELECT COUNT(*) AS c FROM admins')['c'];
$setup = ($count === 0); $err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $u = trim($_POST['username'] ?? ''); $p = $_POST['password'] ?? '';
    if ($setup) {
        if (strlen($u) < 3 || strlen($p) < 8) $err = 'Username min 3 characters and password min 8 characters.';
        elseif ($p !== ($_POST['password2'] ?? '')) $err = 'Passwords do not match.';
        else {
            pdo()->prepare('INSERT INTO admins (username, password_hash) VALUES (?, ?)')->execute([$u, password_hash($p, PASSWORD_DEFAULT)]);
            $_SESSION['admin_id'] = (int)pdo()->lastInsertId(); session_regenerate_id(true);
            header('Location: index.php'); exit;
        }
    } else {
        $a = db_one('SELECT * FROM admins WHERE username = ?', [$u]);
        if ($a && password_verify($p, $a['password_hash'])) {
            session_regenerate_id(true); $_SESSION['admin_id'] = (int)$a['id'];
            header('Location: index.php'); exit;
        }
        $err = 'Wrong username or password.';
    }
}
?><!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Admin Login</title><link href="<?= e(asset('css/bootstrap.min.css')) ?>" rel="stylesheet"></head>
<body style="background:#f4f5f7"><div class="container" style="max-width:400px;margin-top:9vh">
<div class="card shadow-sm border-0"><div class="card-body p-4">
<h4 class="mb-1"><?= $setup ? 'Create admin account' : 'Admin Login' ?></h4>
<p class="text-muted small"><?= $setup ? 'First time setup: choose your admin username and password.' : 'Sign in to manage the website.' ?></p>
<?php if ($err): ?><div class="alert alert-danger py-2"><?= e($err) ?></div><?php endif; ?>
<form method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
<div class="mb-3"><label class="form-label">Username</label><input class="form-control" name="username" required autofocus></div>
<div class="mb-3"><label class="form-label">Password</label><input type="password" class="form-control" name="password" required></div>
<?php if ($setup): ?><div class="mb-3"><label class="form-label">Repeat password</label><input type="password" class="form-control" name="password2" required></div><?php endif; ?>
<button class="btn btn-danger w-100"><?= $setup ? 'Create account' : 'Login' ?></button></form>
</div></div></div></body></html>
