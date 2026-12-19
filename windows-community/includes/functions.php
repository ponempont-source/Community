<?php
require_once __DIR__ . '/../config.php';

function e($s) {
    return htmlspecialchars((string) $s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function url($p = '') {
    return BASE_URL . '/' . ltrim($p, '/');
}

function redirect($p) {
    if (preg_match('#^https?://#', $p)) {
        $to = $p;
    } elseif (isset($p[0]) && $p[0] === '/') {
        $to = $p;
    } else {
        $to = url($p);
    }
    header('Location: ' . $to);
    exit;
}

/* ---------- CSRF ---------- */
function csrf_token() {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}
function csrf_field() {
    return '<input type="hidden" name="csrf" value="' . csrf_token() . '">';
}
function csrf_check() {
    $ok = isset($_POST['csrf']) && hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf']);
    if (!$ok) {
        http_response_code(400);
        die('<meta charset="utf-8">คำขอไม่ถูกต้อง (CSRF) กรุณากลับไปโหลดหน้าใหม่แล้วลองอีกครั้ง');
    }
}

/* ---------- ข้อความแจ้งเตือน ---------- */
function flash($msg = null, $type = 'ok') {
    if ($msg !== null) {
        $_SESSION['flash'] = ['m' => $msg, 't' => $type];
        return null;
    }
    if (isset($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $f;
    }
    return null;
}

/* ---------- ผู้ใช้ ---------- */
function current_user() {
    global $pdo;
    static $u = false;
    if ($u !== false) return $u;
    if (empty($_SESSION['uid'])) return $u = null;
    $st = $pdo->prepare('SELECT * FROM users WHERE id = ?');
    $st->execute([$_SESSION['uid']]);
    $u = $st->fetch() ?: null;
    if (!$u) unset($_SESSION['uid']);
    return $u;
}
function is_admin() {
    $u = current_user();
    return $u && $u['role'] === 'admin';
}
function require_login() {
    if (!current_user()) {
        flash('กรุณาเข้าสู่ระบบก่อน', 'err');
        redirect('login.php?next=' . urlencode($_SERVER['REQUEST_URI']));
    }
}
function require_admin() {
    if (!is_admin()) {
        http_response_code(403);
        die('<meta charset="utf-8">เฉพาะผู้ดูแลระบบเท่านั้น <a href="' . url('index.php') . '">กลับหน้าแรก</a>');
    }
}
function track_activity() {
    global $pdo;
    $u = current_user();
    if ($u) {
        $pdo->prepare('UPDATE users SET last_active = NOW() WHERE id = ?')->execute([$u['id']]);
    }
}

/* ---------- วันที่ ---------- */
function thai_date($d) {
    $t = strtotime($d);
    $m = ['', 'ม.ค.', 'ก.พ.', 'มี.ค.', 'เม.ย.', 'พ.ค.', 'มิ.ย.', 'ก.ค.', 'ส.ค.', 'ก.ย.', 'ต.ค.', 'พ.ย.', 'ธ.ค.'];
    return date('j', $t) . ' ' . $m[(int) date('n', $t)] . ' ' . (date('Y', $t) + 543);
}
function time_ago($d) {
    $diff = time() - strtotime($d);
    if ($diff < 60)      return 'เมื่อสักครู่';
    if ($diff < 3600)    return floor($diff / 60) . ' นาทีที่แล้ว';
    if ($diff < 86400)   return floor($diff / 3600) . ' ชั่วโมงที่แล้ว';
    if ($diff < 2592000) return floor($diff / 86400) . ' วันที่แล้ว';
    return thai_date($d);
}

/* ---------- YouTube ---------- */
function youtube_id($s) {
    $s = trim($s);
    if (preg_match('/^[A-Za-z0-9_-]{11}$/', $s)) return $s;
    if (preg_match('~(?:youtu\.be/|youtube\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/|live/))([A-Za-z0-9_-]{11})~', $s, $m)) {
        return $m[1];
    }
    return null;
}

/* ---------- แสดงเนื้อหา: "## หัวข้อ" และ "- รายการ" ---------- */
function render_content($text) {
    $out = '';
    $inList = false;
    foreach (preg_split('/\r\n|\r|\n/', (string) $text) as $ln) {
        $t = trim($ln);
        if (strncmp($t, '- ', 2) === 0) {
            if (!$inList) { $out .= '<ul>'; $inList = true; }
            $out .= '<li>' . e(substr($t, 2)) . '</li>';
            continue;
        }
        if ($inList) { $out .= '</ul>'; $inList = false; }
        if ($t === '') continue;
        if (strncmp($t, '## ', 3) === 0) {
            $out .= '<h3>' . e(substr($t, 3)) . '</h3>';
        } else {
            $out .= '<p>' . e($t) . '</p>';
        }
    }
    if ($inList) $out .= '</ul>';
    return $out;
}

/* ---------- แบ่งหน้า ---------- */
function get_page() {
    return max(1, (int) ($_GET['page'] ?? 1));
}
function pager($total, $per, $page) {
    $pages = (int) ceil($total / $per);
    if ($pages <= 1) return '';
    $q = $_GET;
    $h = '<nav class="pager">';
    for ($i = 1; $i <= $pages; $i++) {
        $q['page'] = $i;
        $h .= $i == $page
            ? '<span class="cur">' . $i . '</span>'
            : '<a href="?' . e(http_build_query($q)) . '">' . $i . '</a>';
    }
    return $h . '</nav>';
}

function initial($name) {
    return mb_strtoupper(mb_substr(trim((string) $name), 0, 1, 'UTF-8'), 'UTF-8');
}
