<?php
include_once __DIR__ . '/../Cruda/Core.Init.php';

$MapperAgentes = new \Mappers\DestinoAgente();
$MapperAreas = new \Mappers\DestinoArea();
$MapperDistritos = new \Mappers\DestinoDistrito();
$ArrayFindAllAgentes = $MapperAgentes->findBusqueda($_GET['term']);
//$ArrayFindAllAreas = $MapperAgentes->findBusqueda($_GET['term']);
//$ArrayFindAllDistritos = $MapperAgentes->findBusqueda($_GET['term']);


$salida = array();
foreach($ArrayFindAllAgentes as $Agente) {
    $salida[] =  array("id" => $Agente["id"], "label" => $Agente["descripcioncompleta"]);
}
/*foreach($ArrayFindAllAreas as $Area) {
    $salida[] =  array("id" => $Area["id"], "label" => $Area["descripcioncompleta"]);
}
foreach($ArrayFindAllDistritos as $Distrito) {
    $salida[] =  array("id" => $Distrito["id"], "label" => $Distrito["descripcioncompleta"]);
}*/

echo json_encode($salida);

?>