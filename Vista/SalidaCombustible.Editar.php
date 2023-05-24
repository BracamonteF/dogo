<?php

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

?>
<html lang="es">

<head>

    <?php include_once '../lib/includesCss.php'; ?>
    <?php include_once '../lib/includesJs.php'; ?>
    <script type="text/javascript" src="../gui/MovimientoSalida.SubformularioDetalle.js"></script>
    <script type="text/javascript" src="../gui/Salida.VerificarComprobante.js"></script>
    <?php include_once '../lib/includeComboboxJQueryUI.php'; ?>
    <title><?= Cruda\Constantes::NOMBRE_SISTEMA; ?> - Salida</title>

</head>

<body>
    <?php include_once '../gui/navbar.php'; ?>

    <div class="container-fluid">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">
                    <i class="oi oi-pencil"> </i> Editar Salida
                </h5>
            </div>
            <div class="card-body">
                <div class="card-body">
                    <h5><b>1. Datos del Comprobante</b></h5>
                    <form action="SalidaCombustible.Editar.Procesar.php" method="post">
                        
                        <?php include_once 'SalidaCombustible.Formulario.php'; ?>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <?php include_once '../gui/footer.php'; ?>
</body>

</html>