<?php
include_once __DIR__ . '/../Cruda/Core.Init.php';


if (isset($_POST)) {

    $Mapper = new \Mappers\DestinoMovil();

    try {

        if (!$Mapper->verificarDominioRepetido($_POST['dominio'])) {
           
             echo "NoEncontrado";
        }
           
        
    } catch (\Exception $th) {

       echo "Excepcion";

    }
}