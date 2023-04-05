<?php

include_once __DIR__ . '/../Cruda/Core.Init.php';

$Mapper = new \Mappers\MovimientoEntrada();
$ObjetoCreado = new \Modelo\Entrada($Mapper->findEntradaById($_GET['id']));

$MapperArtculos = new \Mappers\ArticuloMovimiento();
$ArticulosByMovimiento = $MapperArtculos->findByIdMovimiento($_GET['id']);

foreach ($ArticulosByMovimiento as $Articulo) {

    $ArticulosMovimiento[] = new \Modelo\ArticuloMovimiento($Articulo);
}
$ObjetoCreado->setArticulos_movimiento($ArticulosMovimiento);

?>
<html lang="es">

<head>

    <?php include_once '../lib/includesCss.php'; ?>
    <?php include_once '../lib/includesJs.php'; ?>
    <script type="text/javascript" src="../gui/Movimiento.SubformularioDetalle.js"></script>
    <?php include_once '../lib/includeComboboxJQueryUI.php'; ?>
    <title><?= Cruda\Constantes::NOMBRE_SISTEMA; ?> - Entrada</title>

</head>

<body>
    <?php include_once '../gui/navbar.php'; ?>

    <div class="container-fluid">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">
                    <i class="oi oi-pencil"> </i> Editar Entrada
                </h5>
            </div>
            <div class="card-body">
                <div class="card-body">
                    <h5><b>1. Datos del Comprobante</b></h5>
                    <form action="Entrada.Editar.Procesar.php" method="post">
                        <?php include_once 'Entrada.Formulario.php'; ?>
                    </form>

                </div>
            </div>
        </div>
    </div>
    <?php include_once '../gui/footer.php'; ?>
</body>

</html>