# PROGRESO DE EJECUCIÓN — FASE 2: ARQUITECTURA MVC, JS MODULAR, SEGURIDAD DURA Y MÓDULO MANTENIMIENTO

## Estado de las Etapas

| Etapa | Descripción | Estado |
|---|---|---|
| **Etapa 1** | Núcleo de Seguridad Dura, Cifrado, JWT, Rate Limit y Concurrencia | **COMPLETADA** |
| **Etapa 2** | Sincronización de JS Existentes (`static/js/`) con las Vistas de Fase 1 | **PENDIENTE** |
| **Etapa 3** | Endurecimiento de Modelos y Controladores (Auth, Personal, Pacientes, Perfil) | **PENDIENTE** |
| **Etapa 4** | Módulos Clínicos y Dashboard (Citas, Tests, Historia, Tratamiento, Inicio) | **PENDIENTE** |
| **Etapa 5** | Centro de Reportes Estadísticos y DOMPDF (`reportes.php`) | **PENDIENTE** |
| **Etapa 6** | Nuevo Módulo "Mantenimiento" y Backups Automatizados (`mantenimiento`) | **PENDIENTE** |

---

## Registro de Avance

### ETAPA 1 — COMPLETADA
**Archivos creados/modificados:**
- `app/Model/Conexion.php`: Hardening de PDO (`PDO::ATTR_EMULATE_PREPARES => false`, `PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC`, `utf8mb4`).
- `app/Model/Seguridad.php`: Clase `Yahir\Compo\Seguridad` con:
  - Sanitización XSS (`limpiarXss`) y protección CSRF (`generarCsrfToken`, `validarCsrfToken`).
  - Cifrado simétrico `AES-256-GCM` (`cifrarSimetrico`, `descifrarSimetrico`) con llave en `storage/keys/symmetric.key`.
  - Cifrado asimétrico y firma digital `RSA 2048-bit` (`asegurarLlavesRsa`, `cifrarAsimetrico`, `descifrarAsimetrico`, `firmarDatos`, `verificarFirma`) con llaves en `storage/keys/private.pem` y `public.pem`.
  - Autenticación `JWT (HS256)` (`generarJwt`, `validarJwt`, `emitirJwtSesion`, `obtenerJwtDePeticion`, `autenticarPeticionAjax`).
  - Control de concurrencia pesimista (`ejecutarConBloqueo` con transacciones PDO) y optimista (`verificarConcurrenciaOptimista` con `FOR UPDATE`).
- `app/Model/TokenBucketLimiter.php`: Clase `Yahir\Compo\TokenBucketLimiter` con persistencia bloqueada (`flock`) en `storage/ratelimit/`.
- `storage/.htaccess`: Bloqueo de acceso web directo (`Require all denied` / `Deny from all`) para `storage/keys/`, `storage/ratelimit/` y futuros `storage/backups/`.
- `app/View/layouts/head.php`: Emisión automática de `<meta name="csrf-token" ...>` usando `Seguridad::generarCsrfToken()`.

**Verificación ejecutada (CLI PHP 8.2.12):**
- `AES-256-GCM` encrypt/decrypt: `AES_OK`
- `RSA 2048-bit` encrypt/decrypt: `RSA_OK`
- Firma digital RSA SHA-256: `SIG_OK`
- Generación/validación JWT y rechazo de token alterado: `JWT_OK`, `JWT_TAMPER_OK`
- Rate Limiting Token Bucket: `RATE_OK`

---

## Instrucción Exacta para Continuar
Continuar en **ETAPA 2: Sincronización de JS Existentes (`static/js/`) con las Vistas de Fase 1**:
1. Auditar todos los archivos en `static/js/` (`paciente.js`, `Persona.js`, `citass.js`, `tests.js`, `historia.js`, `tratamientos.js`, `reportess.js`, `login.js`, `register.js`, `profilel.js`, `main.js`) y compararlos con cada vista en `app/View/`.
2. Extraer cualquier `<script>` inline restante en las vistas de Fase 1, fusionarlo con su módulo en `static/js/`, adaptando selectores/modales/alertas (`window.SystemAlerts`, `window.SystemUI`, `window.SystemValidations`) y conservando toda la lógica de cálculo/baremos de `static/js/tests.js`.
3. Conectar en `static/js/validations.js` la validación en tiempo real (`blur` / `input` con debounce) contra los endpoints de unicidad (`cedula`, `email`, `telefono`).
4. Al terminar, actualizar `PROGRESO_FASE2.md` marcando Etapa 2 como `COMPLETADA`.
