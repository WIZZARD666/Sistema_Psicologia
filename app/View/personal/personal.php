<?php
$pageTitle = 'Gestión de Personal';
$activeModule = 'personal';
require_once __DIR__ . '/../layouts/head.php';
require_once __DIR__ . '/../layouts/sidebar.php';
require_once __DIR__ . '/../layouts/topbar.php';

$headerTitle = 'Personal del Departamento';
$headerSubtitle = 'Psicólogos, especialistas y personal administrativo autorizado';
$headerIcon = 'user-cog';
$primaryBtnText = 'Incluir Personal';
$primaryBtnOnclick = "abrirModalRegistroPersonal()";
$pdfHref = '?pagina=reportes&modulo=personal';
require_once __DIR__ . '/../components/page_header.php';
?>

<!-- Skeleton de Tabla -->
<?php
$skeletonId = 'personal-skeleton';
$skeletonRows = 5;
require __DIR__ . '/../components/skeleton_table.php';
?>

<!-- Contenedor Real de la Tabla -->
<div id="tabla-personal-wrapper" class="card-surface p-6 hidden">
  <div class="overflow-x-auto">
    <table id="tablaPersonal" class="clinical-table">
      <thead>
        <tr>
          <th>#</th>
          <th>Cédula</th>
          <th>Nombre y Apellido</th>
          <th>Teléfono</th>
          <th>Dirección</th>
          <th>Rol / Cargo</th>
          <th class="text-center">Acciones</th>
        </tr>
      </thead>
      <tbody id="tablaBody"></tbody>
    </table>
  </div>
</div>

<!-- ==========================================================================
     MODAL REGISTRAR PERSONAL (HORIZONTAL Y COMPACTO)
     ========================================================================== -->
<div id="modalRegistro" data-modal-backdrop class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/60 backdrop-blur-xs p-4">
  <div class="w-full max-w-3xl rounded-2xl bg-white dark:bg-[#131E2E] border border-slate-200 dark:border-slate-700 shadow-2xl overflow-hidden flex flex-col">
    <div class="modal-header-sky">
      <div class="flex items-center gap-3">
        <div class="modal-header-icon">
          <i data-lucide="user-plus" class="w-5 h-5"></i>
        </div>
        <div>
          <h3 class="text-base font-extrabold leading-tight">Incluir Nuevo Personal</h3>
          <p class="text-xs">Asigne datos de contacto, rol y credenciales de acceso</p>
        </div>
      </div>
      <button type="button" data-modal-close="modalRegistro" class="p-2 rounded-xl cursor-pointer">
        <i data-lucide="x" class="w-5 h-5"></i>
      </button>
    </div>

    <form id="registroPersonalForm" action="?pagina=personal" method="POST" data-validate="true" class="flex flex-col">
      <input type="hidden" name="accion" value="registrar">

      <div class="p-6 grid grid-cols-1 md:grid-cols-6 gap-4">
        <div data-field-group class="md:col-span-2">
          <label for="cedula" class="field-label">Cédula <span class="text-rose-500 font-bold">*</span></label>
          <div class="flex rounded-xl overflow-hidden border border-slate-300 dark:border-slate-600 bg-white dark:bg-[#0F1722] focus-within:ring-2 focus-within:ring-[#75A5B8]">
            <select name="tipo_documento" class="bg-slate-50 dark:bg-slate-800 px-2.5 py-2.5 text-sm font-bold text-slate-700 dark:text-[#A7D0D8] border-r border-slate-300 dark:border-slate-600">
              <option value="V" selected>V-</option>
              <option value="E">E-</option>
              <option value="P">P-</option>
              <option value="J">J-</option>
            </select>
            <input type="text" id="cedula" name="cedula" maxlength="9" data-rule="cedula" required placeholder="Ej: 24567078" class="w-full bg-transparent px-3 py-2.5 text-[14.5px] focus:outline-none">
          </div>
          <p class="field-hint">Entre 6 y 9 dígitos.</p>
        </div>

        <div data-field-group class="md:col-span-2">
          <label for="nombre" class="field-label">Nombre <span class="text-rose-500 font-bold">*</span></label>
          <input type="text" id="nombre" name="nombre" maxlength="32" data-rule="letters" required placeholder="Ej: Zulma" class="input-field">
          <p class="field-hint">Solo letras (máx. 32).</p>
        </div>

        <div data-field-group class="md:col-span-2">
          <label for="apellido" class="field-label">Apellido <span class="text-rose-500 font-bold">*</span></label>
          <input type="text" id="apellido" name="apellido" maxlength="32" data-rule="letters" required placeholder="Ej: De Melo" class="input-field">
          <p class="field-hint">Solo letras (máx. 32).</p>
        </div>

        <div data-field-group class="md:col-span-3">
          <label for="telefono" class="field-label">Teléfono <span class="text-rose-500 font-bold">*</span></label>
          <input type="tel" id="telefono" name="telefono" maxlength="14" data-rule="phone" data-numeric="true" required placeholder="Ej: 04245676708" class="input-field">
          <p class="field-hint">Entre 10 y 14 dígitos.</p>
        </div>

        <div data-field-group class="md:col-span-3">
          <label for="rol" class="field-label">Rol / Cargo <span class="text-rose-500 font-bold">*</span></label>
          <select id="rol" name="rol" required class="input-field">
            <option value="">Seleccionar rol...</option>
            <option value="Doctor">Doctor / Psicólogo</option>
            <option value="Secretaria">Secretaria</option>
          </select>
          <p class="field-hint">Nivel de permisos en el sistema.</p>
        </div>

        <div data-field-group class="md:col-span-3">
          <label for="direccion" class="field-label">Dirección <span class="text-rose-500 font-bold">*</span></label>
          <input type="text" id="direccion" name="direccion" maxlength="20" required placeholder="Ej: Barquisimeto" class="input-field">
          <p class="field-hint">Máximo 20 caracteres.</p>
        </div>

        <div data-field-group class="md:col-span-3">
          <label for="password" class="field-label">Contraseña <span class="text-rose-500 font-bold">*</span></label>
          <input type="password" id="password" name="password" minlength="6" maxlength="64" required placeholder="Mínimo 6 caracteres" class="input-field">
          <p class="field-hint">Clave de acceso inicial.</p>
        </div>
      </div>

      <div class="px-6 py-3.5 border-t border-slate-200 dark:border-slate-700 flex items-center justify-between gap-3 shrink-0">
        <span class="text-xs"><span class="text-rose-500 font-bold">*</span> Campos obligatorios</span>
        <div class="flex items-center gap-2.5">
          <button type="button" data-modal-close="modalRegistro" class="btn-secondary-action">Cancelar</button>
          <button type="submit" id="btnGuardarPersonal" class="btn-primary-action">
            <i data-lucide="save" class="w-4 h-4"></i>
            <span>Guardar Personal</span>
          </button>
        </div>
      </div>
    </form>
  </div>
