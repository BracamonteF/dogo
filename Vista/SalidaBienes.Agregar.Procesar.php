<?php
include_once __DIR__ . '/../Cruda/Core.Init.php'; 
//\Cruda\SessionManager::checkPermisoRedirect(\Cruda\PermisosSistema::ABM_GENERAL);
\Cruda\SessionManager::checkPermisoRedirect(\Cruda\Permisos::CARGAR_SALIDAS);

if (count($_POST) > 0) {
    $ObjetoCreado = new \Modelo\MovimientoSalida($_POST);

 
    // Obtiene los articulos del movimiento del POST
    foreach ($_POST['fk_articulo'] as $idArticulo => $fkA) {

        $Articulos[] = new \Modelo\ArticuloMovimiento(array("fk_articulo" => $_POST["fk_articulo"][$fkA], 
                                                            "cantidad" => $_POST["cantidad"][$fkA], 
                                                            "estado" => 1, 
                                                            "precio_unitario" => $_POST["preciounitario"][$fkA],
                                                            "ubicacion" => $_POST["ubicacion"][$fkA]));
    }
    
    $ObjetoCreado->setArticulos_movimiento($Articulos); 
    $ObjetoCreado->setTipo("SALIDA");
    $Mapper = new \Mappers\MovimientoSalida();

    try {
       
        $_SESSION[\Cruda\Constantes::ID_SISTEMA]['Objeto'] = $_POST;
        $_SESSION[\Cruda\Constantes::ID_SISTEMA]['idObjetoPRG'] = $Mapper->insert($ObjetoCreado);
    } catch (\Exception $th) {
        $_SESSION[\Cruda\Constantes::ID_SISTEMA]['idObjetoPRG'] = \Cruda\BDMapper::PRG_ERROR;
        $Error = $th->getCode();
        echo $th;
    }

    header("HTTP/1.1 303 See Other");
    header("Location: " . \Cruda\Constantes::APPURL . "/Vista/GuiABM.PRGAgregar.php?modelo=SalidaBienes");
    die();

}