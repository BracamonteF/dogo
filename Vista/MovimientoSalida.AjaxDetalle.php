<?php
include_once __DIR__ . '/../Cruda/Core.Init.php';

$MapperArticulos = new \Mappers\Articulo();
$ArrayFindAll = $MapperArticulos->findBusqueda($_GET['term']);
$MapperDistritoArticulo = new \Mappers\DistritoArticulo();


$salida = array();
foreach ($ArrayFindAll as $Articulo) {
    $stock = 0;
    $Precio = array();
    $ubicacion = ""; 

    if ($DistritoArticulo = $MapperDistritoArticulo->findArticuloDistrito($_SESSION['distrito'], $Articulo["id"])) {
        $stock = $DistritoArticulo["derivado_stock"];
       
        if($DistritoArticulo["zona"] != null){
            $ubicacion = $DistritoArticulo["zona"];
        }
        if($DistritoArticulo["estanteria"] != null){
            $ubicacion = $DistritoArticulo["estanteria"];
        }
        if($DistritoArticulo["estante"] != null){
            $ubicacion = $DistritoArticulo["estante"];
        }
        if($DistritoArticulo["posicion"] != null){
            $ubicacion = $DistritoArticulo["posicion"];
        }

        $UltimosPrecios = $MapperArticulos->getPrecios($Articulo["id"], $_GET['fecha']);
       
        $i = 0;
        foreach ($UltimosPrecios as $UltimoPrecio) {
            $Precio[$i]["fecha_movimiento"] = $UltimoPrecio['fecha_movimiento'];
            $Precio[$i]["precio_unitario"] = $UltimoPrecio['precio_unitario'];

            $i++;
        }
    }
    $salida[] =  array("id" => $Articulo["id"], "label" => $Articulo["descripcioncompleta"], "stock" => $stock, "precio" => $Precio, "ubicacion" => $ubicacion);
}

echo json_encode($salida);
