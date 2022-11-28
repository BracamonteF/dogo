<?php
include_once __DIR__ . '/../Cruda/Core.Init.php';

$MapperProveedores = new \Mappers\Proveedor();
$ArrayFindAll = $MapperProveedores->findAll();
$ColeccionProveedores = new \Modelo\ProveedorColeccion($ArrayFindAll);

$MapperTiposComprobante = new \Mappers\TipoComprobante();
$ArrayFindAll = $MapperTiposComprobante->findAll();
$ColeccionTiposComprobante = new \Modelo\TipoComprobanteColeccion($ArrayFindAll);
?>

<html>

<head>
    <?php include_once '../lib/includesCss.php'; ?>
    <?php include_once '../lib/includesJs.php'; ?>

    <?php include_once '../lib/includeComboboxJQueryUI.php' ?>
    <title><?= Cruda\Constantes::NOMBRE_SISTEMA; ?> - Ingreso de Elementos</title>

    <script>
        var list = new Array;

        function calculaTotal(id) {

            var cantidadFloat = $('#cantidad_' + id).val().replaceAll(',', '.');
            $('#cantidad_' + id).val(cantidadFloat);

            var precioUnitarioFloat = $('#preciounitario_' + id).val().replaceAll(',', '.');
            $('#preciounitario_' + id).val(precioUnitarioFloat);

            $('#total_' + id).val(parseFloat(cantidadFloat * precioUnitarioFloat).toFixed(2));

            var totalComprobante = 0;
            list.forEach(element => totalComprobante += parseFloat($("#total_" + element).val()));
            $("#totalComp").val(totalComprobante);

        }

        function removerLinea(id) {

            $("#formRow_" + id).remove();
            const index = list.indexOf(parseInt(id));
            if (index > -1) {
                list.splice(index, 1);
            }

            totalComprobante = 0;
            list.forEach(element => totalComprobante += parseFloat($("#total_" + element).val()));
            $("#totalComp").val(totalComprobante);

        }

        $(function() {

            $("#fk_articulo").autocomplete({
                source: "jqas.php",
                minLength: 1,
                select: function(event, ui) {

                    var linea = '<td>';
                    linea += '<input type="hidden" name="fk_articulo[' + ui.item.id + ']" value="' + ui.item.id + '" />';
                    linea += ui.item.label + '</td>';
                    linea += '<td><input required type="numeric" class="form-control" name="cantidad[' + ui.item.id + ']" id="cantidad_' + ui.item.id + '" onkeyup="calculaTotal(' + ui.item.id + ')"; /></td>';
                    linea += '<td><input required type="numeric" class="form-control" name="preciounitario[' + ui.item.id + ']" id="preciounitario_' + ui.item.id + '" onkeyup="calculaTotal(' + ui.item.id + ')"; /></td>';
                    linea += '<td><input type="numeric" class="form-control" id="total_' + ui.item.id + '" readonly /></td>';
                    linea += '<td style="text-align: center;">';
                    linea += '<a href="#" onclick=removerLinea(' + ui.item.id + '); > <i class="btn btn-danger oi oi-circle-x"> </i></a>';
                    linea += '</td>';

                    $("#tBody").append('<tr id=formRow_' + ui.item.id + '>' + linea + '</tr>');
                    $("#btnSubmit").remove();
                    $("#tFoot").append('<tr id="btnSubmit"><td colspan="5"><input type="submit" class="btn btn-lg btn-primary" /></td></tr>');

                    $("#cantidad_" + ui.item.id).focus();

                    list.push(parseInt(ui.item.id));

                }
            });
        });

        function verificaDatosComprobante() {

            var datosForm = {
                fk_proveedor: $("#combobox").val(),
                fk_tipo_comprobante: $("#fk_tipo_comprobante").val(),
                numero_comprobante: $("#numero_comprobante").val()
            };

            $.ajax({
                    method: "POST",
                    url: "Entrada.VerificaComprobante.php",
                    data: datosForm
                    
                }).done(function(result) {
                    $("#tablaArticulos").hide();
                    if (result == "OK") {
                        $("#tablaArticulos").show();
                    }
                })
                .fail(function() {
                    alert("error");
                });
        }
    </script>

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
                <h5>Datos del Comprobante</h5>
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
                        <div class="form-group col-md-4">
                            <label for="combobox">Fecha de Ingreso</label>
                            <div class="ui-widget">
                                <input type="date" name="fecha_ingreso" class="form-control" id="fecha_ingreso" value="<?= date('d/m/Y', time()); ?>" />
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
                                    <option value="Boleta tipo C">Boleta tipo C</option>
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
                    <h5>Articulos</h5>
                    <div class="form-row" id="tablaArticulos">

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
                                    <td><input id="totalComp" required readonly /></td>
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