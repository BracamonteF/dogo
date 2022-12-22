<?php
include_once __DIR__ . '/../Cruda/Core.Init.php';

$MapperProveedores = new \Mappers\Proveedor();
$ArrayFindAll = $MapperProveedores->findAll();
$ColeccionProveedores = new \Modelo\ProveedorColeccion($ArrayFindAll);

$MapperTiposComprobante = new \Mappers\TipoComprobante();
$ArrayFindAll = $MapperTiposComprobante->findAll(" WHERE es_entrada = 1 ");
$ColeccionTiposComprobante = new \Modelo\TipoComprobanteColeccion($ArrayFindAll);

?>

<html>

<head>
    <?php include_once '../lib/includesCss.php'; ?>
    <?php include_once '../lib/includesJs.php'; ?>
    <?php include_once '../lib/includeComboboxJQueryUI.php' ?>
    <script type="text/javascript" src="../gui/Movimiento.SubformularioDetalle.js"></script>
    <script type="text/javascript" src="../gui/Entrada.VerificaComprobante.js"></script>
    <script type="text/javascript" src="../gui/Entrada.CargaAutorizacionIngreso.js"></script>

    <title><?= Cruda\Constantes::NOMBRE_SISTEMA; ?> - Ingreso de Elementos</title>

</head>

<body>
    <?php include_once '../gui/navbar.php'; ?>
    <div class="container-fluid">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">
                    <i class="oi oi-plus"> </i> Ingreso de Elementos
                </h5>
            </div>
            <div class="card-body">
                <h5><b>1. Datos del Comprobante</b></h5>
                <form action="Entrada.Agregar.Procesar.php" method="post">
                    <div class="form-row">
                        <div class="form-group col-md-8">
                            <label for="combobox">Proveedor</label>
                            <div class="ui-widget">
                                <select id="combobox" name="fk_proveedor" class="form-control" aria-describedby="proveedorHelp" required onchange="verificaDatosComprobante();">
                                    <?php foreach ($ColeccionProveedores->getColeccion() as $ItemNomenclador) { ?>
                                        <option value="<?= $ItemNomenclador->getId() ?>"><?= $ItemNomenclador; ?></option>
                                    <?php } ?>
                                </select>
                                <small aria-label="proveedorHelp"><i class="bi bi-exclamation-diamond text-warning"> </i> Si el proveedor no se encuentra en el listado, ingrese a este enlace.</small>
                            </div>
                        </div>
                        <div class="form-group col-md-2">
                            <label for="combobox">Fecha de Ingreso</label>
                            <div class="ui-widget">
                                <input type="date" name="fecha_movimiento" class="form-control" id="fecha_movimiento" value="<?= date('d/m/Y', time()); ?>"/>
                            </div>
                        </div>
                        <div class="form-group col-md-2">
                            <label for="combobox">Autorizacion de Ingreso</label>
                            <div class="ui-widget">
                                <span id="autorizacion_ingreso" ame="autorizacion_ingreso" class="form-control"></span>
                                <input type="hidden" name="autorizacion_ingreso_hidden" class="form-control" id="autorizacion_ingreso_hidden" />
                            </div>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-4">
                            <label for="combobox">Tipo de Comprobante</label>
                            <div class="ui-widget">
                                <select id="fk_tipo_comprobante" name="fk_tipo_comprobante" class="form-control" aria-describedby="emailHelp" required onchange="verificaDatosComprobante();">
                                    <?php foreach ($ColeccionTiposComprobante->getColeccion() as $ItemNomenclador) { ?>
                                        <option value="<?= $ItemNomenclador->getId() ?>"><?= $ItemNomenclador->getDescripcion(); ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>

                        <div class="form-group col-md-4">
                            <label for="numero_comprobante">N&uacute;mero del Comprobante</label>
                            <input id="numero_comprobante" type="text" name="numero_comprobante" class="form-control" aria-describedby="numeroComprobanteHelp" onchange="verificaDatosComprobante();" />
                        </div>

                        <div class="form-group col-md-4">
                            <label for="solicitud_elementos">Solicitud de Elementos</label>
                            <input type="text" name="solicitud_elementos" class="form-control" aria-describedby="solicitudElementosHelp" />
                        </div>
                    </div>

                    <hr />
                    <div class="form-row" id="tablaArticulos">
                        <div class="form-group col">
                            <label for="fk_articulo">
                                <h5><b>2. Buscar Articulos</b></h5>
                            </label>
                            <div class="ui-widget">
                                <input id="fk_articulo" name="fk_articulo" class="form-control" onfocus="this.value=''" aria-describedby="articuloHelp" />
                                <small aria-label="articuloHelp"><i class="bi bi-info text-primary"> </i>Ingrese el nombre o c&oacute;digo del Art&iacute;culo. Ejemplos: 256.1, Toyota 256, Toyota Filtro</small><br />
                                <small aria-label="articuloHelp"><i class="bi bi-exclamation-diamond text-warning"> </i>Si el art&iacute;culo no se encuentra en el listado, ingrese a <a href="Articulo.Agregar.php" target="_blank">este enlace para agregar el art&iacute;culo</a>.</small>
                            </div>
                        </div>
                        <table class="table table-striped table-hover table-responsive table-sm btn-lg">
                            <thead>
                                <tr>
                                    <th colspan="5">Detalle de Art&iacute;culos cargados</th>
                                </tr>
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