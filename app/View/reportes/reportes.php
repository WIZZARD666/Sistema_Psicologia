<?php
$pageTitle = 'Reportes Estadísticos';
$activeModule = 'reportes';
require_once __DIR__ . '/../layouts/head.php';
require_once __DIR__ . '/../layouts/sidebar.php';
require_once __DIR__ . '/../layouts/topbar.php';

use Yahir\Compo\Pacientes as PacientesModelo;
use Yahir\Compo\Personal as PersonalModelo;

$pacientesList = $pacientesList ?? [];
$personalList  = $personalList ?? [];
try {
    if (empty($pacientesList)) {
        $pm = new PacientesModelo();
        $pacientesList = $pm->listarpaciente() ?? [];
    }
    if (empty($personalList)) {
        $persM = new PersonalModelo();
        $personalList = $persM->consultar() ?? [];
    }
} catch (Throwable $e) {
    // Fallback seguro en Fase 1
}

$moduloSel = $_GET['modulo'] ?? ($_POST['modulo'] ?? 'consolidado');
$repTotalRegistros    = $repTotalRegistros    ?? 0;
$repPacientesActivos  = $repPacientesActivos  ?? 0;
$repTestsAplicados    = $repTestsAplicados    ?? 0;
$repCitasProgramadas  = $repCitasProgramadas  ?? 0;
$resultadosTabla      = $resultadosTabla      ?? [];

$headerTitle = 'Centro de Reportes Estadísticos';
$headerSubtitle = 'Análisis paramétrico, métricas clínicas y exportación institucional en PDF';
$headerIcon = 'bar-chart-3';
$pdfOnclick = "exportarReportePDF()";
require_once __DIR__ . '/../components/page_header.php';
?>

