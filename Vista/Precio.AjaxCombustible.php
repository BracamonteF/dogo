<?php
include_once __DIR__ . '/../Cruda/Core.Init.php';


if (isset($_POST['id']) && isset($_POST['fecha'])) {


    try {

        $MapperArticulo = new \Mappers\Articulo();
        $Precios = array();

        $UltimosPrecios = $MapperArticulo->getPrecios($_POST['id'], $_POST['fecha']);
        $i = 0;
        foreach ($UltimosPrecios as $UltimoPrecio) {
            $Precios['data'][$i]["fecha_movimiento"] = $UltimoPrecio['fecha_movimiento'];
            $Precios['data'][$i]["precio_unitario"] = $UltimoPrecio['precio_unitario'];

            $i++;
        }

        echo json_encode($Precios);
    } catch (\Exception $th) {

        echo "Excepcion";
    }
}
