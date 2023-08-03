<?php
include_once __DIR__ . '/../Cruda/Core.Init.php';

if(!empty($_POST['id'])){

$MapperArtculos = new \Mappers\ArticuloMovimiento();
$ArticulosByMovimiento = $MapperArtculos->findByIdMovimiento($_POST['id']);
$MapperDistritoArticulo = new \Mappers\DistritoArticulo();

$Entrada = Array();


    $j = 0;
    foreach ($ArticulosByMovimiento as $Articulo) {
        $stock = 0;
        if ($DistritoArticulo = $MapperDistritoArticulo->findArticuloDistrito($_SESSION['distrito'], $Articulo["id"])){
            $stock = $DistritoArticulo["derivado_stock"];
            $zona = $DistritoArticulo["zona"];
            $estanteria = $DistritoArticulo["estanteria"];
            $estante = $DistritoArticulo["estante"];
            $posicion = $DistritoArticulo["posicion"];
        }
        $Entrada['data'][$j]["idMovimiento"] = $_POST['id'];
        $Entrada['data'][$j]["distrito"] = $_SESSION['distrito'];
        $Entrada['data'][$j]["idArticulo"] = $Articulo['id'];
        $Entrada['data'][$j]["descripcion"] = $Articulo['descripcion'];
        $Entrada['data'][$j]["cantidad"] = $Articulo['cantidad'];
        $Entrada['data'][$j]["stock"] = $stock;
        $Entrada['data'][$j]["precio_unitario"] = $Articulo['precio_unitario'];
        $Entrada['data'][$j]["zona"] = $zona;
        $Entrada['data'][$j]["estanteria"] = $estanteria;
        $Entrada['data'][$j]["estante"] = $estante;
        $Entrada['data'][$j]["posicion"] = $posicion;
        $j = $j + 1;
    }

echo json_encode($Entrada);

}
