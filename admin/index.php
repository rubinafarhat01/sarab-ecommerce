<?php
require __DIR__ . '/_auth.php';
$pageTitle = 'Dashboard';
$c = function ($sql) { return (int)db_one($sql)['c']; };
$cards = [
  ['New reservations', $c("SELECT COUNT(*) c FROM reservations WHERE status='new'"), 'reservations', 'fa-calendar-check'],
  ['Unread messages', $c('SELECT COUNT(*) c FROM messages WHERE is_read=0'), 'messages', 'fa-envelope'],
  ['Subscribers', $c('SELECT COUNT(*) c FROM subscribers'), 'subscribers', 'fa-paper-plane'],
  ['Menu items', $c('SELECT COUNT(*) c FROM menu_items'), 'menu_items', 'fa-utensils'],
];
require __DIR__ . '/_header.php';
?>
<h3 class="mb-4">Dashboard</h3>
<div class="row g-3 mb-4">
<?php foreach ($cards as $x): ?><div class="col-sm-6 col-lg-3"><a href="manage.php?t=<?= $x[2] ?>" class="text-decoration-none"><div class="card"><div class="card-body d-flex align-items-center gap-3">
  <i class="fas <?= $x[3] ?> fa-2x text-danger"></i><div><div class="fs-3 fw-bold text-dark"><?= $x[1] ?></div><div class="text-muted small"><?= e($x[0]) ?></div></div></div></div></a></div><?php endforeach; ?>
</div>
<div class="card"><div class="card-body"><h5>How to use</h5>
<ul class="mb-0"><li><b>Website Text &amp; Images</b>: change every heading, paragraph, phone, email, address and main image.</li>
<li><b>Website content</b> items (menu, chefs, gallery...): add, edit, delete and set order.</li>
<li><b>Customer data</b>: reservations, messages and subscribers coming from the website forms.</li></ul></div></div>
<?php require __DIR__ . '/_footer.php';
