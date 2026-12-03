<?php
/**
 * index.php
 * ระบบจองโต๊ะร้านอาหาร - ร้านแพนกวิน (Penguin Restaurant)
 * พัฒนาด้วย Vanilla PHP, HTML5, CSS3 และ Vanilla JavaScript (ไม่ใช้ Framework และยังไม่ใช้ฐานข้อมูล)
 *
 * ส่วนที่เพิ่มใหม่:
 * - ข้อมูลรายการเมนูอาหารในรูปแบบ PHP Array ($menu_items)
 * - ฟังก์ชันค้นหาเมนูจากชื่อแบบไม่ต้องพิมพ์ครบทั้งคำ (Partial Match, ไม่สนตัวพิมพ์เล็ก-ใหญ่, รองรับภาษาไทย UTF-8)
 */

// =============================================================================
// 1. ข้อมูลเมนูอาหารใน PHP Array (จำลองข้อมูลในหน่วยความจำ ไม่ใช้ฐานข้อมูล)
// =============================================================================
$menu_items = [
    [
        'id'       => 'd1',
        'name'     => 'สเต็กเนื้อริบอายพรีเมียม',
        'category' => 'สเต็ก',
        'price'    => '389.-',
        'image'    => 'assets/food_dish1.png',
        'desc'     => 'เนื้อริบอายย่าง Medium Rare เสิร์ฟพร้อมซอสเกรวี่สูตรลับ',
        'featured' => true,
    ],
    [
        'id'       => 'd2',
        'name'     => 'สปาเก็ตตี้ซีฟู้ดต้มยำกุ้ง',
        'category' => 'พาสต้า',
        'price'    => '249.-',
        'image'    => 'assets/food_dish2.png',
        'desc'     => 'เส้นเหนียวนุ่ม ผัดคลุกเคล้าซอสต้มยำกุ้งรสชาติจัดจ้าน',
        'featured' => true,
    ],
    [
        'id'       => 'd3',
        'name'     => 'ซี่โครงหมูบาร์บีคิวรมควัน',
        'category' => 'ปิ้งย่าง',
        'price'    => '320.-',
        'image'    => 'assets/food_dish3.png',
        'desc'     => 'ซี่โครงหมูรมควันเนื้อนุ่มร่อนจากกระดูกพร้อมข้าวโพดย่าง',
        'featured' => true,
    ],
    [
        'id'       => 'd4',
        'name'     => 'สเต็กแซลมอนย่างซอสเทอริยากิ',
        'category' => 'สเต็ก',
        'price'    => '349.-',
        'image'    => 'assets/steak_card.png',
        'desc'     => 'แซลมอนนอร์เวย์ย่างหนังกรอบ ราดซอสเทอริยากิสูตรโฮมเมด',
        'featured' => false,
    ],
    [
        'id'       => 'd5',
        'name'     => 'สเต็กหมูคุโรบูตะพริกไทยดำ',
        'category' => 'สเต็ก',
        'price'    => '279.-',
        'image'    => 'assets/steak_thumb.png',
        'desc'     => 'สันนอกหมูคุโรบูตะนุ่มฉ่ำ เสิร์ฟพร้อมซอสพริกไทยดำและผักย่าง',
        'featured' => false,
    ],
    [
        'id'       => 'd6',
        'name'     => 'สปาเก็ตตี้คาโบนาร่าเบคอนกรอบ',
        'category' => 'พาสต้า',
        'price'    => '219.-',
        'image'    => 'assets/food_dish2.png',
        'desc'     => 'ซอสครีมชีสเข้มข้น คลุกเคล้าเบคอนรมควันทอดกรอบ',
        'featured' => false,
    ],
    [
        'id'       => 'd7',
        'name'     => 'สลัดผักย่างอกไก่ซอสงาญี่ปุ่น',
        'category' => 'สลัด',
        'price'    => '169.-',
        'image'    => 'assets/food_dish1.png',
        'desc'     => 'ผักออร์แกนิกสดกรอบ เสิร์ฟคู่อกไก่นุ่มและน้ำสลัดงาคั่ว',
        'featured' => false,
    ],
    [
        'id'       => 'd8',
        'name'     => 'มันบดอบชีสและขนมปังกระเทียม',
        'category' => 'ของทานเล่น',
        'price'    => '129.-',
        'image'    => 'assets/food_dish3.png',
        'desc'     => 'มันบดเนื้อเนียนอบมอสซาเรลล่าชีสยืด เสิร์ฟร้อนคู่ขนมปังกระเทียม',
        'featured' => false,
    ],
];

/**
 * ค้นหารายการเมนูจากชื่อใน PHP Array แบบไม่ต้องพิมพ์ครบทั้งคำ (Partial Match)
 *
 * @param array<int, array<string, mixed>> $items
 * @param string $keyword
 * @return array<int, array<string, mixed>>
 */
if (!function_exists('searchMenuByName')) {
    function searchMenuByName(array $items, string $keyword): array
    {
        if ($keyword === '') {
            return $items;
        }

        return array_values(array_filter($items, function (array $item) use ($keyword): bool {
            $name = isset($item['name']) ? (string)$item['name'] : '';
            if (function_exists('mb_stripos')) {
                return mb_stripos($name, $keyword, 0, 'UTF-8') !== false;
            }
            return stripos($name, $keyword) !== false;
        }));
    }
}

