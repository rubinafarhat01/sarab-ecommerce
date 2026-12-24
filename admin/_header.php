<?php
$tables = require __DIR__ . '/../includes/tables.php';
$groups = [
  'Website content' => ['menu_items', 'categories', 'gallery', 'chefs', 'testimonials', 'blog_posts', 'history', 'opening_hours', 'features', 'hero_stats', 'marquee_items', 'trending', 'links', 'social_links', 'form_options'],
  'Customer data' => ['reservations', 'messages', 'subscribers'],
];
$cur = basename($_SERVER['SCRIPT_NAME']); $curT = $_GET['t'] ?? '';
$fl = flash();
?><!DOCTYPE html>
<html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle ?? 'Admin') ?> - Admin</title>
<link href="<?= e(asset('css/bootstrap.min.css')) ?>" rel="stylesheet"><link href="<?= e(asset('css/all.min.css')) ?>" rel="stylesheet">
<style>
body{background:#f4f5f7;font-family:system-ui,Segoe UI,Arial,sans-serif}
.side{width:250px;min-height:100vh;background:#1f2430;position:fixed;top:0;left:0;overflow-y:auto;padding:16px 0}
.side a{display:block;color:#c9cfdb;padding:8px 22px;text-decoration:none;font-size:.9rem}
.side a:hover,.side a.on{background:#2e3545;color:#fff}.side h6{color:#7f8aa3;font-size:.7rem;text-transform:uppercase;padding:14px 22px 4px;margin:0;letter-spacing:1px}
.side i{width:22px}.main{margin-left:250px;padding:28px}.thumb{width:54px;height:40px;object-fit:cover;border-radius:6px}
.card{border:0;box-shadow:0 1px 4px rgba(0,0,0,.08)}.prev{max-height:70px;border-radius:6px;display:block;margin-bottom:6px}
@media(max-width:800px){.side{position:static;width:100%;min-height:0}.main{margin:0;padding:16px}}
</style></head><body>
<div class="side">
  <a href="index.php" class="<?= $cur === 'index.php' ? 'on' : '' ?>"><i class="fas fa-home"></i>Dashboard</a>
  <a href="settings.php" class="<?= $cur === 'settings.php' ? 'on' : '' ?>"><i class="fas fa-pen"></i>Website Text &amp; Images</a>
  <?php foreach ($groups as $gname => $list): ?><h6><?= e($gname) ?></h6>
    <?php foreach ($list as $tn): ?><a href="manage.php?t=<?= $tn ?>" class="<?= $curT === $tn ? 'on' : '' ?>"><i class="fas <?= e($tables[$tn]['icon']) ?>"></i><?= e($tables[$tn]['title']) ?></a><?php endforeach; ?>
  <?php endforeach; ?>
  <h6>Account</h6>
  <a href="password.php"><i class="fas fa-key"></i>Change password</a>
  <a href="<?= e(asset('index.php')) ?>" target="_blank"><i class="fas fa-external-link-alt"></i>View website</a>
  <a href="logout.php"><i class="fas fa-sign-out-alt"></i>Logout</a>
</div>
<div class="main">
<?php if ($fl): ?><div class="alert alert-<?= e($fl[1]) ?>"><?= e($fl[0]) ?></div><?php endif; ?>
