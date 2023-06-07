<?php
include_once __DIR__ . '/../Cruda/Core.Init.php';

/*if (!isset($_SERVER["HTTP_REFERER"]) || ($_SERVER["HTTP_REFERER"] != Cruda\Constantes::APPURL . "/Vista/Articulo.Todo.php")) {
    header("Location: Articulo.Todo.php");
    die();
}*/



$Mapper = new \Mappers\MovimientoEntrada();
$mov = $Mapper->findMovimientoById($_GET['id']);
$entrada = $Mapper->findMvimientoEntradaById($_GET['id']);
$elementosDeObjetoCreado = array_merge($entrada, $mov);
$ObjetoCreado = new \Modelo\Entrada($elementosDeObjetoCreado);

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
    <title><?= Cruda\Constantes::NOMBRE_SISTEMA; ?> - Entrada</title>
</head>

<body>
    <?php include_once '../gui/navbar.php'; ?>

    <div class="container-fluid">
        <div class="card">
            <div class="card-header">
                <h5><i class="oi oi-circle-x"> </i> Eliminar Entrada</h5>
            </div>
            <div class="card-body">
                <?php if ($ObjetoEliminado == 'eliminado') { ?>
                    <p class="alert alert-success">Operaci&oacute;n realizada con &eacute;xito.</p>
                    <p>Entrada eliminada correctamente.</p>
                <?php } ?>
                <?php if ($ObjetoEliminado != 'eliminado') { ?>
                    <?php if (substr($ObjetoEliminado, 0, 5) == 'stock') { ?>
                        <p class="alert alert-danger">Stock insuficiente</p>
                        <p>No fue posible eliminar la Entrada. El artículo <?php echo substr($ObjetoEliminado, 5) ?> no cuenta con stock suficiente.</p>
                    <?php } else { ?>
                        <p class="alert alert-danger">Hubo un error</p>
                        <p>No fue posible eliminar la Entrada. Por favor, intente nuevamente. Si el problema persiste, contacte el administrador del sistema.</p>
                    <?php } ?>
                <?php } ?>
            </div>
            <div class="card-footer">
                <p>Opciones:</p>
                <p>
                    <a href="Entrada.Todo.php" class="btn btn-outline-primary">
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