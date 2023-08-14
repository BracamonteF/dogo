<?php
include_once __DIR__ . '/../Cruda/Core.Init.php';

$MapperArticulos = new \Mappers\Articulo();
$ArrayFindAll = $MapperArticulos->findBusqueda($_GET['term']);
$MapperDistritoArticulo = new \Mappers\DistritoArticulo();

$salida = array();
foreach ($ArrayFindAll as $Articulo) {
    $ArticuloReal = new \Modelo\Articulo($MapperArticulos->findById($Articulo["id"]));
    $mapperMedida = new \Mappers\UnidadMedida();
    $medida = new \Modelo\UnidadMedida($mapperMedida->findById($ArticuloReal->getFk_unidadMedida()));
    $unidad = explode(" - ", $medida->getDescripcion())[0];

    $stock = 0;
    $ubicacion = null;
    $zona = "";
    $estanteria = "";
    $estante = "";
    $posicion = "";

    if ($DistritoArticulo = $MapperDistritoArticulo->findArticuloDistrito($_SESSION['distrito'], $Articulo["id"])) {
        $stock = $DistritoArticulo["derivado_stock"];
        $zona = $DistritoArticulo["zona"];
        $estanteria = $DistritoArticulo["estanteria"];
        $estante = $DistritoArticulo["estante"];
        $posicion = $DistritoArticulo["posicion"];
    }

    $salida[] =  array("id" => $Articulo["id"], "label" => $Articulo["descripcioncompleta"], "stock" => $stock, "zona" => $zona, "estanteria" => $estanteria, "estante" => $estante, "posicion" => $posicion, "unidad" => $unidad);
}

echo json_encode($salida);
