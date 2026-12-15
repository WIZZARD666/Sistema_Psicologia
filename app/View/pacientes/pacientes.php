<?php
$pageTitle = 'Gestión de Pacientes';
$activeModule = 'pacientes';
require_once __DIR__ . '/../layouts/head.php';
require_once __DIR__ . '/../layouts/sidebar.php';
require_once __DIR__ . '/../layouts/topbar.php';

$headerTitle = 'Pacientes y Atletas';
$headerSubtitle = 'Registro clínico, datos de contacto y ubicación de atletas de la Sala de Armas';
$headerIcon = 'users';
$primaryBtnText = 'Incluir Paciente';
$primaryBtnOnclick = "abrirModalRegistroPaciente()";
$pdfHref = '?pagina=reportes&modulo=pacientes';
require_once __DIR__ . '/../components/page_header.php';

$ciudadesVenezuela = [
  'Barquisimeto', 'Cabudare', 'Carora', 'El Tocuyo', 'Quíbor',
  'Caracas', 'Valencia', 'Maracay', 'Maracaibo', 'Mérida',
  'San Cristóbal', 'Barcelona', 'Puerto La Cruz', 'Maturín', 'Ciudad Bolívar', 'Otra'
];
?>

<!-- Skeleton de Tabla -->
<?php
$skeletonId = 'pacientes-skeleton';
$skeletonRows = 6;
require __DIR__ . '/../components/skeleton_table.php';
?>

<!-- Contenedor Real de la Tabla -->
<div id="tabla-pacientes-wrapper" class="card-surface p-6 hidden">
  <div class="overflow-x-auto">
    <table id="tablaPacientes" class="clinical-table">
      <thead>
        <tr>
          <th>Cédula</th>
          <th>Nombre y Apellido</th>
          <th>Teléfono</th>
          <th>Email</th>
          <th>F. Nacimiento</th>
          <th>Género</th>
          <th>Ubicación</th>
          <th class="text-center">Acciones</th>
        </tr>
      </thead>
      <tbody id="tablapacientes"></tbody>
    </table>
  </div>
</div>

<!-- ==========================================================================
     MODAL REGISTRAR PACIENTE (HORIZONTAL Y COMPACTO EN 2 PASOS)
     ========================================================================== -->
