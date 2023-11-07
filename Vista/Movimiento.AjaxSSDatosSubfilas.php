<?php
include_once __DIR__ . '/../Cruda/Core.Init.php';

$Mapper = new \Mappers\EntradaAjax();
$MapperArticulos = new \Mappers\ArticuloMovimiento();

$movimientos = array();
$movimientos=\Cruda\SSP::complex( $_POST, $Mapper->getSqlDetails(), $Mapper->getTable(), $Mapper->getPrimaryKey(), $Mapper->getColumns(), null, "fecha_movimiento >= '{$_POST['fechaDesde']}' AND fecha_movimiento <= '{$_POST['fechaHasta']}'
 AND distrito = '{$_POST['distrito']}' AND estado = 'ACTIVO'");

$i = 0;
foreach ($movimientos['data'] as $Entrada) {

    $ArticulosByMovimiento = $MapperArticulos->findByIdMovimiento($Entrada[10]);

    $j = 0;
    foreach ($ArticulosByMovimiento as $Articulo) {

        $Entrada["detalle"][$j]["descripcion"] = $Articulo["descripcion"];
        $Entrada["detalle"][$j]["cantidad"] = $Articulo["cantidad"];
        $Entrada["detalle"][$j]["precio_unitario"] = $Articulo["precio_unitario"];

        ++$j;
    }
    $movimientos["data"][$i] = $Entrada;
    ++$i;

}

echo json_encode($movimientos);
