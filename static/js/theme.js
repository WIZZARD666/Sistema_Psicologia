/**
 * Sistema de Psicología - Gestión de Tema (Claro / Oscuro)
 */
(function () {
  const STORAGE_KEY = 'sp_theme';

  function getPreferredTheme() {
    const saved = localStorage.getItem(STORAGE_KEY);
    if (saved === 'dark' || saved === 'light') return saved;
    return window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches
      ? 'dark'
      : 'light';
  }

  function applyTheme(theme) {
    const root = document.documentElement;
    if (theme === 'dark') {
      root.classList.add('dark');
    } else {
      root.classList.remove('dark');
    }
    localStorage.setItem(STORAGE_KEY, theme);
    syncThemeUI(theme);
    window.dispatchEvent(new CustomEvent('sp:themechange', { detail: { theme } }));
  }

  function syncThemeUI(theme) {
    const isDark = theme === 'dark';
    document.querySelectorAll('[data-theme-icon="sun"]').forEach((el) => {
      el.classList.toggle('hidden', !isDark);
    });
    document.querySelectorAll('[data-theme-icon="moon"]').forEach((el) => {
      el.classList.toggle('hidden', isDark);
    });
    document.querySelectorAll('[data-theme-switch]').forEach((el) => {
      if (el.type === 'checkbox') el.checked = isDark;
    });
  }

  function toggleTheme() {
    const isDark = document.documentElement.classList.contains('dark');
    applyTheme(isDark ? 'light' : 'dark');
  }

  // Aplicar inmediatamente antes del render completo
  applyTheme(getPreferredTheme());

  document.addEventListener('DOMContentLoaded', () => {
    syncThemeUI(getPreferredTheme());

    document.querySelectorAll('[data-theme-toggle]').forEach((btn) => {
      btn.addEventListener('click', toggleTheme);
    });

    document.querySelectorAll('[data-theme-switch]').forEach((sw) => {
      sw.addEventListener('change', (e) => {
        applyTheme(e.target.checked ? 'dark' : 'light');
      });
    });
  });

  window.SystemTheme = {
    get: () => (document.documentElement.classList.contains('dark') ? 'dark' : 'light'),
    set: applyTheme,
    toggle: toggleTheme,
  };
})();