<div id="registropacienteModal" data-modal-backdrop class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/60 backdrop-blur-xs p-4">
  <div class="w-full max-w-3xl rounded-2xl bg-white dark:bg-[#131E2E] border border-slate-200 dark:border-slate-700 shadow-2xl overflow-hidden flex flex-col">
    <!-- Cabecera Blanca Limpia -->
    <div class="modal-header-sky">
      <div class="flex items-center gap-3">
        <div class="modal-header-icon">
          <i data-lucide="user-plus" class="w-5 h-5"></i>
        </div>
        <div>
          <h3 class="text-base font-extrabold text-slate-800 dark:text-white leading-tight">Registrar Nuevo Paciente / Atleta</h3>
          <p class="text-xs text-slate-500 dark:text-slate-400">Complete la ficha del atleta en dos pasos</p>
        </div>
      </div>
      <button type="button" data-modal-close="registropacienteModal" class="p-2 rounded-xl text-slate-400 hover:text-slate-700 hover:bg-slate-100 dark:hover:bg-white/10 cursor-pointer">
        <i data-lucide="x" class="w-5 h-5"></i>
      </button>
    </div>

    <!-- Pestañas de Pasos Minimalistas -->
    <div class="wizard-steps-bar">
      <div id="reg-pill-step-1" class="wizard-step-pill active">
        <span class="wizard-step-num">1</span>
        <span>Identificación y Datos Personales</span>
      </div>
      <div id="reg-pill-step-2" class="wizard-step-pill inactive">
        <span class="wizard-step-num">2</span>
        <span>Contacto y Ubicación</span>
      </div>
    </div>

    <form id="formularioRegistropaciente" action="?pagina=pacientes" method="POST" data-validate="true" class="flex flex-col">
      <input type="hidden" name="accion" value="registrar">

      <div class="p-6">
        <!-- PASO 1: 3 COLUMNAS ARRIBA + 2 COLUMNAS ABAJO -->
        <div id="reg-step-1" class="grid grid-cols-1 md:grid-cols-6 gap-4">
          <div data-field-group class="md:col-span-2">
            <label for="cedula" class="field-label">Cédula <span class="text-rose-500 font-bold">*</span></label>
            <div class="flex rounded-xl overflow-hidden border border-slate-300 dark:border-slate-600 bg-white dark:bg-[#0F1722] focus-within:ring-2 focus-within:ring-[#75A5B8]">
              <select name="tipo_documento" class="bg-slate-50 dark:bg-slate-800 px-2.5 py-2.5 text-sm font-bold text-slate-700 dark:text-[#A7D0D8] border-r border-slate-300 dark:border-slate-600">
                <option value="V" selected>V-</option>
                <option value="E">E-</option>
                <option value="P">P-</option>
                <option value="J">J-</option>
              </select>
              <input type="text" id="cedula" name="cedula" maxlength="9" data-rule="cedula" required placeholder="24567078" class="w-full bg-transparent px-3 py-2.5 text-[14.5px] focus:outline-none">
            </div>
            <p class="field-hint">Entre 6 y 9 dígitos.</p>
          </div>

          <div data-field-group class="md:col-span-2">
            <label for="nombre" class="field-label">Nombre <span class="text-rose-500 font-bold">*</span></label>
            <input type="text" id="nombre" name="nombre" maxlength="15" data-rule="letters" required placeholder="Ej: Juan" class="input-field">
            <p class="field-hint">Solo letras (máx. 15).</p>
          </div>

          <div data-field-group class="md:col-span-2">
            <label for="apellido" class="field-label">Apellido <span class="text-rose-500 font-bold">*</span></label>
            <input type="text" id="apellido" name="apellido" maxlength="15" data-rule="letters" required placeholder="Ej: Pérez" class="input-field">
            <p class="field-hint">Solo letras (máx. 15).</p>
          </div>

          <div data-field-group class="md:col-span-3">
            <label for="fecha_nacimiento" class="field-label">Fecha de Nacimiento <span class="text-rose-500 font-bold">*</span></label>
            <input type="date" id="fecha_nacimiento" name="fecha_nacimiento" required max="<?= date('Y-m-d') ?>" class="input-field">
            <p class="field-hint">Fecha válida de nacimiento del atleta.</p>
          </div>

          <div data-field-group class="md:col-span-3">
            <label for="genero" class="field-label">Género <span class="text-rose-500 font-bold">*</span></label>
            <select id="genero" name="genero" required class="input-field">
              <option value="">Seleccionar género...</option>
              <option value="masculino">Masculino</option>
              <option value="femenino">Femenino</option>
              <option value="otro">Otro</option>
            </select>
            <p class="field-hint">Seleccione el género del paciente.</p>
          </div>
        </div>

        <!-- PASO 2: 2 FILAS EQUILIBRADAS -->
        <div id="reg-step-2" class="hidden grid grid-cols-1 md:grid-cols-2 gap-4">
          <div data-field-group>
            <label for="telefono" class="field-label">Teléfono de Contacto <span class="text-rose-500 font-bold">*</span></label>
            <input type="tel" id="telefono" name="telefono" maxlength="14" data-rule="phone" data-numeric="true" required placeholder="Ej: 04145113078" class="input-field">
            <p class="field-hint">Solo números, entre 10 y 14 dígitos.</p>
          </div>

          <div data-field-group>
            <label for="email" class="field-label">Correo Electrónico <span class="text-rose-500 font-bold">*</span></label>
            <input type="email" id="email" name="email" maxlength="30" data-rule="email" required placeholder="paciente@correo.com" class="input-field">
            <p class="field-hint">Máximo 30 caracteres.</p>
          </div>

          <div data-field-group>
            <label for="pais" class="field-label">País <span class="text-rose-500 font-bold">*</span></label>
            <select id="pais" name="pais" required class="input-field">
              <option value="Venezuela" selected>Venezuela</option>
              <option value="Colombia">Colombia</option>
              <option value="Otro">Otro</option>
            </select>
            <p class="field-hint">País de residencia actual.</p>
          </div>

          <div data-field-group>
            <label for="ciudad" class="field-label">Ciudad <span class="text-rose-500 font-bold">*</span></label>
            <select id="ciudad" name="ciudad" required class="input-field">
              <option value="">Seleccionar ciudad...</option>
              <?php foreach ($ciudadesVenezuela as $c): ?>
                <option value="<?= htmlspecialchars($c) ?>" <?= $c === 'Barquisimeto' ? 'selected' : '' ?>><?= htmlspecialchars($c) ?></option>
              <?php endforeach; ?>
            </select>
            <p class="field-hint">Ciudad principal de residencia.</p>
          </div>
        </div>
      </div>

      <!-- Pie del Modal -->
      <div class="px-6 py-3.5 border-t border-slate-200 dark:border-slate-700 bg-white dark:bg-[#162231] flex items-center justify-between gap-3 shrink-0">
        <span class="text-xs text-slate-400"><span class="text-rose-500 font-bold">*</span> Campos obligatorios</span>

        <div class="flex items-center gap-2.5">
          <button type="button" data-modal-close="registropacienteModal" class="btn-secondary-action">Cancelar</button>

          <button type="button" id="btnRegAnterior" onclick="cambiarPasoRegistro(1)" class="btn-secondary-action hidden">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Anterior</span>
          </button>

          <button type="button" id="btnRegSiguiente" onclick="avanzarPasoRegistro()" class="btn-pdf-action">
            <span>Siguiente</span>
            <i data-lucide="arrow-right" class="w-4 h-4"></i>
          </button>

          <button type="submit" id="btnGuardarPaciente" class="btn-primary-action hidden">
            <i data-lucide="save" class="w-4 h-4"></i>
            <span>Guardar Paciente</span>
          </button>
        </div>
      </div>
    </form>
  </div>
