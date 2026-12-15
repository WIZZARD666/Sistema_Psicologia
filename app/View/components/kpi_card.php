<div class="card-surface p-5 flex items-center justify-between gap-4 hover:border-[#75A5B8] transition-all">
  <div class="min-w-0">
    <p class="text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 truncate">
      <?= htmlspecialchars($kpiTitle ?? 'Métrica') ?>
    </p>
    <p class="text-3xl font-extrabold text-slate-800 dark:text-white mt-1.5 leading-none">
      <?= htmlspecialchars((string)($kpiValue ?? 0)) ?>
    </p>
    <p class="text-xs font-medium text-slate-500 dark:text-slate-400 mt-2 truncate">
      <?= htmlspecialchars($kpiBadge ?? '') ?>
    </p>
  </div>
  <div class="w-12 h-12 rounded-2xl flex items-center justify-center shrink-0 <?= $kpiAccent ?? 'bg-[#DBE1F0] text-[#528397]' ?>">
    <i data-lucide="<?= htmlspecialchars($kpiIcon ?? 'activity') ?>" class="w-6 h-6"></i>
  </div>
</div>
