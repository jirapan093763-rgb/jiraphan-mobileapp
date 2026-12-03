/**
 * app.js
 * Penguin Restaurant Table Reservation System (ร้านแพนกวิน By : Jitahpan Khantichai)
 * Controller for Navigation, State Management, Table Selection, Booking Flow & Modals
 */

const App = {
  // สถานะปัจจุบันของระบบ
  state: {
    viewMode: 'single', // 'single' | 'showcase'
    currentScreen: 'view-cover', // เริ่มที่หน้าแรก Cover
    currentRole: 'customer', // 'customer' | 'admin'
    selectedTable: {
      id: '2',
      name: 'โต๊ะที่ 2',
      seats: 4,
      status: 'available'
    },
    bookingData: {
      date: '8 พ.ย. 2569',
      rawDate: '2026-11-08',
      time: '13.00 น.',
      rawTime: '13:00',
      guests: 3,
      note: 'ขอโต๊ะใกล้หน้าต่าง',
      customerName: 'คุณจิรพันธ์ ขันติชัย',
      phone: '089-123-4567',
      queueNumber: '201759'
    },
    activeHistoryFilter: 'all',
    targetCancelId: null
  },

  // เริ่มต้นระบบ
  init() {
    this.bindGlobalEvents();
    this.bindTableSelection();
    this.bindTimeSelection();
    this.bindStepper();
    this.bindSwipeGestures();
    this.renderTables();
    this.renderHistory();
    this.syncBookingSummary();

    if (window.location.hash) {
      const target = window.location.hash.substring(1);
      if (document.getElementById(target)) {
        this.navigateTo(target);
      }
    } else {
      const activeScreen = document.querySelector('.screen-view.active');
      if (activeScreen && activeScreen.id) {
        this.navigateTo(activeScreen.id);
      }
    }
  },

  // ผูก Event หลัก
  bindGlobalEvents() {
    // Click to enter from Cover screen
    const coverScreen = document.getElementById('view-cover');
    if (coverScreen) {
      coverScreen.addEventListener('click', (e) => {
        this.navigateTo('view-home');
      });
      coverScreen.addEventListener('touchend', (e) => {
        this.navigateTo('view-home');
      });
    }

    // Role Switcher
    const roleBtn = document.getElementById('roleSwitcherBtn');
    if (roleBtn) {
      roleBtn.addEventListener('click', () => {
        this.toggleRole();
      });
    }

    // Date picker change
    const dateInput = document.getElementById('tableSelectDate');
    if (dateInput) {
      dateInput.addEventListener('change', (e) => {
        const val = e.target.value;
        if (val) {
          this.state.bookingData.rawDate = val;
          const [yyyy, mm, dd] = val.split('-');
          const thYear = parseInt(yyyy, 10) + 543;
          const thaiMonths = ['', 'ม.ค.', 'ก.พ.', 'มี.ค.', 'เม.ย.', 'พ.ค.', 'มิ.ย.', 'ก.ค.', 'ส.ค.', 'ก.ย.', 'ต.ค.', 'พ.ย.', 'ธ.ค.'];
          const formatted = `${parseInt(dd, 10)} ${thaiMonths[parseInt(mm, 10)]} ${thYear}`;
          this.state.bookingData.date = formatted;
          this.syncBookingSummary();
        }
      });
    }
  },

  // นำทางระหว่างหน้าจอ (Navigation)
  navigateTo(screenId) {
    this.state.currentScreen = screenId;
    
    // ซ่อนทุกหน้าจอ
    document.querySelectorAll('.screen-view').forEach(screen => {
      screen.classList.remove('active');
    });

    const target = document.getElementById(screenId);
    if (target) {
      target.classList.add('active');
    }

    // จัดการ Bottom Nav Bar ให้ปรากฏใน 3 หน้าจอหลัก (หน้าหลัก, การจองของฉัน, บัญชีของฉัน) และยึดแน่นคงที่ไม่เลื่อนตามเนื้อหา
    const globalNav = document.getElementById('appBottomNav');
    if (globalNav) {
      const mainScreens = ['view-home', 'view-mybookings', 'view-account'];
      if (mainScreens.includes(screenId)) {
        globalNav.style.display = 'flex';
      } else {
        globalNav.style.display = 'none';
      }

      globalNav.querySelectorAll('.nav-item').forEach(item => {
        const targetNav = item.getAttribute('data-nav');
        if (targetNav === screenId) {
          item.classList.add('active');
        } else {
          item.classList.remove('active');
        }
      });
    }

    // เลื่อน scroll ของหน้าจอกลับไปด้านบนสุด
    const phoneScreen = target ? target.closest('.phone-screen') : null;
    if (phoneScreen) {
      phoneScreen.scrollTop = 0;
    }
  },

  // ผูกการปัดหน้าจอ (Swipe Left / Swipe Right) เปลี่ยนหน้าไปมา
  bindSwipeGestures() {
    const phoneScreen = document.querySelector('.phone-screen');
    if (!phoneScreen) return;

    let touchStartX = 0;
    let touchStartY = 0;

    phoneScreen.addEventListener('touchstart', (e) => {
      touchStartX = e.changedTouches[0].screenX;
      touchStartY = e.changedTouches[0].screenY;
    }, { passive: true });

    phoneScreen.addEventListener('touchend', (e) => {
      const touchEndX = e.changedTouches[0].screenX;
      const touchEndY = e.changedTouches[0].screenY;
      const diffX = touchEndX - touchStartX;
      const diffY = touchEndY - touchStartY;

      // ต้องเป็นการปัดแนวนอนมากกว่าแนวตั้ง และมีระยะมากกว่า 45px
      if (Math.abs(diffX) > Math.abs(diffY) && Math.abs(diffX) > 45) {
        if (diffX < 0) {
          // ปัดซ้าย: หน้าหลัก -> การจองของฉัน -> บัญชีของฉัน
          if (this.state.currentScreen === 'view-home') {
            this.navigateTo('view-mybookings');
          } else if (this.state.currentScreen === 'view-mybookings') {
            this.navigateTo('view-account');
          }
        } else {
          // ปัดขวา: บัญชีของฉัน -> การจองของฉัน -> หน้าหลัก
          if (this.state.currentScreen === 'view-account') {
            this.navigateTo('view-mybookings');
          } else if (this.state.currentScreen === 'view-mybookings') {
            this.navigateTo('view-home');
          }
        }
      }
    }, { passive: true });
  },

  getScreenName(id) {
    switch (id) {
      case 'view-cover': return 'หน้าแรก (Cover)';
      case 'view-home': return 'หน้าหลัก (Home)';
      case 'view-table': return 'เลือกโต๊ะ (Table Plan)';
      case 'view-booking': return 'ยืนยันการจอง (Booking Details)';
      case 'view-queue': return 'บัตรคิว / หมายเลขการจอง';
      case 'view-mybookings': return 'การจองของฉัน';
      case 'view-account': return 'บัญชีของฉัน';
      default: return id;
    }
  },

  // ผูกการเลือกเวลา (Time Slot Selection)
  bindTimeSelection() {
    document.querySelectorAll('.time-slot-btn').forEach(btn => {
      btn.addEventListener('click', () => {
        document.querySelectorAll('.time-slot-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        const selectedTime = btn.getAttribute('data-time') || btn.innerText.trim();
        this.state.bookingData.time = selectedTime + ' น.';
        this.syncBookingSummary();
      });
    });
  },

  // ผูกการเลือกโต๊ะ (Table Selection on Floor Plan)
  bindTableSelection() {
    const attachTableEvents = (containerSelector) => {
      const container = document.querySelector(containerSelector);
      if (!container) return;

      container.querySelectorAll('.table-seat-card').forEach(card => {
        card.addEventListener('click', () => {
          const status = card.getAttribute('data-status');
          const tableId = card.getAttribute('data-id');
          const tableName = card.getAttribute('data-name');

          if (status === 'occupied') {
            this.showToast(`⚠️ ${tableName} ไม่ว่างในเวลานี้ กรุณาเลือกโต๊ะอื่น`);
            return;
          }

          if (status === 'reserved') {
            this.showToast(`⚠️ ${tableName} มีผู้จองแล้ว กรุณาเลือกโต๊ะอื่น`);
            return;
          }

          // เลือกโต๊ะนี้
          document.querySelectorAll('.table-seat-card').forEach(c => c.classList.remove('selected'));
          card.classList.add('selected');

          this.state.selectedTable = {
            id: tableId,
            name: tableName,
            seats: 4,
            status: 'available'
          };

          this.syncBookingSummary();
          this.showToast(`เลือก ${tableName} เรียบร้อยแล้ว`);
        });
      });
    };

    attachTableEvents('#floorPlanSingle');
  },

  // ผูกตัวปรับจำนวนผู้เข้าใช้บริการ Stepper [-] 3 [+]
  bindStepper() {
    const updateGuests = (delta) => {
      let g = this.state.bookingData.guests + delta;
      if (g < 1) g = 1;
      if (g > 12) g = 12;
      this.state.bookingData.guests = g;
      this.syncBookingSummary();
    };

    document.querySelectorAll('.btn-stepper-minus').forEach(btn => {
      btn.addEventListener('click', () => updateGuests(-1));
    });
    document.querySelectorAll('.btn-stepper-plus').forEach(btn => {
      btn.addEventListener('click', () => updateGuests(1));
    });
  },

  // อัปเดตข้อมูลสรุปในทุกหน้าจอแบบ Real-time
  syncBookingSummary() {
    const { date, time, guests, note, queueNumber } = this.state.bookingData;
    const tableName = this.state.selectedTable ? this.state.selectedTable.name : 'โต๊ะที่ 2';
    const tableId = this.state.selectedTable ? this.state.selectedTable.id : '2';

    // ซิงก์ค่าเข้า Hidden Form Inputs สำหรับส่งไปยัง PHP Form Handler (booking_handler.php)
    const formDate = document.getElementById('formBookingDate');
    if (formDate) formDate.value = date;
    const formTime = document.getElementById('formBookingTime');
    if (formTime) formTime.value = time;
    const formTable = document.getElementById('formTableName');
    if (formTable) formTable.value = tableName;
    const formTableId = document.getElementById('formTableId');
    if (formTableId) formTableId.value = tableId;
    const formGuests = document.getElementById('formGuests');
    if (formGuests) formGuests.value = guests;

    // หน้า 4: สรุปข้อมูล
    document.querySelectorAll('.sync-summary-date').forEach(el => el.innerText = date);
    document.querySelectorAll('.sync-summary-time').forEach(el => el.innerText = time);
    document.querySelectorAll('.sync-summary-table').forEach(el => el.innerText = tableName);
    document.querySelectorAll('.sync-summary-guests').forEach(el => el.innerText = guests);
    
    // หน้า 5: หมายเลขการจอง / หน้าจอคิว
    document.querySelectorAll('.sync-queue-number').forEach(el => el.innerText = queueNumber);
    document.querySelectorAll('.sync-queue-date').forEach(el => el.innerText = date);
    document.querySelectorAll('.sync-queue-time').forEach(el => el.innerText = time);
    document.querySelectorAll('.sync-queue-table').forEach(el => el.innerText = tableName);

    // หน้า 6: การจองของฉัน
    document.querySelectorAll('.sync-history-date').forEach(el => el.innerText = date);
    document.querySelectorAll('.sync-history-time').forEach(el => el.innerText = time.replace(' น.', ''));
    document.querySelectorAll('.sync-history-table').forEach(el => el.innerText = tableName);

    // หน้า 7: บัญชีของฉัน
    const bookingCount = MockDatabase.getBookings ? MockDatabase.getBookings().length : 3;
    document.querySelectorAll('.sync-booking-count').forEach(el => el.innerText = bookingCount);
  },

  // ดำเนินการจองโต๊ะ (ส่งคำขอในหน้า 4 ไปหน้า 5)
  submitBooking() {
    const noteInput = document.getElementById('bookingNoteInput');
    if (noteInput) {
      this.state.bookingData.note = noteInput.value.trim() || 'อื่นๆ';
    }

    // สร้างหมายเลขการจองจำลอง (เช่น 201759 ตามรูป หรือลำดับถัดไป)
    const newQueueNum = '201759';
    this.state.bookingData.queueNumber = newQueueNum;

    const newBookingRecord = {
      id: newQueueNum,
      queueNumber: newQueueNum,
      customerName: this.state.bookingData.customerName || 'คุณจิรพันธ์ ขันติชัย',
      phone: this.state.bookingData.phone || '089-123-4567',
      email: 'jitahpan@example.com',
      date: this.state.bookingData.date,
      time: this.state.bookingData.time,
      guests: this.state.bookingData.guests,
      tableId: this.state.selectedTable.id,
      tableName: this.state.selectedTable.name,
      restaurantName: 'ร้านแพนกวิน',
      restaurantAddress: '337 เยาวราช กรุงเทพ',
      status: 'confirmed',
      statusText: 'ยืนยันแล้ว',
      note: this.state.bookingData.note,
      createdAt: new Date().toISOString()
    };

    MockDatabase.addMockBooking(newBookingRecord);
    this.syncBookingSummary();
    this.renderHistory();

    // เปลี่ยนไปหน้าจอคิว (Screen 5)
    this.navigateTo('view-queue');
    this.showToast('🎉 บันทึกการจองสำเร็จ! ได้รับหมายเลขคิวแล้ว');
  },

  // แสดงผลตารางโต๊ะอาหาร
  renderTables() {
    // ซิงค์สถานะ active ในโต๊ะ
    document.querySelectorAll('.table-seat-card').forEach(card => {
      const id = card.getAttribute('data-id');
      if (this.state.selectedTable && id === this.state.selectedTable.id) {
        card.classList.add('selected');
      }
    });
  },

  // กรองรายการประวัติการจอง
  filterHistory(status, btnElement) {
    this.state.activeHistoryFilter = status;
    document.querySelectorAll('.filter-tab-pill').forEach(b => b.classList.remove('active'));
    if (btnElement) btnElement.classList.add('active');
    this.renderHistory();
  },

  // แสดงผลรายการการจองในหน้า 6
  renderHistory() {
    const container = document.getElementById('historyCardListSingle');
    if (!container) return;

    const bookings = MockDatabase.getBookings();
    let filtered = bookings;
    if (this.state.activeHistoryFilter === 'pending') {
      filtered = bookings.filter(b => b.status === 'pending');
    } else if (this.state.activeHistoryFilter === 'confirmed') {
      filtered = bookings.filter(b => b.status === 'confirmed');
    } else if (this.state.activeHistoryFilter === 'completed') {
      filtered = bookings.filter(b => b.status === 'completed');
    }

    if (filtered.length === 0) {
      container.innerHTML = `
        <div style="text-align: center; padding: 30px 10px; color: var(--brown-muted);">
          <div style="font-size: 2rem; margin-bottom: 8px;">🍽️</div>
          <p>ไม่มีรายการจองในหมวดหมู่นี้</p>
        </div>
      `;
      return;
    }

    container.innerHTML = filtered.map(b => `
      <div class="booking-item-card" id="bookingCard-${b.id}">
        <img src="assets/steak_hero.png" alt="Steak" class="booking-card-hero-img">
        <div class="booking-card-body">
          <div class="booking-card-header-row">
            <h4 class="booking-card-res-name">${b.restaurantName || 'ร้านแพนกวิน'}</h4>
            <span class="status-pill-badge ${b.status}">${b.statusText || 'ยืนยันแล้ว'}</span>
          </div>
          <div class="booking-card-details-grid">
            <div class="booking-card-detail-item">
              <span>📅</span>
              <span>${b.date}</span>
            </div>
            <div class="booking-card-detail-item">
              <span>🕒</span>
              <span>${b.time.replace(' น.', '')}</span>
            </div>
            <div class="booking-card-detail-item">
              <span>⭐</span>
              <span>${b.tableName}</span>
            </div>
          </div>
          <div class="booking-card-actions-row">
            ${b.status !== 'cancelled' ? `
              <button type="button" class="btn-card-cancel" onclick="App.openCancelModal('${b.id}')">
                📅 ยกเลิกการจอง
              </button>
            ` : `
              <span style="font-size: 0.72rem; color: #9C3316; flex: 1; text-align: center;">ยกเลิกแล้ว</span>
            `}
            <button type="button" class="btn-card-detail" onclick="App.openDetailModal('${b.id}')">
              👁️ ดูรายละเอียด
            </button>
          </div>
        </div>
      </div>
    `).join('');
  },

  // เปิด Modal รายละเอียดการจอง
  openDetailModal(bookingId) {
    const bookings = MockDatabase.getBookings();
    const b = bookings.find(item => item.id === String(bookingId)) || bookings[0];
    if (!b) return;

    const modalBody = document.getElementById('modalDetailBody');
    if (modalBody) {
      modalBody.innerHTML = `
        <div style="text-align: center; margin-bottom: 14px;">
          <div style="font-size: 2.2rem;">🐧</div>
          <h3 style="color: var(--brown-dark); font-size: 1.15rem;">ร้านแพนกวิน (Penguin Restaurant)</h3>
          <p style="font-size: 0.8rem; color: var(--brown-muted);">337 เยาวราช กรุงเทพ</p>
        </div>
        <div style="background: #EFE4D6; padding: 12px; border-radius: 12px; margin-bottom: 14px; text-align: center;">
          <span style="font-size: 0.8rem; color: #5C3818; display: block;">หมายเลขการจอง / บัตรคิว</span>
          <strong style="font-size: 1.4rem; color: #3B2414; letter-spacing: 1px;">#${b.queueNumber || b.id}</strong>
        </div>
        <div style="display: flex; flex-direction: column; gap: 8px; font-size: 0.85rem;">
          <div style="display: flex; justify-content: space-between;">
            <span style="color: var(--brown-muted);">ชื่อผู้จอง:</span>
            <strong>${b.customerName}</strong>
          </div>
          <div style="display: flex; justify-content: space-between;">
            <span style="color: var(--brown-muted);">เบอร์ติดต่อ:</span>
            <strong>${b.phone}</strong>
          </div>
          <div style="display: flex; justify-content: space-between;">
            <span style="color: var(--brown-muted);">วันที่และเวลา:</span>
            <strong>${b.date} เวลา ${b.time}</strong>
          </div>
          <div style="display: flex; justify-content: space-between;">
            <span style="color: var(--brown-muted);">โต๊ะที่จอง:</span>
            <strong>${b.tableName}</strong>
          </div>
          <div style="display: flex; justify-content: space-between;">
            <span style="color: var(--brown-muted);">จำนวนผู้เข้าพัก:</span>
            <strong>${b.guests} ท่าน</strong>
          </div>
          <div style="display: flex; justify-content: space-between;">
            <span style="color: var(--brown-muted);">สถานะการจอง:</span>
            <span class="status-pill-badge ${b.status}">${b.statusText}</span>
          </div>
          <div style="display: flex; justify-content: space-between;">
            <span style="color: var(--brown-muted);">หมายเหตุ:</span>
            <span>${b.note || '-'}</span>
          </div>
        </div>
      `;
    }

    const modal = document.getElementById('modal-booking-detail');
    if (modal) modal.classList.add('active');
  },

  // เปิด Modal ยืนยันการยกเลิกการจอง
  openCancelModal(bookingId) {
    this.state.targetCancelId = bookingId;
    const targetLabel = document.getElementById('cancelBookingCode');
    if (targetLabel) targetLabel.innerText = bookingId;
    const modal = document.getElementById('modal-cancel');
    if (modal) modal.classList.add('active');
  },

  confirmCancelBooking() {
    if (!this.state.targetCancelId) return;
    MockDatabase.updateBookingStatus(this.state.targetCancelId, 'cancelled', 'ยกเลิกแล้ว');
    this.closeModals();
    this.renderHistory();
    this.showToast(`ยกเลิกการจอง #${this.state.targetCancelId} สำเร็จแล้ว`);
  },

  // Category Modals: เมนูอาหาร, โปรโมชั่น, รีวิวร้าน
  openMenuModal() {
    const modal = document.getElementById('modal-menu');
    if (modal) modal.classList.add('active');
  },

  openPromoModal() {
    const modal = document.getElementById('modal-promo');
    if (modal) modal.classList.add('active');
  },

  openReviewModal() {
    const modal = document.getElementById('modal-review');
    if (modal) modal.classList.add('active');
  },

  openAccountModal() {
    const modal = document.getElementById('modal-account');
    if (modal) modal.classList.add('active');
  },

  openAdminModal() {
    this.renderAdminModal();
    const modal = document.getElementById('modal-admin');
    if (modal) modal.classList.add('active');
  },

  renderAdminModal() {
    const stats = MockDatabase.adminStats;
    const totalEl = document.getElementById('adminTotal');
    const pendingEl = document.getElementById('adminPending');
    const confirmedEl = document.getElementById('adminConfirmed');
    const cancelledEl = document.getElementById('adminCancelled');
    if (totalEl) totalEl.innerText = stats.totalBookings;
    if (pendingEl) pendingEl.innerText = stats.pending;
    if (confirmedEl) confirmedEl.innerText = stats.confirmed;
    if (cancelledEl) cancelledEl.innerText = stats.cancelled;
  },

  // สลับสิทธิ์ผู้ใช้งาน Customer / Admin
  toggleRole() {
    this.state.currentRole = this.state.currentRole === 'customer' ? 'admin' : 'customer';
    const label = document.getElementById('currentRoleLabel');
    if (label) {
      label.innerText = this.state.currentRole === 'admin' ? 'โหมด: ผู้ดูแล (Admin)' : 'โหมด: ลูกค้า (Customer)';
    }
    if (this.state.currentRole === 'admin') {
      this.openAdminModal();
      this.showToast('สลับเข้าสู่โหมดผู้ดูแลระบบ (Admin)');
    } else {
      this.showToast('สลับเข้าสู่โหมดลูกค้าทั่วไป');
    }
  },

  closeModals() {
    document.querySelectorAll('.modal-overlay').forEach(m => m.classList.remove('active'));
  },

  // Toast Notification
  showToast(message) {
    const container = document.getElementById('toastContainer');
    if (!container) return;
    const toast = document.createElement('div');
    toast.className = 'toast';
    toast.innerText = message;
    container.appendChild(toast);
    setTimeout(() => {
      toast.remove();
    }, 2800);
  }
};

// เริ่มต้นเมื่อโหลด DOM สำเร็จ
document.addEventListener('DOMContentLoaded', () => {
  App.init();
});
