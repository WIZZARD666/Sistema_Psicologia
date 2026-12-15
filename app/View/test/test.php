<?php
$pageTitle = 'Tests Psicológicos';
$activeModule = 'test';
require_once __DIR__ . '/../layouts/head.php';
require_once __DIR__ . '/../layouts/sidebar.php';
require_once __DIR__ . '/../layouts/topbar.php';

$pacientes = $pacientes ?? [];

$headerTitle = 'Tests Psicológicos Deportivos';
$headerSubtitle = 'Aplicación y seguimiento de pruebas POMS, Confianza e Importancia';
$headerIcon = 'clipboard-check';
$primaryBtnText = 'Incluir Test';
$primaryBtnOnclick = "abrirModalNuevoTest()";
$pdfHref = '?pagina=reportes&modulo=tests';
require_once __DIR__ . '/../components/page_header.php';
?>

<!-- Skeleton de Tabla -->
<?php
$skeletonId = 'tests-skeleton';
$skeletonRows = 5;
require __DIR__ . '/../components/skeleton_table.php';
?>

<!-- Contenedor Real de la Tabla -->
<div id="tabla-tests-wrapper" class="card-surface p-6 hidden">
  <div class="overflow-x-auto">
    <table id="tablaTestsDT" class="clinical-table">
      <thead>
        <tr>
          <th>ID</th>
          <th>Paciente / Atleta</th>
          <th>Tipo de Test</th>
          <th>Fecha</th>
          <th class="text-center">Acciones</th>
        </tr>
      </thead>
      <tbody id="tablaTests"></tbody>
    </table>
  </div>
</div>

<!-- ==========================================================================
     MODAL APLICAR NUEVO TEST (SECCIONES DENTRO DEL MISMO MODAL)
     ========================================================================== -->
<div id="nuevoTestModal" data-modal-backdrop class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/60 backdrop-blur-xs p-4">
  <div class="w-full max-w-3xl rounded-2xl bg-white dark:bg-[#131E2E] border border-slate-200 dark:border-slate-700 shadow-2xl overflow-hidden flex flex-col max-h-[90vh]">
    <div class="modal-header-sky">
      <div class="flex items-center gap-3">
        <div class="modal-header-icon">
          <i data-lucide="clipboard-plus" class="w-5 h-5"></i>
        </div>
        <div>
          <h3 class="text-base font-extrabold leading-tight">Aplicar Nuevo Test Psicológico</h3>
          <p class="text-xs">Seleccione el atleta y complete el instrumento de evaluación</p>
        </div>
      </div>
      <button type="button" data-modal-close="nuevoTestModal" class="p-2 rounded-xl cursor-pointer">
        <i data-lucide="x" class="w-5 h-5"></i>
      </button>
    </div>

    <form id="formNuevoTest" data-validate="true" class="flex flex-col flex-1 overflow-hidden">
      <input type="hidden" name="ajax_action" value="guardar_test">

      <div class="p-6 overflow-y-auto space-y-5">
        <!-- SECCIÓN 1: ATLETA E INSTRUMENTO -->
        <div>
          <div class="flex items-center gap-2 pb-2 mb-3.5 border-b border-slate-200 dark:border-slate-700/80">
            <i data-lucide="user-check" class="w-4 h-4 text-[#528397] dark:text-[#A7D0D8]"></i>
            <span class="text-xs font-extrabold uppercase tracking-wider text-[#2B4257] dark:text-[#A7D0D8]">1. Selección de Atleta e Instrumento</span>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div data-field-group>
              <label for="nuevoTestPaciente" class="field-label">Paciente / Atleta <span class="text-rose-500 font-bold">*</span></label>
              <select id="nuevoTestPaciente" name="id_paciente" required class="input-field">
                <option value="">-- Seleccione un paciente --</option>
                <?php foreach ($pacientes as $paciente): ?>
                  <option value="<?= htmlspecialchars($paciente['id_paciente']) ?>">
                    <?= htmlspecialchars(($paciente['apellido'] ?? '') . ', ' . ($paciente['nombre'] ?? '')) ?>
                  </option>
                <?php endforeach; ?>
              </select>
              <p class="field-hint">Atleta al que se aplica la prueba.</p>
            </div>

            <div data-field-group>
              <label for="nuevoTestTipo" class="field-label">Tipo de Test <span class="text-rose-500 font-bold">*</span></label>
              <select id="nuevoTestTipo" name="tipo_test" required class="input-field">
                <option value="">-- Seleccione un tipo --</option>
                <option value="confianza">Test de Confianza Deportiva (10 ítems)</option>
                <option value="importancia">Test de Importancia / Motivación (34 ítems)</option>
                <option value="poms">Perfil de Estados de Ánimo - POMS (65 ítems)</option>
              </select>
              <p class="field-hint">Instrumento psicométrico a evaluar.</p>
            </div>
          </div>
        </div>

        <!-- SECCIÓN 2: CUESTIONARIO DINÁMICO -->
        <div>
          <div class="flex items-center gap-2 pb-2 mb-3.5 border-b border-slate-200 dark:border-slate-700/80">
            <i data-lucide="list-checks" class="w-4 h-4 text-[#528397] dark:text-[#A7D0D8]"></i>
            <span class="text-xs font-extrabold uppercase tracking-wider text-[#2B4257] dark:text-[#A7D0D8]">2. Cuestionario de Evaluación</span>
          </div>

          <div id="formularioTestContainer" class="space-y-4">
            <div class="p-6 rounded-xl bg-white dark:bg-[#162231] border border-dashed border-[#A7D0D8] dark:border-slate-700 text-center text-xs text-slate-500 dark:text-slate-400">
              Seleccione un tipo de test arriba para desplegar el cuestionario correspondiente.
            </div>
          </div>
        </div>
      </div>

      <div class="px-6 py-3.5 border-t border-slate-200 dark:border-slate-700 flex items-center justify-between gap-3 shrink-0">
        <span class="text-xs"><span class="text-rose-500 font-bold">*</span> Campos obligatorios</span>
        <div class="flex items-center gap-2.5">
          <button type="button" data-modal-close="nuevoTestModal" class="btn-secondary-action">Cancelar</button>
          <button type="submit" id="btnGuardarTest" class="btn-primary-action">
            <i data-lucide="save" class="w-4 h-4"></i>
            <span>Guardar Test</span>
          </button>
        </div>
      </div>
    </form>
  </div>
