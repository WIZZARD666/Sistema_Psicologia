<?php
$pageTitle = 'Registro de Usuario';
$activeModule = 'register';
require_once __DIR__ . '/../layouts/head.php';
?>

<div class="min-h-screen flex flex-col justify-center items-center p-4 py-8 bg-gradient-to-br from-[#DBE1F0] via-[#F7F9FC] to-[#ABCDDD]/60 dark:from-[#0F1722] dark:via-[#131E2E] dark:to-[#162231] relative">
  <!-- Botón de tema en esquina superior derecha -->
  <button type="button" data-theme-toggle class="fixed top-5 right-5 p-2.5 rounded-xl bg-white/90 dark:bg-[#162231]/90 border border-[#A7D0D8]/60 dark:border-slate-700 text-[#2B4257] dark:text-[#E0C323] shadow-sm hover:scale-105 transition-transform cursor-pointer" title="Cambiar tema">
    <i data-lucide="sun" data-theme-icon="sun" class="w-5 h-5 hidden"></i>
    <i data-lucide="moon" data-theme-icon="moon" class="w-5 h-5"></i>
  </button>

  <div class="w-full max-w-3xl card-surface overflow-hidden shadow-2xl border border-[#A7D0D8]/60 dark:border-slate-700">
    <!-- Cabecera institucional -->
    <div class="bg-gradient-to-r from-[#2B4257] via-[#3F6A7C] to-[#528397] dark:from-[#131E2E] dark:via-[#18293B] dark:to-[#1F364B] px-7 py-5 flex items-center justify-between gap-4 text-white border-b border-[#A7D0D8]/30 dark:border-slate-700">
      <div class="flex items-center gap-3.5">
        <div class="w-12 h-12 rounded-2xl bg-white/10 border border-[#E0C323]/60 p-1.5 flex items-center justify-center shrink-0">
          <img src="static/img/Logo3.png" alt="Logo Sala de Armas" class="w-full h-full object-contain rounded-xl">
        </div>
        <div>
          <h1 class="text-lg font-extrabold tracking-tight leading-tight">Crear Cuenta de Acceso</h1>
          <p class="text-xs text-[#DBE1F0] dark:text-[#A7D0D8] mt-0.5 font-medium">Departamento de Psicología · Sala de Armas Jacinto Lara</p>
        </div>
      </div>
      <a href="?pagina=login" class="inline-flex items-center gap-1.5 text-xs font-bold text-[#E0C323] hover:underline shrink-0">
        <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
        <span>Volver al Login</span>
      </a>
    </div>

    <!-- Formulario -->
    <form action="?pagina=register" method="POST" id="registerForm" data-validate="true" data-submit-spinner="Registrando..." class="flex flex-col">
      <input type="hidden" name="accion" value="incluir">

      <div class="p-7 space-y-6">
        <!-- SECCIÓN 1: DATOS PERSONALES E IDENTIFICACIÓN -->
        <div>
          <div class="flex items-center gap-2 pb-2 mb-4 border-b border-slate-200 dark:border-slate-700/80">
            <i data-lucide="id-card" class="w-4 h-4 text-[#528397] dark:text-[#A7D0D8]"></i>
            <span class="text-xs font-extrabold uppercase tracking-wider text-[#2B4257] dark:text-[#A7D0D8]">1. Identificación y Datos Personales</span>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-6 gap-4">
            <div data-field-group class="md:col-span-2">
              <label for="cedula" class="field-label">Cédula <span class="text-rose-500 font-bold">*</span></label>
              <div class="flex rounded-xl overflow-hidden border border-slate-300 dark:border-slate-600 bg-white dark:bg-[#0F1722] focus-within:ring-2 focus-within:ring-[#75A5B8]">
                <select name="tipo_documento" aria-label="Tipo de documento" class="bg-slate-50 dark:bg-slate-800 px-2.5 py-2.5 text-sm font-bold text-[#2B4257] dark:text-[#A7D0D8] border-r border-slate-300 dark:border-slate-600 focus:outline-none">
                  <option value="V" selected>V-</option>
                  <option value="E">E-</option>
                  <option value="P">P-</option>
                  <option value="J">J-</option>
                </select>
                <input type="text"
                       id="cedula"
                       name="cedula"
                       inputmode="numeric"
                       maxlength="9"
                       data-rule="cedula"
                       required
                       placeholder="Ej: 24567078"
                       class="w-full bg-transparent px-3 py-2.5 text-[14.5px] text-slate-800 dark:text-slate-100 focus:outline-none">
              </div>
              <p class="field-hint">Entre 6 y 9 dígitos.</p>
            </div>

            <div data-field-group class="md:col-span-2">
              <label for="name" class="field-label">Nombre <span class="text-rose-500 font-bold">*</span></label>
              <input type="text" id="name" name="name" maxlength="32" data-rule="letters" required placeholder="Ej: Zulma" class="input-field">
              <p class="field-hint">Solo letras (máx. 32).</p>
            </div>

            <div data-field-group class="md:col-span-2">
              <label for="lastName" class="field-label">Apellido <span class="text-rose-500 font-bold">*</span></label>
              <input type="text" id="lastName" name="lastName" maxlength="32" data-rule="letters" required placeholder="Ej: De Melo" class="input-field">
              <p class="field-hint">Solo letras (máx. 32).</p>
            </div>

            <div data-field-group class="md:col-span-3">
              <label for="birthDate" class="field-label">Fecha de Nacimiento <span class="text-rose-500 font-bold">*</span></label>
              <input type="date" id="birthDate" name="birthDate" required class="input-field">
            </div>

            <div data-field-group class="md:col-span-3">
              <label for="gender" class="field-label">Género <span class="text-rose-500 font-bold">*</span></label>
              <select id="gender" name="gender" required class="input-field">
                <option value="">Seleccione...</option>
                <option value="masculino">Masculino</option>
                <option value="femenino">Femenino</option>
              </select>
            </div>
          </div>
        </div>

        <!-- SECCIÓN 2: CREDENCIALES Y ROL DE ACCESO -->
        <div>
          <div class="flex items-center gap-2 pb-2 mb-4 border-b border-slate-200 dark:border-slate-700/80">
            <i data-lucide="shield-check" class="w-4 h-4 text-[#528397] dark:text-[#A7D0D8]"></i>
            <span class="text-xs font-extrabold uppercase tracking-wider text-[#2B4257] dark:text-[#A7D0D8]">2. Credenciales y Rol en el Sistema</span>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div data-field-group class="md:col-span-2">
              <label for="mail" class="field-label">Correo Electrónico <span class="text-rose-500 font-bold">*</span></label>
              <input type="email" id="mail" name="mail" maxlength="60" data-rule="email" required placeholder="correo@ejemplo.com" class="input-field">
              <p class="field-hint">Máximo 60 caracteres.</p>
            </div>

            <div data-field-group>
              <label for="role" class="field-label">Rol / Cargo <span class="text-rose-500 font-bold">*</span></label>
              <select id="role" name="role" required class="input-field">
                <option value="">Seleccione rol...</option>
                <option value="Doctor">Doctor / Psicólogo</option>
                <option value="Secretaria">Secretaria</option>
              </select>
              <p class="field-hint">Nivel de acceso institucional.</p>
            </div>

            <div data-field-group>
              <label for="password" class="field-label">Contraseña <span class="text-rose-500 font-bold">*</span></label>
              <div class="relative">
                <input type="password"
                       id="password"
                       name="password"
                       minlength="6"
                       maxlength="64"
                       required
                       placeholder="Mínimo 6 caracteres"
                       class="input-field pr-11">
                <button type="button"
                        onclick="toggleRegisterPassword()"
                        class="absolute inset-y-0 right-0 px-3.5 flex items-center text-slate-400 hover:text-[#2B4257] dark:hover:text-[#A7D0D8] cursor-pointer"
                        aria-label="Mostrar u ocultar contraseña">
                  <i data-lucide="eye" id="register-eye-icon" class="w-4 h-4"></i>
                </button>
              </div>
              <p class="field-hint">Mínimo 6 caracteres.</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Pie del formulario -->
      <div class="px-7 py-4 border-t border-slate-200 dark:border-slate-700 bg-[#EEF3F9]/60 dark:bg-[#162231]/60 flex items-center justify-between gap-3">
        <span class="text-xs text-slate-500 dark:text-slate-400"><span class="text-rose-500 font-bold">*</span> Campos obligatorios</span>
        <div class="flex items-center gap-2.5">
          <a href="?pagina=login" class="btn-secondary-action">Cancelar</a>
          <button type="submit" id="btnRegistrarUsuario" class="btn-primary-action">
            <i data-lucide="user-plus" class="w-4 h-4"></i>
            <span>Registrar Usuario</span>
          </button>
        </div>
      </div>
    </form>
  </div>

  <p class="mt-6 text-xs text-slate-500 dark:text-slate-400 text-center">
    &copy; <?= date('Y') ?> Sala de Armas Jacinto Lara · Sistema de Gestión Psicológica
  </p>
</div>

<script src="static/js/lucide.min.js"></script>
<script src="static/js/alerts.js"></script>
<script src="static/js/validations.js"></script>
<script src="static/js/ui-helpers.js"></script>
<script>
  function toggleRegisterPassword() {
    const input = document.getElementById('password');
    const icon = document.getElementById('register-eye-icon');
    if (!input) return;
    const isPassword = input.type === 'password';
    input.type = isPassword ? 'text' : 'password';
    if (icon) {
      icon.setAttribute('data-lucide', isPassword ? 'eye-off' : 'eye');
      if (window.lucide) window.lucide.createIcons();
    }
  }

  document.addEventListener('DOMContentLoaded', () => {
    const serverError = <?= json_encode($error ?? '') ?>;
    if (serverError) {
      window.SystemAlerts?.error('Error de registro', serverError);
    }
  });
</script>
</body>
</html>

