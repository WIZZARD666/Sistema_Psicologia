<?php
/**
 * Componente: Skeleton animado para modales/formularios al cargar datos
 */
?>
<div data-form-skeleton class="hidden p-6 space-y-4 animate-pulse">
  <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <?php for ($i = 0; $i < 6; $i++): ?>
      <div class="space-y-2">
        <div class="h-3 w-28 rounded bg-slate-200 dark:bg-slate-700"></div>
        <div class="h-10 w-full rounded-xl bg-slate-200 dark:bg-slate-700/70"></div>
      </div>
    <?php endfor; ?>
  </div>
</div>