// =============================================================================
// 2. รับคำค้นหาผ่าน HTTP GET (?q=...) และกรองข้อมูลจาก PHP Array
// =============================================================================
$has_search_param    = isset($_GET['q']);
$search_query        = $has_search_param ? trim((string)$_GET['q']) : '';
$filtered_menu_items = searchMenuByName($menu_items, $search_query);
$featured_menu_items = array_values(array_filter($menu_items, function (array $item): bool {
    return !empty($item['featured']);
}));
?>
<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
  <title>ร้านแพนกวิน - Penguin Restaurant (By : Jitahpan Khantichai)</title>
  
  <!-- CSS Stylesheets -->
  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" href="css/responsive.css">
  
  <!-- Google Fonts: Prompt & Sarabun for Thai typography -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600;700;800&family=Sarabun:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>

  <!-- =====================================================================
       Main Phone Application
       ===================================================================== -->
  <main class="workspace-container">
    <div class="phone-mockup">
        <div class="phone-notch">
          <div class="phone-notch-pill"></div>
        </div>
        
        <div class="phone-screen">

          <!-- -------------------------------------------------------------
               SCREEN 1: COVER / SPLASH (หน้าแรก / หน้าปกเพนกวิน)
               ------------------------------------------------------------- -->
          <section class="screen-view <?php echo $has_search_param ? '' : 'active'; ?> cover-screen" id="view-cover" onclick="App.navigateTo('view-home')">
            <div class="cover-content" onclick="App.navigateTo('view-home')">
              <div class="cover-logo-box">
                <div class="cover-house-icon">
                  <span class="cover-cutlery">🍴</span>
                </div>
                <h1 class="cover-title">
                  <span>PENGUIN</span>
                  <span>RESTAURANT</span>
                </h1>
                <div class="cover-subtitle">By : Jitahpan</div>
                <div class="cover-author">Khantichai</div>
              </div>

              <div class="cover-bottom-area">
                <div class="cover-mascot-row">
                  <div class="cover-penguin-wrapper">
                    <img src="assets/penguin_mascot_trans.png" onerror="this.src='assets/penguin_mascot.png'" alt="Penguin Chef" class="cover-penguin-img">
                  </div>
                  <div class="cover-side-signs">
                    <button type="button" class="cover-sign-btn" onclick="event.stopPropagation(); App.navigateTo('view-home');" title="เข้าสู่ร้าน">📍</button>
                    <button type="button" class="cover-sign-btn" onclick="event.stopPropagation(); App.navigateTo('view-home');" title="เข้าสู่ร้าน">▦</button>
                  </div>
                </div>

                <div class="cover-wood-shelf" onclick="App.navigateTo('view-home')">
                  <div class="loading-dots-ring">
                    <span></span>
                    <span></span>
                    <span></span>
                  </div>
                  <div class="cover-tap-hint">แตะที่หน้าจอเพื่อเข้าสู่ร้าน</div>
                </div>
              </div>
            </div>
          </section>

          <!-- -------------------------------------------------------------
               SCREEN 2: HOME VIEW (หน้าหลัก PenguinRestaurant)
               ------------------------------------------------------------- -->
          <section class="screen-view <?php echo $has_search_param ? 'active' : ''; ?> with-bottom-nav" id="view-home">
            <!-- Top Header -->
            <header class="home-header">
              <button type="button" class="home-header-btn" onclick="App.openAdminModal()" title="เมนูเพิ่มเติม">⋮</button>
              <div class="home-brand-logo">
                <span class="home-chef-hat">👨‍🍳</span>
                <span class="home-brand-title">PenguinRestaurant</span>
              </div>
              <button type="button" class="home-header-btn" onclick="App.showToast('🔔 ยังไม่มีการแจ้งเตือนใหม่')" title="การแจ้งเตือน">🔔</button>
            </header>

            <!-- Hero Food Banner with Carousel Dots -->
            <div class="home-banner-wrapper">
              <div class="home-banner-card">
                <img src="assets/steak_hero.png" alt="Grilled Steak" class="home-banner-img">
              </div>
              <div class="home-banner-dots">
                <span class="home-banner-dot"></span>
                <span class="home-banner-dot active"></span>
                <span class="home-banner-dot"></span>
              </div>
            </div>

            <!-- 4 Quick Categories in Curved Container -->
            <div class="home-categories-container">
              <div class="home-categories-box">
                <!-- 1. จองโต๊ะ -->
                <button type="button" class="category-pill-btn" onclick="App.navigateTo('view-table')">
                  <span class="category-pill-icon">📅</span>
                  <span class="category-pill-label">จองโต๊ะ</span>
                </button>
                <!-- 2. เมนูอาหาร -->
                <button type="button" class="category-pill-btn" onclick="App.openMenuModal()">
                  <span class="category-pill-icon">🍲</span>
                  <span class="category-pill-label">เมนูอาหาร</span>
                </button>
                <!-- 3. โปรโมชั่น -->
                <button type="button" class="category-pill-btn" onclick="App.openPromoModal()">
                  <span class="category-pill-icon">🏷️</span>
                  <span class="category-pill-label">โปรโมชั่น</span>
                </button>
                <!-- 4. รีวิวร้าน -->
                <button type="button" class="category-pill-btn" onclick="App.openReviewModal()">
                  <span class="category-pill-icon">💬</span>
                  <span class="category-pill-label">รีวิวร้าน</span>
                </button>
              </div>
            </div>

            <!-- Menu Search Section (ค้นหาเมนูอาหารจากข้อมูล PHP Array แบบ Partial Match) -->
            <div class="home-search-section">
              <form method="GET" action="index.php" class="home-search-form" role="search">
                <div class="home-search-input-wrap">
                  <span class="home-search-icon" aria-hidden="true">🔍</span>
                  <input
                    type="text"
                    name="q"
                    id="menuSearchInput"
                    class="home-search-input"
                    value="<?php echo htmlspecialchars($search_query, ENT_QUOTES, 'UTF-8'); ?>"
                    placeholder="ค้นหาเมนู (พิมพ์บางคำ เช่น สเต็ก, กุ้ง)"
                    aria-label="ค้นหารายการอาหารจากชื่อ"
                  >
                  <?php if ($search_query !== ''): ?>
                    <a href="index.php?q=" class="home-search-clear" title="ล้างคำค้นหา" aria-label="ล้างคำค้นหา">✕</a>
                  <?php endif; ?>
                </div>
                <button type="submit" class="home-search-btn">ค้นหา</button>
              </form>
            </div>

            <?php if ($search_query !== ''): ?>
              <!-- Search Results from PHP Array -->
              <div class="home-section-header search-results-header">
                <h3 class="home-section-title">
                  ผลการค้นหา "<?php echo htmlspecialchars($search_query, ENT_QUOTES, 'UTF-8'); ?>"
                </h3>
                <span class="search-count-badge">พบ <?php echo count($filtered_menu_items); ?> รายการ</span>
              </div>

              <?php if (count($filtered_menu_items) > 0): ?>
                <div class="search-results-list" id="menuSearchResults">
                  <?php foreach ($filtered_menu_items as $dish): ?>
                    <div class="search-result-card">
                      <img
                        src="<?php echo htmlspecialchars($dish['image'], ENT_QUOTES, 'UTF-8'); ?>"
                        alt="<?php echo htmlspecialchars($dish['name'], ENT_QUOTES, 'UTF-8'); ?>"
                        class="search-result-img"
                      >
                      <div class="search-result-info">
                        <div class="search-result-top">
                          <strong class="search-result-name"><?php echo htmlspecialchars($dish['name'], ENT_QUOTES, 'UTF-8'); ?></strong>
                          <span class="search-result-cat"><?php echo htmlspecialchars($dish['category'], ENT_QUOTES, 'UTF-8'); ?></span>
                        </div>
                        <p class="search-result-desc"><?php echo htmlspecialchars($dish['desc'], ENT_QUOTES, 'UTF-8'); ?></p>
                        <div class="search-result-bottom">
                          <strong class="search-result-price"><?php echo htmlspecialchars($dish['price'], ENT_QUOTES, 'UTF-8'); ?></strong>
                          <button type="button" class="search-book-btn" onclick="App.navigateTo('view-table')">จองโต๊ะ</button>
                        </div>
                      </div>
                    </div>
                  <?php endforeach; ?>
                </div>
              <?php else: ?>
                <div class="search-empty-state" id="menuSearchEmpty">
                  <div class="search-empty-icon">🍽️</div>
                  <p class="search-empty-title">ไม่พบเมนูที่ชื่อตรงกับ "<?php echo htmlspecialchars($search_query, ENT_QUOTES, 'UTF-8'); ?>"</p>
                  <p class="search-empty-hint">ลองพิมพ์บางส่วนของชื่อ เช่น <strong>สเต็ก</strong>, <strong>สปา</strong>, <strong>กุ้ง</strong>, <strong>หมู</strong> หรือ <strong>ชีส</strong></p>
                  <a href="index.php?q=" class="btn-beige-pill search-reset-link">ดูเมนูแนะนำทั้งหมด</a>
                </div>
              <?php endif; ?>
            <?php else: ?>
              <!-- Recommended Dishes Section (ร้านแนะนำ - ดึงจาก PHP Array) -->
              <div class="home-section-header">
                <h3 class="home-section-title">ร้านแนะนำ</h3>
                <a href="javascript:void(0)" class="home-section-link" onclick="App.openMenuModal()">ดูทั้งหมด &gt;</a>
              </div>

              <div class="home-dishes-row">
                <?php foreach ($featured_menu_items as $dish): ?>
                  <div class="home-dish-circle-card" onclick="App.openMenuModal()">
                    <div class="dish-circle-avatar">
                      <img src="<?php echo htmlspecialchars($dish['image'], ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($dish['name'], ENT_QUOTES, 'UTF-8'); ?>">
                    </div>
                    <span class="dish-circle-name"><?php echo htmlspecialchars($dish['name'], ENT_QUOTES, 'UTF-8'); ?></span>
                    <span class="dish-circle-price"><?php echo htmlspecialchars($dish['price'], ENT_QUOTES, 'UTF-8'); ?></span>
                  </div>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>
          </section>

          <!-- -------------------------------------------------------------
               SCREEN 3: TABLE SELECTION (หน้าเลือกโต๊ะ - ลายตารางสก็อตสีครีม-น้ำตาล)
               ------------------------------------------------------------- -->
          <section class="screen-view" id="view-table">
            <header class="subpage-header">
              <button type="button" class="btn-back-circle" onclick="App.navigateTo('view-home')" aria-label="ย้อนกลับ">↩</button>
              <h2 class="subpage-title">เลือกโต๊ะ</h2>
            </header>

            <!-- Date Selector Pill -->
            <div class="date-selector-pill">
              <span>📅</span>
              <input type="date" id="tableSelectDate" value="2026-11-08">
              <span id="dateDisplayText">วันจันทร์ที่ 8 พ.ย. 2569</span>
            </div>

            <!-- Time Slots (11.00, 13.00, 14.00) -->
            <div class="time-slots-row">
              <button type="button" class="time-slot-btn" data-time="11.00">11.00</button>
              <button type="button" class="time-slot-btn active" data-time="13.00">13.00</button>
              <button type="button" class="time-slot-btn" data-time="14.00">14.00</button>
            </div>

            <!-- Floor Plan with Warm Gingham Plaid Pattern -->
            <div class="floor-plan-container" id="floorPlanSingle">
              <!-- Top Row: Table 1 & Table 2 -->
              <div class="tables-row">
                <!-- โต๊ะ 1 (ว่าง) -->
                <div class="table-seat-card" data-id="1" data-name="โต๊ะที่ 1" data-status="available">
                  <div class="table-visual">
                    <div class="chair-row-top"><span class="chair-dot"></span><span class="chair-dot"></span></div>
                    <div class="table-surface">โต๊ะ 1</div>
                    <div class="chair-row-bottom"><span class="chair-dot"></span><span class="chair-dot"></span></div>
                  </div>
                  <div class="table-status-indicator">
                    <span class="status-dot available"></span>
                    <span>ว่าง</span>
                  </div>
                </div>

                <!-- โต๊ะ 2 (ว่าง / กำลังเลือกตามรูป) -->
                <div class="table-seat-card selected" data-id="2" data-name="โต๊ะที่ 2" data-status="available">
                  <div class="table-visual">
                    <div class="chair-row-top"><span class="chair-dot"></span><span class="chair-dot"></span></div>
                    <div class="table-surface">โต๊ะ 2</div>
                    <div class="chair-row-bottom"><span class="chair-dot"></span><span class="chair-dot"></span></div>
                  </div>
                  <div class="table-status-indicator">
                    <span class="status-dot available"></span>
                    <span>ว่าง (เลือกอยู่)</span>
                  </div>
                </div>
              </div>

              <!-- Middle Row: Table 3 & Table 4 -->
              <div class="tables-row">
                <!-- โต๊ะ 3 (ไม่ว่าง) -->
                <div class="table-seat-card" data-id="3" data-name="โต๊ะที่ 3" data-status="occupied">
                  <div class="table-visual">
                    <div class="chair-row-top"><span class="chair-dot"></span><span class="chair-dot"></span></div>
                    <div class="table-surface" style="background: #A88771; border-color: #8A644D;">โต๊ะ 3</div>
                    <div class="chair-row-bottom"><span class="chair-dot"></span><span class="chair-dot"></span></div>
                  </div>
                  <div class="table-status-indicator">
                    <span class="status-dot occupied"></span>
                    <span>ไม่ว่าง</span>
                  </div>
                </div>

                <!-- โต๊ะ 4 (จองแล้ว) -->
                <div class="table-seat-card" data-id="4" data-name="โต๊ะที่ 4" data-status="reserved">
                  <div class="table-visual">
                    <div class="chair-row-top"><span class="chair-dot"></span><span class="chair-dot"></span></div>
                    <div class="table-surface" style="background: #D9A873; border-color: #B5844E;">โต๊ะ 4</div>
                    <div class="chair-row-bottom"><span class="chair-dot"></span><span class="chair-dot"></span></div>
                  </div>
                  <div class="table-status-indicator">
                    <span class="status-dot reserved"></span>
                    <span>จองแล้ว</span>
                  </div>
                </div>
              </div>

              <!-- Bottom Row: Table 5 & Buffet Corner -->
              <div class="tables-row">
                <!-- โต๊ะ 5 (ว่าง) -->
                <div class="table-seat-card" data-id="5" data-name="โต๊ะที่ 5" data-status="available">
                  <div class="table-visual">
                    <div class="chair-row-top"><span class="chair-dot"></span><span class="chair-dot"></span></div>
                    <div class="table-surface">โต๊ะ 5</div>
                    <div class="chair-row-bottom"><span class="chair-dot"></span><span class="chair-dot"></span></div>
                  </div>
                  <div class="table-status-indicator">
                    <span class="status-dot available"></span>
                    <span>ว่าง</span>
                  </div>
                </div>

                <!-- จุดบริการอาหารและเครื่องดื่ม Buffet Corner -->
                <div class="buffet-corner-card">
                  <span>☕ 🍰 🫖</span>
                  <strong>โซนบุฟเฟต์</strong>
                  <span>เครื่องดื่มและของว่าง</span>
                </div>
              </div>
            </div>

            <!-- Floor Status Legend -->
            <div class="floor-legend-bar">
              <div class="legend-item"><span class="status-dot available"></span> ว่าง</div>
              <div class="legend-item"><span class="status-dot occupied"></span> ไม่ว่าง</div>
              <div class="legend-item"><span class="status-dot reserved"></span> จองแล้ว</div>
            </div>

            <!-- Bottom Action Button -->
            <div class="bottom-action-container">
              <button type="button" class="btn-brown-pill" onclick="App.navigateTo('view-booking')">
                <span>ถัดไป</span>
                <span>&gt;</span>
              </button>
            </div>
          </section>

          <!-- -------------------------------------------------------------
               SCREEN 4: BOOKING DETAILS (ยืนยันการจอง)
               ------------------------------------------------------------- -->
          <section class="screen-view" id="view-booking">
            <header class="subpage-header">
              <button type="button" class="btn-back-circle" onclick="App.navigateTo('view-table')" aria-label="ย้อนกลับ">↩</button>
              <h2 class="subpage-title">ยืนยันการจอง</h2>
            </header>

            <!-- Restaurant Thumbnail Card -->
            <div class="booking-restaurant-banner">
              <img src="assets/steak_thumb.png" alt="Steak Platter" class="booking-res-img">
              <div class="booking-res-info">
                <h3>ร้านแพนกวิน</h3>
                <p>📍 337 เยาวราช กรุงเทพ</p>
              </div>
            </div>

            <!-- Booking Fields List & Form -->
            <form id="bookingForm" action="booking_handler.php" method="POST">
              <!-- Hidden Inputs สำหรับส่งค่าที่เลือกจาก UI ไปยัง PHP ($_POST) -->
              <input type="hidden" name="booking_date" id="formBookingDate" value="8 พ.ย. 2569">
              <input type="hidden" name="booking_time" id="formBookingTime" value="13.00 น.">
              <input type="hidden" name="table_name" id="formTableName" value="โต๊ะที่ 2">
              <input type="hidden" name="table_id" id="formTableId" value="2">
              <input type="hidden" name="guests" id="formGuests" value="3">

              <div class="booking-fields-list">
                <!-- วันที่ -->
                <div class="booking-field-row">
                  <div class="booking-field-label">
                    <span class="field-icon">📅</span>
                    <span>วันที่</span>
                  </div>
                  <div class="booking-field-val sync-summary-date">8 พ.ย. 2569</div>
                </div>

                <!-- เวลา -->
                <div class="booking-field-row">
                  <div class="booking-field-label">
                    <span class="field-icon">🕒</span>
                    <span>เวลา</span>
                  </div>
                  <div class="booking-field-val sync-summary-time">13.00 น.</div>
                </div>

                <!-- โต๊ะที่เลือก -->
                <div class="booking-field-row">
                  <div class="booking-field-label">
                    <span class="field-icon">⭐</span>
                    <span>โต๊ะที่เลือก</span>
                  </div>
                  <div class="booking-field-val sync-summary-table">โต๊ะที่ 2</div>
                </div>

                <!-- จำนวนผู้เข้าพัก -->
                <div class="booking-field-row">
                  <div class="booking-field-label">
                    <span class="field-icon">👤</span>
                    <span>จำนวนผู้เข้าพัก</span>
                  </div>
                  <div class="stepper-counter">
                    <button type="button" class="stepper-btn btn-stepper-minus">-</button>
                    <span class="stepper-val sync-summary-guests">3</span>
                    <button type="button" class="stepper-btn btn-stepper-plus">+</button>
                  </div>
                </div>

                <!-- หมายเหตุเพิ่มเติม -->
                <div class="booking-field-row" style="flex-direction: column; align-items: flex-start; gap: 8px;">
                  <div class="booking-field-label">
                    <span class="field-icon">💡</span>
                    <span>หมายเหตุเพิ่มเติม</span>
                  </div>
                  <input type="text" id="bookingNoteInput" name="note" class="booking-note-input" placeholder="อื่นๆ เช่น ขอเก้าอี้เด็ก, ฉลองวันเกิด" value="ขอโต๊ะใกล้หน้าต่าง">
                </div>

                <!-- รายละเอียดผู้จอง (พับเก็บได้) -->
                <details class="contact-expander" open>
                  <summary>👤 ข้อมูลผู้ติดต่อ (คุณจิรพันธ์ ขันติชัย)</summary>
                  <div class="contact-fields">
                    <input type="text" id="contactNameInput" name="customer_name" value="คุณจิรพันธ์ ขันติชัย" placeholder="ชื่อ-นามสกุล" required>
                    <input type="tel" id="contactPhoneInput" name="phone" value="089-123-4567" placeholder="เบอร์โทรศัพท์" required>
                  </div>
                </details>
              </div>

              <!-- Bottom Action Button -->
              <div class="bottom-action-container">
                <button type="submit" class="btn-brown-pill" id="btnSubmitBooking">
                  <span>ยืนยันการจอง</span>
                </button>
              </div>
            </form>
          </section>

          <!-- -------------------------------------------------------------
               SCREEN 5: QUEUE & SUCCESS (หมายเลขการจอง / หน้าจอคิว)
               ------------------------------------------------------------- -->
          <section class="screen-view" id="view-queue">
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

              <div class="queue-title-text">
                หมายเลขการจอง : <span class="queue-number-highlight sync-queue-number">201759</span>
              </div>

              <!-- Summary Card -->
              <div class="success-info-box">
                <div class="success-info-row">
                  <span>📅 วันที่</span>
                  <strong class="sync-queue-date">8 พ.ย. 2569</strong>
                </div>
                <div class="success-info-row">
                  <span>🕒 เวลา</span>
                  <strong class="sync-queue-time">13.00 น.</strong>
                </div>
                <div class="success-info-row">
                  <span>⭐ โต๊ะที่</span>
                  <strong class="sync-queue-table">โต๊ะที่ 2</strong>
                </div>
              </div>

              <!-- Action Buttons -->
              <div class="success-actions">
                <button type="button" class="btn-brown-pill" onclick="App.navigateTo('view-home')">
                  <span>🏠</span>
                  <span>กลับหน้าหลัก</span>
                </button>
                <button type="button" class="btn-beige-pill" onclick="App.navigateTo('view-mybookings')">
                  <span>📅</span>
                  <span>ดูรายละเอียดการจอง</span>
                </button>
              </div>
            </div>
          </section>

          <!-- -------------------------------------------------------------
               SCREEN 6: MY BOOKINGS (การจองของฉัน)
               ------------------------------------------------------------- -->
          <section class="screen-view with-bottom-nav" id="view-mybookings">
            <header class="subpage-header">
              <button type="button" class="btn-back-circle" onclick="App.navigateTo('view-home')" aria-label="ย้อนกลับ">↩</button>
              <h2 class="subpage-title">การจองของฉัน</h2>
            </header>

            <!-- Filter Tabs -->
            <div class="filter-tabs-row">
              <button type="button" class="filter-tab-pill active" onclick="App.filterHistory('all', this)">ทั้งหมด</button>
              <button type="button" class="filter-tab-pill" onclick="App.filterHistory('pending', this)">กำลังดำเนินการ</button>
              <button type="button" class="filter-tab-pill" onclick="App.filterHistory('completed', this)">สำเร็จแล้ว</button>
            </div>

            <!-- Booking Cards Container -->
            <div class="history-card-container" id="historyCardListSingle">
              <!-- Rendered dynamically by App.renderHistory() -->
            </div>
          </section>

          <!-- -------------------------------------------------------------
               SCREEN 7: MY ACCOUNT (หน้าบัญชีของฉัน)
               ------------------------------------------------------------- -->
          <section class="screen-view with-bottom-nav" id="view-account">
            <header class="subpage-header">
              <button type="button" class="btn-back-circle" onclick="App.navigateTo('view-home')" aria-label="ย้อนกลับ">↩</button>
              <h2 class="subpage-title">บัญชีของฉัน</h2>
            </header>

            <div class="account-screen-content">
              <!-- Profile Header Card -->
              <div class="account-profile-card">
                <div class="account-avatar-circle">
                  <img src="assets/penguin_mascot_trans.png" onerror="this.src='assets/penguin_mascot.png'" alt="User Avatar">
                </div>
                <div class="account-user-info">
                  <h3 class="account-user-name">คุณจิรพันธ์ ขันติชัย</h3>
                  <p class="account-user-sub">089-123-4567 • สมาชิกระดับ VIP</p>
                  <span class="account-badge">🐧 Penguin Member</span>
                </div>
              </div>

              <!-- Membership Points & Privileges Card -->
              <div class="account-stats-card">
                <div class="account-stat-item">
                  <span class="stat-num">350</span>
                  <span class="stat-label">คะแนนสะสม</span>
                </div>
                <div class="stat-divider"></div>
                <div class="account-stat-item" onclick="App.navigateTo('view-mybookings')" style="cursor: pointer;">
                  <span class="stat-num sync-booking-count">3</span>
                  <span class="stat-label">รายการจอง</span>
                </div>
                <div class="stat-divider"></div>
                <div class="account-stat-item" onclick="App.openPromoModal()" style="cursor: pointer;">
                  <span class="stat-num">3</span>
                  <span class="stat-label">คูปองส่วนลด</span>
                </div>
              </div>

              <!-- Account Menu List -->
              <div class="account-menu-card">
                <div class="account-menu-item" onclick="App.navigateTo('view-mybookings')">
                  <div class="account-menu-left">
                    <span class="account-menu-icon">📋</span>
                    <span>ประวัติและการจองของฉัน</span>
                  </div>
                  <span class="account-menu-arrow">&gt;</span>
                </div>

                <div class="account-menu-item" onclick="App.openPromoModal()">
                  <div class="account-menu-left">
                    <span class="account-menu-icon">🏷️</span>
                    <span>สิทธิพิเศษและโปรโมชั่น</span>
                  </div>
                  <span class="account-menu-arrow">&gt;</span>
                </div>

                <div class="account-menu-item" onclick="App.openMenuModal()">
                  <div class="account-menu-left">
                    <span class="account-menu-icon">🍲</span>
                    <span>เมนูอาหารแนะนำ</span>
                  </div>
                  <span class="account-menu-arrow">&gt;</span>
                </div>

                <div class="account-menu-item" onclick="App.openReviewModal()">
                  <div class="account-menu-left">
                    <span class="account-menu-icon">⭐</span>
                    <span>รีวิวและความประทับใจ</span>
                  </div>
                  <span class="account-menu-arrow">&gt;</span>
                </div>

                <div class="account-menu-item" onclick="App.openAdminModal()">
                  <div class="account-menu-left">
                    <span class="account-menu-icon">📊</span>
                    <span>แดชบอร์ดผู้ดูแลระบบ (Admin)</span>
                  </div>
                  <span class="account-menu-arrow">&gt;</span>
                </div>
              </div>

              <!-- Restaurant Info Card -->
              <div class="account-info-card">
                <div class="account-info-header">
                  <strong>📍 ร้านแพนกวิน (Penguin Restaurant)</strong>
                </div>
                <p>337 เยาวราช กรุงเทพ • เปิดบริการทุกวัน 11:00 - 22:00 น.</p>
                <p>โทร: 02-888-9999, 089-123-4567</p>
              </div>

              <!-- Logout Button -->
              <div style="padding: 6px 4px 16px;">
                <button type="button" class="btn-card-cancel" style="width: 100%; padding: 12px; font-size: 0.9rem;" onclick="App.showToast('ℹ️ จำลองการออกจากระบบเรียบร้อย'); App.navigateTo('view-cover');">
                  🚪 ออกจากระบบ / กลับหน้าแรก
                </button>
              </div>
            </div>
          </section>

        </div> <!-- End .phone-screen -->

        <!-- Global Fixed Bottom Navigation Bar inside the Phone Frame (Rock Solid & Fixed) -->
        <nav class="bottom-nav" id="appBottomNav" style="display: <?php echo $has_search_param ? 'flex' : 'none'; ?>;">
          <button type="button" class="nav-item active" data-nav="view-home" onclick="App.navigateTo('view-home')">
            <span class="nav-icon">🏠</span>
            <span>หน้าหลัก</span>
          </button>
          <button type="button" class="nav-item" data-nav="view-mybookings" onclick="App.navigateTo('view-mybookings')">
            <span class="nav-icon">📋</span>
            <span>การจองของฉัน</span>
          </button>
          <button type="button" class="nav-item" data-nav="view-account" onclick="App.navigateTo('view-account')">
            <span class="nav-icon">👤</span>
            <span>บัญชีของฉัน</span>
          </button>
        </nav>
      </div> <!-- End .phone-mockup -->
  </main>

  <!-- =====================================================================
       Modals: เมนูอาหาร, โปรโมชั่น, รีวิวร้าน, รายละเอียดการจอง, ยกเลิกการจอง, แอดมิน
       ===================================================================== -->

  <!-- Modal 1: เมนูอาหาร -->
  <div class="modal-overlay" id="modal-menu">
    <div class="modal-box">
      <div class="modal-header">
        <h3 class="modal-title">🍲 เมนูอาหารแนะนำ - ร้านแพนกวิน</h3>
        <button type="button" class="modal-close-btn" onclick="App.closeModals()">✕</button>
      </div>
      <div class="modal-body">
        <form method="GET" action="index.php" class="home-search-form modal-search-form" role="search">
          <div class="home-search-input-wrap">
            <span class="home-search-icon" aria-hidden="true">🔍</span>
            <input
              type="text"
              name="q"
              class="home-search-input"
              value="<?php echo htmlspecialchars($search_query, ENT_QUOTES, 'UTF-8'); ?>"
              placeholder="ค้นหาชื่อเมนูอาหาร..."
              aria-label="ค้นหาชื่อเมนูอาหารในหน้าต่างเมนู"
            >
          </div>
          <button type="submit" class="home-search-btn">ค้นหา</button>
        </form>

        <div style="display: flex; flex-direction: column; gap: 12px;">
          <?php foreach ($menu_items as $dish): ?>
            <div style="display: flex; gap: 12px; align-items: center; background: #FAF6F0; padding: 10px; border-radius: 12px; border: 1px solid var(--tan-soft);">
              <img src="<?php echo htmlspecialchars($dish['image'], ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($dish['name'], ENT_QUOTES, 'UTF-8'); ?>" style="width: 65px; height: 65px; border-radius: 10px; object-fit: cover;">
              <div style="flex: 1;">
                <div style="display: flex; justify-content: space-between; align-items: center; gap: 6px;">
                  <strong style="color: var(--brown-dark); font-size: 0.92rem;"><?php echo htmlspecialchars($dish['name'], ENT_QUOTES, 'UTF-8'); ?></strong>
                  <span class="search-result-cat"><?php echo htmlspecialchars($dish['category'], ENT_QUOTES, 'UTF-8'); ?></span>
                </div>
                <p style="font-size: 0.78rem; color: var(--brown-muted); margin: 2px 0;"><?php echo htmlspecialchars($dish['desc'], ENT_QUOTES, 'UTF-8'); ?></p>
                <strong style="color: #C87A38; font-size: 0.9rem;"><?php echo htmlspecialchars($dish['price'], ENT_QUOTES, 'UTF-8'); ?></strong>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn-brown-pill" style="width: auto; padding: 8px 20px;" onclick="App.closeModals(); App.navigateTo('view-table');">
          จองโต๊ะเลย 🍽️
        </button>
      </div>
    </div>
  </div>

  <!-- Modal 2: โปรโมชั่น -->
  <div class="modal-overlay" id="modal-promo">
    <div class="modal-box">
      <div class="modal-header">
        <h3 class="modal-title">🏷️ สิทธิพิเศษและโปรโมชั่น</h3>
        <button type="button" class="modal-close-btn" onclick="App.closeModals()">✕</button>
      </div>
      <div class="modal-body">
        <div style="display: flex; flex-direction: column; gap: 12px;">
          <div style="background: #FFF8F0; border-left: 4px solid #C87A38; padding: 12px; border-radius: 8px;">
            <strong style="color: #6B4226; font-size: 0.95rem;">🔥 ลด 15% มื้อกลางวัน (Lunch Time)</strong>
            <p style="font-size: 0.8rem; color: #5C3818; margin-top: 4px;">เมื่อจองโต๊ะและสั่งอาหารก่อนเวลา 14:00 น. วันจันทร์ - ศุกร์</p>
          </div>
          <div style="background: #FFF8F0; border-left: 4px solid #38A169; padding: 12px; border-radius: 8px;">
            <strong style="color: #2E7D32; font-size: 0.95rem;">🍹 ฟรี Welcome Drink สุดพิเศษ</strong>
            <p style="font-size: 0.8rem; color: #5C3818; margin-top: 4px;">เมื่อเช็คอินที่ร้านแพนกวิน สาขาเยาวราช</p>
          </div>
          <div style="background: #FFF8F0; border-left: 4px solid #8B5CF6; padding: 12px; border-radius: 8px;">
            <strong style="color: #6D28D9; font-size: 0.95rem;">🎂 ส่วนลดวันเกิด 20%</strong>
            <p style="font-size: 0.8rem; color: #5C3818; margin-top: 4px;">สำหรับลูกค้าที่มาฉลองวันเกิดในเดือนเกิดพร้อมแสดงบัตรประชาชน</p>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn-beige-pill" style="width: auto; padding: 6px 18px;" onclick="App.closeModals()">ปิด</button>
      </div>
    </div>
  </div>

  <!-- Modal 3: รีวิวร้าน -->
  <div class="modal-overlay" id="modal-review">
    <div class="modal-box">
      <div class="modal-header">
        <h3 class="modal-title">💬 รีวิวจากลูกค้า</h3>
        <button type="button" class="modal-close-btn" onclick="App.closeModals()">✕</button>
      </div>
      <div class="modal-body">
        <div style="display: flex; flex-direction: column; gap: 12px;">
          <div style="background: #FAF6F0; padding: 12px; border-radius: 12px; border: 1px solid var(--tan-soft);">
            <div style="display: flex; justify-content: space-between; margin-bottom: 4px;">
              <strong>คุณกิตติชัย</strong>
              <span style="color: #F59E0B;">★★★★★</span>
            </div>
            <p style="font-size: 0.82rem; color: var(--brown-muted);">สเต็กเนื้อนุ่มมาก ซอสอร่อย บรรยากาศอบอุ่น โทนสีร้านสวยสบายตามากครับ</p>
          </div>
          <div style="background: #FAF6F0; padding: 12px; border-radius: 12px; border: 1px solid var(--tan-soft);">
            <div style="display: flex; justify-content: space-between; margin-bottom: 4px;">
              <strong>คุณนภัสสร</strong>
              <span style="color: #F59E0B;">★★★★★</span>
            </div>
            <p style="font-size: 0.82rem; color: var(--brown-muted);">ระบบจองโต๊ะสะดวกมาก ไม่ต้องรอคิวนาน พนักงานบริการดีเยี่ยม 10/10</p>
          </div>
          <div style="background: #FAF6F0; padding: 12px; border-radius: 12px; border: 1px solid var(--tan-soft);">
            <div style="display: flex; justify-content: space-between; margin-bottom: 4px;">
              <strong>คุณธนภัทร</strong>
              <span style="color: #F59E0B;">★★★★☆</span>
            </div>
            <p style="font-size: 0.82rem; color: var(--brown-muted);">ชอบเพนกวินมาสคอต น่ารักมาก โต๊ะริมหน้าต่างวิวดี อาหารอร่อยทุกจาน</p>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn-beige-pill" style="width: auto; padding: 6px 18px;" onclick="App.closeModals()">ปิด</button>
      </div>
    </div>
  </div>

  <!-- Modal 4: รายละเอียดการจอง (Receipt Modal) -->
  <div class="modal-overlay" id="modal-booking-detail">
    <div class="modal-box">
      <div class="modal-header">
        <h3 class="modal-title">📄 ข้อมูลการจองโต๊ะ</h3>
        <button type="button" class="modal-close-btn" onclick="App.closeModals()">✕</button>
      </div>
      <div class="modal-body" id="modalDetailBody">
        <!-- Rendered by JS -->
      </div>
      <div class="modal-footer">
        <button type="button" class="btn-brown-pill" style="width: auto; padding: 8px 20px;" onclick="App.closeModals()">ตกลง</button>
      </div>
    </div>
  </div>

  <!-- Modal 5: ยืนยันยกเลิกการจอง -->
  <div class="modal-overlay" id="modal-cancel">
    <div class="modal-box" style="text-align: center;">
      <div class="modal-body" style="padding: 24px 18px;">
        <div style="font-size: 2.8rem; margin-bottom: 8px;">⚠️</div>
        <h3 style="color: var(--brown-dark); font-size: 1.15rem; margin-bottom: 6px;">ยืนยันการยกเลิกการจอง?</h3>
        <p style="font-size: 0.85rem; color: var(--brown-muted); margin-bottom: 16px;">
          คุณต้องการยกเลิกคำขอจองคิวหมายเลข <strong id="cancelBookingCode">201759</strong> ใช่หรือไม่?
        </p>
        <div style="display: flex; gap: 10px; justify-content: center;">
          <button type="button" class="btn-beige-pill" style="flex: 1;" onclick="App.closeModals()">ไม่ยกเลิก</button>
          <button type="button" class="btn-card-cancel" style="flex: 1; padding: 10px;" onclick="App.confirmCancelBooking()">ยืนยันยกเลิก</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal 6: บัญชีของฉัน / ข้อมูลผู้ใช้ -->
  <div class="modal-overlay" id="modal-account">
    <div class="modal-box">
      <div class="modal-header">
        <h3 class="modal-title">👤 บัญชีผู้ใช้งาน</h3>
        <button type="button" class="modal-close-btn" onclick="App.closeModals()">✕</button>
      </div>
      <div class="modal-body" style="text-align: center;">
        <div style="font-size: 3rem; margin-bottom: 8px;">🐧</div>
        <h3 style="color: var(--brown-dark); font-size: 1.15rem;">คุณจิรพันธ์ ขันติชัย</h3>
        <p style="font-size: 0.8rem; color: var(--brown-muted); margin-bottom: 16px;">jitahpan@example.com | 089-123-4567</p>

        <div style="background: #EFE4D6; padding: 12px; border-radius: 12px; text-align: left; margin-bottom: 16px;">
          <div style="font-size: 0.82rem; color: #5C3818; margin-bottom: 4px;"><strong>สิทธิประโยชน์สมาชิก Penguin Club:</strong></div>
          <ul style="font-size: 0.78rem; color: #795238; padding-left: 18px; line-height: 1.6;">
            <li>จองโต๊ะล่วงหน้าได้สูงสุด 30 วัน</li>
            <li>รับส่วนลดพิเศษ 10% ทุกเมนูเครื่องดื่ม</li>
            <li>สะสมแต้มแลกของรางวัลมาสคอตเพนกวิน</li>
          </ul>
        </div>

        <button type="button" class="btn-beige-pill" onclick="App.closeModals(); App.openAdminModal();">
          ⚙️ เข้าสู่แดชบอร์ดแอดมิน (Admin)
        </button>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn-brown-pill" style="width: auto; padding: 8px 20px;" onclick="App.closeModals()">ปิด</button>
      </div>
    </div>
  </div>

  <!-- Modal 7: แดชบอร์ดแอดมิน (Admin Dashboard) -->
  <div class="modal-overlay" id="modal-admin">
    <div class="modal-box" style="max-width: 500px;">
      <div class="modal-header">
        <h3 class="modal-title">📊 แดชบอร์ดผู้ดูแลระบบ (Admin)</h3>
        <button type="button" class="modal-close-btn" onclick="App.closeModals()">✕</button>
      </div>
      <div class="modal-body">
        <div class="admin-metrics-grid">
          <div class="admin-metric-card">
            <div class="num" id="adminTotal">120</div>
            <div class="lbl">การจองทั้งหมด</div>
          </div>
          <div class="admin-metric-card">
            <div class="num" id="adminPending" style="color: #D97706;">15</div>
            <div class="lbl">รอยืนยัน / กำลังดำเนินการ</div>
          </div>
          <div class="admin-metric-card">
            <div class="num" id="adminConfirmed" style="color: #059669;">90</div>
            <div class="lbl">ยืนยันแล้ว</div>
          </div>
          <div class="admin-metric-card">
            <div class="num" id="adminCancelled" style="color: #DC2626;">15</div>
            <div class="lbl">ยกเลิก</div>
          </div>
        </div>

        <div style="background: #FAF6F0; border: 1px solid var(--tan-soft); border-radius: 12px; padding: 12px;">
          <h4 style="font-size: 0.88rem; color: var(--brown-dark); margin-bottom: 8px;">📈 สถิติการจองรายสัปดาห์ (จันทร์ - อาทิตย์)</h4>
          <div style="display: flex; align-items: flex-end; justify-content: space-between; height: 80px; padding: 8px 4px 0;">
            <div style="display: flex; flex-direction: column; align-items: center; gap: 4px;">
              <div style="width: 20px; height: 35px; background: #C8A88A; border-radius: 4px;"></div>
              <span style="font-size: 0.7rem; color: var(--brown-muted);">จ.</span>
            </div>
            <div style="display: flex; flex-direction: column; align-items: center; gap: 4px;">
              <div style="width: 20px; height: 50px; background: #C8A88A; border-radius: 4px;"></div>
              <span style="font-size: 0.7rem; color: var(--brown-muted);">อ.</span>
            </div>
            <div style="display: flex; flex-direction: column; align-items: center; gap: 4px;">
              <div style="width: 20px; height: 60px; background: #6B4226; border-radius: 4px;"></div>
              <span style="font-size: 0.7rem; color: var(--brown-muted);">พ.</span>
            </div>
            <div style="display: flex; flex-direction: column; align-items: center; gap: 4px;">
              <div style="width: 20px; height: 55px; background: #C8A88A; border-radius: 4px;"></div>
              <span style="font-size: 0.7rem; color: var(--brown-muted);">พฤ.</span>
            </div>
            <div style="display: flex; flex-direction: column; align-items: center; gap: 4px;">
              <div style="width: 20px; height: 75px; background: #6B4226; border-radius: 4px;"></div>
              <span style="font-size: 0.7rem; color: var(--brown-muted);">ศ.</span>
            </div>
            <div style="display: flex; flex-direction: column; align-items: center; gap: 4px;">
              <div style="width: 20px; height: 70px; background: #6B4226; border-radius: 4px;"></div>
              <span style="font-size: 0.7rem; color: var(--brown-muted);">ส.</span>
            </div>
            <div style="display: flex; flex-direction: column; align-items: center; gap: 4px;">
              <div style="width: 20px; height: 40px; background: #C8A88A; border-radius: 4px;"></div>
              <span style="font-size: 0.7rem; color: var(--brown-muted);">อา.</span>
            </div>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn-brown-pill" style="width: auto; padding: 8px 20px;" onclick="App.closeModals()">ปิดหน้าต่าง</button>
      </div>
    </div>
  </div>

  <!-- Toast Container -->
  <div class="toast-container" id="toastContainer"></div>

  <!-- Scripts -->
  <script src="js/mock-data.js"></script>
  <script src="js/validation.js"></script>
  <script src="js/app.js"></script>
</body>
</html>
