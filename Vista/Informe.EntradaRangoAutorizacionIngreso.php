<?php
include_once __DIR__ . '/../Cruda/Core.Init.php';

$numeroInicial = $_POST['numeroInicial'];
$numeroFinal = $_POST['numeroFinal'];
$distrito = $_POST['distrito'];
$Mapper = new \Mappers\EntradaRangoAutorizacionIngresoAjax();
$MapperArticulos = new \Mappers\ArticuloMovimiento();

$movimientos = array();
$movimientos=\Cruda\SSP::complex( $_POST, $Mapper->getSqlDetails(), $Mapper->getTable(), $Mapper->getPrimaryKey(), $Mapper->getColumns(),null, "autorizacion_ingreso >= '{$numeroInicial}' AND autorizacion_ingreso <= '{$numeroFinal}'
 AND distrito = '{$distrito}'" );

//$ArticulosByMovimiento = $MapperArticulos->findByRangoAutorizaciónIngreso($numeroInicial, $numeroFinal);

$i = 0;
foreach ($movimientos['data'] as $Entrada) {

    $ArticulosByMovimiento = $MapperArticulos->findByIdMovimiento($Entrada[2]);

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

?>