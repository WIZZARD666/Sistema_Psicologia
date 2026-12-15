<?php

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Destruye la sesión
session_unset();
session_destroy();

// Redirige al login
header("Location: ?pagina=login");
exit();

//importa el modelo de la página
if (is_file(BASE_PATH . "app/Model/".$pagina.".php"))
{ require_once(BASE_PATH . "app/Model/".$pagina.".php"); }

//redirige a la página principal
if (is_file(BASE_PATH . "app/View/inicio/main.php"))
{ require_once(BASE_PATH . "app/View/inicio/main.php"); }
else
{ echo "page not found"; }

?>