<?php
/**
 * Componente: Skeleton animado para tablas
 * Variables opcionales: $skeletonId (default 'table-skeleton'), $skeletonRows (default 5)
 */
$skeletonId = $skeletonId ?? 'table-skeleton';
$skeletonRows = $skeletonRows ?? 5;
?>
<div id="<?= htmlspecialchars($skeletonId) ?>" class="card-surface p-5 space-y-4 animate-pulse">
  <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
    <div class="h-9 w-56 rounded-xl bg-slate-200 dark:bg-slate-700/70"></div>
    <div class="h-9 w-36 rounded-xl bg-slate-200 dark:bg-slate-700/70"></div>
  </div>
  <div class="space-y-2.5 pt-2">
    <div class="h-10 w-full rounded-xl bg-[#1B3B4B]/20 dark:bg-slate-700"></div>
    <?php for ($i = 0; $i < $skeletonRows; $i++): ?>
      <div class="grid grid-cols-5 gap-3 py-2">
        <div class="h-4 rounded bg-slate-200 dark:bg-slate-700/60"></div>
        <div class="h-4 rounded bg-slate-200 dark:bg-slate-700/60"></div>
        <div class="h-4 rounded bg-slate-200 dark:bg-slate-700/60"></div>
        <div class="h-4 rounded bg-slate-200 dark:bg-slate-700/60"></div>
        <div class="h-4 rounded bg-slate-200 dark:bg-slate-700/60"></div>
      </div>
    <?php endfor; ?>
  </div>
</div>
