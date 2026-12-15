<?php
$pageTitle = 'Agenda de Citas';
$activeModule = 'cita';
require_once __DIR__ . '/../layouts/head.php';
require_once __DIR__ . '/../layouts/sidebar.php';
require_once __DIR__ . '/../layouts/topbar.php';

use Yahir\Compo\Pacientes as PacientesModelo;
$pacientes = [];
try {
    $pacienteModel = new PacientesModelo();
    $pacientes = $pacienteModel->listarpaciente() ?? [];
} catch (Throwable $e) {
    $pacientes = [];
}

$headerTitle = 'Agenda de Citas Psicológicas';
$headerSubtitle = 'Programación de sesiones individuales y evaluaciones deportivas';
$headerIcon = 'calendar-days';
$primaryBtnText = 'Nueva Cita';
$primaryBtnOnclick = "abrirModalNuevaCita()";
$pdfHref = '?pagina=reportes&modulo=citas';
require_once __DIR__ . '/../components/page_header.php';
?>

<!-- Contenedor del Calendario -->
<div id="calendar-container" class="card-surface p-6">
  <div id="calendar" class="min-h-[600px]"></div>
</div>

<!-- ==========================================================================
     MODAL PROGRAMAR NUEVA CITA (SECCIONES DENTRO DEL MISMO MODAL)
     ========================================================================== -->
<div id="GuardarModal" data-modal-backdrop class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/60 backdrop-blur-xs p-4">
  <div class="w-full max-w-2xl rounded-2xl bg-white dark:bg-[#131E2E] border border-slate-200 dark:border-slate-700 shadow-2xl overflow-hidden flex flex-col max-h-[90vh]">
    <div class="modal-header-sky">
      <div class="flex items-center gap-3">
        <div class="modal-header-icon">
          <i data-lucide="calendar-plus" class="w-5 h-5"></i>
        </div>
        <div>
          <h3 class="text-base font-extrabold leading-tight">Programar Nueva Cita</h3>
          <p class="text-xs">Seleccione paciente, horario y detalles de la sesión</p>
        </div>
      </div>
      <button type="button" data-modal-close="GuardarModal" class="p-2 rounded-xl cursor-pointer">
        <i data-lucide="x" class="w-5 h-5"></i>
      </button>
    </div>

    <form id="formEvento" method="POST" action="?pagina=cita" data-validate="true" class="flex flex-col flex-1 overflow-hidden">
      <input type="hidden" name="guardar_cita" value="1">

      <div class="p-6 overflow-y-auto space-y-5">
        <!-- SECCIÓN 1: DATOS DE LA SESIÓN -->
        <div>
          <div class="flex items-center gap-2 pb-2 mb-3.5 border-b border-slate-200 dark:border-slate-700/80">
            <i data-lucide="clipboard-list" class="w-4 h-4 text-[#528397] dark:text-[#A7D0D8]"></i>
            <span class="text-xs font-extrabold uppercase tracking-wider text-[#2B4257] dark:text-[#A7D0D8]">1. Datos de la Sesión</span>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div data-field-group>
              <label for="id_paciente" class="field-label">Paciente / Atleta <span class="text-rose-500 font-bold">*</span></label>
              <select id="id_paciente" name="id_paciente" required class="input-field">
                <option value="">Seleccione un paciente...</option>
                <?php foreach ($pacientes as $p): ?>
                  <option value="<?= htmlspecialchars($p['id_paciente']) ?>">
                    <?= htmlspecialchars(($p['nombre'] ?? '') . ' ' . ($p['apellido'] ?? '')) ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>

            <div data-field-group>
              <label for="title" class="field-label">Título de la Cita <span class="text-rose-500 font-bold">*</span></label>
              <input type="text" id="title" name="title" maxlength="30" required placeholder="Ej: Evaluación Pre-Competencia" class="input-field">
              <p class="field-hint">Máximo 30 caracteres.</p>
            </div>

            <div data-field-group class="md:col-span-2">
              <label for="descripcion" class="field-label">Descripción <span class="text-rose-500 font-bold">*</span></label>
              <textarea id="descripcion" name="descripcion" rows="2" maxlength="200" required placeholder="Motivo o notas de la sesión" class="input-field"></textarea>
              <p class="field-hint">Máximo 200 caracteres.</p>
            </div>
          </div>
        </div>

        <!-- SECCIÓN 2: HORARIO Y APARIENCIA -->
        <div>
          <div class="flex items-center gap-2 pb-2 mb-3.5 border-b border-slate-200 dark:border-slate-700/80">
            <i data-lucide="clock" class="w-4 h-4 text-[#528397] dark:text-[#A7D0D8]"></i>
            <span class="text-xs font-extrabold uppercase tracking-wider text-[#2B4257] dark:text-[#A7D0D8]">2. Horario y Apariencia en Agenda</span>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div data-field-group>
              <label for="start" class="field-label">Inicio <span class="text-rose-500 font-bold">*</span></label>
              <input type="datetime-local" id="start" name="start" required class="input-field">
            </div>

            <div data-field-group>
              <label for="end" class="field-label">Fin <span class="text-rose-500 font-bold">*</span></label>
              <input type="datetime-local" id="end" name="end" required class="input-field">
            </div>

            <div>
              <label for="color" class="field-label">Color Fondo</label>
              <input type="color" id="color" name="color" value="#528397" class="w-full h-10 rounded-xl border border-slate-300 dark:border-slate-600 cursor-pointer">
            </div>

            <div>
              <label for="textoColor" class="field-label">Color Texto</label>
              <input type="color" id="textoColor" name="textColor" value="#FFFFFF" class="w-full h-10 rounded-xl border border-slate-300 dark:border-slate-600 cursor-pointer">
            </div>
          </div>
        </div>
      </div>

      <div class="px-6 py-3.5 border-t border-slate-200 dark:border-slate-700 flex items-center justify-between gap-3 shrink-0">
        <span class="text-xs"><span class="text-rose-500 font-bold">*</span> Campos obligatorios</span>
        <div class="flex items-center gap-2.5">
          <button type="button" data-modal-close="GuardarModal" class="btn-secondary-action">Cancelar</button>
          <button type="submit" id="btnGuardarCita" class="btn-primary-action">
            <i data-lucide="save" class="w-4 h-4"></i>
            <span>Guardar Cita</span>
          </button>
        </div>
      </div>
    </form>
  </div>