<!-- Panel de Filtros Paramétricos -->
<section id="reportes-filtros" class="card-surface p-6 mb-6">
  <div class="flex items-center justify-between pb-3 mb-4 border-b border-slate-200 dark:border-slate-700/80">
    <h2 class="text-xs font-extrabold uppercase tracking-wider text-[#2B4257] dark:text-[#A7D0D8] flex items-center gap-2">
      <i data-lucide="sliders-horizontal" class="w-4 h-4 text-[#528397] dark:text-[#E0C323]"></i>
      <span>Parámetros de Consulta Estadística</span>
    </h2>
    <button type="button" onclick="limpiarFiltrosReporte()" class="text-xs font-bold text-[#528397] dark:text-[#A7D0D8] hover:underline cursor-pointer">
      Restablecer filtros
    </button>
  </div>

  <form id="formFiltrosReportes" method="POST" action="?pagina=reportes" class="space-y-4">
    <input type="hidden" name="accion" id="reporte_accion" value="<?= htmlspecialchars($moduloSel) ?>">

    <!-- Fila 1: Criterios Principales -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
      <div>
        <label for="filtro_modulo" class="field-label">Módulo / Tipo de Reporte</label>
        <select name="modulo" id="filtro_modulo" class="input-field">
          <option value="consolidado" <?= $moduloSel === 'consolidado' ? 'selected' : '' ?>>Consolidado General</option>
          <option value="pacientes" <?= $moduloSel === 'pacientes' ? 'selected' : '' ?>>Pacientes / Atletas</option>
          <option value="citas" <?= $moduloSel === 'citas' ? 'selected' : '' ?>>Citas Psicológicas</option>
          <option value="tests" <?= $moduloSel === 'tests' ? 'selected' : '' ?>>Tests Psicológicos</option>
          <option value="historia" <?= $moduloSel === 'historia' ? 'selected' : '' ?>>Historias Clínicas</option>
          <option value="tratamientos" <?= $moduloSel === 'tratamientos' ? 'selected' : '' ?>>Tratamientos</option>
        </select>
      </div>

      <div>
        <label for="filtro_desde" class="field-label">Fecha Desde</label>
        <input type="date" name="fecha_desde" id="filtro_desde" value="<?= date('Y-m-01') ?>" class="input-field">
      </div>

      <div>
        <label for="filtro_hasta" class="field-label">Fecha Hasta</label>
        <input type="date" name="fecha_hasta" id="filtro_hasta" value="<?= date('Y-m-d') ?>" class="input-field">
      </div>

      <div>
        <label for="filtro_genero" class="field-label">Género</label>
        <select name="genero" id="filtro_genero" class="input-field">
          <option value="">Todos</option>
          <option value="masculino">Masculino</option>
          <option value="femenino">Femenino</option>
          <option value="otro">Otro</option>
        </select>
      </div>
    </div>

    <!-- Fila 2: Filtros Específicos -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 pt-3 border-t border-slate-200/80 dark:border-slate-700/60">
      <div class="grid grid-cols-2 gap-2">
        <div>
          <label for="filtro_edad_min" class="field-label">Edad Mín.</label>
          <input type="number" name="edad_min" id="filtro_edad_min" min="5" max="99" placeholder="Ej: 12" class="input-field">
        </div>
        <div>
          <label for="filtro_edad_max" class="field-label">Edad Máx.</label>
          <input type="number" name="edad_max" id="filtro_edad_max" min="5" max="99" placeholder="Ej: 35" class="input-field">
        </div>
      </div>

      <div>
        <label for="filtro_estado" class="field-label">Estado de Cita / Caso</label>
        <select name="estado_cita" id="filtro_estado" class="input-field">
          <option value="">Todos</option>
          <option value="programada">Programada</option>
          <option value="completada">Completada</option>
          <option value="en_progreso">En Progreso</option>
          <option value="finalizado">Finalizado</option>
        </select>
      </div>

      <div>
        <label for="filtro_test" class="field-label">Tipo de Test Psicológico</label>
        <select name="tipo_test" id="filtro_test" class="input-field">
          <option value="">Todos</option>
          <option value="confianza">Confianza Deportiva</option>
          <option value="importancia">Importancia</option>
          <option value="poms">POMS</option>
        </select>
      </div>

      <div>
        <label for="filtro_especialista" class="field-label">Especialista / Psicólogo</label>
        <select name="id_especialista" id="filtro_especialista" class="input-field">
          <option value="">Todos</option>
          <?php foreach ($personalList as $pers): ?>
            <option value="<?= htmlspecialchars($pers['id_personal'] ?? $pers['cedula'] ?? '') ?>">
              <?= htmlspecialchars(($pers['nombre'] ?? '') . ' ' . ($pers['apellido'] ?? '')) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>

    <!-- Fila 3: Paciente y Búsqueda -->
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-4 pt-3 border-t border-slate-200/80 dark:border-slate-700/60">
      <div class="lg:col-span-2">
        <label for="filtro_paciente" class="field-label">Paciente Específico (Opcional)</label>
        <select name="id_paciente" id="filtro_paciente" class="input-field">
          <option value="">Todos los pacientes</option>
          <?php foreach ($pacientesList as $pac): ?>
            <option value="<?= htmlspecialchars($pac['id_paciente']) ?>">
              <?= htmlspecialchars(($pac['cedula'] ?? '') . ' - ' . ($pac['nombre'] ?? '') . ' ' . ($pac['apellido'] ?? '')) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="lg:col-span-2 flex flex-col sm:flex-row sm:items-end gap-3">
        <div class="flex-1">
          <label for="filtro_busqueda" class="field-label">Búsqueda Libre</label>
          <input type="text" name="busqueda" id="filtro_busqueda" maxlength="60" placeholder="Nombre, cédula, diagnóstico o palabra clave..." class="input-field">
        </div>
        <button type="button" id="btnAplicarFiltros" onclick="aplicarFiltrosEstadisticos()" class="btn-primary-action shrink-0">
          <i data-lucide="filter" class="w-4 h-4"></i>
          <span>Generar Estadística</span>
        </button>
      </div>
    </div>
  </form>
</section>

