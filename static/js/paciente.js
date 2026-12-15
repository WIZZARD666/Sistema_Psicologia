/**
 * Módulo de Gestión de Pacientes / Atletas
 * Sala de Armas Jacinto Lara — Departamento de Psicología
 */

let pacientesDT = null;

function cambiarPasoRegistro(paso) {
  const s1 = document.getElementById('reg-step-1');
  const s2 = document.getElementById('reg-step-2');
  const p1 = document.getElementById('reg-pill-step-1');
  const p2 = document.getElementById('reg-pill-step-2');
  const btnPrev = document.getElementById('btnRegAnterior');
  const btnNext = document.getElementById('btnRegSiguiente');
  const btnSave = document.getElementById('btnGuardarPaciente');

  if (paso === 1) {
    s1.classList.remove('hidden');
    s2.classList.add('hidden');
    p1.className = 'wizard-step-pill active';
    p2.className = 'wizard-step-pill inactive';
    btnPrev.classList.add('hidden');
    btnNext.classList.remove('hidden');
    btnSave.classList.add('hidden');
  } else {
    s1.classList.add('hidden');
    s2.classList.remove('hidden');
    p1.className = 'wizard-step-pill inactive';
    p2.className = 'wizard-step-pill active';
    btnPrev.classList.remove('hidden');
    btnNext.classList.add('hidden');
    btnSave.classList.remove('hidden');
  }
}

function avanzarPasoRegistro() {
  const camposPaso1 = ['cedula', 'nombre', 'apellido', 'fecha_nacimiento', 'genero'];
  let valido = true;

  camposPaso1.forEach((id) => {
    const el = document.getElementById(id);
    if (el && window.SystemValidations?.validateField) {
      if (!window.SystemValidations.validateField(el)) valido = false;
    } else if (el && !el.checkValidity()) {
      el.reportValidity();
      valido = false;
    }
  });

  if (!valido) {
    window.SystemAlerts?.warning(
      'Campos incompletos',
      'Complete correctamente los datos personales antes de continuar.'
    );
    return;
  }
  cambiarPasoRegistro(2);
}

function cambiarPasoModificar(paso) {
  const s1 = document.getElementById('mod-step-1');
  const s2 = document.getElementById('mod-step-2');
  const p1 = document.getElementById('mod-pill-step-1');
  const p2 = document.getElementById('mod-pill-step-2');
  const btnPrev = document.getElementById('btnModAnterior');
  const btnNext = document.getElementById('btnModSiguiente');
  const btnSave = document.getElementById('btnActualizarPaciente');

  if (paso === 1) {
    s1.classList.remove('hidden');
    s2.classList.add('hidden');
    p1.className = 'wizard-step-pill active cursor-pointer';
    p2.className = 'wizard-step-pill inactive cursor-pointer';
    btnPrev.classList.add('hidden');
    btnNext.classList.remove('hidden');
    btnSave.classList.add('hidden');
  } else {
    s1.classList.add('hidden');
    s2.classList.remove('hidden');
    p1.className = 'wizard-step-pill inactive cursor-pointer';
    p2.className = 'wizard-step-pill active cursor-pointer';
    btnPrev.classList.remove('hidden');
    btnNext.classList.add('hidden');
    btnSave.classList.remove('hidden');
  }
}

function avanzarPasoModificar() {
  const camposPaso1 = ['nombreM', 'apellidoM', 'fecha_nacimientoM', 'generoM'];
  let valido = true;

  camposPaso1.forEach((id) => {
    const el = document.getElementById(id);
    if (el && window.SystemValidations?.validateField) {
      if (!window.SystemValidations.validateField(el)) valido = false;
    } else if (el && !el.checkValidity()) {
      el.reportValidity();
      valido = false;
    }
  });

  if (!valido) {
    window.SystemAlerts?.warning(
      'Campos incompletos',
      'Verifique los datos personales antes de continuar.'
    );
    return;
  }
  cambiarPasoModificar(2);
}

function abrirModalRegistroPaciente() {
  const form = document.getElementById('formularioRegistropaciente');
  if (form) {
    form.reset();
    window.SystemValidations?.resetForm(form);
  }
  cambiarPasoRegistro(1);
  window.SystemUI?.openModal('registropacienteModal');
}

async function cargarPacientes() {
  const fd = new FormData();
  fd.append('accion', 'consultar');
  try {
    const res = await fetch('?pagina=pacientes', { method: 'POST', body: fd });
    const data = await res.json();
    const rows = Array.isArray(data) ? data : (data.data || []);
    renderTablaPacientes(rows);
  } catch (e) {
    window.SystemUI?.revealTableFromSkeleton('pacientes-skeleton', 'tabla-pacientes-wrapper', 100);
    window.SystemAlerts?.error('Error al cargar', 'No se pudieron consultar los pacientes.');
  }
}

