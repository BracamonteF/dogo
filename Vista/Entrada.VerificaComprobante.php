<?php
include_once __DIR__ . '/../Cruda/Core.Init.php';
//echo ($_POST['fk_proveedor'] && $_POST['fk_tipo_comprobante'] && $_POST['numero_comprobante']) ? "OK" : "NO OK";


if (isset($_POST)) {

    $Mapper = new \Mappers\Entrada();
        // @todo @VictorHValentin 29/11 Método verificarComprobante recibe (y busca) los tres parámetros combinados con AND.
        echo $Mapper->verificar ? "Encontrado" : "No Encontrado";

    try {

        $resultado = $Mapper->verificar ? "Encontrado";
        if (sizeof($Mapper->verificarComprobante($_POST['numero_comprobante'])) > 0) && isset($_POST['fk_proveedor']) && isset($_POST['fk_tipo_comprobante'])) {
            echo "OK";
        }
    } catch (\Exception $th) {

        echo "Excepcion";

    }
}
