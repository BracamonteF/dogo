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
    $Precio = array();
    $zona = ""; 
    $estanteria = ""; 
    $estante = ""; 
    $posicion = ""; 

    if ($DistritoArticulo = $MapperDistritoArticulo->findArticuloDistrito($_SESSION['distrito'], $Articulo["id"])) {
        
        $stock = $DistritoArticulo["derivado_stock"];
       
        if($DistritoArticulo["zona"] != null){

            $zona = $DistritoArticulo["zona"];
        }
        if($DistritoArticulo["estanteria"] != null){
            $estanteria = $DistritoArticulo["estanteria"];
        }
        if($DistritoArticulo["estante"] != null){
            $estante = $DistritoArticulo["estante"];
        }
        if($DistritoArticulo["posicion"] != null){
            $posicion = $DistritoArticulo["posicion"];
        }

        $UltimosPrecios = $MapperArticulos->getPrecios($Articulo["id"], $_GET['fecha']);
       
        $i = 0;
        foreach ($UltimosPrecios as $UltimoPrecio) {
            $Precio[$i]["fecha_movimiento"] = $UltimoPrecio['fecha_movimiento'];
            $Precio[$i]["precio_unitario"] = $UltimoPrecio['precio_unitario'];

            $i++;
        }
    }
    $salida[] =  array("id" => $Articulo["id"], "label" => $Articulo["descripcioncompleta"], "stock" => $stock, "precio" => $Precio, "zona" => $zona, "estanteria" => $estanteria, "estante" => $estante, "posicion" => $posicion, "unidad"=>$unidad);
}

echo json_encode($salida);
