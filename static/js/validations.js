/**
 * Sistema de Psicología - Motor Global de Validaciones Interactivas
 * Soporta atributos data-*, control estricto de maxlength, contadores y cédula venezolana.
 */
(function () {
  const RULES = {
    required: (val) => val.trim().length > 0 || 'Este campo es obligatorio.',
    digits: (val) => !val || /^\d+$/.test(val) || 'Solo se permiten números.',
    letters: (val) =>
      !val || /^[A-Za-zÁÉÍÓÚáéíóúÑñÜü\s]+$/.test(val) || 'Solo se permiten letras y espacios.',
    email: (val) =>
      !val || /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val) || 'Ingrese un correo electrónico válido.',
    phone: (val) =>
      !val || /^\d{10,15}$/.test(val.replace(/[\s-]/g, '')) || 'Ingrese entre 10 y 15 dígitos numéricos.',
    cedula: (val) =>
      !val || /^\d{6,9}$/.test(val) || 'La cédula debe tener entre 6 y 9 dígitos numéricos.',
  };

  function getFieldContainer(el) {
    return el.closest('[data-field-group]') || el.parentElement;
  }

  function getOrCreateErrorEl(el) {
    const group = getFieldContainer(el);
    let err = group.querySelector('.field-error-msg[data-for="' + (el.id || el.name) + '"]');
    if (!err) {
      err = document.createElement('p');
      err.className = 'field-error-msg hidden';
      err.setAttribute('data-for', el.id || el.name || '');
      group.appendChild(err);
    }
    return err;
  }

  function setFieldState(el, valid, message = '') {
    const errEl = getOrCreateErrorEl(el);
    if (valid) {
      el.classList.remove('input-field-error');
      if (el.value.trim().length > 0) {
        el.classList.add('input-field-valid');
      } else {
        el.classList.remove('input-field-valid');
      }
      errEl.textContent = '';
      errEl.classList.add('hidden');
    } else {
      el.classList.remove('input-field-valid');
      el.classList.add('input-field-error');
      errEl.textContent = message;
      errEl.classList.remove('hidden');
    }
  }

  function validateField(el) {
    if (el.disabled || el.type === 'hidden') return true;
    const val = el.value || '';
    const isRequired = el.hasAttribute('required') || el.dataset.required === 'true';

    if (isRequired) {
      const reqRes = RULES.required(val);
      if (reqRes !== true) {
        setFieldState(el, false, reqRes);
        return false;
      }
    }

    const minLen = parseInt(el.getAttribute('minlength') || el.dataset.minlength || '0', 10);
    if (minLen > 0 && val.trim().length > 0 && val.trim().length < minLen) {
      setFieldState(el, false, `Debe tener al menos ${minLen} caracteres.`);
      return false;
    }

    const ruleName = el.dataset.rule;
    if (ruleName && RULES[ruleName]) {
      const res = RULES[ruleName](val.trim());
      if (res !== true) {
        setFieldState(el, false, res);
        return false;
      }
    }

    if (el.type === 'email' && val.trim().length > 0) {
      const res = RULES.email(val.trim());
      if (res !== true) {
        setFieldState(el, false, res);
        return false;
      }
    }

    setFieldState(el, true);
    return true;
  }

  function setupMaxLengthCounter(el) {
    const max = parseInt(el.getAttribute('maxlength') || '0', 10);
    if (!max || el.dataset.counterAttached) return;
    el.dataset.counterAttached = '1';

    const group = getFieldContainer(el);
    const label = group.querySelector('label');
    let counter = group.querySelector('[data-char-counter]');

    if (!counter && label) {
      counter = document.createElement('span');
      counter.setAttribute('data-char-counter', 'true');
      counter.className = 'float-right text-[11px] font-mono text-slate-400 dark:text-slate-500';
      label.appendChild(counter);
    }

    const updateCounter = () => {
      if (counter) {
        const len = el.value.length;
        counter.textContent = `${len}/${max}`;
        counter.classList.toggle('text-rose-500', len >= max);
        counter.classList.toggle('font-bold', len >= max);
      }
    };

    let lastWarnAt = 0;
    const warnLimit = () => {
      const now = Date.now();
      if (now - lastWarnAt > 2200) {
        lastWarnAt = now;
        if (window.SystemAlerts) {
          window.SystemAlerts.toast(`Límite máximo de ${max} caracteres alcanzado`, 'warning');
        }
      }
    };

    el.addEventListener('keydown', (e) => {
      const allowedKeys = [
        'Backspace', 'Delete', 'ArrowLeft', 'ArrowRight', 'ArrowUp', 'ArrowDown', 'Tab', 'Home', 'End',
      ];
      if (e.ctrlKey || e.metaKey || allowedKeys.includes(e.key)) return;
      if (el.value.length >= max && el.selectionStart === el.selectionEnd) {
        e.preventDefault();
        warnLimit();
      }
    });

    el.addEventListener('paste', (e) => {
      const paste = (e.clipboardData || window.clipboardData).getData('text');
      const selected = el.selectionEnd - el.selectionStart;
      if (el.value.length - selected + paste.length > max) {
        e.preventDefault();
        const available = Math.max(0, max - (el.value.length - selected));
        const clipped = paste.slice(0, available);
        const start = el.selectionStart;
        el.value = el.value.slice(0, start) + clipped + el.value.slice(el.selectionEnd);
        updateCounter();
        warnLimit();
      }
    });

    el.addEventListener('input', () => {
      if (el.value.length > max) {
        el.value = el.value.slice(0, max);
        warnLimit();
      }
      updateCounter();
    });

    updateCounter();
  }

  function setupNumericOnly(el) {
    if (el.dataset.numericAttached) return;
    el.dataset.numericAttached = '1';

    el.addEventListener('keydown', (e) => {
      const allowed = [
        'Backspace', 'Delete', 'ArrowLeft', 'ArrowRight', 'Tab', 'Home', 'End',
      ];
      if (e.ctrlKey || e.metaKey || allowed.includes(e.key)) return;
      if (!/^\d$/.test(e.key)) {
        e.preventDefault();
      }
    });

    el.addEventListener('paste', (e) => {
      const paste = (e.clipboardData || window.clipboardData).getData('text');
      if (!/^\d+$/.test(paste)) {
        e.preventDefault();
        const digits = paste.replace(/\D/g, '');
        if (digits) {
          const max = parseInt(el.getAttribute('maxlength') || '99', 10);
          el.value = (el.value + digits).slice(0, max);
          el.dispatchEvent(new Event('input', { bubbles: true }));
        }
      }
    });

    el.addEventListener('input', () => {
      const cleaned = el.value.replace(/\D/g, '');
      if (cleaned !== el.value) el.value = cleaned;
    });
  }

  function initForm(form) {
    if (!form || form.dataset.validationInit) return;
    form.dataset.validationInit = '1';
    form.setAttribute('novalidate', 'novalidate');

    const fields = form.querySelectorAll('input, select, textarea');
    fields.forEach((el) => {
      if (el.hasAttribute('maxlength')) setupMaxLengthCounter(el);
      if (el.dataset.rule === 'digits' || el.dataset.rule === 'cedula' || el.dataset.numeric === 'true') {
        setupNumericOnly(el);
      }

      el.addEventListener('input', () => validateField(el));
      el.addEventListener('blur', () => validateField(el));
    });

    form.addEventListener('submit', (e) => {
      if (!validateForm(form)) {
        e.preventDefault();
        e.stopImmediatePropagation();
      }
    });
  }

  function validateForm(form) {
    const fields = Array.from(form.querySelectorAll('input, select, textarea'));
    const invalidFields = [];

    fields.forEach((el) => {
      if (!validateField(el)) {
        const group = getFieldContainer(el);
        const label = group.querySelector('label');
        const labelText = label
          ? label.textContent.replace(/\*/g, '').replace(/\d+\/\d+/g, '').trim()
          : el.name || 'Campo';
        invalidFields.push({ el, labelText });
      }
    });

    if (invalidFields.length > 0) {
      invalidFields[0].el.focus();
      const listHtml = invalidFields
        .slice(0, 5)
        .map((f) => `<li class="text-left">• <strong>${f.labelText}</strong></li>`)
        .join('');
      if (window.SystemAlerts) {
        window.SystemAlerts.warning(
          'Campos por corregir',
          `<p class="text-sm mb-2">Por favor complete o corrija los siguientes campos obligatorios:</p><ul class="text-xs space-y-1">${listHtml}</ul>`
        );
      }
      return false;
    }
    return true;
  }

  document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('form[data-validate="true"]').forEach(initForm);
  });

  window.SystemValidations = {
    initForm,
    validateForm,
    validateField,
    resetForm(form) {
      if (!form) return;
      form.querySelectorAll('input, select, textarea').forEach((el) => {
        el.classList.remove('input-field-error', 'input-field-valid');
        const group = getFieldContainer(el);
        const err = group.querySelector('.field-error-msg');
        if (err) {
          err.textContent = '';
          err.classList.add('hidden');
        }
      });
    },
  };
})();
