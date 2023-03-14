<?php
include_once __DIR__ . '/../Cruda/Core.Init.php';


if (isset($_POST)) {

    $Mapper = new \Mappers\MovimientoSalida();

    try {

        echo $Mapper->verificarComprobante($_POST['numero_comprobante'], $_POST['fk_tipo_comprobante']) ? "Encontrado" : "NoEncontrado";
        
    } catch (\Exception $th) {

       echo "Excepcion";

    }

}
