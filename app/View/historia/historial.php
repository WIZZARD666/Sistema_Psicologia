<?php
$pageTitle = 'Historia Clínica';
$activeModule = 'historial';
require_once __DIR__ . '/../layouts/head.php';
require_once __DIR__ . '/../layouts/sidebar.php';
require_once __DIR__ . '/../layouts/topbar.php';

$pacientes = $pacientes ?? [];

$headerTitle = 'Historias Clínicas';
$headerSubtitle = 'Anamnesis psicológica, análisis funcional y compromiso terapéutico';
$headerIcon = 'file-heart';
$primaryBtnText = 'Incluir Historia';
$primaryBtnOnclick = "abrirModalRegistroHistoria()";
$pdfHref = '?pagina=reportes&modulo=historia';
require_once __DIR__ . '/../components/page_header.php';

$sintomasLista = [
  'Tensión', 'Taquicardia', 'Fracaso', 'Presión en el pecho', 'Ansiedad',
  'Presión', 'Estrés', 'Miedo', 'Culpa', 'Irritabilidad', 'Insomnio', 'Tristeza'
];
?>

<!-- Skeleton de Tabla -->
<?php
$skeletonId = 'historia-skeleton';
$skeletonRows = 5;
require __DIR__ . '/../components/skeleton_table.php';
?>

<!-- Contenedor Real de la Tabla -->
<div id="tabla-historia-wrapper" class="card-surface p-6 hidden">
  <div class="overflow-x-auto">
    <table id="tablaHistorias" class="clinical-table">
      <thead>
        <tr>
          <th>ID</th>
          <th>Paciente / Atleta</th>
          <th>Síntomas Principales</th>
          <th>Compromiso</th>
          <th>Duración Est.</th>
          <th class="text-center">Acciones</th>
        </tr>
      </thead>
      <tbody id="tablaHistoriaBody"></tbody>
    </table>
  </div>
</div>

<!-- ==========================================================================
     MODAL REGISTRAR HISTORIA CLÍNICA (ORGANIZADO POR SECCIONES CLÍNICAS)
     ========================================================================== -->