function renderTablaPacientes(rows) {
  if (pacientesDT) {
    pacientesDT.destroy();
    pacientesDT = null;
  }
  const tbody = document.getElementById('tablapacientes');
  tbody.innerHTML = rows.map((p) => {
    const jsonP = encodeURIComponent(JSON.stringify(p));
    return `
      <tr>
        <td class="font-bold text-[#2B4257] dark:text-[#A7D0D8]">${p.cedula || ''}</td>
        <td class="font-semibold">${p.nombre || ''} ${p.apellido || ''}</td>
        <td>${p.telefono || ''}</td>
        <td class="text-xs">${p.email || ''}</td>
        <td>${p.fecha_nacimiento || ''}</td>
        <td class="capitalize">${p.genero || ''}</td>
        <td>${p.ciudad || ''}${p.pais ? ', ' + p.pais : ''}</td>
        <td class="text-center whitespace-nowrap">
          <div class="inline-flex items-center gap-1.5">
            <button type="button" onclick="editarPaciente('${jsonP}')" class="btn-edit-action" title="Modificar">
              <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
              <span>Editar</span>
            </button>
            <button type="button" onclick="eliminarPaciente('${p.cedula}')" class="btn-delete-action" title="Eliminar">
              <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
              <span>Eliminar</span>
            </button>
          </div>
        </td>
      </tr>
    `;
  }).join('');

  window.SystemUI?.revealTableFromSkeleton('pacientes-skeleton', 'tabla-pacientes-wrapper', 200);
  setTimeout(() => {
    pacientesDT = window.SystemUI?.initDataTable('#tablaPacientes');
    if (window.lucide) window.lucide.createIcons();
  }, 220);
}

async function editarPaciente(encoded) {
  const p = JSON.parse(decodeURIComponent(encoded));
  const modal = document.getElementById('modificarpacienteModal');
  cambiarPasoModificar(1);
  window.SystemUI?.openModal('modificarpacienteModal');
  await window.SystemUI?.showFormSkeleton(modal, 220);

  document.getElementById('modificar_id').value = p.id_paciente || '';
  document.getElementById('cedulaM').value = p.cedula || '';
  document.getElementById('nombreM').value = p.nombre || '';
  document.getElementById('apellidoM').value = p.apellido || '';
  document.getElementById('telefonoM').value = p.telefono || '';
  document.getElementById('emailM').value = p.email || '';
  document.getElementById('fecha_nacimientoM').value = p.fecha_nacimiento || '';
  document.getElementById('generoM').value = (p.genero || '').toLowerCase();
  document.getElementById('paisM').value = p.pais || 'Venezuela';
  document.getElementById('ciudadM').value = p.ciudad || 'Barquisimeto';
}

function eliminarPaciente(cedula) {
  window.SystemAlerts?.confirmDelete(`al paciente con cédula ${cedula}`, async () => {
    const fd = new FormData();
    fd.append('accion', 'eliminar');
    fd.append('cedula', cedula);
    try {
      const res = await fetch('?pagina=pacientes', { method: 'POST', body: fd });
      const data = await res.json();
      if (data.resultado === 'eliminar' || data.status === 'success') {
        window.SystemAlerts?.success('Eliminado', data.mensaje || 'Paciente eliminado correctamente.');
        cargarPacientes();
      } else {
        window.SystemAlerts?.error('Error', data.mensaje || 'No se pudo eliminar el paciente.');
      }
    } catch (e) {
      window.SystemAlerts?.error('Error de red', 'No se pudo completar la operación.');
    }
  });
}

document.addEventListener('DOMContentLoaded', () => {
  cargarPacientes();

  const bindAjaxForm = (formId, btnId, modalId) => {
    const form = document.getElementById(formId);
    if (!form) return;
    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      if (!window.SystemValidations?.validateForm(form)) return;
      const btn = document.getElementById(btnId);
      window.SystemUI?.setButtonLoading(btn, true, 'Guardando...');
      try {
        const res = await fetch('?pagina=pacientes', { method: 'POST', body: new FormData(form) });
        const data = await res.json();
        if (data.resultado === 'registrar' || data.resultado === 'modificar' || data.status === 'success') {
          window.SystemUI?.closeModal(modalId);
          window.SystemAlerts?.success('Operación exitosa', data.mensaje || 'Registro guardado correctamente.');
          cargarPacientes();
        } else {
          window.SystemAlerts?.error('Atención', data.mensaje || 'No se pudo guardar el registro.');
        }
      } catch (err) {
        window.SystemAlerts?.error('Error de red', 'No se pudo conectar con el servidor.');
      } finally {
        window.SystemUI?.setButtonLoading(btn, false);
      }
    });
  };

  bindAjaxForm('formularioRegistropaciente', 'btnGuardarPaciente', 'registropacienteModal');
  bindAjaxForm('formularioModificarpaciente', 'btnActualizarPaciente', 'modificarpacienteModal');
});
