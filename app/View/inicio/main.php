<?php
$pageTitle = 'Panel de Inicio';
$activeModule = 'main';
require_once __DIR__ . '/../layouts/head.php';
require_once __DIR__ . '/../layouts/sidebar.php';
require_once __DIR__ . '/../layouts/topbar.php';

$datos = $_SESSION['datos_personal'] ?? [];
$rolRaw = strtolower(trim($datos['rol'] ?? ($_SESSION['nivel'] ?? '')));
$generoRaw = strtolower(trim($datos['genero'] ?? ($datos['sexo'] ?? '')));
$esFemenino = in_array($generoRaw, ['f', 'femenino', 'mujer', 'female'], true);

if ($rolRaw === 'doctor' || $rolRaw === 'doctora') {
    $prefijo = ($rolRaw === 'doctora' || $esFemenino) ? 'Dra.' : 'Dr.';
} elseif ($rolRaw === 'secretaria' || $rolRaw === 'secretario') {
    $prefijo = ($rolRaw === 'secretario' && !$esFemenino) ? 'Licdo.' : 'Licda.';
} else {
    $prefijo = '';
}

$nombreMostrar = trim(($datos['nombre'] ?? '') . ' ' . ($datos['apellido'] ?? ''));
if ($nombreMostrar === '') $nombreMostrar = $_SESSION['usu'] ?? 'Especialista';
$nombreFormateado = mb_convert_case($nombreMostrar, MB_CASE_TITLE, 'UTF-8');
$saludoProfesional = trim($prefijo . ' ' . $nombreFormateado);

