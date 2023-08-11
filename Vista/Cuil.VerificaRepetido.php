<?php
include_once __DIR__ . '/../Cruda/Core.Init.php';


if (isset($_POST)) {

    $Mapper = new \Mappers\DestinoAgente();

    try {

        if (!$Mapper->verificarCuilRepetido($_POST['cuil'])) {
           
             echo "NoEncontrado";
        }
           
        
    } catch (\Exception $th) {

       echo "Excepcion";

    }
}