</div>

<!-- ==========================================================================
     MODAL DETALLES DEL TEST
     ========================================================================== -->
<div id="detallesTestModal" data-modal-backdrop class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/60 backdrop-blur-xs p-4">
  <div class="w-full max-w-3xl rounded-2xl bg-white dark:bg-[#131E2E] border border-slate-200 dark:border-slate-700 shadow-2xl overflow-hidden flex flex-col max-h-[85vh]">
    <div class="modal-header-sky">
      <div class="flex items-center gap-3">
        <div class="modal-header-icon">
          <i data-lucide="file-check-2" class="w-5 h-5"></i>
        </div>
        <div>
          <h3 class="text-base font-extrabold leading-tight">Detalles de Evaluación</h3>
          <p class="text-xs">Resultados registrados del instrumento psicológico</p>
        </div>
      </div>
      <button type="button" data-modal-close="detallesTestModal" class="p-2 rounded-xl cursor-pointer">
        <i data-lucide="x" class="w-5 h-5"></i>
      </button>
    </div>

    <div id="detallesTestBody" class="p-6 overflow-y-auto text-sm space-y-3 bg-[#F7F9FC] dark:bg-[#111A27]"></div>

    <div class="px-6 py-3.5 border-t border-slate-200 dark:border-slate-700 bg-[#EEF3F9] dark:bg-[#162231] flex justify-end shrink-0">
      <button type="button" data-modal-close="detallesTestModal" class="btn-secondary-action">Cerrar</button>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
