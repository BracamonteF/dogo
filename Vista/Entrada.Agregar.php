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

        function calculaTotal(id) {
            var cantidadFloat = $('#cantidad_' + id).val().replaceAll(',', '.');
            $('#cantidad_' + id).val(cantidadFloat);

            var precioUnitarioFloat = $('#preciounitario_' + id).val().replaceAll(',', '.');
            $('#preciounitario_' + id).val(precioUnitarioFloat);

            $('#total_' + id).val(parseFloat(cantidadFloat * precioUnitarioFloat).toFixed(2));
        }

        $(function() {

            $("#fk_articulo").autocomplete({
                source: "jqas.php",
                minLength: 1,
                select: function(event, ui) {
                    // log("Selected: " + ui.item.id + " aka " + ui.item.descripcion);

                    var linea = '<td>' + ui.item.label + '</td>';
                    linea += '<td><input type="numeric" class="form-control" id="cantidad_' + ui.item.id + '" onkeyup="calculaTotal(' + ui.item.id + ')"; /></td>';
                    linea += '<td><input type="numeric" class="form-control inputPrecio" id="preciounitario_' + ui.item.id + '" onkeyup="calculaTotal(' + ui.item.id + ')"; /></td>';
                    linea += '<td><input type="numeric" class="form-control" id="total_' + ui.item.id + '" readonly /></td>';
                    linea += '<td style="text-align: center;">';
                    linea += '<a href="#" onclick=$("#formRow_' + ui.item.id + '").remove()> <i class="btn btn-danger oi oi-circle-x"> </i></a>';
                    linea += '</td>';
                    

                    $("#tbody").after('<tr id=formRow_' + ui.item.id + '>' + linea + '</tr>');
                    $("#cantidad_" + ui.item.id).focus();

                }
            });
        });
    </script>

</head>

<body>
    <?php include_once '../gui/navbar.php'; ?>
    <div class="container-fluid">
        <div class="card ">
            <div class="card-header">
                <h5 class="card-title">
                    <i class="oi oi-plus"> </i> Ingreso de Elementos
                </h5>
            </div>
            <div class="card-body">
                <h5>Datos del Comprobante</h5>
                <form action="Articulo.Agregar.Procesar.php" method="post">
                    <div class="form-row">
                        <div class="form-group col-md-8">
                            <label for="combobox">Proveedor</label>
                            <div class="ui-widget">
                                <select id="combobox" name="fk_proveedor" class="form-control" aria-describedby="proveedorHelp" required>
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
                                <select name="fk_proveedor" class="form-control" aria-describedby="emailHelp" required>
                                    <?php foreach ($ColeccionTiposComprobante->getColeccion() as $ItemNomenclador) { ?>
                                        <option value="<?= $ItemNomenclador->getId() ?>"><?= $ItemNomenclador->getDescripcion(); ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>

                        <div class="form-group col-md-4">
                            <label for="numero_comprobante">N&uacute;mero del Comprobante</label>
                            <input type="text" name="numero_comprobante" class="form-control" aria-describedby="numeroComprobanteHelp" />
                        </div>

                        <div class="form-group col-md-4">
                            <label for="solicitud_elementos">Solicitud de Elementos</label>
                            <input type="text" name="solicitud_elementos" class="form-control" aria-describedby="solicitudElementosHelp" />
                        </div>
                    </div>

                    <hr />
                    <h5>Articulos</h5>
                    <div class="form-row">

                        <div class="form-group col">
                            <label for="fk_articulo"></label>
                            <div class="ui-widget">
                                <input id="fk_articulo" name="fk_articulo" class="form-control" onfocus="this.value=''" aria-describedby="articuloHelp" />
                                <small aria-label="articuloHelp"><i class="bi bi-info text-primary"> </i>Ingrese el nombre o c&oacute;digo del Art&iacute;culo. Ejemplos: 256.1, Toyota 256, Toyota Filtro</small><br />
                                <small aria-label="articuloHelp"><i class="bi bi-exclamation-diamond text-warning"> </i>Si el art&iacute;culo no se encuentra en el listado, ingrese a este enlace.</small>
                            </div>
                        </div>

                        <table id="csvtable" class="table table-striped table-hover table-responsive-sm table-sm btn-lg">
                            <thead>
                                <tr>
                                    <th class="col-md-6">Articulo</th>
                                    <th>Cantidad</th>
                                    <th>Precio Unitario</th>
                                    <th>total</th>
                                    <th style="width: 10%; text-align: center;">Eliminar</th>
                                </tr>
                            </thead>
                            <tbody id="tbody">
                            </tbody>
                        </table>
                </form>
            </div>
        </div>
    </div>
    
    <?php include_once "../gui/footer.php"; ?>

</body>

</html>