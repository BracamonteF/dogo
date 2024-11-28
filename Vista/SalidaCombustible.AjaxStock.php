<?php

include_once __DIR__ . '/../Cruda/Core.Init.php';

$Mapper = new \Mappers\DepositoArticulo();
$ArrayGasOil = $Mapper->findArticulo(1);
$ArrayNafta = $Mapper->findArticulo(108);
$Array = array_merge($ArrayGasOil, $ArrayNafta);

$Salida = [];

// Iterar sobre los resultados y construir el array asociativo
foreach ($Array as $distritoArticulo) {
    $Salida[] = [
        'fk_deposito' => $distritoArticulo['fk_deposito'],
        'fk_articulo' => $distritoArticulo['fk_articulo'],
        'derivado_stock' => $distritoArticulo['derivado_stock']
    ];
}

// Devolver el array asociativo como JSON
echo json_encode($Salida, JSON_PRETTY_PRINT);
