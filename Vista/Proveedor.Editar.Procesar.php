<?php
\Cruda\SessionManager::checkPermisoRedirect(\Cruda\Permisos::ABM_PROVEEDORES);

include_once __DIR__ . '/../Cruda/Core.Init.php';

$Mapper = new \Mappers\Proveedor(); 
$ObjetoCreado = new \Modelo\Proveedor($_POST); 
$OjetoDistritoProveedor = new \Modelo\DistritoProveedor($_POST);
$idObjetoEditado = $Mapper->updateCombo($ObjetoCreado, $OjetoDistritoProveedor);

?>
<html lang="es">
    <head>
        <?php include_once '../lib/includesCss.php'; ?>
        <?php include_once '../lib/includesJs.php'; ?>
        <title><?= Cruda\Constantes::NOMBRE_SISTEMA; ?> - Proveedores</title>
    </head>
    <body>
        <?php include_once '../gui/navbar.php'; ?>

        <div class="container-fluid">
            <div class="card">
                <div class="card-header">
                    <h5><i class="oi oi-pencil"> </i> Editar Proveedor</h5>
                </div>
                <div class="card-body">
                    <?php if ($idObjetoEditado) { ?>
                        <p class="alert alert-success">Operaci&oacute;n realizada con &eacute;xito.</p>
                        <p>Proveedor editado correctamente.</p>
                    <?php } ?>
                    <?php if (!$idObjetoEditado) { ?>
                        <p class="alert alert-danger">Hubo un error</p>
                        <p>No fue posible editar el Proveedor. Por favor, intente nuevamente. Si el problema persiste, contacte el administrador del sistema.</p>
                    <?php } ?>                                        
                </div>
                <div class="card-footer">
                    <p>Opciones:</p>
                    <p>
                    <a href="Proveedor.Todo.php" class="btn btn-outline-primary">
                        <i class="oi oi-list"> </i> Ir a Panel de Control
                    </a>
                    </p>
                </div>
            </div>   
            <div class="row">&nbsp;</div>
            <?php echo $_SESSION["wea"]; ?>
            <?php echo $_SESSION["wea2"]; ?>
            <?php echo $_SESSION["wea0"]; ?>

        </div>
        <?php include_once "../gui/footer.php"; ?>
    </body>
</html>
