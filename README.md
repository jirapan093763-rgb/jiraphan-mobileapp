# ระบบจองโต๊ะร้านอาหาร — ร้านแพนกวิน (Penguin Restaurant)

เว็บแอปพลิเคชันระบบจองโต๊ะร้านอาหารแบบ Mobile-First Web Application สำหรับ **ร้านแพนกวิน (Penguin Restaurant)** พัฒนาโดย **จิรพันธ์ ขันติชัย (Jitahpan Khantichai)**

---

## ภาพรวมโปรเจกต์

โปรเจกต์นี้ประกอบด้วยส่วนติดต่อผู้ใช้บนหน้าจอมือถือ (Mobile Web UI) และส่วนประมวลผลฝั่งเซิร์ฟเวอร์เบื้องต้นด้วย PHP (โดยยังไม่เชื่อมต่อฐานข้อมูลจริง):

1. **เวอร์ชัน Frontend (Root Directory)** — Single Page Application ด้วย HTML5, CSS3 และ Vanilla JavaScript ใช้ข้อมูลจำลองจาก `js/mock-data.js`
2. **เวอร์ชัน PHP (`dos/restaurant-reservation/`)** — เพิ่มการค้นหารายการเมนูอาหารจาก PHP Array (`$menu_items`) แบบ Partial Match (รองรับภาษาไทย UTF-8) และรับค่าฟอร์มจองโต๊ะผ่าน `booking_handler.php` พร้อม Server-Side Validation และป้องกัน XSS

---

## ความสามารถหลักของระบบ

- **หน้าปก / Splash Screen (`#view-cover`)**: หน้าต้อนรับของร้านแพนกวิน แตะเพื่อเข้าสู่ระบบจองโต๊ะ
- **หน้าหลัก (`#view-home`)**: แสดงข้อมูลร้าน เวลาเปิด-ปิด เมนูแนะนำ และปุ่มเข้าสู่หน้าจองโต๊ะ (ในเวอร์ชัน PHP มีช่องค้นหาเมนูอาหารแบบ `?q=...`)
- **เลือกโต๊ะ (`#view-table`)**: เลือกวันที่ เวลา จำนวนผู้ใช้บริการ และดูผังโต๊ะ 5 โต๊ะ พร้อมสถานะ (`ว่าง`, `ไม่ว่าง`, `จองแล้ว`)
- **ยืนยันการจอง (`#view-booking`)**: สรุปรายละเอียดโต๊ะที่เลือก ฟอร์มชื่อ-นามสกุล เบอร์โทรศัพท์ อีเมล (ไม่บังคับ) และหมายเหตุ พร้อมระบบตรวจสอบข้อมูลแบบ Real-time (`js/validation.js`)
- **หน้าจอคิวและผลลัพธ์ (`#view-queue`)**: แสดงหมายเลขคิวและรายละเอียดการจอง
- **การจองของฉัน (`#view-mybookings`)**: ดูรายการจองตามสถานะ จัดการ แก้ไข หรือยกเลิกการจอง
- **บัญชีของฉัน (`#view-account`)**: แสดงข้อมูลผู้ใช้งานและการตั้งค่าโหมดบทบาท

---

## เทคโนโลยีที่ใช้

- **Frontend**: HTML5, CSS3 (Mobile-First & Responsive), Vanilla JavaScript
- **Local Static Server**: PowerShell (`server.ps1`)
- **Backend (ในโฟลเดอร์ `dos/restaurant-reservation/`)**: Vanilla PHP (รองรับ PHP 8.2 / XAMPP) โดยไม่ใช้ Framework และไม่ใช้ฐานข้อมูล

---

## โครงสร้างไฟล์

```text
.
├── index.html                  # หน้าหลักของเว็บแอป (Frontend SPA)
├── server.ps1                  # สคริปต์ PowerShell สำหรับเปิดเซิร์ฟเวอร์ทดสอบที่พอร์ต 8080
├── README.md                   # เอกสารแนะนำโปรเจกต์
├── Report-1-จิรพันธ์.md        # รายงานสรุปการเพิ่มฟีเจอร์ค้นหาเมนูด้วย PHP Array
│
├── assets/                     # รูปภาพประกอบ มาสคอต เมนูอาหาร และภาพอ้างอิงหน้าจอ
├── css/
│   ├── style.css               # สไตล์หลักและ Mobile UI Components
│   └── responsive.css          # การปรับการแสดงผลสำหรับหน้าจอขนาดต่างๆ
├── js/
│   ├── mock-data.js            # ข้อมูลจำลองร้าน โต๊ะ และรายการจอง
│   ├── validation.js           # ฟังก์ชันตรวจสอบความถูกต้องของฟอร์มฝั่ง Client
│   └── app.js                  # ควบคุมการทำงาน การเปลี่ยนหน้า และ State ของแอป
│
└── dos/
    ├── jirahpan-Requirements.md # เอกสารข้อกำหนดความต้องการของระบบ (Requirements)
    ├── Design.md               # เอกสารวิเคราะห์และออกแบบระบบ (System & UI/UX Design)
    └── restaurant-reservation/ # โปรเจกต์เวอร์ชัน PHP (ไม่ใช้ฐานข้อมูล)
        ├── index.php           # หน้าหลักพร้อม PHP Array ($menu_items) และระบบค้นหา
        ├── booking_handler.php # ตัวรับฟอร์มจอง (POST) + Server-Side Validation
        ├── css/
        ├── js/
        └── assets/
```

---

## วิธีรันและทดสอบ

### 1. ทดสอบเวอร์ชัน Frontend (HTML/CSS/JS)

สามารถเปิดไฟล์ `index.html` ผ่านเบราว์เซอร์โดยตรง หรือรันผ่าน PowerShell Local Server:

```powershell
powershell -ExecutionPolicy Bypass -File .\server.ps1
```

จากนั้นเปิดเบราว์เซอร์ไปที่ `http://localhost:8080/` (แนะนำให้เปิด DevTools `F12` แล้วสลับเป็นโหมดมือถือ `Ctrl + Shift + M` เพื่อรับชมมุมมอง Mobile Web)

### 2. ทดสอบเวอร์ชัน PHP (`dos/restaurant-reservation/`)

1. คัดลอกโฟลเดอร์ `dos/restaurant-reservation/` ไปไว้ใน `htdocs` ของ XAMPP (หรือใช้ PHP Built-in Server):
   ```powershell
   php -S localhost:8000 -t dos/restaurant-reservation
   ```
2. เปิดเบราว์เซอร์ไปที่ `http://localhost:8000/index.php`
3. ทดลองค้นหาเมนูอาหารด้วยคำบางส่วน (เช่น `สเต็ก`, `กุ้ง`) และทดลองส่งฟอร์มจองโต๊ะไปยัง `booking_handler.php`

---

## หมายเหตุสำคัญ

- เวอร์ชัน Frontend ใช้ข้อมูลจำลองจาก `js/mock-data.js` ในหน่วยความจำของเบราว์เซอร์
- เวอร์ชัน PHP ใน `dos/restaurant-reservation/` ประมวลผลข้อมูลเมนูจาก PHP Array และตรวจสอบฟอร์มฝั่งเซิร์ฟเวอร์โดย **ยังไม่ได้เชื่อมต่อฐานข้อมูลจริง**
- Repository: `https://github.com/jirapan093763-rgb/jiraphan-mobileapp.git`
