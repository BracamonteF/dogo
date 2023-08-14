<?php
include_once __DIR__ . '/../Cruda/Core.Init.php';


if (isset($_POST)) {

    $Mapper = new \Mappers\Destino();

    try {

        if (!$Mapper->verificarLegajoRepetido($_POST['legajo'])) {
           
             echo "NoEncontrado";
        }
           
        
    } catch (\Exception $th) {

       echo "Excepcion";

    }
}