<?php

class Bd {
    private $link;
    
    function __construct() {
        try {
            $opciones = array(
                PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8",
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_PERSISTENT => true
            );
            $this->link = new PDO(
                "mysql:host=localhost;dbname=tarteria_db",
                "root",
                "",
                $opciones
            );
        } catch (PDOException $e) {
            $dato = "¡Error!: " . $e->getMessage() . "<br/>";
            require "vistas/mensaje.php";
            die();
        }
    }

    public function getConexion() {
        return $this->link;
    }
}
