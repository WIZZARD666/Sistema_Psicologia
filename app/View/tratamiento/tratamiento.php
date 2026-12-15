<?php
$pageTitle = 'Tratamientos Psicológicos';
$activeModule = 'tratamiento';
require_once __DIR__ . '/../layouts/head.php';
require_once __DIR__ . '/../layouts/sidebar.php';
require_once __DIR__ . '/../layouts/topbar.php';

$tratamientos = $tratamientos ?? [];
$pacientes    = $pacientes ?? [];

$headerTitle = 'Tratamientos Psicológicos';
$headerSubtitle = 'Seguimiento terapéutico, diagnósticos y evolución clínica';
$headerIcon = 'pill';
$primaryBtnText = 'Incluir Tratamiento';
$primaryBtnOnclick = "abrirModalNuevoTratamiento()";
$pdfHref = '?pagina=reportes&modulo=tratamientos';
require_once __DIR__ . '/../components/page_header.php';
?>

<!-- Skeleton de Tabla -->
<?php
$skeletonId = 'tratamiento-skeleton';
$skeletonRows = 5;
require __DIR__ . '/../components/skeleton_table.php';
?>

<!-- Contenedor Real de la Tabla -->
<div id="tabla-tratamiento-wrapper" class="card-surface p-6 hidden">
  <div class="overflow-x-auto">
    <table id="tablaTratamientos" class="clinical-table">
      <thead>
        <tr>
          <th>Paciente / Atleta</th>
          <th>Cédula</th>
          <th>Tipo de Tratamiento</th>
          <th>Fecha Inicio</th>
          <th>Estado</th>
          <th class="text-center">Acciones</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($tratamientos as $t):
          $estadoRaw = strtolower($t['estado_actual'] ?? 'inicial');
          $estadoTexto = ucwords(str_replace('_', ' ', $estadoRaw));
          $badgeColor = match ($estadoRaw) {
            'finalizado' => 'bg-emerald-500/15 text-emerald-700 dark:text-emerald-300',
            'en_progreso' => 'bg-sky-500/15 text-sky-700 dark:text-sky-300',
            'pausado' => 'bg-amber-500/15 text-amber-700 dark:text-amber-300',
            default => 'bg-[#DBE1F0] text-[#3F6A7C] dark:bg-[#75A5B8]/20 dark:text-[#A7D0D8]',
          };
          $idT = $t['id_tratamiento'] ?? '';
        ?>
          <tr data-id="<?= htmlspecialchars((string)$idT) ?>">
            <td class="font-semibold"><?= htmlspecialchars(($t['nombre'] ?? '') . ' ' . ($t['apellido'] ?? '')) ?></td>
            <td class="font-bold text-[#2B4257] dark:text-[#A7D0D8]"><?= htmlspecialchars($t['cedula'] ?? '') ?></td>
            <td><?= htmlspecialchars($t['tratamiento_tipo'] ?? '') ?></td>
            <td><?= !empty($t['fecha_creacion']) ? date('d/m/Y', strtotime($t['fecha_creacion'])) : '' ?></td>
            <td>
              <span class="px-2.5 py-1 rounded-full text-xs font-bold <?= $badgeColor ?>">
                <?= htmlspecialchars($estadoTexto) ?>
              </span>
            </td>
            <td class="text-center whitespace-nowrap">
              <div class="inline-flex items-center gap-1.5">
                <button type="button" onclick="editarTratamiento(<?= (int)$idT ?>)" class="btn-edit-action">
                  <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                  <span>Editar</span>
                </button>
                <button type="button" onclick="eliminarTratamiento(<?= (int)$idT ?>)" class="btn-delete-action">
                  <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                  <span>Eliminar</span>
                </button>
              </div>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- ==========================================================================
     MODAL REGISTRAR TRATAMIENTO (ORGANIZADO POR SECCIONES CLÍNICAS)
     ========================================================================== -->
