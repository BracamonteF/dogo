<?php
include_once __DIR__ . '/../Cruda/Core.Init.php';
\Cruda\SessionManager::checkPermisoRedirect(\Cruda\Permisos::ABM_NOMENCLADOR); 

$Mapper = new \Mappers\DistritoArticulo();
$idestanteriaMovida = $Mapper->moverEstanteria($_POST['zonaActual'], $_POST['estanteria'], $_POST['zonaNueva']);

?>
<html lang="es">
    <head>
        <?php include_once '../lib/includesCss.php'; ?>
        <?php include_once '../lib/includesJs.php'; ?>
        <title><?= Cruda\Constantes::NOMBRE_SISTEMA; ?> - Ubicaciones</title>
    </head>
    <body>
        <?php include_once '../gui/navbar.php'; ?>

        <div class="container-fluid">
            <div class="card">
                <div class="card-header">
                    <h5><i class="oi oi-pencil"> </i> Editar Ubicaci&oacute;n</h5>
                </div>
                <div class="card-body">
                    <?php if ($idestanteriaMovida) { ?>
                        <p class="alert alert-success">Operaci&oacute;n realizada con &eacute;xito.</p>
                        <p>Estanter&iacute;a movida correctamente.</p>
                    <?php } ?>
                    <?php if (!$idestanteriaMovida) { ?>
                        <p class="alert alert-danger">Hubo un error</p>
                        <p>No fue posible mover la Estanter&iacute;a. Por favor, intente nuevamente. Si el problema persiste, contacte el administrador del sistema.</p>
                    <?php } ?>                                        
                </div>
                <div class="card-footer">
                    <p>Opciones:</p>
                    <p>
                    <a href="Ubicacion.Mover.Estanteria.php" class="btn btn-outline-primary">
                        <i class="oi oi-list"> </i> Ir a Panel de Control
                    </a>
                    </p>
                </div>
            </div>   
            <div class="row">&nbsp;</div>

        </div>
        <?php include_once "../gui/footer.php"; ?>
    </body>
</html>