</div>

<!-- ==========================================================================
     MODAL VISUALIZAR / EDITAR / ELIMINAR CITA
     ========================================================================== -->
<div id="ModalVisualizar" data-modal-backdrop class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/60 backdrop-blur-xs p-4">
  <div class="w-full max-w-2xl rounded-2xl bg-white dark:bg-[#131E2E] border border-slate-200 dark:border-slate-700 shadow-2xl overflow-hidden flex flex-col max-h-[90vh]">
    <div class="modal-header-sky">
      <div class="flex items-center gap-3">
        <div class="modal-header-icon">
          <i data-lucide="calendar-check" class="w-5 h-5"></i>
        </div>
        <div>
          <h3 class="text-base font-extrabold leading-tight">Detalles de la Cita</h3>
          <p id="nombrePacienteVisualizar" class="text-xs font-bold"></p>
        </div>
      </div>
      <button type="button" data-modal-close="ModalVisualizar" class="p-2 rounded-xl cursor-pointer">
        <i data-lucide="x" class="w-5 h-5"></i>
      </button>
    </div>

    <form id="formVisualizar" data-validate="true" class="flex flex-col flex-1 overflow-hidden">
      <input type="hidden" id="idVisualizar" name="id">
      <input type="hidden" name="actualizar_cita" value="1">

      <div class="p-6 overflow-y-auto space-y-5">
        <!-- SECCIÓN 1: DATOS DE LA SESIÓN -->
        <div>
          <div class="flex items-center gap-2 pb-2 mb-3.5 border-b border-slate-200 dark:border-slate-700/80">
            <i data-lucide="clipboard-list" class="w-4 h-4 text-[#528397] dark:text-[#A7D0D8]"></i>
            <span class="text-xs font-extrabold uppercase tracking-wider text-[#2B4257] dark:text-[#A7D0D8]">1. Datos de la Sesión</span>
          </div>

          <div class="space-y-4">
            <div data-field-group>
              <label for="titleVisualizar" class="field-label">Título <span class="text-rose-500 font-bold">*</span></label>
              <input type="text" id="titleVisualizar" name="title" maxlength="30" required class="input-field">
            </div>

            <div data-field-group>
              <label for="descripcionVisualizar" class="field-label">Descripción <span class="text-rose-500 font-bold">*</span></label>
              <textarea id="descripcionVisualizar" name="descripcion" rows="2" maxlength="200" required class="input-field"></textarea>
            </div>
          </div>
        </div>

        <!-- SECCIÓN 2: HORARIO Y APARIENCIA -->
        <div>
          <div class="flex items-center gap-2 pb-2 mb-3.5 border-b border-slate-200 dark:border-slate-700/80">
            <i data-lucide="clock" class="w-4 h-4 text-[#528397] dark:text-[#A7D0D8]"></i>
            <span class="text-xs font-extrabold uppercase tracking-wider text-[#2B4257] dark:text-[#A7D0D8]">2. Horario y Apariencia en Agenda</span>
          </div>

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div data-field-group>
              <label for="startVisualizar" class="field-label">Inicio <span class="text-rose-500 font-bold">*</span></label>
              <input type="datetime-local" id="startVisualizar" name="start" required class="input-field">
            </div>

            <div data-field-group>
              <label for="endVisualizar" class="field-label">Fin <span class="text-rose-500 font-bold">*</span></label>
              <input type="datetime-local" id="endVisualizar" name="end" required class="input-field">
            </div>

            <div>
              <label for="colorVisualizar" class="field-label">Color Fondo</label>
              <input type="color" id="colorVisualizar" name="color" class="w-full h-10 rounded-xl border border-slate-300 dark:border-slate-600 cursor-pointer">
            </div>

            <div>
              <label for="textoColorVisualizar" class="field-label">Color Texto</label>
              <input type="color" id="textoColorVisualizar" name="textColor" class="w-full h-10 rounded-xl border border-slate-300 dark:border-slate-600 cursor-pointer">
            </div>
          </div>
        </div>
      </div>

      <div class="px-6 py-3.5 border-t border-slate-200 dark:border-slate-700 flex flex-wrap items-center justify-between gap-2 shrink-0">
        <button type="button" id="btnEliminarCita" class="btn-delete-action px-4 py-2 text-sm">
          <i data-lucide="trash-2" class="w-4 h-4"></i>
          <span>Eliminar Cita</span>
        </button>
        <div class="flex items-center gap-2.5">
          <button type="button" data-modal-close="ModalVisualizar" class="btn-secondary-action">Cancelar</button>
          <button type="submit" id="btnActualizarCita" class="btn-primary-action">
            <i data-lucide="save" class="w-4 h-4"></i>
            <span>Actualizar</span>
          </button>
        </div>
      </div>
    </form>
  </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