<div id="nuevoTratamientoModal" data-modal-backdrop class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/60 backdrop-blur-xs p-4">
  <div class="w-full max-w-3xl rounded-2xl bg-white dark:bg-[#131E2E] border border-slate-200 dark:border-slate-700 shadow-2xl overflow-hidden flex flex-col max-h-[90vh]">
    <div class="modal-header-sky">
      <div class="flex items-center gap-3">
        <div class="modal-header-icon">
          <i data-lucide="plus-circle" class="w-5 h-5"></i>
        </div>
        <div>
          <h3 class="text-base font-extrabold leading-tight">Registrar Nuevo Tratamiento</h3>
          <p class="text-xs">Defina el plan terapéutico, diagnóstico y estado inicial</p>
        </div>
      </div>
      <button type="button" data-modal-close="nuevoTratamientoModal" class="p-2 rounded-xl cursor-pointer">
        <i data-lucide="x" class="w-5 h-5"></i>
      </button>
    </div>

    <form id="formNuevoTratamiento" method="POST" action="?pagina=tratamiento" data-validate="true" class="flex flex-col flex-1 overflow-hidden">
      <input type="hidden" name="ajax_action" value="crear_tratamiento">

      <div class="p-6 overflow-y-auto space-y-5">
        <!-- SECCIÓN 1: PACIENTE Y PLAN TERAPÉUTICO -->
        <div>
          <div class="flex items-center gap-2 pb-2 mb-3.5 border-b border-slate-200 dark:border-slate-700/80">
            <i data-lucide="clipboard-plus" class="w-4 h-4 text-[#528397] dark:text-[#A7D0D8]"></i>
            <span class="text-xs font-extrabold uppercase tracking-wider text-[#2B4257] dark:text-[#A7D0D8]">1. Paciente y Plan Terapéutico</span>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div data-field-group>
              <label for="id_paciente" class="field-label">Paciente / Atleta <span class="text-rose-500 font-bold">*</span></label>
              <select id="id_paciente" name="id_paciente" required class="input-field">
                <option value="">Seleccione un paciente...</option>
                <?php foreach ($pacientes as $p): ?>
                  <option value="<?= htmlspecialchars($p['id_paciente']) ?>">
                    <?= htmlspecialchars(($p['nombre'] ?? '') . ' ' . ($p['apellido'] ?? '') . ' - ' . ($p['cedula'] ?? '')) ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>

            <div data-field-group>
              <label for="fecha_creacion" class="field-label">Fecha de Inicio <span class="text-rose-500 font-bold">*</span></label>
              <input type="date" id="fecha_creacion" name="fecha_creacion" value="<?= date('Y-m-d') ?>" required class="input-field">
            </div>

            <div data-field-group>
              <label for="tratamiento_tipo" class="field-label">Tipo de Tratamiento <span class="text-rose-500 font-bold">*</span></label>
              <input type="text" id="tratamiento_tipo" name="tratamiento_tipo" maxlength="100" required placeholder="Ej: Terapia Cognitivo-Conductual" class="input-field">
              <p class="field-hint">Máximo 100 caracteres.</p>
            </div>

            <div data-field-group>
              <label for="estado_actual" class="field-label">Estado <span class="text-rose-500 font-bold">*</span></label>
              <select id="estado_actual" name="estado_actual" required class="input-field">
                <option value="inicial">Fase Inicial</option>
                <option value="en_progreso">En Progreso</option>
                <option value="pausado">Pausado</option>
                <option value="seguimiento">Seguimiento</option>
                <option value="finalizado">Finalizado</option>
              </select>
            </div>
          </div>
        </div>

        <!-- SECCIÓN 2: EVALUACIÓN DIAGNÓSTICA Y SEGUIMIENTO -->
        <div>
          <div class="flex items-center gap-2 pb-2 mb-3.5 border-b border-slate-200 dark:border-slate-700/80">
            <i data-lucide="file-text" class="w-4 h-4 text-[#528397] dark:text-[#A7D0D8]"></i>
            <span class="text-xs font-extrabold uppercase tracking-wider text-[#2B4257] dark:text-[#A7D0D8]">2. Evaluación Diagnóstica y Seguimiento</span>
          </div>

          <div class="space-y-4">
            <div data-field-group>
              <label for="diagnostico_descripcion" class="field-label">Diagnóstico <span class="text-rose-500 font-bold">*</span></label>
              <textarea id="diagnostico_descripcion" name="diagnostico_descripcion" rows="2" maxlength="100" required placeholder="Descripción clínica inicial..." class="input-field"></textarea>
              <p class="field-hint">Máximo 100 caracteres.</p>
            </div>

            <div data-field-group>
              <label for="observaciones" class="field-label">Observaciones</label>
              <textarea id="observaciones" name="observaciones" rows="2" maxlength="150" placeholder="Indicaciones o notas adicionales..." class="input-field"></textarea>
              <p class="field-hint">Máximo 150 caracteres.</p>
            </div>
          </div>
        </div>
      </div>

      <div class="px-6 py-3.5 border-t border-slate-200 dark:border-slate-700 flex items-center justify-between gap-3 shrink-0">
        <span class="text-xs"><span class="text-rose-500 font-bold">*</span> Campos obligatorios</span>
        <div class="flex items-center gap-2.5">
          <button type="button" data-modal-close="nuevoTratamientoModal" class="btn-secondary-action">Cancelar</button>
          <button type="submit" id="btnGuardarTratamiento" class="btn-primary-action">
            <i data-lucide="save" class="w-4 h-4"></i>
            <span>Guardar Tratamiento</span>
          </button>
        </div>
      </div>
    </form>
  </div>
