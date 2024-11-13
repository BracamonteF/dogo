<?php
include_once __DIR__ . '/../Cruda/Core.Init.CheckOff.php';

if (!empty($_POST['id'])) {

    $MapperMovimiento = new \Mappers\Movimiento();
    $MapperArticulos = new \Mappers\Articulo();
    $MapperArticulosMovimiento = new \Mappers\ArticuloMovimiento();
    $ArticulosByMovimiento = $MapperArticulosMovimiento->findByIdMovimiento($_POST['id']);
    $fecha = $_POST['fech'];
    $MapperDepositoArticulo = new \Mappers\DepositoArticulo();
    $Salida = array();

    $j = 0;
    foreach ($ArticulosByMovimiento as $Articulo) {
        $ArticuloReal = new \Modelo\Articulo($MapperArticulos->findById($Articulo['id']));
        $mapperMedida = new \Mappers\UnidadMedida();
        $medida = new \Modelo\UnidadMedida($mapperMedida->findById($ArticuloReal->getFk_unidadMedida()));
        $unidad = explode(" - ", $medida->getDescripcion())[0];
        $MovimientoArticulo = new \Modelo\ArticuloMovimiento($MapperArticulosMovimiento->findByIdMovimientoIdArticulo($_POST['id'], $Articulo['id'])[0]);
        $stock = 0;
        $zona = null;
        $estanteria = null;
        $estante = null;
        $posicion = null;
        if ($DepositoArticulo = $MapperDepositoArticulo->findArticuloDistrito($_SESSION['distrito'], $Articulo["id"]))
            $stock = $DepositoArticulo["derivado_stock"];
            $zona = $DepositoArticulo["zona"];
            $estanteria = $DepositoArticulo["estanteria"];
            $estante = $DepositoArticulo["estante"];
            $posicion = $DepositoArticulo["posicion"];

        $Salida['data'][$j]["precio_real"] = $MovimientoArticulo->getPrecio_unitario();
        $Salida['data'][$j]["idMovimiento"] = $_POST['id'];
        $Salida['data'][$j]["distrito"] = $_SESSION['distrito'];
        $Salida['data'][$j]["idArticulo"] = $Articulo['id'];
        $Salida['data'][$j]["descripcion"] = $Articulo['descripcion'];
        $Salida['data'][$j]["cantidad"] = $Articulo['cantidad'];
        $Salida['data'][$j]["unidad"] = $unidad;
        $UltimosPrecios = $MapperArticulos->getPrecios($Articulo["id"], $fecha);
       
        if (isset($UltimosPrecios) && !empty($UltimosPrecios)) {
            
            $i = 0;
            foreach ($UltimosPrecios as $UltimoPrecio) {

                $Precio[$i]["fecha_movimiento"] = $UltimoPrecio['fecha_movimiento'];
                $Precio[$i]["precio_unitario"] = $UltimoPrecio['precio_unitario'];

                $i++;
            }
            $Salida['data'][$j]["precio"] = $Precio;
        } else{
            $Precio[0]["precio_unitario"] = $MovimientoArticulo->getPrecio_unitario();
            $Salida['data'][$j]["precio"] = $Precio;
        }

        $Salida['data'][$j]["stock"] = $stock;
        $Salida['data'][$j]["zona"] = $zona;
        $Salida['data'][$j]["estanteria"] = $estanteria;
        $Salida['data'][$j]["estante"] = $estante;
        $Salida['data'][$j]["posicion"] = $posicion;
        $Salida['data'][$j]["unidad"] = $unidad;
        $j = $j + 1;
    }
 
    echo json_encode($Salida);
}