</div>

<!-- ==========================================================================
     MODAL MODIFICAR PERSONAL (HORIZONTAL Y COMPACTO)
     ========================================================================== -->
<div id="modalModificar" data-modal-backdrop class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/60 backdrop-blur-xs p-4">
  <div class="w-full max-w-3xl rounded-2xl bg-white dark:bg-[#131E2E] border border-slate-200 dark:border-slate-700 shadow-2xl overflow-hidden flex flex-col">
    <div class="modal-header-sky">
      <div class="flex items-center gap-3">
        <div class="modal-header-icon">
          <i data-lucide="user-pen" class="w-5 h-5"></i>
        </div>
        <div>
          <h3 class="text-base font-extrabold leading-tight">Modificar Datos del Personal</h3>
          <p class="text-xs">Actualice datos de contacto, rol o contraseña</p>
        </div>
      </div>
      <button type="button" data-modal-close="modalModificar" class="p-2 rounded-xl cursor-pointer">
        <i data-lucide="x" class="w-5 h-5"></i>
      </button>
    </div>

    <?php require __DIR__ . '/../components/skeleton_form.php'; ?>

    <form id="modificarPersonalForm" action="?pagina=personal" method="POST" data-validate="true" data-form-body class="flex flex-col">
      <input type="hidden" name="accion" value="modificar">

      <div class="p-6 grid grid-cols-1 md:grid-cols-6 gap-4">
        <div data-field-group class="md:col-span-2">
          <label for="cedulaM" class="field-label">Cédula <span class="text-rose-500 font-bold">*</span></label>
          <input type="text" id="cedulaM" name="cedula" readonly class="input-field bg-slate-100 dark:bg-slate-800/70 cursor-not-allowed">
          <p class="field-hint">No editable.</p>
        </div>

        <div data-field-group class="md:col-span-2">
          <label for="nombreM" class="field-label">Nombre <span class="text-rose-500 font-bold">*</span></label>
          <input type="text" id="nombreM" name="nombre" maxlength="32" data-rule="letters" required class="input-field">
        </div>

        <div data-field-group class="md:col-span-2">
          <label for="apellidoM" class="field-label">Apellido <span class="text-rose-500 font-bold">*</span></label>
          <input type="text" id="apellidoM" name="apellido" maxlength="32" data-rule="letters" required class="input-field">
        </div>

        <div data-field-group class="md:col-span-3">
          <label for="telefonoM" class="field-label">Teléfono <span class="text-rose-500 font-bold">*</span></label>
          <input type="tel" id="telefonoM" name="telefono" maxlength="14" data-rule="phone" data-numeric="true" required class="input-field">
        </div>

        <div data-field-group class="md:col-span-3">
          <label for="rolM" class="field-label">Rol / Cargo <span class="text-rose-500 font-bold">*</span></label>
          <select id="rolM" name="rol" required class="input-field">
            <option value="Doctor">Doctor / Psicólogo</option>
            <option value="Secretaria">Secretaria</option>
          </select>
        </div>

        <div data-field-group class="md:col-span-3">
          <label for="direccionM" class="field-label">Dirección <span class="text-rose-500 font-bold">*</span></label>
          <input type="text" id="direccionM" name="direccion" maxlength="20" required class="input-field">
        </div>

        <div data-field-group class="md:col-span-3">
          <label for="passwordM" class="field-label">Nueva Contraseña</label>
          <input type="password" id="passwordM" name="password" maxlength="64" placeholder="Dejar vacío para mantener" class="input-field">
        </div>
      </div>

      <div class="px-6 py-3.5 border-t border-slate-200 dark:border-slate-700 flex items-center justify-between gap-3 shrink-0">
        <span class="text-xs"><span class="text-rose-500 font-bold">*</span> Campos obligatorios</span>
        <div class="flex items-center gap-2.5">
          <button type="button" data-modal-close="modalModificar" class="btn-secondary-action">Cancelar</button>
          <button type="submit" id="btnActualizarPersonal" class="btn-primary-action">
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
<script src="static/js/Persona.js"></script>
</body>
</html>
