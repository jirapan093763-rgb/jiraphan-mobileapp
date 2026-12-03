# Report 1: การเพิ่มช่องค้นหารายการจาก PHP Array (ไม่ใช้ฐานข้อมูล)

**ผู้พัฒนา / เจ้าของโปรเจกต์:** จิรพันธ์ ขันติชัย (Jitahpan Khantichai)  
**โปรเจกต์:** ระบบจองโต๊ะร้านอาหาร - ร้านแพนกวิน (Penguin Restaurant)  
**โฟลเดอร์โปรเจกต์ PHP:** `dos/restaurant-reservation/`  
**เทคโนโลยีที่ใช้:** Vanilla PHP 8.2 (XAMPP), HTML5, CSS3, Vanilla JavaScript (ไม่ใช้ Framework และยังไม่ใช้ฐานข้อมูล)

---

## 1. ผลการตรวจสอบโค้ดเดิม และคำแนะนำเพิ่มเติม

จากการตรวจสอบไฟล์เดิมใน `dos/restaurant-reservation/` พบว่า:
- `index.php` เดิมเป็นโครงสร้างเดียวกับ `index.html` ยังไม่มีโค้ด PHP และยังไม่มีตัวแปร **PHP Array** สำหรับเก็บรายการเพื่อค้นหา (รายการเมนูอาหารเดิมเขียนแบบ Static HTML และข้อมูลจำลองอื่นๆ อยู่ใน `js/mock-data.js`)
- `booking_handler.php` มีเฉพาะส่วนรับค่าจองโต๊ะผ่าน `$_POST` และตรวจสอบข้อมูลฝั่ง Server

**สิ่งที่แนะนำและดำเนินการเพิ่ม (โดยไม่ใช้ฐานข้อมูล):**
1. **เพิ่มชุดข้อมูลเมนูอาหารในรูปแบบ PHP Array (`$menu_items`)** ใน `dos/restaurant-reservation/index.php` จำนวน 8 รายการ (คงรายการเดิม 3 รายการแรกไว้ครบถ้วน และเพิ่มเมนูอาหารของร้านแพนกวินอีก 5 รายการเพื่อให้ค้นหาได้หลากหลาย)
2. **เพิ่มช่องค้นหาจากชื่อแบบไม่ต้องพิมพ์ครบทั้งคำ (Partial Match)** ด้วยฟอร์ม `method="GET"` ส่งค่า `?q=...` มายัง `index.php` แล้วใช้ฟังก์ชัน `searchMenuByName()` ร่วมกับ `array_filter()` และ `mb_stripos($name, $keyword, 0, 'UTF-8')` เพื่อรองรับภาษาไทย UTF-8 และไม่ยึดติดตัวพิมพ์เล็ก-ใหญ่
3. **รักษา Mobile-First UI เดิม** โดยวางช่องค้นหารูปทรง Pill โทนสีน้ำตาล-ครีมไว้ในหน้าหลัก (`#view-home`) และในหน้าต่างเมนูอาหาร (`#modal-menu`) เมื่อส่งคำค้นหา ระบบจะเปิดหน้า `#view-home` พร้อมแถบเมนูด้านล่างให้อัตโนมัติ ไม่เด้งกลับไปหน้าปก (`#view-cover`)
4. **คำแนะนำสำหรับต่อยอดเพิ่มเติมในอนาคต (แบบยังไม่ใช้ฐานข้อมูล):**
   - สามารถนำแนวทางเดียวกันไปเพิ่ม **PHP Array `$tables`** สำหรับค้นหาโต๊ะตามชื่อ/โซน (เช่น พิมพ์ `หน้าต่าง` หรือ `โต๊ะที่ 2`)
   - หรือเพิ่ม **PHP Array `$promotions`** สำหรับค้นหาโปรโมชั่นจากชื่อแคมเปญ

---

## 2. รายชื่อไฟล์ที่เปลี่ยนแปลงและไฟล์ผลลัพธ์

### ไฟล์โค้ดที่แก้ไข (เฉพาะใน `dos/restaurant-reservation/`)
1. `dos/restaurant-reservation/index.php` — เพิ่ม PHP Array `$menu_items`, ฟังก์ชัน `searchMenuByName()`, ตัวรับค่า `$_GET['q']`, ช่องค้นหาใน `#view-home` และ `#modal-menu`, การแสดงผลรายการที่ค้นพบ/ไม่พบรายการ และป้องกัน XSS ด้วย `htmlspecialchars()`
2. `dos/restaurant-reservation/css/style.css` — เพิ่ม CSS Section `15. MENU SEARCH BAR & PHP ARRAY RESULTS` สำหรับช่องค้นหาและรายการผลลัพธ์แบบ Mobile-First
3. `dos/restaurant-reservation/js/app.js` — ปรับ `App.init()` ให้ซิงค์หน้าจอที่ Active จาก PHP (กรณีเปิดหน้าด้วย `?q=...`) เข้ากับ `App.state.currentScreen` และ `#appBottomNav`

