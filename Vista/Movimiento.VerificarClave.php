<?php
include_once __DIR__ . '/../Cruda/Core.Init.php';

if (!empty($_POST['administrador'])) {

    $Mapper = new \Mappers\ClaveEditar();

    if (isset($_POST['id']) && !empty($_POST['id'])) {
        $MapperMovimiento = new \Mappers\Movimiento();
        $tipoComprobante = $MapperMovimiento->findById($_POST['id'])["fk_tipo_comprobante"];
    } else {
        $tipoComprobante = "";
    }
   

    $claveEdicionEntradas = $Mapper->verificarClaveEdision($_POST['administrador']);

    if ($claveEdicionEntradas) {
        $clave['data']['clave'] = "valida";
       $clave['data']['id'] = $tipoComprobante;
    } else {
        $clave['data']['clave'] = "invalida";
      $clave['data']['id'] = $tipoComprobante;
    }

    echo json_encode($clave);
};
