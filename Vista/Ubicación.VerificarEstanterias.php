<?php
include_once __DIR__ . '/../Cruda/Core.Init.php';

if (!empty($_POST['zonaActual'])) {
    $Mapper = new \Mappers\DistritoArticulo();
    $estanterias = $Mapper->findEstanteriasByZona($_POST['zonaActual']);
   
    echo  json_encode($estanterias);
};
