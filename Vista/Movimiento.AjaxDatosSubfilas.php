<?php
include_once __DIR__ . '/../Cruda/Core.Init.php';

$fechaDesdeYmd = filter_input(INPUT_POST, 'fechaDesde');
$fechaHastaYmd = filter_input(INPUT_POST, 'fechaHasta');

$Mapper = new \Mappers\Entrada();
$ArrayFindAll = $Mapper->jsonEntradas($fechaDesdeYmd, $fechaHastaYmd);

echo json_encode($ArrayFindAll);