<?php require_once __DIR__ . '/../layouts/scripts.php'; ?>
<script>
  let testsDT = null;

  function abrirModalNuevoTest() {
    const form = document.getElementById('formNuevoTest');
    if (form) {
      form.reset();
      window.SystemValidations?.resetForm(form);
    }
    document.getElementById('formularioTestContainer').innerHTML = `
      <div class="p-6 rounded-xl bg-white dark:bg-[#162231] border border-dashed border-[#A7D0D8] dark:border-slate-700 text-center text-xs text-slate-500 dark:text-slate-400">
        Seleccione un tipo de test arriba para desplegar el cuestionario correspondiente.
      </div>`;
    window.SystemUI?.openModal('nuevoTestModal');
  }

  function renderTestQuestions(tipo) {
    const container = document.getElementById('formularioTestContainer');
    if (!tipo) {
      container.innerHTML = '';
      return;
    }

    if (tipo === 'confianza') {
      let html = '<div class="p-4 rounded-xl bg-[#DBE1F0]/45 dark:bg-slate-800/60 border border-[#A7D0D8]/50 dark:border-slate-700 space-y-3"><h4 class="text-sm font-bold text-[#2B4257] dark:text-[#A7D0D8]">Cuestionario de Confianza Deportiva (Escala 1 - 5)</h4><div class="grid grid-cols-1 sm:grid-cols-2 gap-3">';
      for (let i = 1; i <= 10; i++) {
        html += `
          <div>
            <label class="field-label">Ítem ${i} <span class="text-rose-500">*</span></label>
            <select name="pregunta_${i}" required class="input-field">
              <option value="1">1 - Muy bajo</option>
              <option value="2">2 - Bajo</option>
              <option value="3" selected>3 - Moderado</option>
              <option value="4">4 - Alto</option>
              <option value="5">5 - Muy alto</option>
            </select>
          </div>`;
      }
      html += '</div></div>';
      container.innerHTML = html;
    } else if (tipo === 'importancia') {
      let html = '<div class="p-4 rounded-xl bg-[#DBE1F0]/45 dark:bg-slate-800/60 border border-[#A7D0D8]/50 dark:border-slate-700 space-y-4"><h4 class="text-sm font-bold text-[#2B4257] dark:text-[#A7D0D8]">Test de Importancia (Parte 1: 1-17 | Parte 2: 18-34)</h4><div class="grid grid-cols-2 sm:grid-cols-4 gap-3">';
      for (let i = 1; i <= 17; i++) {
        html += `<div><label class="field-label">P1 - Ítem ${i}</label><input type="number" name="parte1_pregunta_${i}" min="1" max="5" value="3" required class="input-field"></div>`;
      }
      for (let i = 18; i <= 34; i++) {
        html += `<div><label class="field-label">P2 - Ítem ${i}</label><input type="number" name="parte2_pregunta_${i}" min="1" max="5" value="3" required class="input-field"></div>`;
      }
      html += '</div></div>';
      container.innerHTML = html;
    } else if (tipo === 'poms') {
      let html = `
        <div class="p-4 rounded-xl bg-[#DBE1F0]/45 dark:bg-slate-800/60 border border-[#A7D0D8]/50 dark:border-slate-700 space-y-4">
          <div data-field-group>
            <label class="field-label">Deporte / Arma <span class="text-rose-500 font-bold">*</span></label>
            <input type="text" name="deporte" maxlength="60" required placeholder="Ej: Esgrima - Florete" class="input-field">
          </div>
          <h4 class="text-sm font-bold text-[#2B4257] dark:text-[#A7D0D8]">Ítems POMS (0 = Nada, 4 = Muchísimo)</h4>
          <div class="grid grid-cols-2 sm:grid-cols-5 gap-2.5">`;
      for (let i = 1; i <= 65; i++) {
        html += `<div><label class="field-label">Ítem ${i}</label><input type="number" name="pregunta_${i}" min="0" max="4" value="0" required class="input-field"></div>`;
      }
      html += '</div></div>';
      container.innerHTML = html;
    }
  }

  async function cargarTests() {
    const fd = new FormData();
    fd.append('ajax_action', 'obtenerTests');
    fd.append('id_paciente', '');
    try {
      const res = await fetch('?pagina=test', { method: 'POST', body: fd });
      const json = await res.json();
      const rows = json.data || [];
      renderTablaTests(rows);
    } catch (e) {
      window.SystemUI?.revealTableFromSkeleton('tests-skeleton', 'tabla-tests-wrapper', 100);
      window.SystemAlerts?.error('Error', 'No se pudieron cargar los tests psicológicos.');
    }
  }

  function renderTablaTests(rows) {
    if (testsDT) {
      testsDT.destroy();
      testsDT = null;
    }
    const tbody = document.getElementById('tablaTests');
    tbody.innerHTML = rows.map((t) => {
      const id = t.id_test || t.id_paciente_test || t.id || '';
      const tipo = (t.tipo_test || t.tipo || '').toLowerCase();
      const paciente = t.paciente_nombre || `${t.nombre || ''} ${t.apellido || ''}`.trim();
      return `
        <tr>
          <td class="font-bold text-[#2B4257] dark:text-[#A7D0D8]">#${id}</td>
          <td class="font-semibold">${paciente || 'Paciente'}</td>
          <td>
            <span class="px-2.5 py-1 rounded-full text-xs font-bold uppercase bg-[#DBE1F0] text-[#3F6A7C] dark:bg-[#75A5B8]/20 dark:text-[#A7D0D8]">
              ${tipo || 'Test'}
            </span>
          </td>
          <td>${t.fecha || ''}</td>
          <td class="text-center whitespace-nowrap">
            <div class="inline-flex items-center gap-1.5">
              <button type="button" onclick="verDetalleTest('${tipo}', '${id}')" class="btn-edit-action">
                <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                <span>Ver</span>
              </button>
              <button type="button" onclick="eliminarTest('${tipo}', '${id}')" class="btn-delete-action">
                <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                <span>Eliminar</span>
              </button>
            </div>
          </td>
        </tr>
      `;
    }).join('');

    window.SystemUI?.revealTableFromSkeleton('tests-skeleton', 'tabla-tests-wrapper', 200);
    setTimeout(() => {
      testsDT = window.SystemUI?.initDataTable('#tablaTestsDT');
      if (window.lucide) window.lucide.createIcons();
    }, 220);
  }

  async function verDetalleTest(tipo, id) {
    const fd = new FormData();
    fd.append('ajax_action', 'obtenerDetallesTest');
    fd.append('tipo', tipo);
    fd.append('id', id);
    const body = document.getElementById('detallesTestBody');
    body.innerHTML = '<p class="text-slate-400">Cargando detalles...</p>';
    window.SystemUI?.openModal('detallesTestModal');
    try {
      const res = await fetch('?pagina=test', { method: 'POST', body: fd });
      const data = await res.json();
      if (data.success) {
        const pac = data.paciente || {};
        body.innerHTML = `
          <div class="p-4 rounded-xl bg-white dark:bg-[#162231] border border-slate-200 dark:border-slate-700 space-y-1">
            <p class="font-bold text-[#2B4257] dark:text-white">${pac.nombre || ''} ${pac.apellido || ''}</p>
            <p class="text-xs text-slate-500 dark:text-slate-400">Cédula: ${pac.cedula || 'N/A'} · Fecha: ${data.test?.fecha || ''}</p>
          </div>
          <pre class="p-4 rounded-xl bg-white dark:bg-[#0F1722] border border-slate-200 dark:border-slate-700 text-xs overflow-x-auto text-slate-700 dark:text-slate-200">${JSON.stringify(data.test, null, 2)}</pre>
        `;
      } else {
        body.innerHTML = `<p class="text-rose-500 font-semibold">${data.message || 'No encontrado'}</p>`;
      }
    } catch (e) {
      body.innerHTML = '<p class="text-rose-500 font-semibold">Error al consultar el test.</p>';
    }
  }

  function eliminarTest(tipo, id) {
    window.SystemAlerts?.confirmDelete(`el test #${id}`, async () => {
      const fd = new FormData();
      fd.append('ajax_action', 'eliminarTest');
      fd.append('tipo', tipo);
      fd.append('id', id);
      const res = await fetch('?pagina=test', { method: 'POST', body: fd });
      const data = await res.json();
      if (data.success) {
        window.SystemAlerts?.success('Eliminado', data.message || 'Test eliminado.');
        cargarTests();
      } else {
        window.SystemAlerts?.error('Error', data.message || 'No se pudo eliminar.');
      }
    });
  }

  document.addEventListener('DOMContentLoaded', () => {
    cargarTests();

    const tipoSel = document.getElementById('nuevoTestTipo');
    if (tipoSel) {
      tipoSel.addEventListener('change', (e) => renderTestQuestions(e.target.value));
    }

    const form = document.getElementById('formNuevoTest');
    if (form) {
      form.addEventListener('submit', async (e) => {
        e.preventDefault();
        if (!window.SystemValidations?.validateForm(form)) return;
        const btn = document.getElementById('btnGuardarTest');
        window.SystemUI?.setButtonLoading(btn, true, 'Guardando...');
        try {
          const res = await fetch('?pagina=test', { method: 'POST', body: new FormData(form) });
          const data = await res.json();
          if (data.success) {
            window.SystemUI?.closeModal('nuevoTestModal');
            window.SystemAlerts?.success('Test registrado', data.message || 'Evaluación guardada.');
            cargarTests();
          } else {
            window.SystemAlerts?.error('Error', data.message || 'No se pudo guardar el test.');
          }
        } catch (err) {
          window.SystemAlerts?.error('Error de red', 'No se pudo conectar con el servidor.');
        } finally {
          window.SystemUI?.setButtonLoading(btn, false);
        }
      });
    }
  });
</script>
</body>
</html>
