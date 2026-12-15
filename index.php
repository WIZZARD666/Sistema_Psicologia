<?php

require_once ('vendor/autoload.php'); 

require_once("Config/config.php");
//inicia una sesión
//session_start();
$pagina = "main"; //pagina principal

//código de prueba NO PRESTAR ATENCION---------------------
//session_start();
//$_SESSION["username"] = "test";
//session_destroy();
//---------------------------------------------------------

//si el GET tiene un valor, cambia de página
if (!empty($_GET['pagina'])){ 
		$pagina = $_GET['pagina'];  
	}



	$nivel = ""; 
	$id = ""; 
	$usu = "";

	if(is_file("app/Model/Verifica.php")){
		
		require_once("app/Model/Verifica.php");

		$v = new Verifica();

		if($pagina=='salida'){
			
			$v->destruyesesion();
			
		}
		else{
			$resulSec = $v->leesesion();
			$nivel = $resulSec['nivel'];
			$id = $resulSec['id'];
			$usu = $resulSec['usu'];
		}
	}

//importa el controlador de la página
if (is_file("app/Controller/".$pagina.".php"))
{ require_once("app/Controller/".$pagina.".php"); }
else
{ echo "page not found"; }

?>