# Windows Community

เว็บไซต์ชุมชนออนไลน์เพื่อการแลกเปลี่ยนความรู้ด้านระบบปฏิบัติการ Windows
PHP 8 + MySQL/MariaDB (ไม่ใช้เฟรมเวิร์ก) แบ่งเป็น 3 โซน: การเรียนรู้ / วิดีโอ / พูดคุย

## บัญชีตัวอย่าง (รหัสผ่านทั้งคู่ `admin1234`)
- `admin` = ผู้ดูแลระบบ (เห็นเมนู "แอดมิน" ที่มุมขวาบน)
- `demo` = สมาชิกตัวอย่าง
**เปลี่ยนรหัสผ่านแอดมินทันทีที่หน้า "โปรไฟล์"** และลบ/เปลี่ยนบัญชี demo ก่อนเปิดใช้งานจริง

## ติดตั้งด้วย XAMPP (ในเครื่อง)
1. เปิด XAMPP Control Panel กด Start ที่ Apache และ MySQL
2. คัดลอกโฟลเดอร์ `windows-community` ไปไว้ใน `C:\xampp\htdocs\`
3. เปิด http://localhost/phpmyadmin > New > สร้างฐานข้อมูลชื่อ `windows_community` เลือก collation `utf8mb4_unicode_ci`
4. เลือกฐานข้อมูลนั้น > แท็บ Import > เลือกไฟล์ `database.sql` > Go
5. เปิด http://localhost/windows-community/

## ติดตั้งบนโฮสติ้ง (PHP + MySQL)
1. สร้างฐานข้อมูลในแผงควบคุมของโฮสต์ แล้วจดชื่อฐานข้อมูล / ผู้ใช้ / รหัสผ่าน / host
2. แก้ค่า 4 บรรทัดแรกใน `config.php` (DB_HOST, DB_NAME, DB_USER, DB_PASS)
3. อัปโหลดไฟล์ทั้งหมดไปที่โฟลเดอร์เว็บ (มักชื่อ `htdocs` หรือ `public_html`)
4. เข้า phpMyAdmin ของโฮสต์ > เลือกฐานข้อมูล > Import `database.sql`

## ใช้งานแอดมิน
- เพิ่ม/แก้ไข/ลบ บทความ: แอดมิน > บทความ (เนื้อหาใช้ `## หัวข้อย่อย` และ `- รายการ` ที่ต้นบรรทัดได้)
- เพิ่มวิดีโอ: แอดมิน > วิดีโอ แล้ววางลิงก์ YouTube
- ลบกระทู้ / จัดการสมาชิก / ตั้งแอดมินเพิ่ม: เมนูกระทู้ และสมาชิก
- แก้ข้อความหน้า "เกี่ยวกับเรา" ที่ `about.php` และรายการ "ดาวน์โหลด" ที่ `download.php`

## โครงสร้างไฟล์
```
config.php          ตั้งค่าฐานข้อมูล
database.sql        ตาราง + ข้อมูลตัวอย่าง
index.php           หน้าหลัก
learn.php article.php      โซนการเรียนรู้
videos.php video.php       โซนวิดีโอ (ฝัง YouTube)
forum.php thread.php new_thread.php   โซนพูดคุย
search.php          ค้นหาบทเรียน/วิดีโอ/กระทู้
register.php login.php logout.php profile.php   ระบบสมาชิก
admin/              หน้าแอดมิน
includes/           ส่วนหัว ท้าย เมนูข้าง ฟังก์ชัน
assets/             CSS และ JS
```

## สำรองข้อมูล
- โค้ด: คัดลอกทั้งโฟลเดอร์เก็บไว้ (Drive / GitHub)
- ข้อมูลสมาชิก กระทู้ บทความ: phpMyAdmin > เลือกฐานข้อมูล > Export เก็บไฟล์ `.sql` ไว้คู่กัน

## ความปลอดภัยที่ทำไว้แล้ว
รหัสผ่านเข้ารหัสด้วย `password_hash`, ใช้ PDO prepared statements ป้องกัน SQL injection,
escape ข้อความทุกจุดป้องกัน XSS, ใช้ CSRF token ในทุกฟอร์ม, หน้าแอดมินตรวจสิทธิ์ฝั่งเซิร์ฟเวอร์