### ไฟล์รายงานและไฟล์ Zip ที่สร้างใหม่
- `Report-1-จิรพันธ์.md` — เอกสารสรุปโค้ดที่แก้ไข รายชื่อไฟล์ที่เปลี่ยน และขั้นตอนทดสอบบน XAMPP
- `report-1-จิรพันธ์.zip` — ไฟล์บีบอัดโปรเจกต์ PHP พร้อมรายงาน

> **หมายเหตุ:** ไม่ได้แก้ไขไฟล์ที่ไม่เกี่ยวข้อง (`booking_handler.php`, `index.html`, `css/responsive.css`, `js/mock-data.js`, `js/validation.js`, `README.md`, ไฟล์ใน `assets/`, และไฟล์ต้นฉบับนอก `dos/restaurant-reservation/`) และไม่มีการลบไฟล์ใดๆ

---

## 3. โค้ดที่แก้ไข / เพิ่มเติม

### 3.1 `dos/restaurant-reservation/index.php`

#### (ก) ส่วนบนของไฟล์: PHP Array `$menu_items` และฟังก์ชันค้นหาแบบ Partial Match
```php
<?php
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

$has_search_param    = isset($_GET['q']);
$search_query        = $has_search_param ? trim((string)$_GET['q']) : '';
$filtered_menu_items = searchMenuByName($menu_items, $search_query);
$featured_menu_items = array_values(array_filter($menu_items, function (array $item): bool {
    return !empty($item['featured']);
}));
?>
```

#### (ข) การควบคุมหน้า Active และ Bottom Navigation เมื่อมีการค้นหา
- `#view-cover` ใช้ `class="screen-view <?php echo $has_search_param ? '' : 'active'; ?> cover-screen"`
- `#view-home` ใช้ `class="screen-view <?php echo $has_search_param ? 'active' : ''; ?> with-bottom-nav"`
- `#appBottomNav` ใช้ `style="display: <?php echo $has_search_param ? 'flex' : 'none'; ?>;"`

#### (ค) ช่องค้นหาและส่วนแสดงผลลัพธ์ใน `#view-home`
```php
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
```
- เมื่อ `$search_query !== ''` จะแสดงจำนวนรายการที่พบ (`พบ X รายการ`) และวนลูป `$filtered_menu_items` แสดงการ์ดเมนูพร้อมปุ่ม `จองโต๊ะ` หรือแสดงกล่องข้อความแจ้งไม่พบรายการ (`#menuSearchEmpty`) พร้อมปุ่ม `ดูเมนูแนะนำทั้งหมด`
- เมื่อ `$search_query === ''` จะแสดง `.home-dishes-row` จาก `$featured_menu_items` เหมือนหน้า UI เดิม
- ใน `#modal-menu` เพิ่มฟอร์มค้นหาและวนลูปแสดงรายการทั้งหมดใน `$menu_items`

---

### 3.2 `dos/restaurant-reservation/css/style.css`
เพิ่มสไตล์ในส่วนท้ายไฟล์ (Section 15) สำหรับ `.home-search-section`, `.home-search-form`, `.home-search-input-wrap`, `.home-search-input`, `.home-search-clear`, `.home-search-btn`, `.search-results-header`, `.search-count-badge`, `.search-results-list`, `.search-result-card`, `.search-result-cat`, `.search-book-btn`, `.search-empty-state` โดยใช้ตัวแปรสีเดิม (`--brown-dark`, `--brown-primary`, `--tan-soft`, `--tan-bg`) เพื่อรักษา Mobile-First UI ภายในกรอบ 380px

---

### 3.3 `dos/restaurant-reservation/js/app.js`
เพิ่มการตรวจสอบหน้าจอ `.screen-view.active` ในเมธอด `App.init()` (บรรทัดที่ 50–55):
```javascript
    } else {
      const activeScreen = document.querySelector('.screen-view.active');
      if (activeScreen && activeScreen.id) {
        this.navigateTo(activeScreen.id);
      }
    }
```

---

## 4. ขั้นตอนการทดสอบบน XAMPP (อย่างน้อย 3 กรณี)

### การเตรียมสภาพแวดล้อมบน XAMPP
1. เปิด **XAMPP Control Panel** แล้วกด **Start** ที่บริการ **Apache** (ไม่จำเป็นต้องเปิด MySQL เนื่องจากไม่ได้ใช้ฐานข้อมูล)
2. คัดลอกโฟลเดอร์ `dos/restaurant-reservation` ไปวางไว้ที่ `C:\xampp\htdocs\restaurant-reservation` (หรือแตกไฟล์ `report-1-จิรพันธ์.zip` ลงใน `C:\xampp\htdocs\restaurant-reservation`)
3. เปิดเบราว์เซอร์ (Chrome/Edge) และเข้าใช้งานที่ URL:  
   `http://localhost/restaurant-reservation/index.php`

---

