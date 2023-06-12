<?php
include_once '../vendor/autoload.php';

$Mapper = new \Mappers\SalidaAjax();
$MapperArticulos = new \Mappers\ArticuloMovimiento();

$movimientos = array();
$movimientos=\Cruda\SSP::complex( $_POST, $Mapper->getSqlDetails(), $Mapper->getTable(), $Mapper->getPrimaryKey(), $Mapper->getColumns(),null, "fecha_movimiento >= '{$_POST['fechaDesde']}' AND fecha_movimiento <= '{$_POST['fechaHasta']}'
 AND distrito = '{$_POST['distrito']}'" );

$i = 0;
foreach ($movimientos['data'] as $Salida) {

    $ArticulosByMovimiento = $MapperArticulos->findByIdMovimiento($Salida[10]);

    $j = 0;
    foreach ($ArticulosByMovimiento as $Articulo) {

        $Salida["detalle"][$j]["descripcion"] = $Articulo["descripcion"];
        $Salida["detalle"][$j]["cantidad"] = $Articulo["cantidad"];
        $Salida["detalle"][$j]["precio_unitario"] = $Articulo["precio_unitario"];

        ++$j;
    }
    $movimientos["data"][$i] = $Salida;
    ++$i;

}

echo json_encode($movimientos);

/*echo json_encode(
    \Cruda\SSP::simple( $_POST, $Mapper->getSqlDetails(), $Mapper->getTable(), $Mapper->getPrimaryKey(), $Mapper->getColumns() )
);*/