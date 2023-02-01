<?php
include_once __DIR__ . '/../Cruda/Core.Init.php';
?>

<html lang="es">

<head>
    <?php include_once '../lib/includesCss.php'; ?>
    <?php include_once '../lib/includesJs.php'; ?>
    <?php include_once '../lib/includeComboboxJQueryUI.php' ?>
    <script type="text/javascript" src="../gui/Movimiento.SubformularioDetalle.js"></script>
    <script type="text/javascript" src="../gui/Entrada.VerificaComprobante.js"></script>

    <title><?= Cruda\Constantes::NOMBRE_SISTEMA; ?> - Ingreso de Elementos</title>

</head>

<body>
    <?php include_once '../gui/navbar.php'; ?>
    <div class="container-fluid">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">
                    <i class="bi bi-arrow-left-right"> </i> Movimiento de Bienes
                </h5>
            </div>
            <div class="card-body">
                <p class="alert alert-danger">
                    <b> -- IMPORTANTE, MUY IMPORTANTE : -- </b><br />
                    Se parte de la idea de que NO HAY n&uacute;meros de Solicitud iguales hechas por diferentes &aacute;reas. <br />
                    Es FUNDAMENTAL corroborar esto con Valeria CUANTO ANTES. <br />
                    Si hay distintas solicitudes con el mismo n&uacute;mero, para el To-Do CERO se debe chequear por la combinaci&oacute;n / clave UNIQUE (Ej.: anio + num + solicitante).
                </p>
                <h5>Informaci&oacute;n sobre la Solicitud</h5>
                <form action="Entrada.Agregar.Procesar.php" method="post">
                    <div class="form-row">
                        <div class="form-group col-md-3">
                            <label for="numero_comprobante">N&uacute;mero de la Solicitud</label>
                            <input id="numero_comprobante" type="text" name="numero_comprobante" class="form-control" aria-describedby="numeroComprobanteHelp" />
                            <p class="alert alert-danger">TODO CERO : BUSCAR LOS DATOS DE LA SOLICITUD, PARA IDENTIFICAR SI YA FUE CARGADA ANTERIORMENTE, Y SI YA HUBO SALIDAS. POSIBLES TABLAS: MOVIMIENTO_ENTRADA (Todos los articulos pedidos) y MOVIMIENTO_SALIDA (Articulos ya entregados). En ambos casos, JOIN ARTICULO_MOVIMIENTO.</p>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="combobox">Solicitante / Destinatario </label>
                            <div class="ui-widget">
                                <select id="combobox" name="fk_destino" class="form-control" aria-describedby="fkDestinoHelp" required onchange="verificaDatosComprobante();">
                                    <option value="3">Direcci&oacute;n de Inform&aacute;tica</option>
                                    <option value="1">Distrito Deseado</option>
                                    <option value="2">Distrito El Calafate</option>
                                </select>
                                <small aria-label="fkDestinoHelp"><i class="bi bi-exclamation-diamond text-warning"> </i> Si el Destinatario no se encuentra en el cuadro, contacte la Direcci&oacute;n de Inform&aacute;tica.</small>
                                <p class="alert alert-danger">TODO 1: (<b>Este To-Do queda SIN EFECTO caso haya numeros de Solicitud repetidos - en ese caso solo habr&iacute;a que cargar colecci&oacute;n de Solicitantes posibles.</b>). Debe recuperar el Destinatario de la Solicitud, o una colecci&oacute;n de posibles Destinatarios (&Aacute;REAS? AGENTES?). Igual que lo anterior, solo debe ser un SELECT caso la solicitud sea nueva en el sistema. De ya haber sido cargada antes, no debería modificarse el Destinatario. </p>
                            </div>
                        </div>
                        <div class="form-group col-md-3">
                            <label for="combobox">Fecha de la Solicitud</label>
                            <div class="ui-widget">
                                <input type="date" name="fecha_movimiento" class="form-control" id="fecha_movimiento" value="<?= date('d/m/Y', time()); ?>" />
                            </div>
                        </div>
                    </div>

                    <h5>Articulos</h5>
                    <p class="alert alert-danger">Ac&aacute; se puede hacer algo bien grosso: Si la Solicitud de Elementos fue cargada en el Ingreso de los Elementos, se pueden cargar los Art&iacute;culos que fueron ingresados y que a&uacute;n no hayan sido entregados, o se puede filtrar la colecci&oacute;n del Combo. Distintas posibilidades.</p>
                    <div class="form-row">

                        <div class="form-group col">
                            <label for="fk_articulo"></label>
                            <div class="ui-widget">
                                <input id="fk_articulo" name="fk_articulo" class="form-control" onfocus="this.value=''" aria-describedby="articuloHelp" />
                                <small aria-label="articuloHelp"><i class="bi bi-info text-primary"> </i>Ingrese el nombre o c&oacute;digo del Art&iacute;culo. Ejemplos: 256.1, Toyota 256, Toyota Filtro</small><br />
                                <small aria-label="articuloHelp"><i class="bi bi-exclamation-diamond text-warning"> </i>Si el art&iacute;culo no se encuentra en el listado, ingrese a <a href="Articulo.Agregar.php" target="_blank">este enlace para agregar el art&iacute;culo</a>.</small>
                            </div>
                        </div>
                        <table class="table table-striped table-hover table-responsive table-sm btn-lg">
                            <thead>
                                <tr>
                                    <th class="col-md-6">Articulo</th>
                                    <th>Cantidad</th>
                                    <th>Precio Unitario</th>
                                    <th>total</th>
                                    <th style="width: 10%; text-align: center;">Opciones</th>
                                </tr>
                            </thead>
                            <tbody id="tBody">
                            </tbody>
                            <tfoot id="tFoot">
                                <tr>
                                    <td colspan="4" style="text-align: right;">Total del Comprobante</td>
                                    <td><input id="totalComp" name="derivado_total_comprobante" required readonly /></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                </form>
            </div>
        </div>
    </div>
    <script>
        $('#tablaArticulos').hide();
    </script>
    <?php include_once "../gui/footer.php"; ?>

</body>

</html>