### กรณีทดสอบที่ 1: ค้นหาด้วยคำนำหน้าเพียงบางส่วน (Partial Prefix Match)
- **ขั้นตอน:**
  1. แตะที่หน้าจอปก (`#view-cover`) เพื่อเข้าสู่หน้าหลัก (`#view-home`)
  2. พิมพ์คำว่า `สเต็ก` ในช่องค้นหา แล้วกดปุ่ม **ค้นหา** (หรือกด Enter)
- **URL ที่คาดหวัง:** `http://localhost/restaurant-reservation/index.php?q=สเต็ก`
- **ผลลัพธ์ที่คาดหวัง:**
  - ระบบเปิดที่หน้าหลัก (`#view-home`) ทันทีโดยไม่ย้อนกลับไปหน้าปก และแถบเมนูด้านล่างแสดงปกติ
  - แสดงหัวข้อ `ผลการค้นหา "สเต็ก"` และป้าย `พบ 3 รายการ` ได้แก่:
    1. `สเต็กเนื้อริบอายพรีเมียม` (389.-)
    2. `สเต็กแซลมอนย่างซอสเทอริยากิ` (349.-)
    3. `สเต็กหมูคุโรบูตะพริกไทยดำ` (279.-)

### กรณีทดสอบที่ 2: ค้นหาด้วยคำที่อยู่กลางหรือท้ายชื่อเมนู (Partial Substring Match)
- **ขั้นตอน:**
  1. ในช่องค้นหาบนหน้าหลัก พิมพ์คำว่า `ริบ` (บางส่วนของชื่อ "สเต็กเนื้อริบอายพรีเมียม") แล้วกด **ค้นหา**
  2. ทดสอบซ้ำด้วยคำว่า `กุ้ง` หรือ `ชีส`
- **ผลลัพธ์ที่คาดหวัง:**
  - เมื่อค้นด้วย `ริบ` -> แสดง `พบ 1 รายการ` คือ `สเต็กเนื้อริบอายพรีเมียม`
  - เมื่อค้นด้วย `กุ้ง` -> แสดง `พบ 1 รายการ` คือ `สปาเก็ตตี้ซีฟู้ดต้มยำกุ้ง`
  - เมื่อค้นด้วย `ชีส` -> แสดง `พบ 1 รายการ` คือ `มันบดอบชีสและขนมปังกระเทียม`

### กรณีทดสอบที่ 3: ค้นหาคำที่ไม่มีอยู่ใน PHP Array และกดล้างคำค้นหา
- **ขั้นตอน:**
  1. พิมพ์คำว่า `พิซซ่า` ในช่องค้นหา แล้วกด **ค้นหา**
  2. สังเกตผลลัพธ์ จากนั้นกดปุ่ม **✕** หรือ **ดูเมนูแนะนำทั้งหมด**
- **ผลลัพธ์ที่คาดหวัง:**
  - แสดง `พบ 0 รายการ` และกล่องข้อความ `ไม่พบเมนูที่ชื่อตรงกับ "พิซซ่า"` พร้อมคำแนะนำคำค้นตัวอย่าง
  - เมื่อกดปุ่ม **✕** หรือ **ดูเมนูแนะนำทั้งหมด** URL จะเปลี่ยนเป็น `index.php?q=` ช่องค้นหาจะว่างลง และกลับมาแสดงรายการ **ร้านแนะนำ** ตามปกติในหน้าหลัก

### กรณีทดสอบที่ 4 (เพิ่มเติม): ทดสอบความปลอดภัย XSS และการเชื่อมต่อไปหน้าจองโต๊ะ
- **ขั้นตอน:**
  1. พิมพ์ `<script>alert(1)</script>` ในช่องค้นหาแล้วกด **ค้นหา**
  2. ค้นหาคำว่า `สเต็ก` แล้วกดปุ่ม **จองโต๊ะ** บนการ์ดผลลัพธ์
- **ผลลัพธ์ที่คาดหวัง:**
  - ไม่เกิด Alert Pop-up จาก JavaScript เนื่องจากผ่าน `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')` แล้ว และแสดงเป็นข้อความธรรมดาในหน้าไม่พบรายการ
  - เมื่อกดปุ่ม **จองโต๊ะ** บนการ์ดผลลัพธ์ ระบบเปลี่ยนไปยังหน้าเลือกโต๊ะ (`#view-table`) ได้ถูกต้องตาม Flow เดิม

---

## 5. ผลการตรวจสอบด้วย PHP CLI (ก่อนส่งมอบ)
- `php -l dos/restaurant-reservation/index.php` -> `No syntax errors detected`
- `php -l dos/restaurant-reservation/booking_handler.php` -> `No syntax errors detected`
- ทดสอบรัน `index.php` ผ่าน PHP 8.2.12 CLI จำลอง `$_GET` ทั้งกรณีค่าเริ่มต้น, `?q=สเต็ก` (พบ 3 รายการ), `?q=ริบ` (พบ 1 รายการ), `?q=พิซซ่า` (พบ 0 รายการ), `?q=<script>alert(1)</script>` (ป้องกัน XSS) และ `?q=` (ล้างคำค้น) ผ่านครบทั้งหมด
