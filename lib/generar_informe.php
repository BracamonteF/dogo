<?php
include_once __DIR__ . '/../Cruda/Core.Init.php';
require_once("./GeneradorInformes.php");

if (!isset($_GET["tipo"])) {
    header("Location: ./Entrada.Todo.php");
    exit();
}

$tipoInforme = filter_input(INPUT_GET, "tipo", FILTER_SANITIZE_NUMBER_INT);

switch ($tipoInforme) {
    case 1: //ARTICULOS CON STOCK

        $distrito = $_SESSION["distrito"];
        $deposito = $_POST["deposito"];
        $articulos = $_POST["fk_articulo"];

        GeneradorInformes::generarInformeStockArticulos( $deposito, $distrito, $articulos);

        break;

    case 2: //ARTICULOS SIN STOCK

        $distrito = $_SESSION["distrito"];
        $deposito = $_POST["deposito"];
        $articulos = $_POST["fk_articulo"];

        GeneradorInformes::generarInformeSinStockArticulos($deposito, $distrito, $articulos);

        break;

    case 3: //SALIDAS POR DESTINO (PERIODO)

        $fechaInicial = filter_input(INPUT_POST, "fecha_desde", FILTER_SANITIZE_STRING);
        $fechaFinal = filter_input(INPUT_POST, "fecha_hasta", FILTER_SANITIZE_STRING);
        $distrito = $_SESSION["distrito"];
        $destinos = $_POST["fk_destinos"];
        $fechaActual = date("Y-m-d");

        GeneradorInformes::generarInformeSalidaDestinos($fechaActual, $fechaInicial, $fechaFinal, $distrito, $destinos);

        break;

    case 4: //ENTRADAS POR AUTORIZACION DE INGRESO (RANGO)

        $numeroInicial = filter_input(INPUT_POST, "numero_desde", FILTER_SANITIZE_STRING);
        $numeroFinal = filter_input(INPUT_POST, "numero_hasta", FILTER_SANITIZE_STRING);
        $distrito = $_SESSION["distrito"];

        GeneradorInformes::generarInformeEntradasAutorizacionIngreso($numeroInicial, $numeroFinal, $distrito);

        break;

    case 5: //IMPRESION MOVIMIENTO DE BIENES

        $distrito = $_SESSION["distrito"];

        GeneradorInformes::generarMovimietnoBienes($distrito);

        break;

    case 6: //IMPRESION AUTORIZACION DE INGRESO

        $distrito = $_SESSION["distrito"];

        GeneradorInformes::generarAutorizacionIngreso($distrito);

        break;

    case 7: //ENTRADAS O SALIDAS POR MOVIMIENTO DE BIENES (RANGO)

        $distrito = $_SESSION["distrito"];
        $movimientoInicial = filter_input(INPUT_POST, "movimiento_desde", FILTER_SANITIZE_STRING);
        $movimientoFinal = filter_input(INPUT_POST, "movimiento_hasta", FILTER_SANITIZE_STRING);
        $tipoMovimiento = filter_input(INPUT_POST, "tipoMovimiento", FILTER_SANITIZE_STRING);
        $tipoBien = filter_input(INPUT_POST, "tipoBien", FILTER_SANITIZE_STRING);

        if ($tipoMovimiento == 'entrada') {
            GeneradorInformes::generarInformeEntradasMovimietnoBienes($distrito, $movimientoInicial, $movimientoFinal, $tipoBien);
        } else if ($tipoMovimiento == 'salida') {
            GeneradorInformes::generarInformeSalidasMovimietnoBienes($distrito, $movimientoInicial, $movimientoFinal, $tipoBien);
        }

        break;

    case 8: //ENTRADAS POR ORDEN DE COMPRA

        $distrito = $_SESSION["distrito"];
        $numeroOrden = filter_input(INPUT_POST, "numeroOrden", FILTER_SANITIZE_STRING);
        $anoOrden = filter_input(INPUT_POST, "anoOrden", FILTER_SANITIZE_STRING);

            GeneradorInformes::generarInformeEntradasPorOrdenCompra($distrito, $numeroOrden, $anoOrden);
  

        break;


    default:
        header("Location: ./Entrada.Todo.php");
        exit();
}
