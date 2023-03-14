<?php
include_once __DIR__ . '/../Cruda/Core.Init.php';

$fechaDesdeYmd = filter_input(INPUT_POST, 'fechaDesde');
$fechaHastaYmd = filter_input(INPUT_POST, 'fechaHasta');

$Mapper = new \Mappers\Salida();
$ArrayFindAll = $Mapper->jsonSalidas($fechaDesdeYmd, $fechaHastaYmd);
var_dump($ArrayFindAll);
die;
echo json_encode($ArrayFindAll);
