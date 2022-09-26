<?php
session_start();

include_once '../lib/Constantes.Class.php';
include_once '../vendor/autoload.php';

if (count($_POST) > 0) {

    $ObjetoCreado = new \Modelo\Articulo($_POST);
    $Mapper = new \Mappers\Articulo();

    try {

        $_SESSION[Constantes::ID_SISTEMA]['idObjetoPRG'] = $Mapper->insert($ObjetoCreado, $_POST["codigo_barra"]);
    } catch (\Exception $th) {
        $_SESSION[Constantes::ID_SISTEMA]['idObjetoPRG'] = \Uargflow\BDMapper::PRG_ERROR;
        $Error = $th->getCode();
    }

    header("HTTP/1.1 303 See Other");
    header("Location: " . Constantes::APPURL . "/Vista/GuiABM.PRGAgregar.php?modelo=Articulo");
    die();
}