</div>

<!-- ==========================================================================
     MODAL EDITAR TRATAMIENTO (ORGANIZADO POR SECCIONES CLÍNICAS)
     ========================================================================== -->
<div id="editarTratamientoModal" data-modal-backdrop class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/60 backdrop-blur-xs p-4">
  <div class="w-full max-w-3xl rounded-2xl bg-white dark:bg-[#131E2E] border border-slate-200 dark:border-slate-700 shadow-2xl overflow-hidden flex flex-col max-h-[90vh]">
    <div class="modal-header-sky">
      <div class="flex items-center gap-3">
        <div class="modal-header-icon">
          <i data-lucide="pencil" class="w-5 h-5"></i>
        </div>
        <div>
          <h3 class="text-base font-extrabold leading-tight">Editar Tratamiento</h3>
          <p class="text-xs">Actualice estado, diagnóstico u observaciones del atleta</p>
        </div>
      </div>
      <button type="button" data-modal-close="editarTratamientoModal" class="p-2 rounded-xl cursor-pointer">
        <i data-lucide="x" class="w-5 h-5"></i>
      </button>
    </div>

    <?php require __DIR__ . '/../components/skeleton_form.php'; ?>

    <form id="formEditarTratamiento" method="POST" action="?pagina=tratamiento" data-validate="true" data-form-body class="flex flex-col flex-1 overflow-hidden">
      <input type="hidden" name="ajax_action" value="actualizar_tratamiento">
      <input type="hidden" id="id_tratamiento_editar" name="id_tratamiento">

      <div class="p-6 overflow-y-auto space-y-5">
        <!-- SECCIÓN 1: PACIENTE Y PLAN TERAPÉUTICO -->
        <div>
          <div class="flex items-center gap-2 pb-2 mb-3.5 border-b border-slate-200 dark:border-slate-700/80">
            <i data-lucide="clipboard-plus" class="w-4 h-4 text-[#528397] dark:text-[#A7D0D8]"></i>
            <span class="text-xs font-extrabold uppercase tracking-wider text-[#2B4257] dark:text-[#A7D0D8]">1. Paciente y Plan Terapéutico</span>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div data-field-group>
              <label for="id_paciente_editar" class="field-label">Paciente / Atleta <span class="text-rose-500 font-bold">*</span></label>
              <select id="id_paciente_editar" name="id_paciente" required class="input-field">
                <?php foreach ($pacientes as $p): ?>
                  <option value="<?= htmlspecialchars($p['id_paciente']) ?>">
                    <?= htmlspecialchars(($p['nombre'] ?? '') . ' ' . ($p['apellido'] ?? '') . ' - ' . ($p['cedula'] ?? '')) ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>

            <div data-field-group>
              <label for="fecha_creacion_editar" class="field-label">Fecha de Inicio <span class="text-rose-500 font-bold">*</span></label>
              <input type="date" id="fecha_creacion_editar" name="fecha_creacion" required class="input-field">
            </div>

            <div data-field-group>
              <label for="tratamiento_tipo_editar" class="field-label">Tipo de Tratamiento <span class="text-rose-500 font-bold">*</span></label>
              <input type="text" id="tratamiento_tipo_editar" name="tratamiento_tipo" maxlength="100" required class="input-field">
            </div>

            <div data-field-group>
              <label for="estado_actual_editar" class="field-label">Estado <span class="text-rose-500 font-bold">*</span></label>
              <select id="estado_actual_editar" name="estado_actual" required class="input-field">
                <option value="inicial">Fase Inicial</option>
                <option value="en_progreso">En Progreso</option>
                <option value="pausado">Pausado</option>
                <option value="seguimiento">Seguimiento</option>
                <option value="finalizado">Finalizado</option>
              </select>
            </div>
          </div>
        </div>

        <!-- SECCIÓN 2: EVALUACIÓN DIAGNÓSTICA Y SEGUIMIENTO -->
        <div>
          <div class="flex items-center gap-2 pb-2 mb-3.5 border-b border-slate-200 dark:border-slate-700/80">
            <i data-lucide="file-text" class="w-4 h-4 text-[#528397] dark:text-[#A7D0D8]"></i>
            <span class="text-xs font-extrabold uppercase tracking-wider text-[#2B4257] dark:text-[#A7D0D8]">2. Evaluación Diagnóstica y Seguimiento</span>
          </div>

          <div class="space-y-4">
            <div data-field-group>
              <label for="diagnostico_descripcion_editar" class="field-label">Diagnóstico <span class="text-rose-500 font-bold">*</span></label>
              <textarea id="diagnostico_descripcion_editar" name="diagnostico_descripcion" rows="2" maxlength="100" required class="input-field"></textarea>
            </div>

            <div data-field-group>
              <label for="observaciones_editar" class="field-label">Observaciones</label>
              <textarea id="observaciones_editar" name="observaciones" rows="2" maxlength="150" class="input-field"></textarea>
            </div>
          </div>
        </div>
      </div>

      <div class="px-6 py-3.5 border-t border-slate-200 dark:border-slate-700 flex items-center justify-between gap-3 shrink-0">
        <span class="text-xs"><span class="text-rose-500 font-bold">*</span> Campos obligatorios</span>
        <div class="flex items-center gap-2.5">
          <button type="button" data-modal-close="editarTratamientoModal" class="btn-secondary-action">Cancelar</button>
          <button type="submit" id="btnActualizarTratamiento" class="btn-primary-action">
            <i data-lucide="save" class="w-4 h-4"></i>
            <span>Guardar Cambios</span>
          </button>
        </div>
      </div>
    </form>
  </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
