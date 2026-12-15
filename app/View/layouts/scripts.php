<script src="static/js/lucide.min.js"></script>
<script src="static/js/driver.js"></script>
<script src="https://cdn.jsdelivr.net/npm/simple-datatables@latest"></script>
<script src="static/js/alerts.js"></script>
<script src="static/js/validations.js"></script>
<script src="static/js/ui-helpers.js"></script>
<script src="static/js/tour.js"></script>

<script>
  (function () {
    const sidebar = document.getElementById('sidebar');
    const backdrop = document.getElementById('sidebar-backdrop');
    const shell = document.getElementById('main-shell');

    window.toggleMobileSidebar = function (open) {
      if (!sidebar || !backdrop) return;
      sidebar.classList.toggle('-translate-x-full', !open);
      backdrop.classList.toggle('hidden', !open);
    };

    window.toggleDesktopSidebar = function () {
      if (!sidebar || !shell) return;
      const collapsed = sidebar.classList.toggle('w-20');
      sidebar.classList.toggle('w-64', !collapsed);
      shell.classList.toggle('lg:pl-20', collapsed);
      shell.classList.toggle('lg:pl-64', !collapsed);
      document.querySelectorAll('.sidebar-label-text').forEach((el) => {
        el.classList.toggle('hidden', collapsed);
      });
    };

    const userBtn = document.getElementById('topbar-user-btn');
    const userMenu = document.getElementById('topbar-user-menu');
    if (userBtn && userMenu) {
      userBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        userMenu.classList.toggle('hidden');
      });
      document.addEventListener('click', (e) => {
        if (!userMenu.contains(e.target) && !userBtn.contains(e.target)) {
          userMenu.classList.add('hidden');
        }
      });
    }
  })();
</script>
