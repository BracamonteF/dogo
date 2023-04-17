<?php
include_once __DIR__ . '/../Cruda/Core.Init.php';


if (isset($_POST)) {

    $Mapper = new \Mappers\MovimientoSalida();

    try {

        if (!$Mapper->verificarComprobante($_POST['numero_comprobante'], $_POST['anio'], $_POST['fk_tipo_comprobante'])) 
            echo "NoEncontrado";
        
    } catch (\Exception $th) {

       echo "Excepcion";

    }
}
