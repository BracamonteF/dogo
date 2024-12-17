<?php
include_once __DIR__ . '/../Cruda/Core.Init.php';

if (isset($_POST['id'])) {
    $MapperMovimiento = new \Mappers\Movimiento();
    $Movimiento = $MapperMovimiento->findById($_POST['id']);
    $MapperDistrito = new \Mappers\Distrito();
    $Distrito = $MapperDistrito->findById($Movimiento["fk_distrito"]);
    $MapperArticulos = new \Mappers\Articulo();
    $ArrayFindAll = $MapperArticulos->findArticulosTransito($_POST['id']);
    $MapperDepositoArticulo = new \Mappers\DepositoArticulo();

    $salida = array();
    $salida[] = array("id" => $_POST['id'], "distrito_origen" => $Distrito["id"],"descripcion_distrito_origen" => $Distrito["descripcion"],"fecha_movimiento" => $Movimiento["fecha_movimiento"], "numero_comprobante" => $Movimiento["numero_comprobante"], "fk_tipo_comprobante" => $Movimiento["fk_tipo_comprobante"]);

    if (!empty($ArrayFindAll)) {
        foreach ($ArrayFindAll as $Articulo) {
            $ArticuloReal = new \Modelo\Articulo($MapperArticulos->findById($Articulo["id"]));
            $mapperMedida = new \Mappers\UnidadMedida();
            $medida = new \Modelo\UnidadMedida($mapperMedida->findById($ArticuloReal->getFk_unidadMedida()));
            $unidad = explode(" - ", $medida->getDescripcion())[0];

            $stock = 0;
            $cantidad = $Articulo["cantidad"];
            $preciounitario = $Articulo["precio_unitario"];
            $ubicacion = null;
            $zona = "";
            $estanteria = "";
            $estante = "";
            $posicion = "";

            if ($DepositoArticulo = $MapperDepositoArticulo->findArticuloDeposito($Movimiento["fk_deposito"], $Articulo["id"])) {
                $stock = $DepositoArticulo["derivado_stock"];
                $zona = $DepositoArticulo["zona"];
                $estanteria = $DepositoArticulo["estanteria"];
                $estante = $DepositoArticulo["estante"];
                $posicion = $DepositoArticulo["posicion"];
            }

            $salida[] =  array("id" => $Articulo["id"], "label" => $Articulo["descripcion"], "stock" => $stock, "cantidad" => $cantidad, "preciounitario" => $preciounitario, "zona" => $zona, "estanteria" => $estanteria, "estante" => $estante, "posicion" => $posicion, "unidad" => $unidad);
        }
    } else {
        // Si no hay artículos, puedes agregar un mensaje o dejarlo vacío
        $salida[] = array("error" => "No se encontraron artículos.");
    }

    // Enviar los datos como respuesta JSON
    echo json_encode($salida);
}
