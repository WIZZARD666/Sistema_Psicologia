/**
 * Sistema de Psicología - Helpers de UI (Skeletons, Spinners, Modales, Tablas)
 */
(function () {
  window.SystemUI = {
    setButtonLoading(btn, isLoading, loadingText = 'Procesando...') {
      if (!btn) return;
      if (isLoading) {
        if (!btn.dataset.originalHtml) {
          btn.dataset.originalHtml = btn.innerHTML;
        }
        btn.disabled = true;
        btn.innerHTML = `
          <svg class="animate-spin h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
          </svg>
          <span>${loadingText}</span>
        `;
      } else {
        btn.disabled = false;
        if (btn.dataset.originalHtml) {
          btn.innerHTML = btn.dataset.originalHtml;
          delete btn.dataset.originalHtml;
        }
        if (window.lucide) window.lucide.createIcons();
      }
    },

    openModal(modalId) {
      const modal = document.getElementById(modalId);
      if (!modal) return;
      modal.classList.remove('hidden');
      modal.classList.add('flex');
      document.body.classList.add('overflow-hidden');
      if (window.lucide) window.lucide.createIcons();
    },

    closeModal(modalId) {
      const modal = document.getElementById(modalId);
      if (!modal) return;
      modal.classList.add('hidden');
      modal.classList.remove('flex');
      document.body.classList.remove('overflow-hidden');
    },

    showFormSkeleton(modalEl, delayMs = 260) {
      if (!modalEl) return Promise.resolve();
      const skel = modalEl.querySelector('[data-form-skeleton]');
      const body = modalEl.querySelector('[data-form-body]');
      if (!skel || !body) return Promise.resolve();
      skel.classList.remove('hidden');
      body.classList.add('hidden');
      return new Promise((resolve) => {
        setTimeout(() => {
          skel.classList.add('hidden');
          body.classList.remove('hidden');
          resolve();
        }, delayMs);
      });
    },

    revealTableFromSkeleton(skeletonId, containerId, delayMs = 320) {
      const skel = document.getElementById(skeletonId);
      const cont = document.getElementById(containerId);
      if (!cont) return;
      setTimeout(() => {
        if (skel) skel.classList.add('hidden');
        cont.classList.remove('hidden');
        if (window.lucide) window.lucide.createIcons();
      }, delayMs);
    },

    initDataTable(tableSelector, customOptions = {}) {
      const el = typeof tableSelector === 'string' ? document.querySelector(tableSelector) : tableSelector;
      if (!el || typeof simpleDatatables === 'undefined') return null;
      const perPage = parseInt(localStorage.getItem('sp_table_rows') || '10', 10);
      return new simpleDatatables.DataTable(el, {
        perPage: perPage,
        perPageSelect: [10, 25, 50],
        labels: {
          placeholder: 'Buscar registro...',
          perPage: 'registros por página',
          noRows: 'No se encontraron registros',
          info: 'Mostrando {start} a {end} de {rows} registros',
          noResults: 'Sin coincidencias para su búsqueda',
        },
        ...customOptions,
      });
    },
  };

  document.addEventListener('DOMContentLoaded', () => {
    // Cerrar modales con botón [data-modal-close] o clic fuera
    document.querySelectorAll('[data-modal-close]').forEach((btn) => {
      btn.addEventListener('click', () => {
        const target = btn.getAttribute('data-modal-close');
        if (target) window.SystemUI.closeModal(target);
      });
    });

    document.querySelectorAll('[data-modal-backdrop]').forEach((backdrop) => {
      backdrop.addEventListener('click', (e) => {
        if (e.target === backdrop) {
          window.SystemUI.closeModal(backdrop.id);
        }
      });
    });

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') {
        document.querySelectorAll('[data-modal-backdrop]:not(.hidden)').forEach((m) => {
          window.SystemUI.closeModal(m.id);
        });
      }
    });

    // Activar spinner automático en formularios con data-submit-spinner
    document.querySelectorAll('form[data-submit-spinner]').forEach((form) => {
      form.addEventListener('submit', () => {
        const btn = form.querySelector('button[type="submit"]');
        if (btn && (!form.dataset.validate || window.SystemValidations?.validateForm(form))) {
          window.SystemUI.setButtonLoading(btn, true, form.dataset.submitSpinner || 'Procesando...');
        }
      });
    });

    // Inicializar iconos Lucide
    if (window.lucide) {
      window.lucide.createIcons();
    }
  });
})();
