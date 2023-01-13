<?php
include_once __DIR__ . '/../Cruda/Core.Init.php';
require_once("./GeneradorInformes.php");

if (!isset($_GET["tipo"])) {
    header("Location: ./Entrada.Todo.php");
    exit();
}

$tipoInforme = filter_input(INPUT_GET, "tipo", FILTER_SANITIZE_NUMBER_INT);

switch ($tipoInforme) {
    case 1:
        $distrito = filter_input(INPUT_POST, "distrito", FILTER_SANITIZE_NUMBER_INT);
        $articulos = $_POST["fk_articulo"];

        /* INFORME STOCK ARTICULOS */
        if (isset($distrito) && !empty($distrito)) { // Se completó distrito pero no articulos.
            GeneradorInformes::generarInformeStockArticulos($distrito);
        } else  if (isset($articulos) && !empty($articulos)) { // Se completó articulos pero no distrito.
            GeneradorInformes::generarInformeStockArticulos(null, $articulos);
        }else if ((!isset($articulos) && empty($articulos)) && (!isset($distrito) && empty($distrito))) { // NO se completó articulos ni distrito.
            GeneradorInformes::generarInformeStockArticulos();
        }else{
            GeneradorInformes::generarInformeStockArticulos($distrito, $articulos);
        }

        break;

    case 3:
        /* OTRO INFORME CON PERIODO */
        $fechaInicial = filter_input(INPUT_POST, "FechaInicial", FILTER_SANITIZE_STRING);
        $fechaFinal = filter_input(INPUT_POST, "FechaFinal", FILTER_SANITIZE_STRING);
        $distrito = filter_input(INPUT_POST, "distrito", FILTER_SANITIZE_NUMBER_INT);
        $fechaActual = date("Y-m-d");

        if ((isset($fechaInicial) && !empty($fechaInicial)) && (isset($fechaFinal) && !empty($fechaFinal))) { // Se completaron ambas fechas pero no distrito.
            if ($fechaInicial > $fechaActual) {
                //GeneradorInformes::EL METODO QUE CORRESPONDA AL INFORME();
            } else if ($fechaInicial >= $fechaFinal || $fechaFinal > $fechaActual) {
                //GeneradorInformes::EL METODO QUE CORRESPONDA AL INFORME($fechaInicial);
            } else {
                //GeneradorInformes::EL METODO QUE CORRESPONDA AL INFORME($fechaInicial, $fechaFinal);
            }
        } else if (isset($fechaInicial) && !empty($fechaInicial)) { // Solo se completó la fecha inicial.
            if ($fechaInicial > $fechaActual) {
                //GeneradorInformes::EL METODO QUE CORRESPONDA AL INFORME();
            } else {
                //GeneradorInformes::EL METODO QUE CORRESPONDA AL INFORME($fechaInicial);
            }
        } else if (isset($fechaFinal) && !empty($fechaFinal)) { // Sólo se completó la fecha final.
            if ($fechaInicial >= $fechaActual) {
                //GeneradorInformes::EL METODO QUE CORRESPONDA AL INFORME();
            } else {
                //GeneradorInformes::EL METODO QUE CORRESPONDA AL INFORME(null, $fechaFinal);
            }
        } else if ((isset($fechaInicial) && !empty($fechaInicial)) && (isset($fechaFinal) && !empty($fechaFinal)) && (isset($distrito) && !empty($distrito))) { // Se completaron ambas fechas y distrito.
            if ($fechaInicial > $fechaActual) {
                //GeneradorInformes::EL METODO QUE CORRESPONDA AL INFORME(null, null, $distrito);
            } else if ($fechaInicial >= $fechaFinal || $fechaFinal > $fechaActual) {
                //GeneradorInformes::EL METODO QUE CORRESPONDA AL INFORME($fechaInicial, null, $distrito);
            } else {
                //GeneradorInformes::EL METODO QUE CORRESPONDA AL INFORME($fechaInicial, $fechaFinal, $distrito);
            }
        } else if (isset($fechaInicial) && !empty($fechaInicial) && (isset($distrito) && !empty($distrito))) { // Solo se completó la fecha inicial y distrito.
            if ($fechaInicial > $fechaActual) {
                //GeneradorInformes::EL METODO QUE CORRESPONDA AL INFORME(null, null, $distrito);
            } else {
                //GeneradorInformes::EL METODO QUE CORRESPONDA AL INFORME($fechaInicial, null, $distrito);
            }
        } else if (isset($fechaFinal) && !empty($fechaFinal) && (isset($distrito) && !empty($distrito))) { // Sólo se completó la fecha final y distrito.
            if ($fechaInicial >= $fechaActual) {
                //GeneradorInformes::EL METODO QUE CORRESPONDA AL INFORME(null, null, $distrito);
            } else {
                //GeneradorInformes::EL METODO QUE CORRESPONDA AL INFORME(null, $fechaFinal, $distrito);
            }
        } else { // No se completó ninguna de las dos fechas ni distrito.
            //GeneradorInformes::EL METODO QUE CORRESPONDA AL INFORME();
        }

        break;

    default:
        header("Location: ./Entrada.Todo.php");
        exit();
}
