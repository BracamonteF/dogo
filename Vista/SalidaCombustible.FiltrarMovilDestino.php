<?php
include_once __DIR__ . '/../Cruda/Core.Init.php';

$MapperMoviles = new \Mappers\DestinoMovil();
$ArrayFindAllMoviles = $MapperMoviles->findDescripcionCompletaMoviles($_GET['term']);

$salida = array();
foreach($ArrayFindAllMoviles as $Moviles) {
    $salida[] =  array("id" => $Moviles["id"], "label" => $Moviles["descripcioncompleta"]);
}

echo json_encode($salida);

?>