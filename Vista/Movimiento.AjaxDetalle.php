<?php
include_once __DIR__ . '/../Cruda/Core.Init.php';

$MapperArticulos = new \Mappers\Articulo();
$ArrayFindAll = $MapperArticulos->findBusqueda($_GET['term']);

$salida = array();
foreach($ArrayFindAll as $Articulo) {
    $salida[] =  array("id" => $Articulo["id"], "label" => $Articulo["descripcioncompleta"]);
}

echo json_encode($salida);

?>