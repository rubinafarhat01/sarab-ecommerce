<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../config/db.php';

function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }

// URL path of the project folder, e.g. "/web1" (works in subfolders and admin pages)
function base_url() {
    static $b = null;
    if ($b !== null) return $b;
    $root = rtrim(str_replace('\\', '/', (string)realpath($_SERVER['DOCUMENT_ROOT'] ?? '')), '/');
    $dir  = str_replace('\\', '/', (string)realpath(__DIR__ . '/..'));
    $b = ($root !== '' && strpos($dir, $root) === 0) ? substr($dir, strlen($root)) : '';
    return $b;
}
function asset($p) {
    if ($p === '' || $p === null) return '';
    if (preg_match('~^(https?:)?//~', $p)) return $p;
    return base_url() . '/' . ltrim($p, '/');
}
function db_all($sql, $params = []) { $st = pdo()->prepare($sql); $st->execute($params); return $st->fetchAll(); }
function db_one($sql, $params = []) { $st = pdo()->prepare($sql); $st->execute($params); return $st->fetch(); }

// One site setting (text) by key
function s($key) {
    static $S = null;
    if ($S === null) {
        $S = [];
        foreach (pdo()->query('SELECT setting_key, setting_value FROM settings') as $r) $S[$r['setting_key']] = $r['setting_value'];
    }
    return $S[$key] ?? '';
}

function flash($msg = null, $type = 'success') {
    if ($msg !== null) { $_SESSION['flash'] = [$msg, $type]; return null; }
    $f = $_SESSION['flash'] ?? null; unset($_SESSION['flash']); return $f;
}
function csrf_token() {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16));
    return $_SESSION['csrf'];
}
function csrf_check() {
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) { http_response_code(400); die('Invalid form token. Go back and try again.'); }
}

// Saves an uploaded image from $_FILES[$field]; returns new relative path, or $old if nothing uploaded.
function upload_image($field, $old = '') {
    if (empty($_FILES[$field]) || $_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE) return $old;
    $f = $_FILES[$field];
    if ($f['error'] !== UPLOAD_ERR_OK) throw new Exception('Image upload failed.');
    if ($f['size'] > 3 * 1024 * 1024) throw new Exception('Image is too large (max 3 MB).');
    $info = @getimagesize($f['tmp_name']);
    $ext = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_GIF => 'gif', IMAGETYPE_WEBP => 'webp'][$info[2] ?? 0] ?? null;
    if (!$ext) throw new Exception('Only JPG, PNG, GIF or WEBP images are allowed.');
    $dir = __DIR__ . '/../uploads';
    if (!is_dir($dir)) mkdir($dir, 0755, true);
    $name = 'img_' . bin2hex(random_bytes(8)) . '.' . $ext;
    if (!move_uploaded_file($f['tmp_name'], $dir . '/' . $name)) throw new Exception('Could not save the image.');
    return 'uploads/' . $name;
}

// Shorten text safely (works even if the mbstring extension is off)
function cut($str, $max, $dots = false) {
    $str = (string)$str;
    $len = function_exists('mb_strlen') ? mb_strlen($str) : strlen($str);
    if ($len <= $max) return $str;
    $out = function_exists('mb_substr') ? mb_substr($str, 0, $max) : substr($str, 0, $max);
    return $out . ($dots ? '...' : '');
}

// ---------- Theme colours (editable in admin > Website Text & Images > Colors) ----------
function theme_defaults() {
    return ['primary' => '#8d0240', 'primary_dark' => '#5e012b', 'secondary' => '#1045a8', 'secondary_text' => '#4a7fd8',
            'dark' => '#1b2021', 'green' => '#17223b', 'green_dark' => '#0e1628', 'cream' => '#f4f6fb', 'cream2' => '#e6ebf5', 'light' => '#f2f4f8'];
}
function hex_rgb($hex) {
    $hex = ltrim($hex, '#');
    return hexdec(substr($hex, 0, 2)) . ', ' . hexdec(substr($hex, 2, 2)) . ', ' . hexdec(substr($hex, 4, 2));
}
// CSS that overrides the colour variables of css/style.css with the values saved in the database
function theme_css() {
    $c = [];
    foreach (theme_defaults() as $k => $d) {
        $v = s('color_' . $k);
        $c[$k] = preg_match('/^#[0-9a-fA-F]{6}$/', $v) ? $v : $d;
    }
    return ':root{--primary:' . $c['primary'] . ';--primary-rgb:' . hex_rgb($c['primary']) . ';--primary-dark:' . $c['primary_dark']
        . ';--secondary:' . $c['secondary'] . ';--secondary-rgb:' . hex_rgb($c['secondary']) . ';--secondary-text:' . $c['secondary_text']
        . ';--dark:' . $c['dark'] . ';--green:' . $c['green'] . ';--green-rgb:' . hex_rgb($c['green']) . ';--green-dark:' . $c['green_dark']
        . ';--cream:' . $c['cream'] . ';--cream2:' . $c['cream2'] . ';--light:' . $c['light'] . ';}';
}
