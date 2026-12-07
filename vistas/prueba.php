<?php

require "../clases/Bd.php";
require "../clases/Producto.php";

$bd = new Bd();
$con = $bd->getConexion();

$productos = Producto::getAll($con);

foreach ($productos as $p) {
    echo $p['nombre'] . " - " . $p['precio'] . "€ " . "(" . $p['categoria'] . ")" . "<br>";
} 

$prod = new Producto("1", "Pan redondo", NULL, "2", 0, 1);

