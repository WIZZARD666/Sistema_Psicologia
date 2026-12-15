/**
 * Sistema de Psicología - Motor Global de Alertas (SweetAlert2)
 */
(function () {
  function getThemeColors() {
    const isDark = document.documentElement.classList.contains('dark');
    return {
      background: isDark ? '#131E2E' : '#FFFFFF',
      color: isDark ? '#F1F5F9' : '#1E293B',
      confirmButtonColor: '#3F6D81',
      cancelButtonColor: isDark ? '#334155' : '#64748B',
    };
  }

  function ensureSwal() {
    if (typeof Swal === 'undefined') {
      console.warn('SweetAlert2 no está cargado.');
      return false;
    }
    return true;
  }

  window.SystemAlerts = {
    success(titulo, mensaje = '') {
      if (!ensureSwal()) return alert(`${titulo}\n${mensaje}`);
      const t = getThemeColors();
      return Swal.fire({
        icon: 'success',
        title: titulo,
        text: mensaje,
        background: t.background,
        color: t.color,
        confirmButtonColor: '#E0C323',
        confirmButtonText: '<span style="color:#0f172a;font-weight:600">Aceptar</span>',
        customClass: { popup: 'rounded-2xl border border-[#A7D0D8]/40' },
      });
    },

    error(titulo, mensaje = '') {
      if (!ensureSwal()) return alert(`${titulo}\n${mensaje}`);
      const t = getThemeColors();
      return Swal.fire({
        icon: 'error',
        title: titulo,
        text: mensaje,
        background: t.background,
        color: t.color,
        confirmButtonColor: '#E11D48',
        confirmButtonText: 'Entendido',
        customClass: { popup: 'rounded-2xl border border-rose-500/30' },
      });
    },

    warning(titulo, mensaje = '') {
      if (!ensureSwal()) return alert(`${titulo}\n${mensaje}`);
      const t = getThemeColors();
      return Swal.fire({
        icon: 'warning',
        title: titulo,
        html: mensaje,
        background: t.background,
        color: t.color,
        confirmButtonColor: '#E0C323',
        confirmButtonText: '<span style="color:#0f172a;font-weight:600">Revisar</span>',
        customClass: { popup: 'rounded-2xl border border-amber-500/30' },
      });
    },

    confirmDelete(entidad = 'este registro', onConfirm = null) {
      if (!ensureSwal()) {
        if (confirm(`¿Está seguro de eliminar ${entidad}?`) && typeof onConfirm === 'function') {
          onConfirm();
        }
        return Promise.resolve();
      }
      const t = getThemeColors();
      return Swal.fire({
        icon: 'warning',
        title: '¿Confirmar eliminación?',
        text: `Está a punto de eliminar ${entidad}. Esta acción no se puede deshacer.`,
        showCancelButton: true,
        background: t.background,
        color: t.color,
        confirmButtonColor: '#E11D48',
        cancelButtonColor: t.cancelButtonColor,
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar',
        reverseButtons: true,
        customClass: { popup: 'rounded-2xl border border-rose-500/30' },
      }).then((result) => {
        if (result.isConfirmed && typeof onConfirm === 'function') {
          onConfirm();
        }
        return result;
      });
    },

    toast(mensaje, icono = 'info') {
      if (!ensureSwal()) return;
      const t = getThemeColors();
      const Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 2800,
        timerProgressBar: true,
        background: t.background,
        color: t.color,
        didOpen: (toast) => {
          toast.addEventListener('mouseenter', Swal.stopTimer);
          toast.addEventListener('mouseleave', Swal.resumeTimer);
        },
      });
      return Toast.fire({ icon: icono, title: mensaje });
    },
  };
})();
