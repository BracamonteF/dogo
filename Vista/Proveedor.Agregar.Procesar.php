<?php



include_once __DIR__ . '/../Cruda/Core.Init.php';
\Cruda\SessionManager::checkPermisoRedirect(\Cruda\Permisos::ABM_PROVEEDORES);
if (count($_POST) > 0) {
    $_POST["fk_proveedor"] = 1;
    $ObjetoProveedor = new \Modelo\Proveedor($_POST);
    $MapperProveedor = new \Mappers\Proveedor();
    $ObjetoProveedorDistrito = new \Modelo\DistritoProveedor($_POST);
    
    try {
       
        $_SESSION[Cruda\Constantes::ID_SISTEMA]['idObjetoPRG'] = $MapperProveedor->insertCombo($ObjetoProveedor, $ObjetoProveedorDistrito);
        
    }
    catch (\Exception $th) {
        $_SESSION[Cruda\Constantes::ID_SISTEMA]['idObjetoPRG'] = \Cruda\BDMapper::PRG_ERROR;
        $Error = $th->getCode();
    }

    header("HTTP/1.1 303 See Other");
    header("Location: " . Cruda\Constantes::APPURL . "/Vista/GuiABM.PRGAgregar.php?modelo=Proveedor");
    die();
}
?>

