<?php
// ===== ตั้งค่าการเชื่อมต่อฐานข้อมูล (แก้ให้ตรงกับเครื่อง/โฮสต์ของคุณ) =====
// XAMPP ปกติใช้ค่านี้ได้เลย: root และรหัสผ่านว่าง
// ถ้าขึ้นโฮสติ้ง ให้ใช้ค่าที่โฮสต์ให้มา (host, ชื่อฐานข้อมูล, ผู้ใช้, รหัสผ่าน)
define('DB_HOST', 'localhost');
define('DB_NAME', 'windows_community');
define('DB_USER', 'root');
define('DB_PASS', '');

define('SITE_NAME', 'Windows Community');
define('SITE_TAGLINE', 'Community of Knowledge Sharing on Windows Operating System');

date_default_timezone_set('Asia/Bangkok');

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
    session_start();
}

// หาที่อยู่ (URL) ของโฟลเดอร์เว็บอัตโนมัติ เช่น /windows-community
$root = str_replace('\\', '/', (string) realpath(__DIR__));
$doc  = str_replace('\\', '/', (string) realpath($_SERVER['DOCUMENT_ROOT'] ?? ''));
$base = '';
if ($doc !== '' && strpos($root, $doc) === 0) {
    $base = substr($root, strlen($doc));
}
define('BASE_URL', rtrim($base, '/'));

try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
    $pdo->exec("SET time_zone = '+07:00'");
} catch (PDOException $ex) {
    http_response_code(500);
    die('<meta charset="utf-8"><h3>เชื่อมต่อฐานข้อมูลไม่ได้</h3>'
      . '<p>ตรวจสอบค่าในไฟล์ <b>config.php</b> และตรวจว่าได้นำเข้า <b>database.sql</b> แล้ว</p>');
}
