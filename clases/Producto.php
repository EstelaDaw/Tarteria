<?php

class Producto {
    //mismo orden en la bbdd
    private $categoria_id;
    private $nombre;
    private $descripcion;
    private $precio;
    private $es_temporada;
    private $activo;

    //metodos get de cada atributo
    //metodo getOne ?

    function __construct($categoria_id, $nombre, $descripcion, $precio, $es_temporada, $activo) {
        $this->categoria_id = $categoria_id;
        $this->nombre = $nombre;
        $this->descripcion = $descripcion;
        $this->precio = $precio;
        $this->es_temporada = $es_temporada;
        $this->activo = $activo;
    }

    static function getAll($con) {
        try {
            $consulta = "SELECT p.*, c.nombre AS categoria FROM productos p INNER JOIN categorias c ON p.categoria_id = c.id";
            $result = $con->prepare($consulta);
            $result->execute();
            return $result->fetchALl(PDO::FETCH_ASSOC); //devuelve un array de arrays
        } catch (PDOException $e) {
            $dato = $e->getMessage();
            echo "Error: " . $dato;
            require "../vistas/mensaje.php";
        }
    }

    function insertarProducto($con, $categoria_id, $nombre, $descripcion, $precio, $es_temporada, $activo) {
        try {
            $consulta = "INSERT INTO productos (categoria_id, nombre, descripcion, precio, es_temporada, activo) VALUES (:categoria_id, :nombre, :descripcion, :precio, :es_temporada, :activo)";
            $result = $con->prepare($consulta);
            $result->bindValue('categoria_id', $categoria_id);
            $result->bindValue('nombre', $nombre);

        } catch (PDOException $e) {
            $dato = $e->getMessage();
            echo "Error: " . $dato;
            require "../vistas/mensaje.php";
        }
    }
}
