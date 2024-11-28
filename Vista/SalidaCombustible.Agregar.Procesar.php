<?php
include_once __DIR__ . '/../Cruda/Core.Init.php';
//\Cruda\SessionManager::checkPermisoRedirect(\Cruda\PermisosSistema::ABM_GENERAL);
\Cruda\SessionManager::checkPermisoRedirect(\Cruda\Permisos::CARGAR_SALIDAS);


if (count($_POST) > 0) {

    $ObjetoCreado = new \Modelo\MovimientoSalida($_POST);
    $MapperDepositoArticulo = new \Mappers\DepositoArticulo();
    if ($DepositoArticulo = $MapperDepositoArticulo->findArticuloDeposito($_POST["fk_deposito"], $_POST["fk_articulo"]))
        $precio = $_POST["preciounitario"];
    
    $Articulos[] = new \Modelo\ArticuloMovimiento(array(
        "fk_articulo" => $_POST["fk_articulo"],
        "cantidad" => $_POST["cantidad"],
        "estado" => 1,
        "precio_unitario" => $precio
    ));

    $total = $_POST["cantidad"] * $precio;

    $ObjetoCreado->setTotal_comprobante($total);
    $ObjetoCreado->setArticulos_movimiento($Articulos);
    $ObjetoCreado->setTipo("SALIDA");

    $Mapper = new \Mappers\MovimientoSalida();
    try {
        $_SESSION[\Cruda\Constantes::ID_SISTEMA]['idObjetoPRG'] = $Mapper->insert($ObjetoCreado, $_POST["fk_deposito"]);
    } catch (\Exception $th) {
        $_SESSION[\Cruda\Constantes::ID_SISTEMA]['idObjetoPRG'] = \Cruda\BDMapper::PRG_ERROR;
        $Error = $th->getCode();
    }

    header("HTTP/1.1 303 See Other");
    header("Location: " . \Cruda\Constantes::APPURL . "/Vista/GuiABM.PRGAgregar.php?modelo=SalidaCombustible");
    die();
}
