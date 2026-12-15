<?php
$pageTitle = 'Iniciar Sesión';
$activeModule = 'login';
require_once __DIR__ . '/../layouts/head.php';
?>

<div class="min-h-screen flex flex-col justify-center items-center p-4 bg-gradient-to-br from-[#DBE1F0] via-[#F7F9FC] to-[#ABCDDD]/60 dark:from-[#0F1722] dark:via-[#131E2E] dark:to-[#162231] relative">
  <!-- Botón de tema en esquina superior derecha -->
  <button type="button" data-theme-toggle class="fixed top-5 right-5 p-2.5 rounded-xl bg-white/90 dark:bg-[#162231]/90 border border-[#A7D0D8]/60 dark:border-slate-700 text-[#2B4257] dark:text-[#E0C323] shadow-sm hover:scale-105 transition-transform cursor-pointer" title="Cambiar tema">
    <i data-lucide="sun" data-theme-icon="sun" class="w-5 h-5 hidden"></i>
    <i data-lucide="moon" data-theme-icon="moon" class="w-5 h-5"></i>
  </button>

  <div class="w-full max-w-md card-surface overflow-hidden shadow-2xl border border-[#A7D0D8]/60 dark:border-slate-700">
    <!-- Cabecera institucional -->
    <div class="bg-gradient-to-r from-[#2B4257] via-[#3F6A7C] to-[#528397] dark:from-[#131E2E] dark:via-[#18293B] dark:to-[#1F364B] px-8 py-7 text-center text-white border-b border-[#A7D0D8]/30 dark:border-slate-700">
      <div class="w-16 h-16 mx-auto mb-3 rounded-2xl bg-white/10 border border-[#E0C323]/60 p-1.5 flex items-center justify-center shadow-inner">
        <img src="static/img/Logo3.png" alt="Logo Sala de Armas" class="w-full h-full object-contain rounded-xl">
      </div>
      <h1 class="text-xl font-extrabold tracking-tight">Departamento de Psicología</h1>
      <p class="text-xs text-[#DBE1F0] dark:text-[#A7D0D8] mt-1 font-medium">Sala de Armas Jacinto Lara · Barquisimeto</p>
    </div>

    <!-- Formulario -->
    <form action="" method="POST" id="loginForm" data-validate="true" data-submit-spinner="Verificando..." class="p-7 space-y-5">
      <input type="hidden" name="accion" id="accion" value="entrar">

      <div data-field-group>
        <label for="cedula" class="field-label">
          Cédula de Identidad <span class="text-rose-500 font-bold">*</span>
        </label>
        <div class="flex rounded-xl overflow-hidden border border-slate-300 dark:border-slate-600 bg-white dark:bg-[#0F1722] focus-within:ring-2 focus-within:ring-[#75A5B8]">
          <select name="tipo_documento" aria-label="Tipo de documento" class="bg-slate-50 dark:bg-slate-800 px-3 py-2.5 text-sm font-bold text-[#2B4257] dark:text-[#A7D0D8] border-r border-slate-300 dark:border-slate-600 focus:outline-none">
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
                 class="w-full bg-transparent px-3.5 py-2.5 text-[14.5px] text-slate-800 dark:text-slate-100 focus:outline-none">
        </div>
        <p class="field-hint">Solo números, entre 6 y 9 dígitos.</p>
      </div>

      <div data-field-group>
        <label for="clave" class="field-label">
          Contraseña <span class="text-rose-500 font-bold">*</span>
        </label>
        <div class="relative">
          <input type="password"
                 id="clave"
                 name="password"
                 maxlength="64"
                 required
                 placeholder="Ingrese su contraseña"
                 class="input-field pr-11">
          <button type="button"
                  onclick="toggleLoginPassword()"
                  class="absolute inset-y-0 right-0 px-3.5 flex items-center text-slate-400 hover:text-[#2B4257] dark:hover:text-[#A7D0D8] cursor-pointer"
                  aria-label="Mostrar u ocultar contraseña">
            <i data-lucide="eye" id="login-eye-icon" class="w-4 h-4"></i>
          </button>
        </div>
        <p class="field-hint">Credenciales asignadas por el departamento.</p>
      </div>

      <button type="submit" id="entrar" class="btn-primary-action w-full py-3 text-base justify-center">
        <i data-lucide="log-in" class="w-4 h-4"></i>
        <span>Iniciar Sesión</span>
      </button>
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
  function toggleLoginPassword() {
    const input = document.getElementById('clave');
    const icon = document.getElementById('login-eye-icon');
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
      window.SystemAlerts?.error('Acceso denegado', serverError);
    }
  });
</script>
</body>
</html>

