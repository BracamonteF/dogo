<?php
include_once __DIR__ . '/../Cruda/Core.Init.php';
\Cruda\SessionManager::checkPermisoRedirect(\Cruda\Permisos::EDITAR_SALIDAS);

if (count($_POST) > 0) {
    $_POST["numero_comprobante"] = $_POST["comprobante_creado"];
    
    $ObjetoCreado = new \Modelo\MovimientoSalida($_POST);

    // Obtiene los articulos del movimiento del POST

    foreach ($_POST['fk_articulo'] as $idArticulo => $fkA) {

        $Articulos[] = new \Modelo\ArticuloMovimiento(array(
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
                <?php if ($idObjetoEditado) {
                    $movimientoBien = $ObjetoCreado->getNumero_comprobante();
                    $_SESSION[Cruda\Constantes::ID_SISTEMA]['MovimientoBien'] = $movimientoBien;
                    $_SESSION[\Cruda\Constantes::ID_SISTEMA]['Objeto'] = $_POST;
                ?>

                    <p class="alert alert-success">Operaci&oacute;n realizada con &eacute;xito.</p>
                    <p>Salida editada correctamente.</p>

                    <p>
                        <h3>Movimiento de Bienes: <?php echo $movimientoBien ?></h3>
                    </p>
                    <a name="" id="" class="btn btn-success" href="../lib/generar_informe.php?tipo=5" onclick=""><i class="oi oi-print"></i> Imprimir Movimieno de Bienes</a>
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