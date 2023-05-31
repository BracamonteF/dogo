<?php


include_once __DIR__ . '/../Cruda/Core.Init.php';

\Cruda\SessionManager::checkPermisoRedirect(\Cruda\Permisos::VER_SALIDAS);

if (count($_POST) > 0) {

    $ObjetoCreado = new \Modelo\MovimientoSalida($_POST);

    // Obtiene los articulos del movimiento del POST
var_dump($_POST);
die;
    foreach ($_POST['fk_articulo'] as $idArticulo => $fkA) {

        $Articulo[] = new \Modelo\ArticuloMovimiento(array(
                        "fk_articulo" => $_POST["fk_articulo"][$fkA],
                        "cantidad" => $_POST["cantidad"][$fkA],
                        "estado" => 1,
                        "precio_unitario" => $_POST["preciounitario"][$fkA]
        ));
    }
    
    $ObjetoCreado->setArticulos_movimiento($Articulos);

    $Mapper = new \Mappers\MovimientoSalida();

    $idObjetoEditado = $Mapper->update($ObjetoCreado);
    
}

?>
<html lang="es">

<head>
    <?php include_once '../lib/includesCss.php'; ?>
    <?php include_once '../lib/includesJs.php'; ?>
    <title><?= Cruda\Constantes::NOMBRE_SISTEMA; ?> - Salida</title>
</head>

<body>
    <?php include_once '../gui/navbar.php'; ?>

    <div class="container-fluid">
        <div class="card">
            <div class="card-header">
                <h5><i class="oi oi-pencil"> </i> Editar Salidas</h5>
            </div>
            <div class="card-body">
                <?php if ($idObjetoEditado) { ?>
                    <p class="alert alert-success">Operaci&oacute;n realizada con &eacute;xito.</p>
                    <p>Salida editada correctamente.</p>
                <?php } ?>
                <?php if (!$idObjetoEditado) { ?>
                    <p class="alert alert-danger">Hubo un error</p>
                    <p>No fue posible editar la Salida. Por favor, intente nuevamente. Si el problema persiste, contacte el administrador del sistema.</p>
                <?php } ?>
            </div>
            <div class="card-footer">
                <p>Opciones:</p>
                <p>
                    <a href="Salida.Todo.php" class="btn btn-outline-primary">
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