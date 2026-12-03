/**
 * mock-data.js
 * Restaurant Table Reservation System - Mock Data Layer
 * ร้านแพนกวิน (Penguin Restaurant By: Jitahpan Khantichai)
 * ข้อมูลจำลองสำหรับทดสอบฝั่ง Frontend โดยไม่ต้องมี Backend / Database จริง
 */

const MockDatabase = {
  // ข้อมูลร้านอาหารตาม Wireframe & ภาพดีไซน์ Penguin Restaurant
  restaurant: {
    name: 'ร้านแพนกวิน (Penguin Restaurant)',
    creator: 'By : Jitahpan Khantichai (จิรพันธ์ ขันติชัย)',
    subtitle: 'สัมผัสรสชาติอาหารสเต็กและอาหารจานโปรด บรรยากาศอบอุ่น',
    openHours: 'เปิดให้บริการทุกวัน 11:00 - 22:00 น.',
    address: '337 เยาวราช กรุงเทพ',
    phone: '02-888-9999, 089-123-4567',
    email: 'contact@penguin-restaurant.com',
    lineId: '@penguinrest',
    bookingNotice: 'กรุณามาถึงก่อนเวลาจอง 15 นาที หากเกินเวลา 20 นาที โต๊ะอาจถูกปล่อยให้คิวถัดไป'
  },

  // ข้อมูลโต๊ะอาหาร 5 โต๊ะ + จุดบริการ ตามผังในหน้า 3 (Floor Plan)
  tables: [
    { id: '1', name: 'โต๊ะที่ 1', seats: 4, zone: 'โซนกลางร้าน', status: 'available', statusText: 'ว่าง' },
    { id: '2', name: 'โต๊ะที่ 2', seats: 4, zone: 'โซนริมหน้าต่าง', status: 'available', statusText: 'ว่าง' },
    { id: '3', name: 'โต๊ะที่ 3', seats: 4, zone: 'โซนครอบครัว', status: 'occupied', statusText: 'ไม่ว่าง' },
    { id: '4', name: 'โต๊ะที่ 4', seats: 4, zone: 'โซนระเบียง', status: 'reserved', statusText: 'จองแล้ว' },
    { id: '5', name: 'โต๊ะที่ 5', seats: 4, zone: 'โซนอบอุ่น', status: 'available', statusText: 'ว่าง' }
  ],

  // รายการจองจำลองเริ่มต้น ตรงกับรูปหน้าจอคิว (Screen 5 & Screen 6)
  initialBookings: [
    {
      id: '201759',
      queueNumber: '201759',
      customerName: 'คุณจิรพันธ์ ขันติชัย',
      phone: '089-123-4567',
      email: 'jitahpan@example.com',
      date: '8 พ.ย. 2569',
      rawDate: '2026-11-08',
      time: '13.00 น.',
      rawTime: '13:00',
      guests: 3,
      tableId: '2',
      tableName: 'โต๊ะที่ 2',
      restaurantName: 'ร้านแพนกวิน',
      restaurantAddress: '337 เยาวราช กรุงเทพ',
      status: 'confirmed', // 'pending' | 'confirmed' | 'cancelled' | 'completed'
      statusText: 'ยืนยันแล้ว',
      note: 'ขอโต๊ะใกล้หน้าต่าง',
      createdAt: '2026-11-08 10:30:00'
    },
    {
      id: '201758',
      queueNumber: '201758',
      customerName: 'คุณสมชาย สดใส',
      phone: '081-999-8888',
      email: 'somchai@example.com',
      date: '8 พ.ย. 2569',
      rawDate: '2026-11-08',
      time: '11.00 น.',
      rawTime: '11:00',
      guests: 2,
      tableId: '1',
      tableName: 'โต๊ะที่ 1',
      restaurantName: 'ร้านแพนกวิน',
      restaurantAddress: '337 เยาวราช กรุงเทพ',
      status: 'completed',
      statusText: 'สำเร็จแล้ว',
      note: 'ฉลองวันครบรอบ',
      createdAt: '2026-11-08 09:15:00'
    },
    {
      id: '201757',
      queueNumber: '201757',
      customerName: 'คุณวิภาดา รื่นรมย์',
      phone: '084-333-2211',
      email: 'wiphada@example.com',
      date: '8 พ.ย. 2569',
      rawDate: '2026-11-08',
      time: '14.00 น.',
      rawTime: '14:00',
      guests: 4,
      tableId: '4',
      tableName: 'โต๊ะที่ 4',
      restaurantName: 'ร้านแพนกวิน',
      restaurantAddress: '337 เยาวราช กรุงเทพ',
      status: 'pending',
      statusText: 'กำลังดำเนินการ',
      note: 'ขอเก้าอี้เด็ก 1 ตัว',
      createdAt: '2026-11-08 11:20:00'
    }
  ],

  // รายการอาหารแนะนำ (Screen 2)
  recommendedDishes: [
    {
      id: 'd1',
      name: 'สเต็กเนื้อริบอายพรีเมียม',
      price: '389.-',
      image: 'assets/food_dish1.png',
      desc: 'เนื้อริบอายนำเข้าย่างระดับ Medium Rare เสิร์ฟพร้อมซอสสูตรพิเศษ'
    },
    {
      id: 'd2',
      name: 'สปาเก็ตตี้ซีฟู้ดต้มยำกุ้ง',
      price: '249.-',
      image: 'assets/food_dish2.png',
      desc: 'เส้นสปาเก็ตตี้เหนียวนุ่ม ผัดคลุกเคล้าซอสต้มยำกุ้งรสชาติจัดจ้าน'
    },
    {
      id: 'd3',
      name: 'ซี่โครงหมูบาร์บีคิวรมควัน',
      price: '320.-',
      image: 'assets/food_dish3.png',
      desc: 'ซี่โครงหมูคัดพิเศษ รมควันเนื้อนุ่มร่อนจากกระดูกพร้อมข้าวโพดย่าง'
    }
  ],

  // หมวดหมู่โปรโมชั่น
  promotions: [
    { id: 'p1', title: 'ลด 15% มื้อกลางวัน', desc: 'เมื่อจองโต๊ะและสั่งอาหารก่อนเวลา 14:00 น. วันธรรมดา', badge: 'PROMO15' },
    { id: 'p2', title: 'แถมฟรีเครื่องดื่ม Mocktail', desc: 'เมื่อเช็คอินที่ร้านแพนกวิน สาขาเยาวราช', badge: 'FREE-DRINK' },
    { id: 'p3', title: 'ส่วนลดวันเกิด 20%', desc: 'สำหรับลูกค้าที่มาฉลองวันเกิดในเดือนเกิดพร้อมแสดงบัตรประชาชน', badge: 'HBD20' }
  ],

  // รีวิวร้าน
  reviews: [
    { name: 'คุณกิตติชัย', rating: 5, comment: 'สเต็กเนื้อนุ่มมาก ซอสอร่อย บรรยากาศอบอุ่น โทนสีร้านสวยสบายตามากครับ' },
    { name: 'คุณนภัสสร', rating: 5, comment: 'ระบบจองโต๊ะสะดวกมาก ไม่ต้องรอคิวนาน พนักงานบริการดีเยี่ยม 10/10' },
    { name: 'คุณธนภัทร', rating: 4.8, comment: 'ชอบเพนกวินมาสคอต น่ารักมาก โต๊ะริมหน้าต่างวิวดี อาหารอร่อยทุกจาน' }
  ],

  // สถิติรายงานสำหรับ Admin Dashboard
  adminStats: {
    totalBookings: 120,
    pending: 15,
    confirmed: 90,
    cancelled: 15,
    weeklyReport: [
      { day: 'จันทร์', count: 10, percent: 40 },
      { day: 'อังคาร', count: 15, percent: 60 },
      { day: 'พุธ', count: 20, percent: 80 },
      { day: 'พฤหัสบดี', count: 18, percent: 72 },
      { day: 'ศุกร์', count: 25, percent: 100 },
      { day: 'เสาร์', count: 22, percent: 88 },
      { day: 'อาทิตย์', count: 10, percent: 40 }
    ]
  },

  // ดึงข้อมูลรายการจองปัจจุบันจาก Session / In-Memory
  getBookings() {
    const stored = sessionStorage.getItem('mock_bookings_penguin');
    if (stored) {
      try {
        return JSON.parse(stored);
      } catch (e) {
        return [...this.initialBookings];
      }
    }
    sessionStorage.setItem('mock_bookings_penguin', JSON.stringify(this.initialBookings));
    return [...this.initialBookings];
  },

  // บันทึกลง Session Storage
  saveBookings(bookings) {
    sessionStorage.setItem('mock_bookings_penguin', JSON.stringify(bookings));
  },

  // เพิ่มการจองจำลอง
  addMockBooking(newBooking) {
    const bookings = this.getBookings();
    bookings.unshift(newBooking);
    this.saveBookings(bookings);
    return newBooking;
  },

  // ปรับปรุงสถานะการจองจำลอง
  updateBookingStatus(bookingId, newStatus, newStatusText) {
    const bookings = this.getBookings();
    const target = bookings.find(b => b.id === String(bookingId) || b.queueNumber === String(bookingId));
    if (target) {
      target.status = newStatus;
      target.statusText = newStatusText;
      this.saveBookings(bookings);
      return true;
    }
    return false;
  },

  // แก้ไขข้อมูลการจองจำลอง
  editMockBooking(bookingId, updatedData) {
    const bookings = this.getBookings();
    const index = bookings.findIndex(b => b.id === String(bookingId) || b.queueNumber === String(bookingId));
    if (index !== -1) {
      bookings[index] = { ...bookings[index], ...updatedData };
      this.saveBookings(bookings);
      return bookings[index];
    }
    return null;
  }
};
