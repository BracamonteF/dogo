<?php
include_once __DIR__ . '/../Cruda/Core.Init.php';

if (isset($_POST)) {

    $MapperDeposito = new \Mappers\Deposito();
    $depositoCombustible = $MapperDeposito->esDeCombustible($_POST['deposito']);

    $MapperArticulos = new \Mappers\Articulo();
    $ArrayFindAll = $MapperArticulos->findBusqueda($_POST['term'], $depositoCombustible);
    $MapperDepositoArticulo = new \Mappers\DepositoArticulo();
    $Precio = null;

    $salida = array();
    foreach ($ArrayFindAll as $Articulo) {
        $ArticuloReal = new \Modelo\Articulo($MapperArticulos->findById($Articulo["id"]));
        $mapperMedida = new \Mappers\UnidadMedida();
        $medida = new \Modelo\UnidadMedida($mapperMedida->findById($ArticuloReal->getFk_unidadMedida()));
        $unidad = explode(" - ", $medida->getDescripcion())[0];

        $stock = 0;
        $ubicacion = null;
        $zona = "";
        $estanteria = "";
        $estante = "";
        $posicion = "";

        if ($DepositoArticulo = $MapperDepositoArticulo->findArticuloDeposito($_POST['deposito'], $Articulo["id"])) {
            $stock = $DepositoArticulo["derivado_stock"];

            if ($DepositoArticulo["zona"] != null) {

                $zona = $DepositoArticulo["zona"];
            }
            if ($DepositoArticulo["estanteria"] != null) {
                $estanteria = $DepositoArticulo["estanteria"];
            }
            if ($DepositoArticulo["estante"] != null) {
                $estante = $DepositoArticulo["estante"];
            }
            if ($DepositoArticulo["posicion"] != null) {
                $posicion = $DepositoArticulo["posicion"];
            }

            $UltimosPrecios = $MapperArticulos->getPrecios($Articulo["id"], $_POST['fecha']);

            $i = 0;
            foreach ($UltimosPrecios as $UltimoPrecio) {
                $Precio[$i]["fecha_movimiento"] = $UltimoPrecio['fecha_movimiento'];
                $Precio[$i]["precio_unitario"] = $UltimoPrecio['precio_unitario'];

                $i++;
            }
        }
        $salida[] =  array("id" => $Articulo["id"], "label" => $Articulo["descripcioncompleta"], "stock" => $stock, "precio" => $Precio, "zona" => $zona, "estanteria" => $estanteria, "estante" => $estante, "posicion" => $posicion, "unidad" => $unidad);
    }
}

echo json_encode($salida);
