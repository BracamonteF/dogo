<?php
include_once __DIR__ . '/../Cruda/Core.Init.php';

$MapperAgentes = new \Mappers\DestinoAgente();
$MapperMovimientos = new \Mappers\Destino();

$ArrayFindAllAgentes = $MapperAgentes->findBusqueda($_GET['term']);
$ArrayFindAllAreas = $MapperMovimientos->findDescripcionCompletaAreas($_GET['term']);
$ArrayFindAllDistritos = $MapperMovimientos->findDescripcionCompletaDistritos($_GET['term']);


$salida = array();
foreach($ArrayFindAllDistritos as $Distrito) {
    $salida[] =  array("id" => $Distrito["id"], "label" => $Distrito["descripcioncompleta"]);
}
foreach($ArrayFindAllAreas as $Area) {
    $salida[] =  array("id" => $Area["id"], "label" => $Area["descripcioncompleta"]);
}
foreach($ArrayFindAllAgentes as $Agente) {
    $salida[] =  array("id" => $Agente["id"], "label" => $Agente["descripcioncompleta"]);
}

echo json_encode($salida);

?>