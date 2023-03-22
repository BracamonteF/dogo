<?php
include_once __DIR__ . '/../Cruda/Core.Init.php'; 
//\Cruda\SessionManager::checkPermisoRedirect(\Cruda\PermisosSistema::ABM_GENERAL);

if (count($_POST) > 0) {

    $ObjetoCreado = new \Modelo\Entrada($_POST);
    echo var_dump($_POST);
    echo "</br>";
    echo var_dump($ObjetoCreado);
    // Obtiene los articulos del movimiento del POST
    foreach ($_POST['fk_articulo'] as $idArticulo => $fkA) {

        $Articulos[] = new \Modelo\ArticuloMovimiento(array("fk_articulo" => $_POST["fk_articulo"][$fkA], 
                                                            "cantidad" => $_POST["cantidad"][$fkA], 
                                                            "estado" => 1, 
                                                            "precio_unitario" => $_POST["preciounitario"][$fkA]));
    }

    $ObjetoCreado->setArticulos_movimiento($Articulos);

  
    $Mapper = new \Mappers\Entrada();

    try {
        //$_SESSION[\Cruda\Constantes::ID_SISTEMA]['idObjetoPRG'] = $Mapper->insert($ObjetoCreado);
    } catch (\Exception $th) {
        //$_SESSION[\Cruda\Constantes::ID_SISTEMA]['idObjetoPRG'] = \Cruda\BDMapper::PRG_ERROR;
        $Error = $th->getCode();
    }

    //header("HTTP/1.1 303 See Other");
    //header("Location: " . \Cruda\Constantes::APPURL . "/Vista/GuiABM.PRGAgregar.php?modelo=Entrada");
    //die();

}