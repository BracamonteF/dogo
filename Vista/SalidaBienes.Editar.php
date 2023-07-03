<?php
include_once __DIR__ . '/../Cruda/Core.Init.php';
\Cruda\SessionManager::checkPermisoRedirect(\Cruda\Permisos::EDITAR_SALIDAS);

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
                    <form action="SalidaBienes.Editar.Procesar.php" method="post">
                        <input type="hidden" name="fecha_creada" class="form-control" id="fecha_creada" value="<?= isset($ObjetoCreado) ? htmlspecialchars(substr($ObjetoCreado->getFecha_movimiento(), 0, 10)) : date('Y-m-d', time()); ?>" />
                        <input type="hidden" name="comprobante_creado" class="form-control" id="comprobante_creado" value="<?= htmlspecialchars($ObjetoCreado->getNumero_comprobante()); ?>" />
                        <input type="hidden" name="tipo_creado" class="form-control" id="tipo_creado" value="<?= $ObjetoCreado->getFkTipoComprobante(); ?>" />
                        <?php include_once 'SalidaBienes.Formulario.php'; ?>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <script>
        $(document).ready(function() {
            comprobarComprobante();
        });

        $('#tablaArticulos').show();
        $('#error_comprobante').hide();

        $(document).keydown(function(e) {
            if (e.keyCode === 107) {
                e.preventDefault();
                if (!$("#tablaArticulos").is(":hidden"))
                    $("#fk_articulo").focus();
            }
            if (e.key === '-') {     
                // Obtener el nombre del elemento HTML activo
                const activeElementParent = document.activeElement.closest('[id^="formRow_"]');
                // Extraer el valor de x
                const regex = /formRow_(\d+)/;
                const match = activeElementParent.id.match(regex);

                if (match) {
                    const x = match[1];
                    removerLinea(x);
                }
            }
        });

        function comprobarComprobante() {
            var fk_tipo_comprobante = $("#fk_tipo_comprobante").val();
            var numero_comprobante = $("#numero_comprobante").val();
            var fecha = new Date($("#fecha_movimiento").val()).getFullYear();

            var fk_tipo_comprobante_creado = $("#tipo_creado").val();
            var numero_comprobante_creado = $("#comprobante_creado").val();
            var fecha_creada = new Date($("#fecha_creada").val()).getFullYear();

            var tipos_igaules = (fk_tipo_comprobante == fk_tipo_comprobante_creado);
            var numeros_igaules = (numero_comprobante_creado == numero_comprobante);
            var fechas_igaules = (fecha == fecha_creada);

            if (!(tipos_igaules && numeros_igaules && fechas_igaules)) {
                if (fk_tipo_comprobante === '5') {
                    if($('#id').val() === null){
                         $('#numero_comprobante').val("");
                    }
                    $('#label_numero_comprobante').hide();
                    $('#numero_comprobante').hide();
                    $("#tablaArticulos").show();
                    asignarTipoComprobanteAsociado();
                } else {
                    $('#label_numero_comprobante').show();
                    $('#numero_comprobante').show();
                    verificaDatosComprobante();
                }
            } else {
                if (fk_tipo_comprobante === '5') {
                    $('#numero_comprobante').val("");
                    $('#label_numero_comprobante').hide();
                    $('#numero_comprobante').hide();
                    asignarTipoComprobanteAsociado();
                } else {
                    $('#label_numero_comprobante').show();
                    $('#numero_comprobante').show();
                }
                $("#tablaArticulos").show();
                $('#error_comprobante').hide();
            }

        }
    </script>
    <?php include_once '../gui/footer.php'; ?>
</body>

</html>