<?php require_once __DIR__ . '/../layouts/scripts.php'; ?>
<script src="static/js/index.global.min.js"></script>
<script>
  let calendar = null;

  function abrirModalNuevaCita(fecha = '') {
    const form = document.getElementById('formEvento');
    if (form) {
      form.reset();
      window.SystemValidations?.resetForm(form);
    }
    if (fecha) {
      document.getElementById('start').value = fecha.includes('T') ? fecha.slice(0, 16) : `${fecha}T09:00`;
      document.getElementById('end').value = fecha.includes('T') ? fecha.slice(0, 16) : `${fecha}T10:00`;
    }
    window.SystemUI?.openModal('GuardarModal');
  }

  document.addEventListener('DOMContentLoaded', () => {
    const calendarEl = document.getElementById('calendar');
    if (calendarEl && typeof FullCalendar !== 'undefined') {
      calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        locale: 'es',
        headerToolbar: {
          left: 'prev,next today',
          center: 'title',
          right: 'dayGridMonth,timeGridWeek,timeGridDay',
        },
        events: '?pagina=cita&ajax=1',
        dateClick(info) {
          abrirModalNuevaCita(info.dateStr);
        },
        eventClick(info) {
          const ev = info.event;
          document.getElementById('idVisualizar').value = ev.id;
          document.getElementById('titleVisualizar').value = ev.title || '';
          document.getElementById('descripcionVisualizar').value = ev.extendedProps.descripcion || '';
          document.getElementById('nombrePacienteVisualizar').textContent = ev.extendedProps.paciente || '';
          document.getElementById('startVisualizar').value = ev.startStr ? ev.startStr.slice(0, 16) : '';
          document.getElementById('endVisualizar').value = ev.endStr ? ev.endStr.slice(0, 16) : '';
          document.getElementById('colorVisualizar').value = ev.backgroundColor || '#528397';
          document.getElementById('textoColorVisualizar').value = ev.textColor || '#FFFFFF';
          window.SystemUI?.openModal('ModalVisualizar');
        },
      });
      calendar.render();
    }

    const formNuevo = document.getElementById('formEvento');
    if (formNuevo) {
      formNuevo.addEventListener('submit', async (e) => {
        e.preventDefault();
        if (!window.SystemValidations?.validateForm(formNuevo)) return;
        const btn = document.getElementById('btnGuardarCita');
        window.SystemUI?.setButtonLoading(btn, true, 'Guardando...');
        try {
          const res = await fetch('?pagina=cita', { method: 'POST', body: new FormData(formNuevo) });
          const data = await res.json();
          if (data.resultado === 'ok' || data.resultado === 'registrado' || data.status === 'success') {
            window.SystemUI?.closeModal('GuardarModal');
            window.SystemAlerts?.success('Cita agendada', data.mensaje || 'La cita fue registrada.');
            if (calendar) calendar.refetchEvents();
          } else {
            window.SystemAlerts.error('Atención', data.mensaje || 'No se pudo guardar la cita.');
          }
        } catch (err) {
          window.SystemAlerts.error('Error de red', 'No se pudo conectar con el servidor.');
        } finally {
          window.SystemUI.setButtonLoading(btn, false);
        }
      });
    }

    const formEdit = document.getElementById('formVisualizar');
    if (formEdit) {
      formEdit.addEventListener('submit', async (e) => {
        e.preventDefault();
        if (!window.SystemValidations?.validateForm(formEdit)) return;
        const btn = document.getElementById('btnActualizarCita');
        window.SystemUI?.setButtonLoading(btn, true, 'Actualizando...');
        try {
          const res = await fetch('?pagina=cita', { method: 'POST', body: new FormData(formEdit) });
          const data = await res.json();
          if (data.resultado === 'ok' || data.status === 'success') {
            window.SystemUI?.closeModal('ModalVisualizar');
            window.SystemAlerts.success('Actualizada', data.mensaje || 'Cita actualizada.');
            if (calendar) calendar.refetchEvents();
          } else {
            window.SystemAlerts.error('Atención', data.mensaje || 'No se pudo actualizar.');
          }
        } catch (err) {
          window.SystemAlerts.error('Error de red', 'No se pudo conectar con el servidor.');
        } finally {
          window.SystemUI.setButtonLoading(btn, false);
        }
      });
    }

    const btnDel = document.getElementById('btnEliminarCita');
    if (btnDel) {
      btnDel.addEventListener('click', () => {
        const idCita = document.getElementById('idVisualizar').value;
        window.SystemAlerts.confirmDelete('esta cita programada', async () => {
          const fd = new FormData();
          fd.append('eliminar_cita', '1');
          fd.append('id_cita', idCita);
          await fetch('?pagina=cita', { method: 'POST', body: fd });
          window.SystemUI?.closeModal('ModalVisualizar');
          window.SystemAlerts.success('Eliminada', 'La cita ha sido eliminada.');
          if (calendar) calendar.refetchEvents();
        });
      });
    }
  });
</script>
</body>
</html>
