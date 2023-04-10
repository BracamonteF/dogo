<?php
include_once __DIR__ . '/../Cruda/Core.Init.php';

if (!empty($_POST['id'])) {

    $MapperArtculos = new \Mappers\ArticuloMovimiento();
    $ArticulosByMovimiento = $MapperArtculos->findByIdMovimiento($_POST['id']);
    $MapperDistritoArticulo = new \Mappers\DistritoArticulo();
    $Salida = array();


    $j = 0;
    foreach ($ArticulosByMovimiento as $Articulo) {
        $stock = 0;
        if ($DistritoArticulo = $MapperDistritoArticulo->findArticuloDistrito($_SESSION['distrito'], $Articulo["id"]))
            $stock = $DistritoArticulo["derivado_stock"];
        $Salida['data'][$j]["idMovimiento"] = $_POST['id'];
        $Salida['data'][$j]["distrito"] = $_SESSION['distrito'];
        $Salida['data'][$j]["idArticulo"] = $Articulo['id'];
        $Salida['data'][$j]["descripcion"] = $Articulo['descripcion'];
        $Salida['data'][$j]["cantidad"] = $Articulo['cantidad'];
        $Salida['data'][$j]["precio_unitario"] = $Articulo['precio_unitario'];
        $Salida['data'][$j]["stock"] = $stock;
        $j = $j + 1;
    }

    echo json_encode($Salida);
}
