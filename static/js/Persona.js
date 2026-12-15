/**
 * Módulo de Gestión de Personal
 * Sala de Armas Jacinto Lara — Departamento de Psicología
 */

let personalDT = null;

function abrirModalRegistroPersonal() {
  const form = document.getElementById('registroPersonalForm');
  if (form) {
    form.reset();
    window.SystemValidations?.resetForm(form);
  }
  window.SystemUI?.openModal('modalRegistro');
}

async function cargarPersonal() {
  const fd = new FormData();
  fd.append('accion', 'consultar');
  try {
    const res = await fetch('?pagina=personal', { method: 'POST', body: fd });
    const data = await res.json();
    const rows = Array.isArray(data) ? data : (data.data || []);
    renderTablaPersonal(rows);
  } catch (e) {
    window.SystemUI?.revealTableFromSkeleton('personal-skeleton', 'tabla-personal-wrapper', 100);
    window.SystemAlerts?.error('Error al cargar', 'No se pudo consultar el listado de personal.');
  }
}

function renderTablaPersonal(rows) {
  if (personalDT) {
    personalDT.destroy();
    personalDT = null;
  }
  const tbody = document.getElementById('tablaBody');
  tbody.innerHTML = rows.map((p, idx) => {
    const jsonP = encodeURIComponent(JSON.stringify(p));
    return `
      <tr>
        <td class="text-xs text-slate-400 font-semibold">${idx + 1}</td>
        <td class="font-bold text-[#2B4257] dark:text-[#A7D0D8]">${p.cedula || ''}</td>
        <td class="font-semibold">${p.nombre || ''} ${p.apellido || ''}</td>
        <td>${p.telefono || ''}</td>
        <td>${p.direccion || ''}</td>
        <td>
          <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-[#DBE1F0] text-[#3F6A7C] dark:bg-[#75A5B8]/20 dark:text-[#A7D0D8]">
            ${p.rol || ''}
          </span>
        </td>
        <td class="text-center whitespace-nowrap">
          <div class="inline-flex items-center gap-1.5">
            <button type="button" onclick="editarPersonal('${jsonP}')" class="btn-edit-action" title="Modificar">
              <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
              <span>Editar</span>
            </button>
            <button type="button" onclick="eliminarPersonal('${p.cedula}')" class="btn-delete-action" title="Eliminar">
              <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
              <span>Eliminar</span>
            </button>
          </div>
        </td>
      </tr>
    `;
  }).join('');

  window.SystemUI?.revealTableFromSkeleton('personal-skeleton', 'tabla-personal-wrapper', 200);
  setTimeout(() => {
    personalDT = window.SystemUI?.initDataTable('#tablaPersonal');
    if (window.lucide) window.lucide.createIcons();
  }, 220);
}

async function editarPersonal(encoded) {
  const p = JSON.parse(decodeURIComponent(encoded));
  const modal = document.getElementById('modalModificar');
  window.SystemUI?.openModal('modalModificar');
  await window.SystemUI?.showFormSkeleton(modal, 220);

  document.getElementById('cedulaM').value = p.cedula || '';
  document.getElementById('nombreM').value = p.nombre || '';
  document.getElementById('apellidoM').value = p.apellido || '';
  document.getElementById('telefonoM').value = p.telefono || '';
  document.getElementById('direccionM').value = p.direccion || '';
  document.getElementById('rolM').value = p.rol || 'Doctor';
  document.getElementById('passwordM').value = '';
}

function eliminarPersonal(cedula) {
  window.SystemAlerts?.confirmDelete(`al personal con cédula ${cedula}`, async () => {
    const fd = new FormData();
    fd.append('accion', 'eliminar');
    fd.append('cedula', cedula);
    try {
      const res = await fetch('?pagina=personal', { method: 'POST', body: fd });
      const data = await res.json();
      if (data.resultado === 'eliminar' || data.status === 'success') {
        window.SystemAlerts?.success('Eliminado', data.mensaje || 'Registro eliminado correctamente.');
        cargarPersonal();
      } else {
        window.SystemAlerts?.error('Error', data.mensaje || 'No se pudo eliminar el registro.');
      }
    } catch (e) {
      window.SystemAlerts?.error('Error de red', 'No se pudo completar la operación.');
    }
  });
}

document.addEventListener('DOMContentLoaded', () => {
  cargarPersonal();

  const bindForm = (formId, btnId, modalId) => {
    const form = document.getElementById(formId);
    if (!form) return;
    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      if (!window.SystemValidations?.validateForm(form)) return;
      const btn = document.getElementById(btnId);
      window.SystemUI?.setButtonLoading(btn, true, 'Guardando...');
      try {
        const res = await fetch('?pagina=personal', { method: 'POST', body: new FormData(form) });
        const data = await res.json();
        if (data.resultado === 'registrar' || data.resultado === 'modificar' || data.status === 'success') {
          window.SystemUI?.closeModal(modalId);
          window.SystemAlerts?.success('Operación exitosa', data.mensaje || 'Datos guardados correctamente.');
          cargarPersonal();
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

  bindForm('registroPersonalForm', 'btnGuardarPersonal', 'modalRegistro');
  bindForm('modificarPersonalForm', 'btnActualizarPersonal', 'modalModificar');
});
