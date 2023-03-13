<?php
include_once __DIR__ . '/../Cruda/Core.Init.php';

if (!empty($_POST['administrador'])) {

    $Mapper = new \Mappers\ClaveEditar();

    $claveEdicionEntradas = $Mapper->verificarClaveEdision($_POST['administrador']);

    if ($claveEdicionEntradas) {
        $clave['data']['clave'] = "valida";
    } else {
        $clave['data']['clave'] = "invalida";
    }

    echo json_encode($clave);
};