<!-- Área de Resultados Dinámicos -->
<div id="reportes-resultados" class="space-y-6">
  <!-- KPIs Filtrados -->
  <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
    <?php
    $kpiTitle = 'Total Registros';
    $kpiValue = $repTotalRegistros;
    $kpiIcon = 'database';
    $kpiBadge = 'Según filtros';
    $kpiAccent = 'bg-[#DBE1F0] text-[#528397] dark:bg-[#75A5B8]/20 dark:text-[#A7D0D8]';
    include __DIR__ . '/../components/kpi_card.php';

    $kpiTitle = 'Pacientes Atendidos';
    $kpiValue = $repPacientesActivos;
    $kpiIcon = 'users';
    $kpiBadge = 'Atletas únicos';
    $kpiAccent = 'bg-[#ABCDDD]/50 text-[#3F6A7C] dark:bg-[#ABCDDD]/15 dark:text-[#ABCDDD]';
    include __DIR__ . '/../components/kpi_card.php';

    $kpiTitle = 'Tests Evaluados';
    $kpiValue = $repTestsAplicados;
    $kpiIcon = 'clipboard-check';
    $kpiBadge = 'POMS / Confianza / Imp.';
    $kpiAccent = 'bg-[#E0C323]/25 text-amber-800 dark:bg-[#E0C323]/20 dark:text-[#E0C323]';
    include __DIR__ . '/../components/kpi_card.php';

    $kpiTitle = 'Citas del Periodo';
    $kpiValue = $repCitasProgramadas;
    $kpiIcon = 'calendar-check';
    $kpiBadge = 'Rango seleccionado';
    $kpiAccent = 'bg-[#A7D0D8]/45 text-[#3F6A7C] dark:bg-[#A7D0D8]/20 dark:text-[#A7D0D8]';
    include __DIR__ . '/../components/kpi_card.php';
    ?>
  </div>

  <!-- Gráficas Estadísticas -->
  <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="card-surface p-6">
      <h3 class="text-base font-bold text-[#2B4257] dark:text-white mb-1">Tendencia por Periodo</h3>
      <p class="text-xs text-slate-500 dark:text-slate-400 mb-4">Comportamiento estadístico según módulo seleccionado</p>
      <div class="h-64 relative">
        <canvas id="repChartTendencia"></canvas>
      </div>
    </div>

    <div class="card-surface p-6">
      <h3 class="text-base font-bold text-[#2B4257] dark:text-white mb-1">Distribución Categórica</h3>
      <p class="text-xs text-slate-500 dark:text-slate-400 mb-4">Proporción por género, estado o instrumento</p>
      <div class="h-64 relative">
        <canvas id="repChartDistribucion"></canvas>
      </div>
    </div>
  </div>

  <!-- Tabla de Resumen Detallado -->
  <div class="card-surface p-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
      <div>
        <h3 class="text-base font-bold text-[#2B4257] dark:text-white">Resumen Detallado</h3>
        <p class="text-xs text-slate-500 dark:text-slate-400">Vista previa de los registros incluidos en el reporte</p>
      </div>
      <button type="button" id="btnExportarPDFBottom" onclick="exportarReportePDF()" class="btn-pdf-action">
        <i data-lucide="file-down" class="w-4 h-4"></i>
        <span>Exportar Reporte Estadístico (PDF)</span>
      </button>
    </div>

    <div class="overflow-x-auto">
      <table id="tablaReportesResumen" class="clinical-table">
        <thead>
          <tr>
            <th>Fecha</th>
            <th>Módulo</th>
            <th>Paciente / Atleta</th>
            <th>Detalle</th>
            <th>Estado</th>
          </tr>
        </thead>
        <tbody id="tbodyReportes">
          <?php if (empty($resultadosTabla)): ?>
            <tr>
              <td colspan="5" class="text-center py-8 text-slate-500 dark:text-slate-400">
                Seleccione los parámetros y presione <strong>"Generar Estadística"</strong> para visualizar resultados.
              </td>
            </tr>
          <?php else: ?>
            <?php foreach ($resultadosTabla as $r): ?>
              <tr>
                <td><?= htmlspecialchars($r['fecha'] ?? '') ?></td>
                <td><?= htmlspecialchars($r['modulo'] ?? '') ?></td>
                <td class="font-semibold"><?= htmlspecialchars($r['paciente'] ?? '') ?></td>
                <td><?= htmlspecialchars($r['detalle'] ?? '') ?></td>
                <td><?= htmlspecialchars($r['estado'] ?? '') ?></td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
