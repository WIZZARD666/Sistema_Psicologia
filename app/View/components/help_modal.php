<?php
$modulosTour = [
  ['id' => 'main', 'nombre' => 'Inicio / Dashboard', 'icon' => 'layout-dashboard'],
  ['id' => 'pacientes', 'nombre' => 'Pacientes / Atletas', 'icon' => 'users'],
  ['id' => 'personal', 'nombre' => 'Personal', 'icon' => 'user-cog'],
  ['id' => 'cita', 'nombre' => 'Agenda de Citas', 'icon' => 'calendar-days'],
  ['id' => 'test', 'nombre' => 'Test Psicológicos', 'icon' => 'clipboard-check'],
  ['id' => 'historial', 'nombre' => 'Historia Clínica', 'icon' => 'file-heart'],
  ['id' => 'tratamiento', 'nombre' => 'Tratamientos', 'icon' => 'pill'],
  ['id' => 'reportes', 'nombre' => 'Reportes Estadísticos', 'icon' => 'bar-chart-3'],
  ['id' => 'profile', 'nombre' => 'Perfil y Preferencias', 'icon' => 'settings'],
];
?>
<div id="helpCenterModal" data-modal-backdrop class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/60 backdrop-blur-xs p-4">
  <div class="w-full max-w-2xl rounded-2xl bg-white dark:bg-[#131E2E] border border-[#A7D0D8]/50 dark:border-slate-700 shadow-2xl overflow-hidden">
    <!-- Cabecera Institucional -->
    <div class="bg-[#1B3B4B] dark:bg-[#112836] px-6 py-4 flex items-center justify-between text-white">
      <div class="flex items-center gap-3">
        <div class="w-10 h-10 rounded-xl bg-[#E0C323]/20 text-[#E0C323] flex items-center justify-center">
          <i data-lucide="compass" class="w-5 h-5"></i>
        </div>
        <div>
          <h3 class="text-base font-bold">Centro de Ayuda y Visita Guiada</h3>
          <p class="text-xs text-[#A7D0D8]">Recorridos interactivos paso a paso por módulo</p>
        </div>
      </div>
      <button type="button" data-modal-close="helpCenterModal" class="p-1.5 rounded-lg text-slate-300 hover:bg-white/10 cursor-pointer">
        <i data-lucide="x" class="w-5 h-5"></i>
      </button>
    </div>

    <!-- Cuerpo -->
    <div class="p-6 space-y-5 max-h-[75vh] overflow-y-auto">
      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 p-4 rounded-xl bg-[#DBE1F0]/50 dark:bg-slate-800/70 border border-[#A7D0D8]/50 dark:border-slate-700">
        <div>
          <p class="text-sm font-bold text-[#1B3B4B] dark:text-white">¿Necesita orientación en esta pantalla?</p>
          <p class="text-xs text-slate-600 dark:text-slate-300 mt-0.5">Inicie el recorrido interactivo del módulo actual.</p>
        </div>
        <button type="button" onclick="window.SystemUI.closeModal('helpCenterModal'); window.SystemTour.start();" class="btn-primary-action shrink-0">
          <i data-lucide="play" class="w-4 h-4"></i>
          <span>Iniciar Tour Actual</span>
        </button>
      </div>

      <div>
        <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-3">
          Explorar Visita Guiada de Otros Módulos
        </p>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2.5">
          <?php foreach ($modulosTour as $m): ?>
            <button type="button"
                    onclick="window.SystemTour.goAndTour('<?= htmlspecialchars($m['id']) ?>')"
                    class="flex items-center gap-2.5 p-3 rounded-xl border border-slate-200 dark:border-slate-700 hover:border-[#75A5B8] hover:bg-[#DBE1F0]/40 dark:hover:bg-slate-800 text-left transition-all cursor-pointer">
              <i data-lucide="<?= htmlspecialchars($m['icon']) ?>" class="w-4 h-4 text-[#75A5B8] shrink-0"></i>
              <span class="text-xs font-semibold text-slate-700 dark:text-slate-200 truncate"><?= htmlspecialchars($m['nombre']) ?></span>
            </button>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="flex items-center justify-between pt-3 border-t border-slate-200 dark:border-slate-700/70 text-xs text-slate-500 dark:text-slate-400">
        <span>¿Desea consultar el manual de usuario completo?</span>
        <a href="static/img/Manual.pdf" target="_blank" class="inline-flex items-center gap-1.5 font-semibold text-[#1B3B4B] dark:text-[#A7D0D8] hover:underline">
          <i data-lucide="book-open" class="w-4 h-4"></i>
          <span>Abrir Manual PDF</span>
        </a>
      </div>
    </div>
  </div>
</div>
