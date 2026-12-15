<?php
require_once(BASE_PATH . "app/Model/Login.php");
if (session_status() == PHP_SESSION_NONE)
{ session_start(); }

//importa la vista de la página
if (is_file(BASE_PATH . "app/View/inicio/".$pagina.".php"))
{ require_once(BASE_PATH . "app/View/inicio/".$pagina.".php"); }
else
{ echo "page not found"; }

?>