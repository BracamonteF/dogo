<?php
include_once __DIR__ . '/../Cruda/Core.Init.php';


use \Cruda\DateHandler as DateHandler;

$fechaDesdeYmd = isset($_POST['fecha_desde']) ? $_POST['fecha_desde'] : DateHandler::getFechaMesVencido(DateHandler::FORMATO_YMD);
$fechaHastaYmd = isset($_POST['fecha_hasta']) ? $_POST['fecha_hasta'] : DateHandler::getFechaActual(DateHandler::FORMATO_YMD);

$Mapper = new \Mappers\Entrada();
$ArrayFindAll = $Mapper->jsonEntradas($fechaDesdeYmd, $fechaHastaYmd);

echo json_encode($ArrayFindAll);
