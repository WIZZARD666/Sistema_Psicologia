# CONTRATO_BACKEND.md — Fase 2 (Backend PHP & DOMPDF)

Este documento detalla las variables PHP, parámetros de formularios y endpoints JSON/PDF que el nuevo Frontend (Fase 1) espera para completar la integración en **Fase 2**.

---

## 1. Estructura de Rutas y Controladores

- **Front Controller (`index.php`)**: Enruta `?pagina=<modulo>` hacia `app/Controller/<modulo>.php` y carga `app/Model/Verifica.php`.
- **Autoloader PSR-4 (`composer.json`)**: `"Yahir\\Compo\\": "app/Model/"` (actualizado y regenerado con `composer dump-autoload`).
- **DOMPDF Legacy**: Movido temporalmente a `app/Core/pdf_legacy/dompdf/`. Los modelos/controladores usan `vendor/autoload.php` (`dompdf/dompdf`).

---

## 2. Variables PHP Esperadas por las Vistas

### A. Dashboard de Inicio (`app/View/inicio/main.php` <- `app/Controller/main.php`)
Actualmente usa respaldo seguro (`?? 0` / `?? []`). En Fase 2, `app/Controller/main.php` debe consultar y pasar:
- `$kpiPacientes` (`int`): Total de pacientes/atletas registrados.
- `$kpiHistorias` (`int`): Total de historias clínicas activas.
- `$kpiTests` (`int`): Total de tests psicológicos aplicados.
- `$kpiCitas` (`int`): Citas programadas (hoy / semana actual).
- `$proximasCitas` (`array`): Lista de citas próximas con claves `['title', 'paciente', 'start']`.
- `$chartCitasMes` (`array`): `['labels' => [...], 'data' => [...]]` (últimos 6 meses).
- `$chartTestsDist` (`array`): `['labels' => ['Confianza', 'Importancia', 'POMS'], 'data' => [int, int, int]]`.

### B. Perfil y Preferencias (`app/View/perfil/profile.php` <- `app/Controller/profile.php`)
- **Modificar Perfil (`POST ?pagina=profile`, `accion=modificar_perfil`)**:
  - Campos actuales: `cedula_actual`, `nombre_modificar`, `apellido_modificar`, `telefono_modificar`, `direccion_modificar`.
  - **Nuevo campo en Fase 2**: `email_modificar` (agregar columna `email` en tabla `personal` si se desea persistir).
- **Cambiar Contraseña (`POST ?pagina=profile`, `accion=cambiar_password`)**:
  - **Nuevo campo en Fase 2**: `password_actual` (validar contra hash actual antes de actualizar `password_nueva`).

### C. Cédula y Tipo de Documento (`login`, `register`, `pacientes`, `personal`)
- Los formularios envían ahora `tipo_documento` (`V`, `E`, `P`, `J`) junto a `cedula` (solo dígitos, 6-9 caracteres).
- En Fase 2, decidir si se almacena `tipo_documento` en columna separada o concatenado (`V-24567078`).

### D. Centro de Reportes Estadísticos (`app/View/reportes/reportes.php` <- `app/Controller/reportes.php`)
- **Parámetros enviados por filtro / exportación PDF (`GET` o `POST ?pagina=reportes`)**:
  - `modulo`: `consolidado | pacientes | citas | tests | historia | tratamientos`
  - `fecha_desde`, `fecha_hasta` (`YYYY-MM-DD`)
  - `genero` (`masculino | femenino | otro | ''`)
  - `edad_min`, `edad_max` (`int`)
  - `estado_cita` (`programada | completada | en_progreso | finalizado | ''`)
  - `tipo_test` (`confianza | importancia | poms | ''`)
  - `id_especialista`, `id_paciente`, `busqueda`
  - `exportar_pdf=1` (cuando se solicita descarga directa en PDF vía DOMPDF).
- **Variables esperadas si se renderiza en servidor**:
  - `$repTotalRegistros`, `$repPacientesActivos`, `$repTestsAplicados`, `$repCitasProgramadas` (`int`)
  - `$resultadosTabla` (`array` de filas con `['fecha', 'modulo', 'paciente', 'detalle', 'estado']`)
  - Endpoint JSON sugerido para Fase 2: `POST ?pagina=reportes` con `ajax_action=consultar_estadisticas` devolviendo KPIs, series para Chart.js y filas de tabla.

### E. Botones de Reporte PDF Individual por Módulo
Cada módulo enlaza a:
- Pacientes: `?pagina=reportes&modulo=pacientes`
- Personal: `?pagina=reportes&modulo=personal`
- Citas: `?pagina=reportes&modulo=citas`
- Tests: `?pagina=reportes&modulo=tests`
- Historia: `?pagina=reportes&modulo=historia`
- Tratamientos: `?pagina=reportes&modulo=tratamientos`

En Fase 2, `app/Controller/reportes.php` y `app/Model/Reportes.php` deberán soportar la generación PDF paramétrica para cada uno de estos módulos.
