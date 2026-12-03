<?php
/**
 * booking_handler.php
 * PHP Form Handler สำหรับระบบจองโต๊ะร้านอาหาร (Penguin Restaurant)
 * ทำหน้าที่:
 * 1. รับข้อมูลจาก Form ผ่าน HTTP POST Method
 * 2. ตรวจสอบความถูกต้องของข้อมูลฝั่ง Server (Server-Side Validation)
 * 3. ป้องกันช่องโหว่ XSS (Cross-Site Scripting) ด้วย htmlspecialchars()
 * 4. แสดงผลข้อมูลในหน้าจอคิวและบัตรยืนยันการจอง (Screen 5: Queue Screen)
 *
 * หมายเหตุตามข้อกำหนด:
 * - ใช้ Vanilla PHP ไม่ใช้ Framework
 * - ยังไม่ใช้ MySQL หรือ Database จริง (ประมวลผลในหน่วยความจำชั่วคราว)
 * - ห้ามอ้างว่าข้อมูลถูกบันทึกจริง
 */

// ตรวจสอบว่าเป็นการส่งข้อมูลด้วย HTTP POST หรือไม่
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    // หากเข้าหน้านี้โดยตรงผ่าน GET ให้ส่งกลับไปยังหน้าหลัก
    header('Location: index.php');
    exit;
}

// =============================================================================
// 1. รับค่าและทำความสะอาดข้อมูลเบื้องต้น (Data Sanitization & Trimming)
// =============================================================================
$customer_name = isset($_POST['customer_name']) ? trim($_POST['customer_name']) : '';
$phone         = isset($_POST['phone']) ? trim($_POST['phone']) : '';
$booking_date  = isset($_POST['booking_date']) ? trim($_POST['booking_date']) : '';
$booking_time  = isset($_POST['booking_time']) ? trim($_POST['booking_time']) : '';
$table_name    = isset($_POST['table_name']) ? trim($_POST['table_name']) : '';
$table_id      = isset($_POST['table_id']) ? trim($_POST['table_id']) : '';
$guests        = isset($_POST['guests']) ? intval($_POST['guests']) : 1;
$note          = isset($_POST['note']) ? trim($_POST['note']) : 'ไม่มี';

// =============================================================================
// 2. ตรวจสอบความถูกต้องของข้อมูลฝั่ง Server (Server-Side Validation)
// =============================================================================
$errors = [];

// ตรวจสอบชื่อ-นามสกุล (ต้องไม่ว่างเปล่า และยาวอย่างน้อย 2 ตัวอักษร)
if (empty($customer_name)) {
    $errors[] = 'กรุณาระบุชื่อ-นามสกุลของผู้จอง';
} elseif (mb_strlen($customer_name, 'UTF-8') < 2) {
    $errors[] = 'ชื่อ-นามสกุลต้องมีความยาวอย่างน้อย 2 ตัวอักษร';
}

// ตรวจสอบเบอร์โทรศัพท์ (ลบขีดและช่องว่างออก แล้วตรวจรูปแบบเบอร์โทรไทย 9-10 หลัก)
$clean_phone = preg_replace('/[-\s]/', '', $phone);
if (empty($clean_phone)) {
    $errors[] = 'กรุณาระบุเบอร์โทรศัพท์สำหรับติดต่อ';
} elseif (!preg_match('/^0[0-9]{8,9}$/', $clean_phone)) {
    $errors[] = 'รูปแบบเบอร์โทรศัพท์ไม่ถูกต้อง (ต้องขึ้นต้นด้วย 0 และมีตัวเลข 9-10 หลัก เช่น 0891234567)';
}

// ตรวจสอบวันที่จองโต๊ะ
if (empty($booking_date)) {
    $errors[] = 'กรุณาระบุวันที่ต้องการจองโต๊ะ';
}

// ตรวจสอบเวลาที่จองโต๊ะ
if (empty($booking_time)) {
    $errors[] = 'กรุณาระบุเวลาที่ต้องการจองโต๊ะ';
}

// ตรวจสอบโต๊ะที่เลือก
if (empty($table_name)) {
    $errors[] = 'กรุณาเลือกโต๊ะที่ต้องการรับประทานอาหาร';
}

// ตรวจสอบจำนวนผู้เข้าใช้บริการ (ต้องเป็นตัวเลข 1 - 12 ท่าน)
if ($guests < 1 || $guests > 12) {
    $errors[] = 'จำนวนผู้รับประทานอาหารต้องอยู่ระหว่าง 1 ถึง 12 ท่าน';
}

