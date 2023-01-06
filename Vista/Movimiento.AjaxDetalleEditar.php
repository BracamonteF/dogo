<?php
include_once __DIR__ . '/../Cruda/Core.Init.php';

if(!empty($_POST['id'])){

$MapperArtculos = new \Mappers\ArticuloMovimiento();
$ArticulosByMovimiento = $MapperArtculos->findByIdMovimiento($_POST['id']);
$Entrada= Array();


    $j = 0;
    foreach ($ArticulosByMovimiento as $Articulo) {

        $Entrada['data'][$j]["id"] = $Articulo['id'];
        $Entrada['data'][$j]["descripcion"] = $Articulo['descripcion'];
        $Entrada['data'][$j]["cantidad"] = $Articulo['cantidad'];
        $Entrada['data'][$j]["precio_unitario"] = $Articulo['precio_unitario'];

        $j = $j + 1;
    }

echo json_encode($Entrada);

}
