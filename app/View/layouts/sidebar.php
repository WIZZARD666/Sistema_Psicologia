<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$nivel = strtolower(trim($_SESSION['nivel'] ?? ''));
$paginaActual = $_GET['pagina'] ?? 'main';

$navItems = [];
if ($nivel === 'doctor') {
    $navItems = [
        ['pagina' => 'main', 'label' => 'Inicio', 'icon' => 'layout-dashboard'],
        ['pagina' => 'pacientes', 'label' => 'Pacientes', 'icon' => 'users'],
        ['pagina' => 'personal', 'label' => 'Personal', 'icon' => 'user-cog'],
        ['pagina' => 'cita', 'label' => 'Citas', 'icon' => 'calendar-days'],
        ['pagina' => 'test', 'label' => 'Test Psicológicos', 'icon' => 'clipboard-check'],
        ['pagina' => 'historial', 'label' => 'Historia Clínica', 'icon' => 'file-heart'],
        ['pagina' => 'tratamiento', 'label' => 'Tratamiento', 'icon' => 'pill'],
        ['pagina' => 'reportes', 'label' => 'Reportes Estadísticos', 'icon' => 'bar-chart-3'],
    ];
} elseif ($nivel === 'secretaria') {
    $navItems = [
        ['pagina' => 'main', 'label' => 'Inicio', 'icon' => 'layout-dashboard'],
        ['pagina' => 'pacientes', 'label' => 'Pacientes', 'icon' => 'users'],
        ['pagina' => 'cita', 'label' => 'Citas', 'icon' => 'calendar-days'],
        ['pagina' => 'historial', 'label' => 'Historia Clínica', 'icon' => 'file-heart'],
        ['pagina' => 'reportes', 'label' => 'Reportes Estadísticos', 'icon' => 'bar-chart-3'],
    ];
} else {
    $navItems = [
        ['pagina' => 'main', 'label' => 'Inicio', 'icon' => 'layout-dashboard'],
        ['pagina' => 'login', 'label' => 'Iniciar Sesión', 'icon' => 'log-in'],
    ];
}
?>

<!-- Backdrop móvil -->
<div id="sidebar-backdrop" class="fixed inset-0 z-40 bg-slate-950/50 backdrop-blur-xs hidden lg:hidden" onclick="window.toggleMobileSidebar(false)"></div>

<!-- Sidebar Azul Acero Profundo (#2B4257) -->
<aside id="sidebar" class="fixed inset-y-0 left-0 z-50 w-64 bg-[#2B4257] dark:bg-[#162231] text-slate-100 flex flex-col border-r border-[#3B5771] dark:border-slate-800 shadow-md transition-all duration-200 -translate-x-full lg:translate-x-0">
  <!-- Cabecera Institucional -->
  <div class="flex items-center justify-between gap-3 px-4 py-4 border-b border-white/12 dark:border-slate-800">
    <a href="?pagina=main" class="flex items-center gap-3 min-w-0">
      <div class="w-11 h-11 rounded-xl bg-white p-1.5 flex items-center justify-center shrink-0 shadow-xs ring-2 ring-[#75A5B8]/50">
        <img src="static/img/Logo3.png" alt="Logo Sala de Armas" class="w-full h-full object-contain">
      </div>
      <div class="sidebar-label-text min-w-0">
        <p class="text-base font-extrabold tracking-tight text-white leading-tight truncate">Sala de Armas</p>
        <p class="text-xs font-semibold text-[#ABCDDD] truncate">Jacinto Lara · Psicología</p>
      </div>
    </a>
    <button type="button" class="lg:hidden p-2 rounded-lg text-slate-200 hover:bg-white/10 cursor-pointer" onclick="window.toggleMobileSidebar(false)" aria-label="Cerrar menú">
      <i data-lucide="x" class="w-5 h-5"></i>
    </button>
  </div>

  <!-- Navegación -->
  <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-1.5">
    <p class="sidebar-label-text px-3 pb-1.5 text-xs font-bold uppercase tracking-wider text-[#A7D0D8]/85">
      Módulos del Sistema
    </p>
    <?php foreach ($navItems as $item):
      $isActive = ($paginaActual === $item['pagina']);
    ?>
      <a href="?pagina=<?= htmlspecialchars($item['pagina']) ?>"
         title="<?= htmlspecialchars($item['label']) ?>"
         class="group overflow-hidden flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-[15px] transition-all duration-150 <?= $isActive
           ? 'bg-white text-slate-900 font-bold shadow-xs border-l-4 border-[#E0C323]'
           : 'text-slate-200 hover:bg-white/10 hover:text-white font-semibold border-l-4 border-transparent' ?>">
        <i data-lucide="<?= htmlspecialchars($item['icon']) ?>" class="w-5 h-5 shrink-0 <?= $isActive ? 'text-[#2B4257]' : 'text-[#ABCDDD] group-hover:text-[#E0C323]' ?>"></i>
        <span class="sidebar-label-text truncate"><?= htmlspecialchars($item['label']) ?></span>
      </a>
    <?php endforeach; ?>
  </nav>

  <!-- Pie del Sidebar -->
  <?php if ($nivel !== ''): ?>
    <div class="p-3 border-t border-white/12 dark:border-slate-800 space-y-1.5">
      <a href="?pagina=profile"
         title="Perfil y Preferencias"
         class="group overflow-hidden flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-colors <?= $paginaActual === 'profile' ? 'bg-white text-slate-900 font-bold shadow-xs border-l-4 border-[#E0C323]' : 'text-slate-200 hover:bg-white/10 hover:text-white border-l-4 border-transparent' ?>">
        <i data-lucide="settings" class="w-5 h-5 shrink-0 <?= $paginaActual === 'profile' ? 'text-[#2B4257]' : 'text-[#ABCDDD] group-hover:text-white' ?>"></i>
        <span class="sidebar-label-text truncate">Perfil y Preferencias</span>
      </a>
      <a href="?pagina=logout"
         title="Cerrar Sesión"
         class="overflow-hidden flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-bold text-rose-200 hover:bg-rose-600 hover:text-white transition-colors border-l-4 border-transparent">
        <i data-lucide="log-out" class="w-5 h-5 shrink-0"></i>
        <span class="sidebar-label-text truncate">Cerrar Sesión</span>
      </a>
    </div>
  <?php endif; ?>
</aside>

<!-- Contenedor Principal -->
<div id="main-shell" class="flex-1 flex flex-col min-h-screen lg:pl-64 transition-all duration-200">
