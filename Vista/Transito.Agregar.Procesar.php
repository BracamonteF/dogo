<?php
include_once __DIR__ . '/../Cruda/Core.Init.php';
\Cruda\SessionManager::checkPermisoRedirect(\Cruda\Permisos::CARGAR_ENTRADAS);

if (count($_POST) > 0) {
    $ObjetoCreado = new \Modelo\Entrada($_POST);
 
    // Obtiene los articulos del movimiento del POST
    foreach ($_POST['fk_articulo'] as $idArticulo => $fkA) {
        if ($_POST["zona"][$fkA] != "" && $_POST["estanteria"][$fkA] != "" && $_POST["estante"][$fkA] != "" && $_POST["posicion"][$fkA] != "") {
            $Articulos[] = new \Modelo\ArticuloMovimiento(array(
                "fk_articulo" => $_POST["fk_articulo"][$fkA],
                "cantidad" => $_POST["cantidad"][$fkA],
                "estado" => 1,
                "precio_unitario" => $_POST["preciounitario"][$fkA],
                "zona" => $_POST["zona"][$fkA],
                "estanteria" => $_POST["estanteria"][$fkA],
                "estante" => $_POST["estante"][$fkA],
                "posicion" => $_POST["posicion"][$fkA]
            ));
        } else {
            $Articulos[] = new \Modelo\ArticuloMovimiento(array(
                "fk_articulo" => $_POST["fk_articulo"][$fkA],
                "cantidad" => $_POST["cantidad"][$fkA],
                "estado" => 1,
                "precio_unitario" => $_POST["preciounitario"][$fkA],
                "zona" => "NULL",
                "estanteria" => "NULL",
                "estante" => "NULL",
                "posicion" => "NULL"
            ));
        }
    }

    $ObjetoCreado->setArticulos_movimiento($Articulos);
    $ObjetoCreado->setTipo("ENTRADA");

    $Mapper = new \Mappers\MovimientoEntrada();

    try {
        $_SESSION[\Cruda\Constantes::ID_SISTEMA]['idObjetoPRG'] = $Mapper->insertTransito($ObjetoCreado);
    } catch (\Exception $th) {
        $_SESSION[\Cruda\Constantes::ID_SISTEMA]['idObjetoPRG'] = \Cruda\BDMapper::PRG_ERROR;
        $Error = $th->getCode();
    }

    header("HTTP/1.1 303 See Other");
    header("Location: " . \Cruda\Constantes::APPURL . "/Vista/GuiABM.PRGAgregar.php?modelo=Entrada");
    die();
}