// =============================================================================
// 3. จำลองการสร้างหมายเลขคิว (Queue Number Simulation)
// =============================================================================
$queue_number = '201759'; // หมายเลขคิวตามภาพต้นแบบ
$is_success   = empty($errors);
?>
<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
  <title>ผลการรับข้อมูลการจอง (PHP Form Handler) - ร้านแพนกวิน</title>
  
  <!-- CSS Stylesheets (คง UI เดิม 100%) -->
  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" href="css/responsive.css">
  
  <!-- Google Fonts: Prompt & Sarabun -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600;700;800&family=Sarabun:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <style>
    /* สไตล์เพิ่มเติมสำหรับกล่องข้อความแจ้งเตือน PHP และการแสดงข้อผิดพลาด */
    .php-notice-box {
      background: #FAF3EB;
      border: 1.5px dashed #C8A88A;
      border-radius: 14px;
      padding: 12px 14px;
      margin: 14px 0;
      text-align: left;
      font-size: 0.78rem;
      color: #5C3818;
      line-height: 1.45;
    }
    .php-badge-tag {
      display: inline-block;
      background: #6B4226;
      color: #FFF;
      font-size: 0.65rem;
      font-weight: 700;
      padding: 2px 7px;
      border-radius: 4px;
      margin-bottom: 4px;
      letter-spacing: 0.5px;
    }
    .php-error-box {
      background: #FDF2F2;
      border: 1.5px solid #F8B4B4;
      border-radius: 14px;
      padding: 16px;
      margin: 16px 0;
      text-align: left;
      color: #9B1C1C;
    }
    .php-error-list {
      margin: 8px 0 0 18px;
      font-size: 0.82rem;
      line-height: 1.6;
    }
    .customer-summary-card {
      background: #FAF6F0;
      border: 1px solid var(--tan-soft, #DFCBB5);
      border-radius: 14px;
      padding: 12px 14px;
      margin-top: 10px;
      text-align: left;
      font-size: 0.85rem;
    }
    .customer-summary-row {
      display: flex;
      justify-content: space-between;
      padding: 4px 0;
      border-bottom: 1px dashed #DFCBB5;
    }
    .customer-summary-row:last-child {
      border-bottom: none;
    }
  </style>
</head>
<body>

  <!-- =====================================================================
       Phone Mockup Frame (รักษา UI กรอบมือถือเดิม)
       ===================================================================== -->
  <main class="workspace-container">
    <div class="phone-mockup">
      <div class="phone-notch">
        <div class="phone-notch-pill"></div>
      </div>
      
      <div class="phone-screen">

        <?php if ($is_success): ?>
          <!-- -------------------------------------------------------------
               กรณีที่ 1: ตรวจสอบข้อมูลผ่าน (แสดง Screen 5: หน้าจอคิว)
               ------------------------------------------------------------- -->
          <section class="screen-view active" id="view-queue" style="display: block;">
            <div class="success-screen-content">
              <!-- Celebration Green Checkmark with Confetti Rays -->
              <div class="confetti-check-wrapper">
                <div class="check-green-circle">✓</div>
                <span class="confetti-ray ray-1"></span>
                <span class="confetti-ray ray-2"></span>
                <span class="confetti-ray ray-3"></span>
                <span class="confetti-ray ray-4"></span>
                <span class="confetti-ray ray-5"></span>
                <span class="confetti-ray ray-6"></span>
              </div>

              <!-- หมายเลขการจอง / หมายเลขคิวที่ประมวลผลผ่าน PHP -->
              <div class="queue-title-text">
                หมายเลขการจอง : <span class="queue-number-highlight"><?php echo htmlspecialchars($queue_number, ENT_QUOTES, 'UTF-8'); ?></span>
              </div>

              <!-- Summary Card (แสดงข้อมูลที่ผู้ใช้ส่งมาอย่างปลอดภัยด้วย htmlspecialchars) -->
              <div class="success-info-box">
                <div class="success-info-row">
                  <span>📅 วันที่</span>
                  <strong><?php echo htmlspecialchars($booking_date, ENT_QUOTES, 'UTF-8'); ?></strong>
                </div>
                <div class="success-info-row">
                  <span>🕒 เวลา</span>
                  <strong><?php echo htmlspecialchars($booking_time, ENT_QUOTES, 'UTF-8'); ?></strong>
                </div>
                <div class="success-info-row">
                  <span>⭐ โต๊ะที่</span>
                  <strong><?php echo htmlspecialchars($table_name, ENT_QUOTES, 'UTF-8'); ?></strong>
                </div>
              </div>

              <!-- การ์ดแสดงข้อมูลผู้จองที่ส่งผ่าน Form (PHP Data Output) -->
              <div class="customer-summary-card">
                <div class="customer-summary-row">
                  <span style="color: var(--brown-muted, #826B59);">👤 ผู้จอง:</span>
                  <strong><?php echo htmlspecialchars($customer_name, ENT_QUOTES, 'UTF-8'); ?></strong>
                </div>
                <div class="customer-summary-row">
                  <span style="color: var(--brown-muted, #826B59);">📞 เบอร์โทร:</span>
                  <strong><?php echo htmlspecialchars($phone, ENT_QUOTES, 'UTF-8'); ?></strong>
                </div>
                <div class="customer-summary-row">
                  <span style="color: var(--brown-muted, #826B59);">👥 จำนวน:</span>
                  <strong><?php echo htmlspecialchars((string)$guests, ENT_QUOTES, 'UTF-8'); ?> ท่าน</strong>
                </div>
                <div class="customer-summary-row">
                  <span style="color: var(--brown-muted, #826B59);">💡 หมายเหตุ:</span>
                  <span><?php echo htmlspecialchars($note, ENT_QUOTES, 'UTF-8'); ?></span>
                </div>
              </div>

              <!-- ข้อความแจ้งเตือนข้อกำหนด: ยังไม่มี Database จริง -->
              <div class="php-notice-box">
                <span class="php-badge-tag">PHP FORM HANDLER</span><br>
                <strong>ตรวจสอบและรับข้อมูลฝั่ง Server เรียบร้อย</strong><br>
                ⚠️ <em>หมายเหตุ: ข้อมูลนี้ถูกประมวลผลผ่านตัวแปร <code>$_POST</code> ใน PHP ชั่วคราว (ยังไม่ได้เชื่อมต่อฐานข้อมูล MySQL หรือบันทึกลง Database จริงตามข้อกำหนด)</em>
              </div>

              <!-- Action Buttons -->
              <div class="success-actions">
                <a href="index.php" class="btn-brown-pill" style="text-decoration: none; width: 100%;">
                  <span>🏠</span>
                  <span>กลับหน้าหลัก</span>
                </a>
                <a href="index.php" class="btn-beige-pill" style="text-decoration: none; width: 100%;">
                  <span>📅</span>
                  <span>ย้อนกลับไปทำรายการใหม่</span>
                </a>
              </div>
            </div>
          </section>

        <?php else: ?>
          <!-- -------------------------------------------------------------
               กรณีที่ 2: ตรวจสอบข้อมูลไม่ผ่าน (Server Validation Failed)
               ------------------------------------------------------------- -->
          <section class="screen-view active" style="display: block; padding: 24px 16px;">
            <header class="subpage-header">
              <button type="button" class="btn-back-circle" onclick="history.back()" aria-label="ย้อนกลับ">↩</button>
              <h2 class="subpage-title" style="color: #9B1C1C;">ข้อผิดพลาดของข้อมูล</h2>
            </header>

            <div class="php-error-box">
              <div style="font-size: 2.4rem; text-align: center; margin-bottom: 6px;">⚠️</div>
              <h3 style="font-size: 1.05rem; font-weight: 700; text-align: center; margin-bottom: 8px;">
                ไม่สามารถประมวลผลคำขอจองได้
              </h3>
              <p style="font-size: 0.8rem; text-align: center;">ระบบตรวจสอบข้อมูลฝั่ง Server พบข้อผิดพลาดดังนี้:</p>
              
              <ul class="php-error-list">
                <?php foreach ($errors as $err): ?>
                  <li><?php echo htmlspecialchars($err, ENT_QUOTES, 'UTF-8'); ?></li>
                <?php endforeach; ?>
              </ul>
            </div>

            <div style="margin-top: 20px;">
              <button type="button" class="btn-brown-pill" onclick="history.back()">
                <span>↩ ย้อนกลับไปแก้ไขข้อมูล</span>
              </button>
              <a href="index.php" class="btn-beige-pill" style="display: block; text-align: center; text-decoration: none; margin-top: 10px;">
                <span>🏠 ยกเลิกและกลับหน้าหลัก</span>
              </a>
            </div>
          </section>
        <?php endif; ?>

      </div> <!-- End .phone-screen -->
    </div> <!-- End .phone-mockup -->
  </main>

</body>
</html>
