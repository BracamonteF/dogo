<?php
include_once __DIR__ . '/../Cruda/Core.Init.php';

if (!empty($_POST['administrador'])) {

    //VERIFCAR DONDE DEFINIR ESTA CLAVE
    $claveEdicionEntradas = 123456;

    if ($_POST['administrador'] == $claveEdicionEntradas) {
        $clave['data']['clave'] = "valida";
    } else {
        $clave['data']['clave'] = "invalida";
    }

    echo json_encode($clave);
};