<div id="modalRegistroHistoria" data-modal-backdrop class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/60 backdrop-blur-xs p-4">
  <div class="w-full max-w-3xl rounded-2xl bg-white dark:bg-[#131E2E] border border-slate-200 dark:border-slate-700 shadow-2xl overflow-hidden flex flex-col max-h-[90vh]">
    <div class="modal-header-sky">
      <div class="flex items-center gap-3">
        <div class="modal-header-icon">
          <i data-lucide="file-plus-2" class="w-5 h-5"></i>
        </div>
        <div>
          <h3 class="text-base font-extrabold leading-tight">Registrar Historia Clínica (Historia de Vida)</h3>
          <p class="text-xs">Evaluación integral inicial y anamnesis del atleta</p>
        </div>
      </div>
      <button type="button" data-modal-close="modalRegistroHistoria" class="p-2 rounded-xl cursor-pointer">
        <i data-lucide="x" class="w-5 h-5"></i>
      </button>
    </div>

    <form id="registroHistorial" action="?pagina=historial" method="POST" data-validate="true" class="flex flex-col flex-1 overflow-hidden">
      <input type="hidden" name="accion" value="registrar">

      <div class="p-6 overflow-y-auto space-y-6">
        <!-- SECCIÓN 1: PACIENTE Y ANÁLISIS FUNCIONAL -->
        <div>
          <div class="flex items-center gap-2 pb-2 mb-3.5 border-b border-slate-200 dark:border-slate-700/80">
            <i data-lucide="activity" class="w-4 h-4 text-[#528397] dark:text-[#A7D0D8]"></i>
            <span class="text-xs font-extrabold uppercase tracking-wider text-[#2B4257] dark:text-[#A7D0D8]">1. Paciente y Análisis Funcional</span>
          </div>

          <div class="space-y-4">
            <div data-field-group>
              <label for="id_paciente" class="field-label">Paciente / Atleta <span class="text-rose-500 font-bold">*</span></label>
              <select id="id_paciente" name="id_paciente" required class="input-field">
                <option value="">Seleccione un paciente...</option>
                <?php foreach ($pacientes as $p): ?>
                  <option value="<?= htmlspecialchars($p['id_paciente']) ?>">
                    <?= htmlspecialchars(($p['cedula'] ?? '') . ' - ' . ($p['nombre'] ?? '') . ' ' . ($p['apellido'] ?? '')) ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>

            <div>
              <p class="field-label mb-2">Sensaciones y Sintomatología Actual</p>
              <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-2.5 p-4 rounded-xl bg-white dark:bg-[#162231] border border-slate-200 dark:border-slate-700">
                <?php foreach ($sintomasLista as $s): ?>
                  <label class="flex items-center gap-2 text-xs font-medium text-slate-700 dark:text-slate-200 cursor-pointer">
                    <input type="checkbox" name="sintoma[]" value="<?= htmlspecialchars($s) ?>" class="w-4 h-4 accent-[#3F6D81] dark:accent-[#E0C323] rounded">
                    <span><?= htmlspecialchars($s) ?></span>
                  </label>
                <?php endforeach; ?>
              </div>
            </div>

            <div data-field-group>
              <label class="field-label">Otros Síntomas Observados</label>
              <input type="text" name="otrosintomas" maxlength="100" class="input-field" placeholder="Especifique otros síntomas si aplica">
            </div>
          </div>
        </div>

        <!-- SECCIÓN 2: ENTORNO FAMILIAR Y OBJETIVOS TERAPÉUTICOS -->
        <div>
          <div class="flex items-center gap-2 pb-2 mb-3.5 border-b border-slate-200 dark:border-slate-700/80">
            <i data-lucide="home" class="w-4 h-4 text-[#528397] dark:text-[#A7D0D8]"></i>
            <span class="text-xs font-extrabold uppercase tracking-wider text-[#2B4257] dark:text-[#A7D0D8]">2. Entorno Familiar, Rutina y Motivo de Consulta</span>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div data-field-group>
              <label class="field-label">¿Con quién convive? <span class="text-rose-500 font-bold">*</span></label>
              <input type="text" name="convives" maxlength="150" required class="input-field" placeholder="Ej: Padres y hermanos">
            </div>

            <div data-field-group>
              <label class="field-label">Rutina diaria / Sueño</label>
              <input type="text" name="rutina" maxlength="150" class="input-field" placeholder="Horarios de entrenamiento y descanso">
            </div>

            <div data-field-group>
              <label class="field-label">Conflictos actuales</label>
              <input type="text" name="conflicto" maxlength="100" class="input-field">
            </div>

            <div data-field-group>
              <label class="field-label">¿Qué le gustaría cambiar?</label>
              <input type="text" name="cambiar" maxlength="100" class="input-field">
            </div>

            <div data-field-group class="md:col-span-2">
              <label class="field-label">¿Qué desea trabajar en terapia?</label>
              <input type="text" name="trabajar" maxlength="100" class="input-field" placeholder="Objetivos principales del atleta">
            </div>
          </div>
        </div>

        <!-- SECCIÓN 3: HÁBITOS DE CONSUMO Y ANTECEDENTES -->
        <div>
          <div class="flex items-center gap-2 pb-2 mb-3.5 border-b border-slate-200 dark:border-slate-700/80">
            <i data-lucide="clipboard-list" class="w-4 h-4 text-[#528397] dark:text-[#A7D0D8]"></i>
            <span class="text-xs font-extrabold uppercase tracking-wider text-[#2B4257] dark:text-[#A7D0D8]">3. Hábitos de Consumo y Antecedentes Clínicos</span>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div data-field-group>
              <label class="field-label">¿Consume alcohol?</label>
              <select name="alcohol" class="input-field">
                <option value="no" selected>No</option>
                <option value="si">Sí</option>
              </select>
            </div>
            <div data-field-group>
              <label class="field-label">Frecuencia (Alcohol)</label>
              <input type="text" name="alcofrecuencia" maxlength="100" class="input-field" placeholder="Si aplica">
            </div>

            <div data-field-group>
              <label class="field-label">¿Fuma?</label>
              <select name="fumas" class="input-field">
                <option value="no" selected>No</option>
                <option value="si">Sí</option>
              </select>
            </div>
            <div data-field-group>
              <label class="field-label">Frecuencia (Tabaco)</label>
              <input type="text" name="fumafrecuencia" maxlength="50" class="input-field" placeholder="Si aplica">
            </div>

            <div data-field-group>
              <label class="field-label">¿Consume otra sustancia?</label>
              <select name="consumir" class="input-field">
                <option value="no" selected>No</option>
                <option value="si">Sí</option>
              </select>
            </div>
            <div data-field-group>
              <label class="field-label">Frecuencia (Otras sustancias)</label>
              <input type="text" name="consufrecuencia" maxlength="50" class="input-field" placeholder="Si aplica">
            </div>

            <div data-field-group>
              <label class="field-label">¿Ha acudido antes a especialista?</label>
              <select name="acudir" class="input-field">
                <option value="no" selected>No</option>
                <option value="psicologo">Psicólogo</option>
                <option value="psiquiatra">Psiquiatra</option>
                <option value="otro">Otro</option>
              </select>
            </div>
            <div data-field-group>
              <label class="field-label">Tratamiento previo</label>
              <input type="text" name="tratamiento" maxlength="200" class="input-field">
            </div>

            <div data-field-group class="md:col-span-2">
              <label class="field-label">Motivo de finalización previa</label>
              <input type="text" name="finalizar" maxlength="200" class="input-field">
            </div>
          </div>
        </div>

        <!-- SECCIÓN 4: COMPROMISO Y PLANIFICACIÓN -->
        <div>
          <div class="flex items-center gap-2 pb-2 mb-3.5 border-b border-slate-200 dark:border-slate-700/80">
            <i data-lucide="target" class="w-4 h-4 text-[#528397] dark:text-[#A7D0D8]"></i>
            <span class="text-xs font-extrabold uppercase tracking-wider text-[#2B4257] dark:text-[#A7D0D8]">4. Red de Apoyo y Compromiso Terapéutico</span>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-6 gap-4">
            <div data-field-group class="md:col-span-2">
              <label class="field-label">Persona significativa</label>
              <input type="text" name="PersonaSigni" maxlength="100" class="input-field" placeholder="Ej: Madre / Entrenador">
            </div>

            <div data-field-group class="md:col-span-2">
              <label class="field-label">Nivel de Compromiso (1-10) <span class="text-rose-500 font-bold">*</span></label>
              <input type="number" name="compromiso" min="1" max="10" value="8" required class="input-field">
            </div>

            <div data-field-group class="md:col-span-2">
              <label class="field-label">Tiempo estimado</label>
              <input type="text" name="TiempoDurara" maxlength="50" class="input-field" placeholder="Ej: 3 meses">
            </div>

            <div data-field-group class="md:col-span-6">
              <label class="field-label">Aspectos adicionales a considerar</label>
              <textarea name="considerar" rows="2" maxlength="300" class="input-field" placeholder="Observaciones relevantes del especialista..."></textarea>
            </div>
          </div>
        </div>
      </div>

      <div class="px-6 py-3.5 border-t border-slate-200 dark:border-slate-700 flex items-center justify-between gap-3 shrink-0">
        <span class="text-xs"><span class="text-rose-500 font-bold">*</span> Campos obligatorios</span>
        <div class="flex items-center gap-2.5">
          <button type="button" data-modal-close="modalRegistroHistoria" class="btn-secondary-action">Cancelar</button>
          <button type="submit" id="btnGuardarHistoria" class="btn-primary-action">
            <i data-lucide="save" class="w-4 h-4"></i>
            <span>Guardar Historia</span>
          </button>
        </div>
      </div>
    </form>
  </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
<?php require_once __DIR__ . '/../layouts/scripts.php'; ?>
<script>
  let historiaDT = null;

  function abrirModalRegistroHistoria() {
    const form = document.getElementById('registroHistorial');
    if (form) {
      form.reset();
      window.SystemValidations?.resetForm(form);
    }
    window.SystemUI?.openModal('modalRegistroHistoria');
  }

  async function cargarHistorias() {
    const fd = new FormData();
    fd.append('accion', 'consultar');
    try {
      const res = await fetch('?pagina=historial', { method: 'POST', body: fd });
      const data = await res.json();
      const rows = Array.isArray(data) ? data : (data.data || []);
      renderTablaHistorias(rows);
    } catch (e) {
      window.SystemUI?.revealTableFromSkeleton('historia-skeleton', 'tabla-historia-wrapper', 100);
      window.SystemAlerts?.error('Error', 'No se pudieron cargar las historias clínicas.');
    }
  }

  function renderTablaHistorias(rows) {
    if (historiaDT) {
      historiaDT.destroy();
      historiaDT = null;
    }
    const tbody = document.getElementById('tablaHistoriaBody');
    tbody.innerHTML = rows.map((h) => `
      <tr>
        <td class="font-bold text-[#2B4257] dark:text-[#A7D0D8]">#${h.id_historia || h.id || ''}</td>
        <td class="font-semibold">${h.nombre || ''} ${h.apellido || ''}</td>
        <td class="text-xs max-w-xs truncate">${h.sintomas || h.otrosintomas || 'Sin especificar'}</td>
        <td>
          <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-[#DBE1F0] text-[#3F6A7C] dark:bg-[#75A5B8]/20 dark:text-[#A7D0D8]">
            ${h.compromiso || '0'}/10
          </span>
        </td>
        <td>${h.TiempoDurara || 'N/A'}</td>
        <td class="text-center whitespace-nowrap">
          <button type="button" onclick="eliminarHistoria('${h.id_historia || h.id}')" class="btn-delete-action">
            <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
            <span>Eliminar</span>
          </button>
        </td>
      </tr>
    `).join('');

    window.SystemUI?.revealTableFromSkeleton('historia-skeleton', 'tabla-historia-wrapper', 200);
    setTimeout(() => {
      historiaDT = window.SystemUI?.initDataTable('#tablaHistorias');
      if (window.lucide) window.lucide.createIcons();
    }, 220);
  }

  function eliminarHistoria(id) {
    window.SystemAlerts?.confirmDelete(`la historia clínica #${id}`, async () => {
      const fd = new FormData();
      fd.append('accion', 'eliminar');
      fd.append('id', id);
      const res = await fetch('?pagina=historial', { method: 'POST', body: fd });
      const data = await res.json();
      if (data.resultado === 'eliminar' || data.status === 'success') {
        window.SystemAlerts?.success('Eliminada', data.mensaje || 'Historia clínica eliminada.');
        cargarHistorias();
      } else {
        window.SystemAlerts?.error('Error', data.mensaje || 'No se pudo eliminar.');
      }
    });
  }

  document.addEventListener('DOMContentLoaded', () => {
    cargarHistorias();

    const form = document.getElementById('registroHistorial');
    if (form) {
      form.addEventListener('submit', async (e) => {
        e.preventDefault();
        if (!window.SystemValidations?.validateForm(form)) return;
        const btn = document.getElementById('btnGuardarHistoria');
        window.SystemUI?.setButtonLoading(btn, true, 'Guardando...');
        try {
          const res = await fetch('?pagina=historial', { method: 'POST', body: new FormData(form) });
          const data = await res.json();
          if (data.resultado === 'registrar' || data.status === 'success' || data.success) {
            window.SystemUI?.closeModal('modalRegistroHistoria');
            window.SystemAlerts?.success('Historia guardada', data.mensaje || 'Registro guardado.');
            cargarHistorias();
          } else {
            window.SystemAlerts?.error('Atención', data.mensaje || 'No se pudo guardar.');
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
