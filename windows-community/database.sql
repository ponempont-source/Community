-- =====================================================================
--  Windows Community : โครงสร้างฐานข้อมูล + ข้อมูลตัวอย่าง
--  วิธีใช้: สร้างฐานข้อมูลชื่อ windows_community (utf8mb4_unicode_ci) ก่อน
--          แล้วเลือกฐานข้อมูลนั้นใน phpMyAdmin > Import ไฟล์นี้
--  คำเตือน: ไฟล์นี้ลบตารางเดิม (DROP TABLE) แล้วสร้างใหม่ ห้าม import ซ้ำถ้ามีข้อมูลจริง
--  บัญชีตัวอย่าง (รหัสผ่านทั้งสองบัญชี: admin1234)
--     admin  = ผู้ดูแลระบบ      demo = สมาชิกตัวอย่าง
--  ** เปลี่ยนรหัสผ่านแอดมินทันทีหลังติดตั้ง (เมนูโปรไฟล์) **
-- =====================================================================
SET NAMES utf8mb4;

DROP TABLE IF EXISTS comments;
DROP TABLE IF EXISTS threads;
DROP TABLE IF EXISTS videos;
DROP TABLE IF EXISTS articles;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(20) NOT NULL UNIQUE,
  email VARCHAR(120) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  display_name VARCHAR(40) NOT NULL,
  role ENUM('member','admin') NOT NULL DEFAULT 'member',
  last_active DATETIME NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE categories (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE articles (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  category_id INT UNSIGNED NULL,
  title VARCHAR(200) NOT NULL,
  summary VARCHAR(300) NOT NULL DEFAULT '',
  content MEDIUMTEXT NOT NULL,
  author_id INT UNSIGNED NULL,
  views INT UNSIGNED NOT NULL DEFAULT 0,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY idx_art_created (created_at),
  CONSTRAINT fk_art_cat  FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL,
  CONSTRAINT fk_art_user FOREIGN KEY (author_id)   REFERENCES users(id)      ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE videos (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(200) NOT NULL,
  description TEXT NULL,
  youtube_id CHAR(11) NOT NULL,
  author_id INT UNSIGNED NULL,
  views INT UNSIGNED NOT NULL DEFAULT 0,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_vid_user FOREIGN KEY (author_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE threads (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  user_id INT UNSIGNED NOT NULL,
  title VARCHAR(150) NOT NULL,
  content TEXT NOT NULL,
  views INT UNSIGNED NOT NULL DEFAULT 0,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY idx_thr_created (created_at),
  CONSTRAINT fk_thr_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE comments (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  thread_id INT UNSIGNED NOT NULL,
  user_id INT UNSIGNED NOT NULL,
  content TEXT NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_com_thr  FOREIGN KEY (thread_id) REFERENCES threads(id) ON DELETE CASCADE,
  CONSTRAINT fk_com_user FOREIGN KEY (user_id)   REFERENCES users(id)   ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------- ข้อมูลตัวอย่าง ----------------------------
INSERT INTO users (id, username, email, password, display_name, role) VALUES
(1, 'admin', 'admin@example.com', '$2y$10$B1mJS/b0XISgqCfSN.rR9eGX6uJJTS5ezXyqO2Xi/v6SAWo6.atlG', 'ผู้ดูแลระบบ', 'admin'),
(2, 'demo',  'demo@example.com',  '$2y$10$B1mJS/b0XISgqCfSN.rR9eGX6uJJTS5ezXyqO2Xi/v6SAWo6.atlG', 'สมาชิกตัวอย่าง', 'member');

INSERT INTO categories (id, name) VALUES
(1, 'ติดตั้ง'), (2, 'ตั้งค่า'), (3, 'แก้ปัญหา'), (4, 'ความปลอดภัย'), (5, 'เคล็ดลับ');

INSERT INTO articles (category_id, title, summary, content, author_id, views, created_at) VALUES
(1, 'รู้จัก Windows 11 และขั้นตอนติดตั้งด้วยแฟลชไดรฟ์', 'เตรียมอะไรบ้างก่อนติดตั้ง และขั้นตอนติดตั้งโดยสรุปสำหรับมือใหม่', 'ก่อนเริ่มติดตั้ง Windows 11 ควรเตรียมของให้พร้อม เพื่อลดโอกาสผิดพลาดและข้อมูลสูญหาย

## สิ่งที่ต้องเตรียม
- แฟลชไดรฟ์ขนาดอย่างน้อย 8 GB (ข้อมูลในไดรฟ์จะถูกลบทั้งหมด)
- เครื่องที่ผ่านเกณฑ์ขั้นต่ำของ Windows 11 เช่น หน่วยความจำ 4 GB, พื้นที่เก็บข้อมูล 64 GB, TPM 2.0 และ UEFI ที่รองรับ Secure Boot
- สำรองไฟล์สำคัญไปไว้ที่อื่นก่อนทุกครั้ง

## ขั้นตอนโดยสรุป
- ดาวน์โหลดเครื่องมือสร้างสื่อติดตั้ง (Media Creation Tool) จากเว็บไซต์ทางการของ Microsoft
- เลือกสร้างแฟลชไดรฟ์ติดตั้ง แล้วรอจนเสร็จ
- รีสตาร์ตเครื่อง และกดปุ่มเข้าเมนูบูตตามยี่ห้อเครื่อง (มักเป็น F12, F2, Esc หรือ Del) เพื่อเลือกบูตจากแฟลชไดรฟ์
- ทำตามหน้าจอติดตั้ง เลือกภาษา และเลือกไดรฟ์ที่จะติดตั้ง
- รอระบบรีสตาร์ตและตั้งค่าเริ่มต้นจนถึงหน้าเดสก์ท็อป

## ข้อควรระวัง
- เลือกไดรฟ์ให้ถูกต้อง เพราะการฟอร์แมตจะลบข้อมูลในไดรฟ์นั้นทั้งหมด
- หลังติดตั้งเสร็จ ควรติดตั้งไดรเวอร์จากเว็บไซต์ผู้ผลิตเครื่องและอัปเดต Windows', 1, 120, NOW() - INTERVAL 5 DAY),

(2, 'ตั้งค่า Windows Update ให้เหมาะกับการใช้งาน', 'เปิดการอัปเดตไว้เพื่อความปลอดภัย และตั้งเวลาไม่ให้รบกวนงาน', 'Windows Update ช่วยแก้ช่องโหว่ด้านความปลอดภัยและแก้ข้อผิดพลาดของระบบ จึงควรเปิดใช้งานไว้ และตั้งค่าให้ไม่รบกวนเวลาทำงาน

## เปิดหน้าตั้งค่า
- กดปุ่ม Windows + I เพื่อเปิดการตั้งค่า
- เลือก Windows Update แล้วกด Check for updates (ตรวจหาการอัปเดต)

## ตั้งค่าที่ควรรู้
- Pause updates (หยุดการอัปเดตชั่วคราว) ใช้เมื่อต้องการเลื่อนการอัปเดตออกไปช่วงสั้น ๆ
- Advanced options > Active hours (ชั่วโมงใช้งาน) กำหนดช่วงเวลาที่ไม่ให้ระบบรีสตาร์ตเอง
- Notify me when a restart is required ช่วยให้แจ้งเตือนก่อนรีสตาร์ต จะได้ไม่เสียงานที่ค้างอยู่

## ถ้าอัปเดตไม่สำเร็จ
- ตรวจพื้นที่ว่างในไดรฟ์ C และการเชื่อมต่ออินเทอร์เน็ต
- รีสตาร์ตเครื่องแล้วลองใหม่
- เปิด Settings > System > Troubleshoot > Other troubleshooters แล้วเลือกตัวแก้ปัญหา Windows Update', 1, 86, NOW() - INTERVAL 4 DAY),

(3, 'คอมพิวเตอร์ช้า? 7 วิธีเพิ่มความเร็วเบื้องต้น', 'ลองเช็กตามลำดับนี้ก่อนตัดสินใจอัปเกรดฮาร์ดแวร์', 'เครื่องช้าไม่ได้แปลว่าต้องซื้อเครื่องใหม่เสมอไป ลองไล่ตรวจตามลำดับนี้

## 7 วิธีเบื้องต้น
- รีสตาร์ตเครื่อง เพื่อล้างโปรแกรมที่ค้างอยู่ในหน่วยความจำ
- กด Ctrl + Shift + Esc เปิด Task Manager ดูว่าโปรแกรมไหนใช้ CPU, Memory หรือ Disk สูงผิดปกติ
- ที่แท็บ Startup apps ใน Task Manager ปิดโปรแกรมที่ไม่จำเป็นต้องเปิดพร้อมเครื่อง
- ทำพื้นที่ว่างในไดรฟ์ C: เปิด Settings > System > Storage แล้วใช้ Storage Sense หรือ Temporary files
- ถอนการติดตั้งโปรแกรมที่ไม่ได้ใช้ใน Settings > Apps
- สแกนมัลแวร์ด้วย Windows Security
- อัปเดต Windows และไดรเวอร์ให้เป็นเวอร์ชันล่าสุด

## ถ้ายังช้า
เครื่องที่ยังใช้ฮาร์ดดิสก์แบบจานหมุน (HDD) จะเร็วขึ้นมากเมื่อเปลี่ยนเป็น SSD และถ้าหน่วยความจำเต็มบ่อย การเพิ่ม RAM ก็ช่วยได้', 1, 210, NOW() - INTERVAL 3 DAY),

(4, 'ใช้ Windows Security สแกนไวรัสและป้องกันเครื่อง', 'Windows มีระบบป้องกันในตัว เปิดใช้ให้ถูกต้องก็เพียงพอสำหรับผู้ใช้ทั่วไป', 'Windows 10 และ 11 มีโปรแกรมป้องกันในตัวชื่อ Windows Security (Microsoft Defender) ผู้ใช้ทั่วไปใช้งานได้เลยโดยไม่ต้องติดตั้งเพิ่ม

## เปิดและสแกน
- กดปุ่ม Start แล้วพิมพ์ Windows Security จากนั้นเปิดโปรแกรม
- เลือก Virus & threat protection แล้วกด Quick scan เพื่อสแกนอย่างรวดเร็ว
- เปิด Real-time protection ไว้เสมอ เพื่อให้ระบบตรวจจับภัยคุกคามแบบเรียลไทม์

## ฟีเจอร์ที่ควรรู้
- Firewall & network protection ช่วยกรองการเชื่อมต่อที่ไม่พึงประสงค์
- Ransomware protection > Controlled folder access ช่วยป้องกันโปรแกรมที่ไม่น่าเชื่อถือแก้ไขไฟล์ในโฟลเดอร์สำคัญ

## นิสัยที่ช่วยปลอดภัยขึ้น
- อัปเดต Windows อยู่เสมอ
- ไม่ติดตั้งโปรแกรมเถื่อนหรือไฟล์จากแหล่งที่ไม่น่าเชื่อถือ
- ไม่คลิกลิงก์หรือไฟล์แนบจากอีเมลที่ไม่รู้จัก
- สำรองข้อมูลสำคัญไว้อีกที่เสมอ', 1, 64, NOW() - INTERVAL 2 DAY),

(5, 'ปุ่มลัด Windows ที่ควรรู้', 'รวมปุ่มลัดที่ใช้บ่อย ช่วยทำงานเร็วขึ้นโดยไม่ต้องใช้เมาส์', 'ปุ่มลัดช่วยให้ทำงานเร็วขึ้นมาก ลองฝึกใช้ทีละไม่กี่ปุ่ม

## จัดการหน้าต่าง
- Windows + D แสดงหรือซ่อนเดสก์ท็อป
- Alt + Tab สลับระหว่างโปรแกรมที่เปิดอยู่
- Windows + Tab เปิดมุมมองงาน (Task View)
- Windows + ลูกศรซ้าย หรือขวา จัดหน้าต่างชิดซ้ายหรือขวาของจอ

## ระบบและการตั้งค่า
- Windows + E เปิด File Explorer
- Windows + I เปิดการตั้งค่า
- Windows + L ล็อกหน้าจอ
- Windows + X เปิดเมนูเครื่องมือสำหรับผู้ใช้ขั้นสูง
- Ctrl + Shift + Esc เปิด Task Manager

## ทำงานกับข้อมูล
- Windows + V เปิดประวัติคลิปบอร์ด (ต้องเปิดใช้งานก่อนในการตั้งค่า)
- Windows + Shift + S ตัดภาพหน้าจอบางส่วน
- Ctrl + Z ยกเลิกการกระทำล่าสุด', 1, 150, NOW() - INTERVAL 1 DAY);

INSERT INTO threads (id, user_id, title, content, views, created_at) VALUES
(1, 2, 'Windows 11 มีปัญหาแก้ยังไง?', 'หลังอัปเดต Windows 11 ครั้งล่าสุด เครื่องเริ่มค้างบ่อย มีวิธีตรวจสอบหรือแก้ไขเบื้องต้นไหมครับ', 12, NOW() - INTERVAL 3 DAY),
(2, 2, 'แนะนำโปรแกรมที่ควรมี', 'อยากรู้ว่าทุกคนติดตั้งโปรแกรมอะไรไว้ในเครื่องเป็นประจำบ้าง ทั้งงานเรียนและงานทั่วไป', 8, NOW() - INTERVAL 2 DAY),
(3, 1, 'ยินดีต้อนรับสู่ชุมชน Windows Community', 'พื้นที่นี้ไว้ถามตอบและแบ่งปันความรู้เกี่ยวกับ Windows กรุณาใช้ถ้อยคำสุภาพและช่วยเหลือกัน', 20, NOW() - INTERVAL 6 DAY);

INSERT INTO comments (thread_id, user_id, content, created_at) VALUES
(1, 1, 'ลองเปิด Windows Update ดูว่ามีอัปเดตแก้ไขเพิ่มเติมหรือไม่ และตรวจไดรเวอร์การ์ดจอกับชิปเซ็ตจากเว็บผู้ผลิตเครื่อง', NOW() - INTERVAL 3 DAY + INTERVAL 1 HOUR),
(1, 2, 'ขอบคุณครับ จะลองตามนี้ดู', NOW() - INTERVAL 3 DAY + INTERVAL 2 HOUR),
(2, 1, 'งานเรียนส่วนใหญ่ใช้ VS Code สำหรับเขียนโค้ด และโปรแกรมอ่านไฟล์ PDF ครับ', NOW() - INTERVAL 2 DAY + INTERVAL 3 HOUR);
