<?php
include_once __DIR__ . '/../Cruda/Core.Init.php';

if (!empty($_POST['id'])) {

    $MapperArtculos = new \Mappers\ArticuloMovimiento();
    $ArticulosByMovimiento = $MapperArtculos->findByIdMovimiento($_POST['id']);
    $MapperDepositoArticulo = new \Mappers\DepositoArticulo();
    $MapperArtculosIndividuales = new \Mappers\Articulo();
    $Entrada = array();


    $j = 0;
    foreach ($ArticulosByMovimiento as $Articulo) {
        $ArticuloReal = new \Modelo\Articulo($MapperArtculosIndividuales->findById($Articulo['id']));
        $mapperMedida = new \Mappers\UnidadMedida();
        $medida = new \Modelo\UnidadMedida($mapperMedida->findById($ArticuloReal->getFk_unidadMedida()));
        $unidad = explode(" - ", $medida->getDescripcion())[0];

        $stock = 0;
        if ($DepositoArticulo = $MapperDepositoArticulo->findArticuloDistrito($_SESSION['distrito'], $Articulo["id"])) {
            $stock = $DepositoArticulo["derivado_stock"];
            $zona = $DepositoArticulo["zona"];
            $estanteria = $DepositoArticulo["estanteria"];
            $estante = $DepositoArticulo["estante"];
            $posicion = $DepositoArticulo["posicion"];
        }
        $Entrada['data'][$j]["idMovimiento"] = $_POST['id'];
        $Entrada['data'][$j]["distrito"] = $_SESSION['distrito'];
        $Entrada['data'][$j]["idArticulo"] = $Articulo['id'];
        $Entrada['data'][$j]["descripcion"] = $Articulo['descripcion'];
        $Entrada['data'][$j]["cantidad"] = $Articulo['cantidad'];
        $Entrada['data'][$j]["stock"] = $stock;
        $Entrada['data'][$j]["precio_unitario"] = $Articulo['precio_unitario'];
        $Entrada['data'][$j]["zona"] = $zona;
        $Entrada['data'][$j]["estanteria"] = $estanteria;
        $Entrada['data'][$j]["estante"] = $estante;
        $Entrada['data'][$j]["posicion"] = $posicion;
        $Entrada['data'][$j]["unidad"] = $unidad;
        $j = $j + 1;
    }

    echo json_encode($Entrada);
}
