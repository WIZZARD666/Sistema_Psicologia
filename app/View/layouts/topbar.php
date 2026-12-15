<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$datosTop = $_SESSION['datos_personal'] ?? [];
$rolTopRaw = strtolower(trim($datosTop['rol'] ?? ($_SESSION['nivel'] ?? 'usuario')));
$generoTopRaw = strtolower(trim($datosTop['genero'] ?? ($datosTop['sexo'] ?? '')));

if ($rolTopRaw === 'doctora' || ($rolTopRaw === 'doctor' && in_array($generoTopRaw, ['femenino', 'f', 'mujer'], true))) {
    $prefijoTop = 'Dra.';
} elseif ($rolTopRaw === 'doctor') {
    $prefijoTop = 'Dr.';
} elseif ($rolTopRaw === 'secretaria') {
    $prefijoTop = 'Licda.';
} else {
    $prefijoTop = '';
}

$nombreTop = trim(($datosTop['nombre'] ?? '') . ' ' . ($datosTop['apellido'] ?? ''));
if ($nombreTop === '') {
    $nombreTop = $_SESSION['usu'] ?? 'Usuario';
}
$nombreTop = mb_convert_case($nombreTop, MB_CASE_TITLE, 'UTF-8');
$nombreCompletoTop = trim($prefijoTop . ' ' . $nombreTop);
$rolEtiquetaTop = mb_convert_case($rolTopRaw, MB_CASE_TITLE, 'UTF-8');

$partesNombre = preg_split('/\s+/', $nombreTop);
$inicialesTop = strtoupper(
    mb_substr($partesNombre[0] ?? 'U', 0, 1, 'UTF-8') .
    mb_substr($partesNombre[1] ?? '', 0, 1, 'UTF-8')
);
?>

