<?php
include_once __DIR__ . '/../Cruda/Core.Init.php';
\Cruda\SessionManager::checkPermisosGeneralyEspecificoRedirect(\Cruda\Permisos::VER_REPORTES, \Cruda\Permisos::REPORTE_MENSUAL_SALIDAS_POR_DESTINO); 
$MapperAgentes = new \Mappers\DestinoAgente();
$MapperMoviles = new \Mappers\DestinoMovil();
$MapperDestinos = new \Mappers\Destino();

$ArrayFindAllAgentes = $MapperAgentes->findBusqueda($_GET['term']);
$ArrayFindAllMoviles = $MapperMoviles->findDescripcionCompletaMoviles($_GET['term']);
$ArrayFindAllAreas = $MapperDestinos->findDescripcionCompletaAreas($_GET['term']);
$ArrayFindAllObras = $MapperDestinos->findDescripcionCompletaObras($_GET['term']);
$ArrayFindAllDistritos = $MapperDestinos->findDescripcionCompletaDistritos($_GET['term']);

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
foreach($ArrayFindAllMoviles as $Movil) {
    $salida[] =  array("id" => $Movil["id"], "label" => $Movil["descripcioncompleta"]);
}
foreach($ArrayFindAllObras as $Obra) {
    $salida[] =  array("id" => $Obra["id"], "label" => $Obra["descripcioncompleta"]);
}

echo json_encode($salida);
?>