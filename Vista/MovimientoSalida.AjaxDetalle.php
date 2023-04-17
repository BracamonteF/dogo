<?php
include_once __DIR__ . '/../Cruda/Core.Init.php';

$MapperArticulos = new \Mappers\Articulo();
$ArrayFindAll = $MapperArticulos->findBusqueda($_GET['term']);
$MapperDistritoArticulo = new \Mappers\DistritoArticulo();


$salida = array();
foreach ($ArrayFindAll as $Articulo) {
    $stock = 0;
    $precio = 0;
    if ($DistritoArticulo = $MapperDistritoArticulo->findArticuloDistrito($_SESSION['distrito'], $Articulo["id"])) {
        $stock = $DistritoArticulo["derivado_stock"];
        $precio = $DistritoArticulo["derivado_precio"];
    }
    $salida[] =  array("id" => $Articulo["id"], "label" => $Articulo["descripcioncompleta"], "stock" => $stock, "precio" => $precio);
}

echo json_encode($salida);
