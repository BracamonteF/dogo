<?php
include_once __DIR__ . '/../Cruda/Core.Init.php';
\Cruda\SessionManager::checkPermisoRedirect(\Cruda\Permisos::EDITAR_ENTRADAS); 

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
//var_dump($ObjetoCreado);
//die;
?>
<html lang="es">

<head>

    <?php include_once '../lib/includesCss.php'; ?>
    <?php include_once '../lib/includesJs.php'; ?>
    <script type="text/javascript" src="../gui/Movimiento.SubformularioDetalle.js"></script>
    <script type="text/javascript" src="../gui/Entrada.VerificaComprobante.js"></script>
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
                        <input type="hidden" name="fecha_creada" class="form-control" id="fecha_creada" value="<?= isset($ObjetoCreado) ? htmlspecialchars(substr($ObjetoCreado->getFecha_movimiento(), 0, 10)) : date('Y-m-d', time()); ?>" />
                        <input type="hidden" name="proveedor_creado" class="form-control" id="proveedor_creado" value="<?= $ObjetoCreado->getFk_proveedor(); ?>" />
                        <input type="hidden" name="comprobante_creado" class="form-control" id="comprobante_creado" value="<?= htmlspecialchars($ObjetoCreado->getNumero_comprobante()); ?>" />
                        <input type="hidden" name="tipo_creado" class="form-control" id="tipo_creado" value="<?= $ObjetoCreado->getFk_tipo_comprobante(); ?>" />

                        <?php include_once 'Entrada.Formulario.php'; ?>
                    </form>

                </div>
            </div>
        </div>
    </div>
    <script>
        $('#tablaArticulos').show();
        $('#error_comprobante').hide();

        $(document).keydown(function(e) {
            if (e.keyCode === 107) {
                e.preventDefault(); 
                if(!$("#tablaArticulos").is(":hidden"))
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
                    var boton = document.getElementById("eliminar_" + x);
                    if (!boton.disabled)
                        removerLinea(x);
                }
            }
        });

        function comprobarComprobante() {
            var fk_proveedor = $("#combobox").val();
            var fk_tipo_comprobante = $("#fk_tipo_comprobante").val();
            var numero_comprobante = $("#numero_comprobante").val();
            var fecha = new Date($("#fecha_movimiento").val()).getFullYear();

            var fk_proveedor_creado = $("#proveedor_creado").val();
            var fk_tipo_comprobante_creado = $("#tipo_creado").val();
            var numero_comprobante_creado = $("#comprobante_creado").val();
            var fecha_creada = new Date($("#fecha_creada").val()).getFullYear();

            var provedores_igaules = (fk_proveedor == fk_proveedor_creado);
            var tipos_igaules = (fk_tipo_comprobante == fk_tipo_comprobante_creado);
            var numeros_igaules = (numero_comprobante_creado == numero_comprobante);
            var fechas_igaules = (fecha == fecha_creada);

            if (!(provedores_igaules && tipos_igaules && numeros_igaules && fechas_igaules))
                verificaDatosComprobante();
            else {
                $("#tablaArticulos").show();
                $('#error_comprobante').hide();
            }

        }
    </script>
    <?php include_once '../gui/footer.php'; ?>
</body>

</html>