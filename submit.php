<?php
// Receives the website forms (reservation, contact, newsletter) and saves them in the database.
require __DIR__ . '/includes/functions.php';
header('Content-Type: application/json; charset=utf-8');
function out($ok, $msg = '') { echo json_encode(['ok' => $ok, 'message' => $msg]); exit; }
if ($_SERVER['REQUEST_METHOD'] !== 'POST') out(false, 'Invalid request');
$g = function ($k, $max = 2000) { return cut(trim($_POST[$k] ?? ''), $max); };
$type = $_POST['type'] ?? '';
if ($type === 'reservation') {
    if ($g('name') === '' || $g('phone') === '' || !filter_var($g('email'), FILTER_VALIDATE_EMAIL) || $g('date') === '') out(false, 'Please fill all required fields.');
    pdo()->prepare('INSERT INTO reservations (name, phone, email, guests, res_date, res_time, message) VALUES (?,?,?,?,?,?,?)')
        ->execute([$g('name', 100), $g('phone', 40), $g('email', 120), $g('guests', 40), $g('date', 20), $g('time', 20), $g('message')]);
    out(true);
} elseif ($type === 'contact') {
    if ($g('name') === '' || !filter_var($g('email'), FILTER_VALIDATE_EMAIL) || $g('message') === '') out(false, 'Please fill all required fields.');
    pdo()->prepare('INSERT INTO messages (name, email, phone, subject, message) VALUES (?,?,?,?,?)')
        ->execute([$g('name', 100), $g('email', 120), $g('phone', 40), $g('subject', 100), $g('message')]);
    out(true);
} elseif ($type === 'newsletter') {
    if (!filter_var($g('email'), FILTER_VALIDATE_EMAIL)) out(false, 'Invalid email.');
    pdo()->prepare('INSERT IGNORE INTO subscribers (email) VALUES (?)')->execute([$g('email', 120)]);
    out(true);
}
out(false, 'Unknown form');
