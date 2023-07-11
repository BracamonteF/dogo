<?php
include_once __DIR__ . '/../Cruda/Core.Init.php';

$MapperArticulos = new \Mappers\Articulo();
$ArrayFindAll = $MapperArticulos->findBusqueda($_GET['term']);
$MapperDistritoArticulo = new \Mappers\DistritoArticulo();

$salida = array();
foreach($ArrayFindAll as $Articulo) {
    $stock = 0;
    $ubicacion = null;
    if ($DistritoArticulo = $MapperDistritoArticulo->findArticuloDistrito($_SESSION['distrito'], $Articulo["id"])){
        $stock = $DistritoArticulo["derivado_stock"];
        $ubicacion = $DistritoArticulo["ubicacion"];
    }
        
    $salida[] =  array("id" => $Articulo["id"], "label" => $Articulo["descripcioncompleta"], "stock" => $stock, "ubicacion" => $ubicacion);
}

echo json_encode($salida);

?>