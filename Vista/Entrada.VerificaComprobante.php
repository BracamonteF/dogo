<?php
include_once __DIR__ . '/../Cruda/Core.Init.php';
//echo ($_POST['fk_proveedor'] && $_POST['fk_tipo_comprobante'] && $_POST['numero_comprobante']) ? "OK" : "NO OK";


if (isset($_POST)) {

    $Mapper = new \Mappers\Entrada();

    try {
        if (sizeof($resultado = $Mapper->verificarComprobante($_POST['numero_comprobante']))>0 && isset($_POST['fk_proveedor']) && isset($_POST['fk_tipo_comprobante'])) {
            echo "OK";
        }
    } catch (\Exception $th) {

        $Error = $th->getCode();
    }
}
