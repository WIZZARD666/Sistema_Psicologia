<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['datos_personal'])) {
    header('Location: ?pagina=login');
    exit;
}

$pageTitle = 'Perfil y Preferencias';
$activeModule = 'profile';
require_once __DIR__ . '/../layouts/head.php';
require_once __DIR__ . '/../layouts/sidebar.php';
require_once __DIR__ . '/../layouts/topbar.php';

$datos_perfil = $_SESSION['datos_personal'];
$nombre    = htmlspecialchars($datos_perfil['nombre'] ?? '');
$apellido  = htmlspecialchars($datos_perfil['apellido'] ?? '');
$direccion = htmlspecialchars($datos_perfil['direccion'] ?? '');
$cedula    = htmlspecialchars($_SESSION['usu'] ?? '');
$telefono  = htmlspecialchars($datos_perfil['telefono'] ?? '');
$rol       = htmlspecialchars($datos_perfil['rol'] ?? '');
$email     = htmlspecialchars($datos_perfil['email'] ?? '');

$headerTitle = 'Perfil y Preferencias';
$headerSubtitle = 'Administre sus datos profesionales, seguridad de cuenta y preferencias visuales';
$headerIcon = 'user-cog';
require_once __DIR__ . '/../components/page_header.php';
?>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
  <!-- Columna Izquierda: Datos Personales -->
  <div id="perfil-datos-card" class="card-surface lg:col-span-2 overflow-hidden flex flex-col">
    <div class="modal-header-sky">
      <div class="flex items-center gap-3">
        <div class="modal-header-icon">
          <i data-lucide="user-cog" class="w-5 h-5"></i>
        </div>
        <div>
          <h2 class="text-base font-extrabold leading-tight">Datos del Perfil</h2>
          <p class="text-xs font-medium">Cédula: <?= $cedula ?> · Cargo: <?= $rol ?></p>
        </div>
      </div>
    </div>

    <form id="formEditarPerfil" method="POST" action="?pagina=profile" data-validate="true" class="flex flex-col flex-1 justify-between">
      <input type="hidden" name="accion" value="modificar_perfil">
      <input type="hidden" name="cedula_actual" value="<?= $cedula ?>">

      <div class="p-6 space-y-5">
        <div class="flex items-center gap-2 pb-2 border-b border-slate-200 dark:border-slate-700/80">
          <i data-lucide="id-card" class="w-4 h-4 text-[#528397] dark:text-[#A7D0D8]"></i>
          <span class="text-xs font-extrabold uppercase tracking-wider text-[#2B4257] dark:text-[#A7D0D8]">Información Profesional y Contacto</span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div data-field-group>
            <label for="nombre_modificar" class="field-label">Nombre <span class="text-rose-500 font-bold">*</span></label>
            <input type="text" id="nombre_modificar" name="nombre_modificar" value="<?= $nombre ?>" maxlength="32" data-rule="letters" required class="input-field">
            <p class="field-hint">Solo letras, máximo 32 caracteres.</p>
          </div>

          <div data-field-group>
            <label for="apellido_modificar" class="field-label">Apellido <span class="text-rose-500 font-bold">*</span></label>
            <input type="text" id="apellido_modificar" name="apellido_modificar" value="<?= $apellido ?>" maxlength="32" data-rule="letters" required class="input-field">
            <p class="field-hint">Solo letras, máximo 32 caracteres.</p>
          </div>

          <div data-field-group>
            <label for="telefono_modificar" class="field-label">Teléfono <span class="text-rose-500 font-bold">*</span></label>
            <input type="text" id="telefono_modificar" name="telefono_modificar" value="<?= $telefono ?>" maxlength="14" data-rule="phone" required class="input-field">
            <p class="field-hint">Entre 10 y 15 dígitos numéricos.</p>
          </div>

          <div data-field-group>
            <label for="email_modificar" class="field-label">Correo Electrónico</label>
            <input type="email" id="email_modificar" name="email_modificar" value="<?= $email ?>" maxlength="60" data-rule="email" placeholder="ejemplo@correo.com" class="input-field">
            <p class="field-hint">Opcional · Notificaciones y recuperación.</p>
          </div>

          <div data-field-group class="sm:col-span-2">
            <label for="direccion_modificar" class="field-label">Dirección / Especialidad <span class="text-rose-500 font-bold">*</span></label>
            <input type="text" id="direccion_modificar" name="direccion_modificar" value="<?= $direccion ?>" maxlength="60" required class="input-field">
            <p class="field-hint">Máximo 60 caracteres.</p>
          </div>
        </div>
      </div>

      <div class="px-6 py-3.5 border-t border-slate-200 dark:border-slate-700 bg-[#EEF3F9]/60 dark:bg-[#162231]/60 flex items-center justify-between gap-3">
        <span class="text-xs text-slate-500 dark:text-slate-400"><span class="text-rose-500 font-bold">*</span> Campos obligatorios</span>
        <button type="submit" id="btnGuardarPerfil" class="btn-primary-action">
          <i data-lucide="save" class="w-4 h-4"></i>
          <span>Guardar Cambios</span>
        </button>
      </div>
    </form>
  </div>

  <!-- Columna Derecha: Preferencias del Sistema -->
  <div id="perfil-preferencias-card" class="card-surface overflow-hidden flex flex-col">
    <div class="modal-header-sky">
      <div class="flex items-center gap-3">
        <div class="modal-header-icon">
          <i data-lucide="sliders" class="w-5 h-5"></i>
        </div>
        <div>
          <h2 class="text-base font-extrabold leading-tight">Preferencias del Sistema</h2>
          <p class="text-xs font-medium">Guardado automático en este navegador</p>
        </div>
      </div>
    </div>

    <div class="p-6 space-y-5 flex-1">
      <div class="flex items-center gap-2 pb-2 border-b border-slate-200 dark:border-slate-700/80">
        <i data-lucide="palette" class="w-4 h-4 text-[#528397] dark:text-[#A7D0D8]"></i>
        <span class="text-xs font-extrabold uppercase tracking-wider text-[#2B4257] dark:text-[#A7D0D8]">Apariencia y Visualización</span>
      </div>

      <!-- Switch Modo Oscuro -->
      <label class="flex items-center justify-between gap-3 cursor-pointer py-1">
        <div>
          <p class="text-sm font-bold text-[#2B4257] dark:text-white">Modo Oscuro</p>
          <p class="text-xs text-slate-500 dark:text-slate-400">Reduce fatiga visual en jornadas largas</p>
        </div>
        <input type="checkbox" data-theme-switch class="w-5 h-5 accent-[#3F6D81] dark:accent-[#E0C323] rounded cursor-pointer">
      </label>

      <!-- Switch Tour Guiado Automático -->
      <label class="flex items-center justify-between gap-3 cursor-pointer py-1 border-t border-slate-200/70 dark:border-slate-700/60 pt-4">
        <div>
          <p class="text-sm font-bold text-[#2B4257] dark:text-white">Tour Guiado Automático</p>
          <p class="text-xs text-slate-500 dark:text-slate-400">Mostrar guía al ingresar a cada módulo</p>
        </div>
        <input type="checkbox" id="pref-tour-auto" class="w-5 h-5 accent-[#3F6D81] dark:accent-[#E0C323] rounded cursor-pointer">
      </label>

      <!-- Filas por tabla -->
      <div class="border-t border-slate-200/70 dark:border-slate-700/60 pt-4">
        <label for="pref-table-rows" class="field-label">Filas por defecto en tablas</label>
        <select id="pref-table-rows" class="input-field">
          <option value="10">10 registros</option>
          <option value="25">25 registros</option>
          <option value="50">50 registros</option>
        </select>
      </div>
    </div>
  </div>

  <!-- Seguridad y Contraseña -->
  <div class="card-surface lg:col-span-3 overflow-hidden">
    <div class="modal-header-sky">
      <div class="flex items-center gap-3">
        <div class="modal-header-icon">
          <i data-lucide="shield-check" class="w-5 h-5"></i>
        </div>
        <div>
          <h2 class="text-base font-extrabold leading-tight">Seguridad y Contraseña</h2>
          <p class="text-xs font-medium">Actualice su clave de acceso periódicamente</p>
        </div>
      </div>
    </div>

    <form id="formCambiarPassword" method="POST" action="?pagina=profile" data-validate="true" class="flex flex-col">
      <input type="hidden" name="accion" value="cambiar_password">
      <input type="hidden" name="cedula_clave" value="<?= $cedula ?>">

      <div class="p-6 grid grid-cols-1 md:grid-cols-3 gap-4 items-start">
        <div data-field-group>
          <label for="password_actual" class="field-label">Contraseña Actual <span class="text-rose-500 font-bold">*</span></label>
          <input type="password" id="password_actual" name="password_actual" maxlength="64" required class="input-field">
        </div>

        <div data-field-group>
          <label for="password_nueva" class="field-label">Nueva Contraseña <span class="text-rose-500 font-bold">*</span></label>
          <input type="password" id="password_nueva" name="password_nueva" minlength="6" maxlength="64" required class="input-field">
          <div class="mt-2 h-1.5 w-full rounded-full bg-slate-200 dark:bg-slate-700 overflow-hidden">
            <div id="password-strength-bar" class="h-full w-0 transition-all duration-200 bg-rose-500"></div>
          </div>
          <p id="password-strength-text" class="field-hint">Mínimo 6 caracteres.</p>
        </div>

        <div data-field-group>
          <label for="password_confirmar" class="field-label">Confirmar Contraseña <span class="text-rose-500 font-bold">*</span></label>
          <input type="password" id="password_confirmar" name="password_confirmar" minlength="6" maxlength="64" required class="input-field">
        </div>
      </div>

      <div class="px-6 py-3.5 border-t border-slate-200 dark:border-slate-700 bg-[#EEF3F9]/60 dark:bg-[#162231]/60 flex items-center justify-between gap-3">
        <span class="text-xs text-slate-500 dark:text-slate-400"><span class="text-rose-500 font-bold">*</span> Campos obligatorios</span>
        <button type="submit" id="btnCambiarClave" class="btn-pdf-action">
          <i data-lucide="key-round" class="w-4 h-4"></i>
          <span>Actualizar Contraseña</span>
        </button>
      </div>
    </form>
  </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
