/**
 * validation.js
 * Restaurant Table Reservation System - Form Validation Layer
 * ตรวจสอบความถูกต้องของข้อมูล (Form Validation) แบบ Real-time และตอน Submit
 */

const FormValidator = {
  // กฎการตรวจสอบ (Validation Rules)
  rules: {
    // ชื่อ-นามสกุล: ต้องกรอก ไม่น้อยกว่า 2 ตัวอักษร
    customerName(value) {
      if (!value || !value.trim()) {
        return 'กรุณากรอกชื่อ-นามสกุลของผู้จอง';
      }
      if (value.trim().length < 2) {
        return 'ชื่อ-นามสกุลต้องมีความยาวอย่างน้อย 2 ตัวอักษร';
      }
      return null;
    },

    // เบอร์โทรศัพท์: 10 หลัก ขึ้นต้นด้วย 0 (06, 08, 09, 02)
    phone(value) {
      if (!value || !value.trim()) {
        return 'กรุณากรอกเบอร์โทรศัพท์สำหรับติดต่อ';
      }
      const cleanPhone = value.replace(/[-\s]/g, '');
      const phoneRegex = /^0[0-9]{8,9}$/;
      if (!phoneRegex.test(cleanPhone)) {
        return 'กรุณากรอกเบอร์โทรศัพท์ให้ถูกต้อง (เช่น 0812345678)';
      }
      return null;
    },

    // อีเมล: รูปแบบถูกต้อง (ถ้ามีการกรอก)
    email(value) {
      if (!value || !value.trim()) {
        return null; // อีเมลเป็น Optional
      }
      const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
      if (!emailRegex.test(value.trim())) {
        return 'รูปแบบอีเมลไม่ถูกต้อง';
      }
      return null;
    },

    // วันที่จอง: ต้องไม่ใช่วันในอดีต
    bookingDate(value) {
      if (!value) {
        return 'กรุณาเลือกวันที่ต้องการจอง';
      }
      const selectedDate = new Date(value);
      selectedDate.setHours(0, 0, 0, 0);
      const today = new Date();
      today.setHours(0, 0, 0, 0);

      if (selectedDate < today) {
        return 'ไม่สามารถเลือกวันที่ย้อนหลังได้ กรุณาเลือกตั้งแต่วันนี้เป็นต้นไป';
      }
      return null;
    },

    // เวลาจอง: ต้องเลือกช่วงเวลา
    bookingTime(value) {
      if (!value) {
        return 'กรุณาเลือกเวลาที่ต้องการจองโต๊ะ';
      }
      return null;
    },

    // จำนวนผู้เข้าร่วม: ต้องอยู่ระหว่าง 1 ถึง 12 คน
    guests(value) {
      const num = parseInt(value, 10);
      if (isNaN(num) || num < 1) {
        return 'จำนวนผู้รับประทานอาหารต้องอย่างน้อย 1 ท่าน';
      }
      if (num > 12) {
        return 'สำหรับการจองมากกว่า 12 ท่าน กรุณาติดต่อร้านโดยตรง';
      }
      return null;
    },

    // การเลือกโต๊ะ
    selectedTable(value) {
      if (!value) {
        return 'กรุณาเลือกโต๊ะที่ว่างในระบบ';
      }
      return null;
    },

    // เงื่อนไขการจอง
    consent(checked) {
      if (!checked) {
        return 'กรุณายอมรับเงื่อนไขการจองโต๊ะก่อนดำเนินการ';
      }
      return null;
    }
  },

  // แสดงผลข้อผิดพลาดใต้ Input Field
  showFieldError(fieldElement, errorMessage) {
    if (!fieldElement) return;
    const formGroup = fieldElement.closest('.form-group') || fieldElement.parentElement;
    formGroup.classList.add('has-error');
    
    let errorEl = formGroup.querySelector('.error-message');
    if (!errorEl) {
      errorEl = document.createElement('div');
      errorEl.className = 'error-message';
      formGroup.appendChild(errorEl);
    }
    errorEl.textContent = errorMessage;
    fieldElement.setAttribute('aria-invalid', 'true');
  },

  // ล้างข้อผิดพลาดเมื่อกรอกถูกต้อง
  clearFieldError(fieldElement) {
    if (!fieldElement) return;
    const formGroup = fieldElement.closest('.form-group') || fieldElement.parentElement;
    formGroup.classList.remove('has-error');
    const errorEl = formGroup.querySelector('.error-message');
    if (errorEl) {
      errorEl.textContent = '';
    }
    fieldElement.removeAttribute('aria-invalid');
  },

  // ตรวจสอบทั้งฟอร์มการจอง
  validateBookingForm(form) {
    let isValid = true;
    const errors = {};

    // 1. ตรวจสอบชื่อ
    const nameInput = form.querySelector('[name="customerName"]');
    const nameError = this.rules.customerName(nameInput?.value);
    if (nameError) {
      this.showFieldError(nameInput, nameError);
      isValid = false;
      errors.customerName = nameError;
    } else {
      this.clearFieldError(nameInput);
    }

    // 2. ตรวจสอบเบอร์โทร
    const phoneInput = form.querySelector('[name="phone"]');
    const phoneError = this.rules.phone(phoneInput?.value);
    if (phoneError) {
      this.showFieldError(phoneInput, phoneError);
      isValid = false;
      errors.phone = phoneError;
    } else {
      this.clearFieldError(phoneInput);
    }

    // 3. ตรวจสอบอีเมล (Optional)
    const emailInput = form.querySelector('[name="email"]');
    if (emailInput && emailInput.value) {
      const emailError = this.rules.email(emailInput.value);
      if (emailError) {
        this.showFieldError(emailInput, emailError);
        isValid = false;
        errors.email = emailError;
      } else {
        this.clearFieldError(emailInput);
      }
    }

    // 4. ตรวจสอบการเลือกโต๊ะ
    const tableId = form.querySelector('[name="tableId"]')?.value;
    const tableError = this.rules.selectedTable(tableId);
    if (tableError) {
      isValid = false;
      errors.tableId = tableError;
    }

    // 5. ตรวจสอบข้อตกลง
    const consentInput = form.querySelector('[name="consent"]');
    if (consentInput) {
      const consentError = this.rules.consent(consentInput.checked);
      if (consentError) {
        this.showFieldError(consentInput, consentError);
        isValid = false;
        errors.consent = consentError;
      } else {
        this.clearFieldError(consentInput);
      }
    }

    return { isValid, errors };
  },

  // จัดรูปแบบเบอร์โทรศัพท์อัตโนมัติขณะพิมพ์ (Input Masking: 081-234-5678)
  formatPhoneNumber(value) {
    const numbers = value.replace(/\D/g, '');
    if (numbers.length <= 3) return numbers;
    if (numbers.length <= 6) return `${numbers.slice(0, 3)}-${numbers.slice(3)}`;
    return `${numbers.slice(0, 3)}-${numbers.slice(3, 6)}-${numbers.slice(6, 10)}`;
  }
};