</div>

<!-- ==========================================================================
     MODAL MODIFICAR PACIENTE (HORIZONTAL Y COMPACTO EN 2 PASOS)
     ========================================================================== -->
<div id="modificarpacienteModal" data-modal-backdrop class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/60 backdrop-blur-xs p-4">
  <div class="w-full max-w-3xl rounded-2xl bg-white dark:bg-[#131E2E] border border-slate-200 dark:border-slate-700 shadow-2xl overflow-hidden flex flex-col">
    <div class="modal-header-sky">
      <div class="flex items-center gap-3">
        <div class="modal-header-icon">
          <i data-lucide="user-pen" class="w-5 h-5"></i>
        </div>
        <div>
          <h3 class="text-base font-extrabold text-slate-800 dark:text-white leading-tight">Modificar Datos del Paciente</h3>
          <p class="text-xs text-slate-500 dark:text-slate-400">Actualice la información del atleta en dos pasos</p>
        </div>
      </div>
      <button type="button" data-modal-close="modificarpacienteModal" class="p-2 rounded-xl text-slate-400 hover:text-slate-700 hover:bg-slate-100 dark:hover:bg-white/10 cursor-pointer">
        <i data-lucide="x" class="w-5 h-5"></i>
      </button>
    </div>

    <div class="wizard-steps-bar">
      <button type="button" onclick="cambiarPasoModificar(1)" id="mod-pill-step-1" class="wizard-step-pill active cursor-pointer">
        <span class="wizard-step-num">1</span>
        <span>Identificación y Datos Personales</span>
      </button>
      <button type="button" onclick="cambiarPasoModificar(2)" id="mod-pill-step-2" class="wizard-step-pill inactive cursor-pointer">
        <span class="wizard-step-num">2</span>
        <span>Contacto y Ubicación</span>
      </button>
    </div>

    <?php require __DIR__ . '/../components/skeleton_form.php'; ?>

    <form id="formularioModificarpaciente" action="?pagina=pacientes" method="POST" data-validate="true" data-form-body class="flex flex-col">
      <input type="hidden" name="accion" value="modificar">
      <input type="hidden" id="modificar_id" name="id_paciente">

      <div class="p-6">
        <!-- PASO 1 MODIFICAR -->
        <div id="mod-step-1" class="grid grid-cols-1 md:grid-cols-6 gap-4">
          <div data-field-group class="md:col-span-2">
            <label for="cedulaM" class="field-label">Cédula <span class="text-rose-500 font-bold">*</span></label>
            <input type="text" id="cedulaM" name="cedula" maxlength="9" data-rule="cedula" readonly class="input-field bg-slate-100 dark:bg-slate-800/70 cursor-not-allowed">
            <p class="field-hint">No editable.</p>
          </div>

          <div data-field-group class="md:col-span-2">
            <label for="nombreM" class="field-label">Nombre <span class="text-rose-500 font-bold">*</span></label>
            <input type="text" id="nombreM" name="nombre" maxlength="15" data-rule="letters" required class="input-field">
          </div>

          <div data-field-group class="md:col-span-2">
            <label for="apellidoM" class="field-label">Apellido <span class="text-rose-500 font-bold">*</span></label>
            <input type="text" id="apellidoM" name="apellido" maxlength="15" data-rule="letters" required class="input-field">
          </div>

          <div data-field-group class="md:col-span-3">
            <label for="fecha_nacimientoM" class="field-label">Fecha de Nacimiento <span class="text-rose-500 font-bold">*</span></label>
            <input type="date" id="fecha_nacimientoM" name="fecha_nacimiento" required class="input-field">
          </div>

          <div data-field-group class="md:col-span-3">
            <label for="generoM" class="field-label">Género <span class="text-rose-500 font-bold">*</span></label>
            <select id="generoM" name="genero" required class="input-field">
              <option value="masculino">Masculino</option>
              <option value="femenino">Femenino</option>
              <option value="otro">Otro</option>
            </select>
          </div>
        </div>

        <!-- PASO 2 MODIFICAR -->
        <div id="mod-step-2" class="hidden grid grid-cols-1 md:grid-cols-2 gap-4">
          <div data-field-group>
            <label for="telefonoM" class="field-label">Teléfono <span class="text-rose-500 font-bold">*</span></label>
            <input type="tel" id="telefonoM" name="telefono" maxlength="14" data-rule="phone" data-numeric="true" required class="input-field">
            <p class="field-hint">Solo números, entre 10 y 14 dígitos.</p>
          </div>

          <div data-field-group>
            <label for="emailM" class="field-label">Correo Electrónico <span class="text-rose-500 font-bold">*</span></label>
            <input type="email" id="emailM" name="email" maxlength="30" data-rule="email" required class="input-field">
          </div>

          <div data-field-group>
            <label for="paisM" class="field-label">País <span class="text-rose-500 font-bold">*</span></label>
            <select id="paisM" name="pais" required class="input-field">
              <option value="Venezuela">Venezuela</option>
              <option value="Colombia">Colombia</option>
              <option value="Otro">Otro</option>
            </select>
          </div>

          <div data-field-group>
            <label for="ciudadM" class="field-label">Ciudad <span class="text-rose-500 font-bold">*</span></label>
            <select id="ciudadM" name="ciudad" required class="input-field">
              <?php foreach ($ciudadesVenezuela as $c): ?>
                <option value="<?= htmlspecialchars($c) ?>"><?= htmlspecialchars($c) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>
      </div>

      <div class="px-6 py-3.5 border-t border-slate-200 dark:border-slate-700 bg-white dark:bg-[#162231] flex items-center justify-between gap-3 shrink-0">
        <span class="text-xs text-slate-400"><span class="text-rose-500 font-bold">*</span> Campos obligatorios</span>

        <div class="flex items-center gap-2.5">
          <button type="button" data-modal-close="modificarpacienteModal" class="btn-secondary-action">Cancelar</button>

          <button type="button" id="btnModAnterior" onclick="cambiarPasoModificar(1)" class="btn-secondary-action hidden">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Anterior</span>
          </button>

          <button type="button" id="btnModSiguiente" onclick="avanzarPasoModificar()" class="btn-pdf-action">
            <span>Siguiente</span>
            <i data-lucide="arrow-right" class="w-4 h-4"></i>
          </button>

          <button type="submit" id="btnActualizarPaciente" class="btn-primary-action hidden">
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
<script src="static/js/paciente.js"></script>
</body>
</html>
