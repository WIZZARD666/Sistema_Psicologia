<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$pageTitle = $pageTitle ?? 'Sistema de Psicología — Sala de Armas Jacinto Lara';
$activeModule = $activeModule ?? ($_GET['pagina'] ?? 'main');
?>
<!DOCTYPE html>
<html lang="es" class="h-full">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="<?= htmlspecialchars(\Yahir\Compo\Seguridad::generarCsrfToken()) ?>">
  <title><?= htmlspecialchars($pageTitle) ?> | Sala de Armas Jacinto Lara</title>
  <link rel="icon" type="image/svg+xml" href="static/img/favicon.svg">
  <link rel="stylesheet" href="static/css/app.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/driver.js@1.3.1/dist/driver.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/simple-datatables@latest/dist/style.css">
  <script src="static/js/theme.js"></script>
  <script src="static/js/sweetalert2.min.js"></script>
</head>
<body class="h-full flex flex-col bg-[#F4F7FB] dark:bg-[#0B131E] text-slate-800 dark:text-slate-100" data-module="<?= htmlspecialchars($activeModule) ?>">