<header class="sticky top-0 z-30 bg-white/95 dark:bg-[#162231]/95 backdrop-blur-md border-b border-[#A7D0D8]/50 dark:border-slate-800 px-4 sm:px-6 py-2">
  <div class="flex items-center justify-between gap-4">
    <!-- Izquierda: Botón colapsar sidebar + Breadcrumb -->
    <div class="flex items-center gap-3.5 min-w-0">
      <button type="button"
              onclick="window.innerWidth >= 1024 ? window.toggleDesktopSidebar?.() : window.toggleMobileSidebar?.(true)"
              class="w-10 h-10 rounded-xl bg-[#DBE1F0]/75 dark:bg-slate-800 hover:bg-[#ABCDDD] dark:hover:bg-slate-700 text-[#2B4257] dark:text-slate-200 flex items-center justify-center transition-colors cursor-pointer shrink-0"
              title="Mostrar / Ocultar menú">
        <i data-lucide="panel-left" class="w-5 h-5"></i>
      </button>

      <div class="flex items-center gap-2 text-sm sm:text-base min-w-0">
        <span class="hidden sm:inline font-medium text-slate-400 dark:text-slate-500">Sistema</span>
        <i data-lucide="chevron-right" class="hidden sm:inline w-4 h-4 text-slate-400 shrink-0"></i>
        <span class="font-extrabold text-[#2B4257] dark:text-white truncate">
          <?= htmlspecialchars($pageTitle ?? 'Panel de Control') ?>
        </span>
      </div>
    </div>

    <!-- Derecha: Centro de Ayuda + Modo Oscuro + Perfil de Usuario -->
    <div class="flex items-center gap-2.5 sm:gap-3 shrink-0">
      <!-- Botón Ayuda / Tour Guiado -->
      <button type="button"
              onclick="window.SystemUI?.openModal('helpCenterModal')"
              class="h-10 px-3 sm:px-3.5 rounded-xl bg-[#DBE1F0]/75 dark:bg-slate-800 hover:bg-[#ABCDDD] dark:hover:bg-slate-700 text-[#2B4257] dark:text-slate-200 font-semibold text-sm inline-flex items-center gap-2 transition-colors cursor-pointer"
              title="Centro de Ayuda y Visita Guiada">
        <i data-lucide="help-circle" class="w-5 h-5 text-[#528397] dark:text-[#A7D0D8]"></i>
        <span class="hidden md:inline">Ayuda</span>
      </button>

      <!-- Botón Modo Oscuro / Claro -->
      <button type="button"
              id="theme-toggle-btn"
              onclick="window.SystemTheme?.toggle()"
              class="w-10 h-10 rounded-xl bg-[#DBE1F0]/75 dark:bg-slate-800 hover:bg-[#ABCDDD] dark:hover:bg-slate-700 text-[#2B4257] dark:text-[#E0C323] flex items-center justify-center transition-colors cursor-pointer"
              title="Cambiar tema claro / oscuro">
        <i data-lucide="moon" class="w-5 h-5 dark:hidden"></i>
        <i data-lucide="sun" class="w-5 h-5 hidden dark:inline"></i>
      </button>

      <!-- Menú Desplegable de Perfil -->
      <div class="relative" id="topbar-user-menu">
        <button type="button"
                onclick="document.getElementById('topbar-user-dropdown').classList.toggle('hidden')"
                class="flex items-center gap-3 pl-2 pr-3 py-1.5 rounded-xl bg-[#EEF3F9] dark:bg-slate-800/90 hover:bg-[#DBE1F0]/80 dark:hover:bg-slate-700 border border-[#A7D0D8]/60 dark:border-slate-700 transition-colors cursor-pointer">
          <div class="w-10 h-10 rounded-xl bg-[#528397] text-white font-extrabold text-sm flex items-center justify-center shadow-xs shrink-0">
            <?= htmlspecialchars($inicialesTop) ?>
          </div>
          <div class="text-left hidden sm:block leading-tight">
            <p class="text-sm font-bold text-[#2B4257] dark:text-white"><?= htmlspecialchars($nombreCompletoTop) ?></p>
            <p class="text-xs font-semibold text-[#528397] dark:text-[#A7D0D8]"><?= htmlspecialchars($rolEtiquetaTop) ?></p>
          </div>
          <i data-lucide="chevron-down" class="w-4 h-4 text-slate-500 dark:text-slate-400"></i>
        </button>

        <!-- Dropdown -->
        <div id="topbar-user-dropdown" class="hidden absolute right-0 mt-2 w-64 rounded-2xl bg-white dark:bg-[#162231] border border-[#A7D0D8]/70 dark:border-slate-700 shadow-xl py-2 z-50">
          <div class="px-4 py-2.5 border-b border-slate-200 dark:border-slate-700/70">
            <p class="text-sm font-bold text-[#2B4257] dark:text-white truncate"><?= htmlspecialchars($nombreCompletoTop) ?></p>
            <p class="text-xs text-slate-500 dark:text-slate-400">Rol: <?= htmlspecialchars($rolEtiquetaTop) ?></p>
          </div>
          <div class="p-1.5 space-y-1">
            <a href="?pagina=profile" class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-sm font-semibold text-slate-700 dark:text-slate-200 hover:bg-[#DBE1F0]/70 dark:hover:bg-slate-800 transition-colors">
              <i data-lucide="user-cog" class="w-4 h-4 text-[#528397] dark:text-[#A7D0D8]"></i>
              <span>Perfil y Preferencias</span>
            </a>
            <button type="button" onclick="document.getElementById('topbar-user-dropdown').classList.add('hidden'); window.SystemUI?.openModal('helpCenterModal');" class="w-full flex items-center gap-2.5 px-3 py-2 rounded-xl text-sm font-semibold text-slate-700 dark:text-slate-200 hover:bg-[#DBE1F0]/70 dark:hover:bg-slate-800 transition-colors cursor-pointer">
              <i data-lucide="compass" class="w-4 h-4 text-[#E0C323]"></i>
              <span>Tour Guiado del Módulo</span>
            </button>
            <div class="border-t border-slate-200 dark:border-slate-700/70 my-1"></div>
            <a href="?pagina=logout" class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-sm font-bold text-rose-600 dark:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-950/40 transition-colors">
              <i data-lucide="log-out" class="w-4 h-4"></i>
              <span>Cerrar Sesión</span>
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</header>

<script>
  document.addEventListener('click', function (e) {
    const wrapper = document.getElementById('topbar-user-menu');
    const dropdown = document.getElementById('topbar-user-dropdown');
    if (wrapper && dropdown && !wrapper.contains(e.target)) {
      dropdown.classList.add('hidden');
    }
  });
</script>

<!-- Contenido Principal -->
<main class="flex-1 p-4 sm:p-6">