<?php require_once __DIR__ . '/../layouts/scripts.php'; ?>
<script>
  function abrirModalNuevoTratamiento() {
    const form = document.getElementById('formNuevoTratamiento');
    if (form) {
      form.reset();
      window.SystemValidations?.resetForm(form);
    }
    window.SystemUI?.openModal('nuevoTratamientoModal');
  }

  async function editarTratamiento(id) {
    const modal = document.getElementById('editarTratamientoModal');
    window.SystemUI?.openModal('editarTratamientoModal');
    const skelPromise = window.SystemUI?.showFormSkeleton(modal, 220);

    const fd = new FormData();
    fd.append('ajax_action', 'obtener_tratamiento');
    fd.append('id', id);
    const res = await fetch('?pagina=tratamiento', { method: 'POST', body: fd });
    const json = await res.json();
    await skelPromise;

    const t = json.data || {};
    document.getElementById('id_tratamiento_editar').value = t.id_tratamiento || id;
    document.getElementById('id_paciente_editar').value = t.id_paciente || '';
    document.getElementById('fecha_creacion_editar').value = t.fecha_creacion || '';
    document.getElementById('tratamiento_tipo_editar').value = t.tratamiento_tipo || '';
    document.getElementById('estado_actual_editar').value = t.estado_actual || 'inicial';
    document.getElementById('diagnostico_descripcion_editar').value = t.diagnostico_descripcion || '';
    document.getElementById('observaciones_editar').value = t.observaciones || '';
  }

  function eliminarTratamiento(id) {
    window.SystemAlerts?.confirmDelete(`el tratamiento #${id}`, async () => {
      const fd = new FormData();
      fd.append('ajax_action', 'eliminar_tratamiento');
      fd.append('id', id);
      const res = await fetch('?pagina=tratamiento', { method: 'POST', body: fd });
      const data = await res.json();
      if (data.success) {
        window.SystemAlerts.success('Eliminado', data.message || 'Tratamiento eliminado.');
        setTimeout(() => window.location.reload(), 650);
      } else {
        window.SystemAlerts.error('Error', data.message || 'No se pudo eliminar.');
      }
    });
  }

  document.addEventListener('DOMContentLoaded', () => {
    window.SystemUI?.revealTableFromSkeleton('tratamiento-skeleton', 'tabla-tratamiento-wrapper', 240);
    setTimeout(() => {
      window.SystemUI?.initDataTable('#tablaTratamientos');
    }, 260);

    const bindForm = (formId, btnId, modalId) => {
      const form = document.getElementById(formId);
      if (!form) return;
      form.addEventListener('submit', async (e) => {
        e.preventDefault();
        if (!window.SystemValidations?.validateForm(form)) return;
        const btn = document.getElementById(btnId);
        window.SystemUI?.setButtonLoading(btn, true, 'Guardando...');
        try {
          const res = await fetch('?pagina=tratamiento', { method: 'POST', body: new FormData(form) });
          const data = await res.json();
          if (data.success) {
            window.SystemUI?.closeModal(modalId);
            window.SystemAlerts.success('Operación exitosa', data.message || 'Tratamiento guardado.');
            setTimeout(() => window.location.reload(), 650);
          } else {
            window.SystemAlerts.error('Atención', data.message || 'Revise los datos ingresados.');
          }
        } catch (err) {
          window.SystemAlerts.error('Error de red', 'No se pudo conectar con el servidor.');
        } finally {
          window.SystemUI?.setButtonLoading(btn, false);
        }
      });
    };

    bindForm('formNuevoTratamiento', 'btnGuardarTratamiento', 'nuevoTratamientoModal');
    bindForm('formEditarTratamiento', 'btnActualizarTratamiento', 'editarTratamientoModal');
  });
</script>
</body>
</html>
