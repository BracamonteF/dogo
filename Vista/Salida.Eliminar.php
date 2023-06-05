<?php


/*if (!isset($_SERVER["HTTP_REFERER"]) || ($_SERVER["HTTP_REFERER"] != Cruda\Constantes::APPURL . "/Vista/Articulo.Todo.php")) {
    header("Location: Articulo.Todo.php");
    die();
}*/

include_once __DIR__ . '/../Cruda/Core.Init.php';

$Mapper = new \Mappers\MovimientoSalida();
$mov = $Mapper->findMovimientoById($_GET['id']);
$salida = $Mapper->findMvimientoSalidaById($_GET['id']);
$elementosDeObjetoCreado = array_merge($salida, $mov);
$ObjetoCreado = new \Modelo\MovimientoSalida($elementosDeObjetoCreado);

$MapperArtculos = new \Mappers\ArticuloMovimiento();
$ArticulosByMovimiento = $MapperArtculos->findByIdMovimiento($_GET['id']);

foreach ($ArticulosByMovimiento as $Articulo) {

    $ArticulosMovimiento[] = new \Modelo\ArticuloMovimiento($Articulo);
}
$ObjetoCreado->setArticulos_movimiento($ArticulosMovimiento);

$ObjetoEliminado = $Mapper->delete($ObjetoCreado);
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
                <h5><i class="oi oi-circle-x"> </i> Eliminar Salida</h5>
            </div>
            <div class="card-body">
                <?php if ($ObjetoEliminado == 'eliminado') { ?>
                    <p class="alert alert-success">Operaci&oacute;n realizada con &eacute;xito.</p>
                    <p>Salida editada correctamente.</p>
                <?php } ?>
                <?php if ($ObjetoEliminado != 'eliminado') { ?>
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