// Variables KPI con respaldo seguro para Fase 1 (se conectarán en Fase 2)
$kpiPacientes   = $kpiPacientes   ?? ($totalPacientes ?? 0);
$kpiHistorias   = $kpiHistorias   ?? ($totalHistorias ?? 0);
$kpiTests       = $kpiTests       ?? ($totalTests ?? 0);
$kpiCitas       = $kpiCitas       ?? ($totalCitas ?? 0);
$proximasCitas  = $proximasCitas  ?? [];
$chartCitasMes  = $chartCitasMes  ?? ['labels' => ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun'], 'data' => [4, 7, 5, 9, 12, 8]];
$chartTestsDist = $chartTestsDist ?? ['labels' => ['Confianza', 'Importancia', 'POMS'], 'data' => [12, 8, 6]];
?>

<!-- Cabecera Ejecutiva Luminosa -->
<div class="card-surface p-5 mb-5 bg-gradient-to-r from-[#DBE1F0]/80 via-white to-[#ABCDDD]/45 dark:from-[#162231] dark:via-[#162231] dark:to-[#223447] border-l-4 border-l-[#E0C323]">
  <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
    <div>
      <p class="text-xs font-bold uppercase tracking-wider text-[#528397] dark:text-[#A7D0D8] flex items-center gap-1.5">
        <i data-lucide="brain" class="w-4 h-4 text-[#528397] dark:text-[#E0C323]"></i>
        <span>Departamento de Psicología Deportiva · Sala de Armas Jacinto Lara</span>
      </p>
      <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-800 dark:text-white tracking-tight mt-1">
        ¡Hola, <span class="text-[#528397] dark:text-[#E0C323]"><?= htmlspecialchars($saludoProfesional) ?></span>!
      </h1>
    </div>
    <div class="flex flex-wrap gap-2.5 shrink-0">
      <a href="?pagina=pacientes" class="btn-primary-action">
        <i data-lucide="user-plus" class="w-4 h-4"></i>
        <span>Nuevo Paciente</span>
      </a>
      <a href="?pagina=cita" class="btn-pdf-action">
        <i data-lucide="calendar-plus" class="w-4 h-4"></i>
        <span>Agendar Cita</span>
      </a>
    </div>
  </div>
</div>

<!-- 4 Tarjetas KPI Estadísticas -->
<section id="dashboard-kpis" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-5">
  <?php
  $kpiTitle = 'Pacientes / Atletas';
  $kpiValue = $kpiPacientes;
  $kpiIcon = 'users';
  $kpiBadge = 'Registrados activos';
  $kpiAccent = 'bg-[#DBE1F0] text-[#528397] dark:bg-[#75A5B8]/20 dark:text-[#A7D0D8]';
  include __DIR__ . '/../components/kpi_card.php';

  $kpiTitle = 'Historias Clínicas';
  $kpiValue = $kpiHistorias;
  $kpiIcon = 'file-heart';
  $kpiBadge = 'Expedientes activos';
  $kpiAccent = 'bg-[#ABCDDD]/50 text-[#3F6A7C] dark:bg-[#ABCDDD]/15 dark:text-[#ABCDDD]';
  include __DIR__ . '/../components/kpi_card.php';

  $kpiTitle = 'Tests Psicológicos';
  $kpiValue = $kpiTests;
  $kpiIcon = 'clipboard-check';
  $kpiBadge = 'Aplicados / Evaluados';
  $kpiAccent = 'bg-[#E0C323]/25 text-amber-800 dark:bg-[#E0C323]/20 dark:text-[#E0C323]';
  include __DIR__ . '/../components/kpi_card.php';

  $kpiTitle = 'Citas Programadas';
  $kpiValue = $kpiCitas;
  $kpiIcon = 'calendar-clock';
  $kpiBadge = 'Agenda semanal';
  $kpiAccent = 'bg-[#A7D0D8]/45 text-[#3F6A7C] dark:bg-[#A7D0D8]/20 dark:text-[#A7D0D8]';
  include __DIR__ . '/../components/kpi_card.php';
  ?>
</section>

<!-- Gráficas Chart.js -->
<section id="dashboard-charts" class="grid grid-cols-1 lg:grid-cols-3 gap-5 mb-5">
  <div class="card-surface p-5 lg:col-span-2">
    <div class="flex items-center justify-between mb-3">
      <div>
        <h2 class="text-base font-bold text-slate-800 dark:text-white">Atenciones y Citas por Mes</h2>
        <p class="text-xs text-slate-500 dark:text-slate-400">Evolución de sesiones psicológicas</p>
      </div>
      <span class="px-3 py-1 rounded-lg bg-[#DBE1F0] dark:bg-slate-800 text-xs font-bold text-[#3F6A7C] dark:text-[#A7D0D8]">Semestral</span>
    </div>
    <div class="h-52 relative">
      <canvas id="chartCitasMes"></canvas>
    </div>
  </div>

  <div class="card-surface p-5">
    <div class="mb-3">
      <h2 class="text-base font-bold text-slate-800 dark:text-white">Evaluaciones Psicológicas</h2>
      <p class="text-xs text-slate-500 dark:text-slate-400">Distribución por instrumento aplicado</p>
    </div>
    <div class="h-52 relative flex items-center justify-center">
      <canvas id="chartTestsDistribucion"></canvas>
    </div>
  </div>
</section>

<!-- Agenda Rápida + Widgets Interactivos -->
<section id="dashboard-widgets" class="grid grid-cols-1 lg:grid-cols-3 gap-5">
  <!-- Próximas Citas -->
  <div class="card-surface p-5 lg:col-span-2">
    <div class="flex items-center justify-between mb-4">
      <h2 class="text-base font-bold text-slate-800 dark:text-white flex items-center gap-2">
        <i data-lucide="calendar-days" class="w-5 h-5 text-[#528397] dark:text-[#A7D0D8]"></i>
        <span>Agenda Rápida · Próximas Citas</span>
      </h2>
      <a href="?pagina=cita" class="text-xs font-bold text-[#528397] dark:text-[#A7D0D8] hover:underline">Ver calendario completo →</a>
    </div>

    <?php if (empty($proximasCitas)): ?>
      <div class="p-5 rounded-xl bg-[#F3F6FB] dark:bg-slate-800/50 border border-dashed border-[#A7D0D8] dark:border-slate-700 text-center">
        <i data-lucide="calendar-check-2" class="w-8 h-8 mx-auto text-[#75A5B8] mb-2"></i>
        <p class="text-sm font-semibold text-slate-700 dark:text-slate-200">Sin citas próximas cargadas</p>
        <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Programe una nueva sesión desde el módulo de Citas.</p>
      </div>
    <?php else: ?>
      <div class="divide-y divide-slate-200 dark:divide-slate-700/60">
        <?php foreach ($proximasCitas as $c): ?>
          <div class="py-3 flex items-center justify-between gap-3">
            <div>
              <p class="text-sm font-semibold text-slate-800 dark:text-white"><?= htmlspecialchars($c['title'] ?? 'Sesión') ?></p>
              <p class="text-xs text-slate-500 dark:text-slate-400"><?= htmlspecialchars($c['paciente'] ?? '') ?></p>
            </div>
            <span class="px-3 py-1 rounded-lg bg-[#DBE1F0] dark:bg-slate-800 text-xs font-bold text-[#3F6A7C] dark:text-[#A7D0D8]">
              <?= htmlspecialchars($c['start'] ?? '') ?>
            </span>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>

  <!-- Bienestar & Mini Juego Psico -->
  <div class="card-surface p-5 flex flex-col justify-between gap-4">
    <div>
      <h2 class="text-base font-bold text-slate-800 dark:text-white flex items-center gap-2">
        <i data-lucide="brain" class="w-5 h-5 text-[#528397] dark:text-[#E0C323]"></i>
        <span>Bienestar Psicológico</span>
      </h2>
      <div id="motivational-message-container" class="mt-3 p-3.5 rounded-xl bg-[#DBE1F0]/65 dark:bg-slate-800/80 border border-[#A7D0D8]/60 dark:border-slate-700 text-sm text-slate-700 dark:text-slate-200 italic">
        "La fortaleza mental en el deporte se entrena con constancia, calma y enfoque."
      </div>
    </div>

    <div class="grid grid-cols-2 gap-2.5">
      <button type="button" onclick="showMotivation()" class="btn-secondary-action text-xs py-2.5">
        <i data-lucide="lightbulb" class="w-4 h-4 text-[#E0C323]"></i>
        <span>Motivación</span>
      </button>
      <button type="button" onclick="openMiniGame()" class="btn-primary-action text-xs py-2.5">
        <i data-lucide="gamepad-2" class="w-4 h-4"></i>
        <span>Juego Psico</span>
      </button>
    </div>
  </div>
</section>

<!-- Modal Mini Juego Psico (Unificado con .modal-header-sky) -->
<div id="miniGameModal" data-modal-backdrop class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/60 backdrop-blur-xs p-4">
  <div class="w-full max-w-sm rounded-2xl bg-white dark:bg-[#162231] border border-slate-200 dark:border-slate-700 shadow-2xl overflow-hidden">
    <div class="modal-header-sky">
      <div class="flex items-center gap-2.5">
        <div class="modal-header-icon w-9 h-9">
          <i data-lucide="sparkles" class="w-4 h-4"></i>
        </div>
        <div>
          <h3 class="text-sm font-extrabold leading-tight">Pausa Activa · Enfoque</h3>
          <p class="text-[11.5px]">Entrenamiento de reacción</p>
        </div>
      </div>
      <button type="button" data-modal-close="miniGameModal" class="p-1.5 rounded-xl cursor-pointer">
        <i data-lucide="x" class="w-4 h-4"></i>
      </button>
    </div>
    <div id="miniGameContent" class="p-6 text-center space-y-4">
      <p class="text-xs text-slate-600 dark:text-slate-300">Presione el objetivo dorado 5 veces para medir su tiempo de reacción.</p>
      <div class="h-36 rounded-xl bg-[#F3F6FB] dark:bg-slate-800/70 border border-slate-200 dark:border-slate-700 relative flex items-center justify-center overflow-hidden" id="psico-arena">
        <button type="button" id="psico-target" onclick="hitPsicoTarget()" class="w-10 h-10 rounded-full bg-[#E0C323] text-slate-950 font-bold text-sm shadow-md hover:scale-110 transition-transform cursor-pointer">
          ⚡
        </button>
      </div>
      <p id="psico-score" class="text-sm font-bold text-[#528397] dark:text-[#A7D0D8]">Aciertos: 0 / 5</p>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
<?php require_once __DIR__ . '/../layouts/scripts.php'; ?>
<script src="static/js/chart.js"></script>
<script>
  const FRASES_PSICO = [
    '“La mente tranquila ve la oportunidad antes que el oponente.”',
    '“Cada sesión es un paso hacia el equilibrio emocional y deportivo.”',
    '“La confianza nace de la preparación consciente y del descanso adecuado.”',
    '“Respirar profundo transforma la presión en precisión.”',
  ];

  function showMotivation() {
    const box = document.getElementById('motivational-message-container');
    if (!box) return;
    const idx = Math.floor(Math.random() * FRASES_PSICO.length);
    box.textContent = FRASES_PSICO[idx];
  }

  let psicoHits = 0;
  let psicoStart = 0;
  function openMiniGame() {
    psicoHits = 0;
    psicoStart = Date.now();
    document.getElementById('psico-score').textContent = 'Aciertos: 0 / 5';
    window.SystemUI.openModal('miniGameModal');
  }

  function hitPsicoTarget() {
    psicoHits++;
    const target = document.getElementById('psico-target');
    const arena = document.getElementById('psico-arena');
    if (psicoHits >= 5) {
      const elapsed = ((Date.now() - psicoStart) / 1000).toFixed(2);
      document.getElementById('psico-score').textContent = `¡Completado en ${elapsed}s!`;
      window.SystemAlerts.toast(`Excelente enfoque: ${elapsed}s`, 'success');
      psicoHits = 0;
      psicoStart = Date.now();
      return;
    }
    const maxX = Math.max(20, arena.clientWidth - 52);
    const maxY = Math.max(20, arena.clientHeight - 52);
    target.style.position = 'absolute';
    target.style.left = Math.floor(Math.random() * maxX) + 'px';
    target.style.top = Math.floor(Math.random() * maxY) + 'px';
    document.getElementById('psico-score').textContent = `Aciertos: ${psicoHits} / 5`;
  }

  let chartMes = null;
  let chartDist = null;

  function renderDashboardCharts() {
    if (typeof Chart === 'undefined') return;
    const isDark = document.documentElement.classList.contains('dark');
    const textColor = isDark ? '#CBD5E1' : '#334155';
    const gridColor = isDark ? 'rgba(148, 163, 184, 0.15)' : 'rgba(117, 165, 184, 0.2)';

    const ctx1 = document.getElementById('chartCitasMes');
    const ctx2 = document.getElementById('chartTestsDistribucion');

    if (chartMes) chartMes.destroy();
    if (chartDist) chartDist.destroy();

    const citasData = <?= json_encode($chartCitasMes) ?>;
    const testsData = <?= json_encode($chartTestsDist) ?>;

    if (ctx1) {
      chartMes = new Chart(ctx1, {
        type: 'bar',
        data: {
          labels: citasData.labels,
          datasets: [{
            label: 'Citas / Atenciones',
            data: citasData.data,
            backgroundColor: '#75A5B8',
            hoverBackgroundColor: '#528397',
            borderRadius: 8,
            maxBarThickness: 38,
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

    if (ctx2) {
      chartDist = new Chart(ctx2, {
        type: 'doughnut',
        data: {
          labels: testsData.labels,
          datasets: [{
            data: testsData.data,
            backgroundColor: ['#75A5B8', '#ABCDDD', '#E0C323'],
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

  document.addEventListener('DOMContentLoaded', renderDashboardCharts);
  window.addEventListener('sp:themechange', renderDashboardCharts);
</script>
</body>
</html>
