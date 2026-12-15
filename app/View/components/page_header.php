<?php
/**
 * Componente: Cabecera estándar de módulo con barra de acciones
 * Variables: $headerTitle, $headerSubtitle, $headerIcon, $primaryBtnText, $primaryBtnOnclick, $primaryBtnId, $pdfHref, $pdfOnclick
 */
$headerTitle = $headerTitle ?? 'Módulo';
$headerSubtitle = $headerSubtitle ?? '';
$headerIcon = $headerIcon ?? 'folder';
?>
<div class="card-surface p-5 mb-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
  <div class="flex items-center gap-3.5 min-w-0">
    <div class="w-12 h-12 rounded-2xl bg-[#1B3B4B] dark:bg-[#75A5B8]/20 text-[#E0C323] dark:text-[#E0C323] flex items-center justify-center shrink-0 shadow-xs">
      <i data-lucide="<?= htmlspecialchars($headerIcon) ?>" class="w-6 h-6"></i>
    </div>
    <div class="min-w-0">
      <h1 class="text-xl sm:text-2xl font-extrabold text-[#1B3B4B] dark:text-white tracking-tight truncate"><?= htmlspecialchars($headerTitle) ?></h1>
      <?php if ($headerSubtitle !== ''): ?>
        <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-0.5"><?= htmlspecialchars($headerSubtitle) ?></p>
      <?php endif; ?>
    </div>
  </div>

  <div id="page-header-actions" class="flex flex-wrap items-center gap-2.5 shrink-0">
    <?php if (!empty($primaryBtnText)): ?>
      <button type="button"
              id="<?= htmlspecialchars($primaryBtnId ?? 'btn-incluir-principal') ?>"
              <?php if (!empty($primaryBtnOnclick)): ?>onclick="<?= htmlspecialchars($primaryBtnOnclick) ?>"<?php endif; ?>
              class="btn-primary-action">
        <i data-lucide="plus" class="w-4 h-4"></i>
        <span><?= htmlspecialchars($primaryBtnText) ?></span>
      </button>
    <?php endif; ?>

    <?php if (!empty($pdfHref)): ?>
      <a href="<?= htmlspecialchars($pdfHref) ?>" target="_blank" class="btn-pdf-action">
        <i data-lucide="file-down" class="w-4 h-4"></i>
        <span>Reporte PDF</span>
      </a>
    <?php elseif (!empty($pdfOnclick)): ?>
      <button type="button" onclick="<?= htmlspecialchars($pdfOnclick) ?>" class="btn-pdf-action">
        <i data-lucide="file-down" class="w-4 h-4"></i>
        <span>Reporte PDF</span>
      </button>
    <?php endif; ?>
  </div>
</div>
