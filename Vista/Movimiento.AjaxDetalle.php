<?php
include_once __DIR__ . '/../Cruda/Core.Init.php';

if (isset($_POST)) {
    $MapperDeposito = new \Mappers\Deposito();
    $depositoCombustible = $MapperDeposito->esDeCombustible($_POST['deposito']);

    $MapperArticulos = new \Mappers\Articulo();
    $ArrayFindAll = $MapperArticulos->findBusqueda($_POST['term'], $depositoCombustible);
    $MapperDepositoArticulo = new \Mappers\DepositoArticulo();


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
            $zona = $DepositoArticulo["zona"];
            $estanteria = $DepositoArticulo["estanteria"];
            $estante = $DepositoArticulo["estante"];
            $posicion = $DepositoArticulo["posicion"];
        }

        $salida[] =  array("id" => $Articulo["id"], "label" => $Articulo["descripcioncompleta"], "stock" => $stock, "zona" => $zona, "estanteria" => $estanteria, "estante" => $estante, "posicion" => $posicion, "unidad" => $unidad);
    }
   
    echo json_encode($salida);

}
