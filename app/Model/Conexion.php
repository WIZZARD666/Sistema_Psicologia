<?php

namespace Yahir\Compo;
use PDO;
use PDOException;

//clase para manejar la conexion con la base de datos
class Conexion
{
    //maneja la conexion con la base de datos
    private static $pdo;

    //Conecta con la base de datos
    static function conectar()
    {
        try
        {
            //crea una nueva instancia PDO en localhost con la BDD asignada
            Conexion::$pdo = new PDO(
                "mysql:host=localhost; dbname=sistema_psicologia; charset=utf8mb4",
                "root",
                "",
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_EMULATE_PREPARES => false,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                ]
            );
            //establece la codificación de caracteres a UTF-8, para aceptar caracteres especiales
            Conexion::$pdo->exec("SET NAMES utf8mb4");
        }
        catch (PDOException $e)
        { $e->getMessage(); }
    }

    static function getConexion()
    { return Conexion::$pdo; }
}

?>