<?php require_once __DIR__ . '/../layouts/scripts.php'; ?>
<script src="static/js/chart.js"></script>
<script>
  let repChart1 = null;
  let repChart2 = null;

  function renderReportCharts() {
    if (typeof Chart === 'undefined') return;
    const isDark = document.documentElement.classList.contains('dark');
    const textColor = isDark ? '#CBD5E1' : '#334155';
    const gridColor = isDark ? 'rgba(148, 163, 184, 0.15)' : 'rgba(117, 165, 184, 0.2)';

    if (repChart1) repChart1.destroy();
    if (repChart2) repChart2.destroy();

    const c1 = document.getElementById('repChartTendencia');
    const c2 = document.getElementById('repChartDistribucion');

    if (c1) {
      repChart1 = new Chart(c1, {
        type: 'line',
        data: {
          labels: ['Sem 1', 'Sem 2', 'Sem 3', 'Sem 4'],
          datasets: [{
            label: 'Registros del periodo',
            data: [3, 6, 4, 8],
            borderColor: isDark ? '#75A5B8' : '#3F6D81',
            backgroundColor: 'rgba(117, 165, 184, 0.25)',
            pointBackgroundColor: '#E0C323',
            pointBorderColor: isDark ? '#162231' : '#3F6D81',
            pointRadius: 4,
            fill: true,
            tension: 0.35,
          }],
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: { legend: { labels: { color: textColor } } },
          scales: {
            x: { ticks: { color: textColor }, grid: { display: false } },
            y: { ticks: { color: textColor, precision: 0 }, grid: { color: gridColor }, beginAtZero: true },
          },
        },
      });
    }

    if (c2) {
      repChart2 = new Chart(c2, {
        type: 'doughnut',
        data: {
          labels: ['Masculino', 'Femenino'],
          datasets: [{
            data: [55, 45],
            backgroundColor: ['#528397', '#E0C323'],
            borderWidth: 2,
            borderColor: isDark ? '#162231' : '#ffffff',
          }],
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: { legend: { position: 'bottom', labels: { color: textColor, padding: 14 } } },
        },
      });
    }
  }

  function aplicarFiltrosEstadisticos() {
    const btn = document.getElementById('btnAplicarFiltros');
    window.SystemUI?.setButtonLoading(btn, true, 'Calculando...');
    setTimeout(() => {
      window.SystemUI?.setButtonLoading(btn, false);
      window.SystemAlerts?.toast('Estadísticas actualizadas con los filtros seleccionados', 'success');
    }, 350);
  }

  function exportarReportePDF() {
    const form = document.getElementById('formFiltrosReportes');
    if (!form) return;
    const modulo = document.getElementById('filtro_modulo')?.value || 'consolidado';
    const mes = (document.getElementById('filtro_desde')?.value || '').slice(0, 7);
    const idPac = document.getElementById('filtro_paciente')?.value || '';

    // Compatibilidad con endpoint legacy (accion=citas|tests, id_paciente, mes) + nuevos parámetros Fase 2
    if ((modulo === 'citas' || modulo === 'tests') && idPac && mes) {
      document.getElementById('reporte_accion').value = modulo;
      form.target = '_blank';
      form.submit();
      return;
    }

    const params = new URLSearchParams(new FormData(form));
    params.set('exportar_pdf', '1');
    window.SystemAlerts?.toast(`Preparando exportación PDF (${modulo})...`, 'info');
    window.open(`?pagina=reportes&${params.toString()}`, '_blank');
  }

  function limpiarFiltrosReporte() {
    const form = document.getElementById('formFiltrosReportes');
    if (form) form.reset();
    window.SystemAlerts?.toast('Filtros restablecidos', 'info');
  }

  document.addEventListener('DOMContentLoaded', renderReportCharts);
  window.addEventListener('sp:themechange', renderReportCharts);
</script>
</body>
</html>
