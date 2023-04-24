<?php
include_once __DIR__ . '/../Cruda/Core.Init.php';


if (isset($_POST)) {

    $Mapper = new \Mappers\MovimientoEntrada();

    try {

        if (!$Mapper->verificarComprobante($_POST['numero_comprobante'], $_POST['fk_proveedor'], $_POST['fk_tipo_comprobante'], $_POST['anio'])) 
            echo "NoEncontrado";
        
    } catch (\Exception $th) {

       echo "Excepcion";

    }
}
