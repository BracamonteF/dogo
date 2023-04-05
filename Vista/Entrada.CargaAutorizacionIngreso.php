<?php
include_once __DIR__ . '/../Cruda/Core.Init.php';

if (isset($_POST)) {

    $Mapper = new \Mappers\MovimientoEntrada();
    echo $Mapper->verificarAutorizacionIngreso($_POST['anio']);
    
}