<?php require_once __DIR__ . '/../layouts/scripts.php'; ?>
<script>
  document.addEventListener('DOMContentLoaded', () => {
    // Preferencias en localStorage
    const tourSwitch = document.getElementById('pref-tour-auto');
    const rowsSelect = document.getElementById('pref-table-rows');

    if (tourSwitch) {
      tourSwitch.checked = localStorage.getItem('sp_tour_auto') === 'true';
      tourSwitch.addEventListener('change', () => {
        localStorage.setItem('sp_tour_auto', tourSwitch.checked ? 'true' : 'false');
        window.SystemAlerts?.toast(
          tourSwitch.checked ? 'Tour guiado automático activado' : 'Tour guiado automático desactivado',
          'success'
        );
      });
    }

    if (rowsSelect) {
      rowsSelect.value = localStorage.getItem('sp_table_rows') || '10';
      rowsSelect.addEventListener('change', () => {
        localStorage.setItem('sp_table_rows', rowsSelect.value);
        window.SystemAlerts?.toast(`Tablas configuradas a ${rowsSelect.value} filas`, 'success');
      });
    }

    // Barra visual de fortaleza de contraseña
    const pwdInput = document.getElementById('password_nueva');
    const bar = document.getElementById('password-strength-bar');
    const barText = document.getElementById('password-strength-text');
    if (pwdInput && bar && barText) {
      pwdInput.addEventListener('input', () => {
        const v = pwdInput.value;
        let score = 0;
        if (v.length >= 6) score++;
        if (/[A-Z]/.test(v) && /[a-z]/.test(v)) score++;
        if (/\d/.test(v)) score++;
        if (/[^A-Za-z0-9]/.test(v)) score++;

        const widths = ['0%', '25%', '50%', '75%', '100%'];
        const colors = ['bg-rose-500', 'bg-rose-500', 'bg-amber-500', 'bg-sky-500', 'bg-emerald-500'];
        const labels = ['Mínimo 6 caracteres.', 'Seguridad débil', 'Seguridad media', 'Seguridad buena', 'Seguridad excelente'];

        bar.style.width = widths[score];
        bar.className = `h-full transition-all duration-200 ${colors[score]}`;
        barText.textContent = labels[score];
      });
    }

    // Envío AJAX de Perfil
    const formPerfil = document.getElementById('formEditarPerfil');
    if (formPerfil) {
      formPerfil.addEventListener('submit', async (e) => {
        e.preventDefault();
        if (!window.SystemValidations?.validateForm(formPerfil)) return;
        const btn = document.getElementById('btnGuardarPerfil');
        window.SystemUI?.setButtonLoading(btn, true, 'Guardando...');
        try {
          const res = await fetch('?pagina=profile', { method: 'POST', body: new FormData(formPerfil) });
          const data = await res.json();
          if (data.status === 'success') {
            window.SystemAlerts?.success('Perfil actualizado', data.message);
          } else {
            window.SystemAlerts?.error('Error', data.message || 'No se pudo actualizar.');
          }
        } catch (err) {
          window.SystemAlerts?.error('Error de red', 'No se pudo conectar con el servidor.');
        } finally {
          window.SystemUI?.setButtonLoading(btn, false);
        }
      });
    }

    // Envío AJAX de Contraseña
    const formPwd = document.getElementById('formCambiarPassword');
    if (formPwd) {
      formPwd.addEventListener('submit', async (e) => {
        e.preventDefault();
        if (!window.SystemValidations?.validateForm(formPwd)) return;
        const p1 = document.getElementById('password_nueva').value;
        const p2 = document.getElementById('password_confirmar').value;
        if (p1 !== p2) {
          window.SystemAlerts?.warning('Contraseña no coincide', 'La nueva contraseña y su confirmación deben ser iguales.');
          return;
        }
        const btn = document.getElementById('btnCambiarClave');
        window.SystemUI?.setButtonLoading(btn, true, 'Actualizando...');
        try {
          const res = await fetch('?pagina=profile', { method: 'POST', body: new FormData(formPwd) });
          const data = await res.json();
          if (data.status === 'success') {
            window.SystemAlerts?.success('Contraseña actualizada', data.message);
            formPwd.reset();
            if (bar) bar.style.width = '0%';
            if (barText) barText.textContent = 'Mínimo 6 caracteres.';
            window.SystemValidations?.resetForm(formPwd);
          } else {
            window.SystemAlerts?.error('Error', data.message || 'No se pudo cambiar la contraseña.');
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
