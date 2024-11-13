<?php
include_once __DIR__ . '/../Cruda/Core.Init.php';
\Cruda\SessionManager::checkPermisoRedirect(\Cruda\Permisos::ABM_NOMENCLADOR); 

$Mapper = new \Mappers\DepositoArticulo();
$ObjetoCreado = new \Modelo\DepositoArticulo(array("fk_distrito" => $_SESSION['distrito'], "fk_articulo" => $_POST['fk_articulo'], "descripcion" => $_POST['descripcion'], "zona" => $_POST['zona'], "estanteria" => $_POST['estanteria'], "estante" => $_POST['estante'], "posicion" => $_POST['posicion']));
$idObjetoEditado = $Mapper->update($ObjetoCreado);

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
                    <?php if ($idObjetoEditado) { ?>
                        <p class="alert alert-success">Operaci&oacute;n realizada con &eacute;xito.</p>
                        <p>Ubicaci&oacute;n editada correctamente.</p>
                    <?php } ?>
                    <?php if (!$idObjetoEditado) { ?>
                        <p class="alert alert-danger">Hubo un error</p>
                        <p>No fue posible editar la Ubicaci&oacute;n. Por favor, intente nuevamente. Si el problema persiste, contacte el administrador del sistema.</p>
                    <?php } ?>                                        
                </div>
                <div class="card-footer">
                    <p>Opciones:</p>
                    <p>
                    <a href="Ubicacion.Todo.php" class="btn btn-outline-primary">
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
