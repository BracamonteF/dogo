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
        $(function() {
            $("#fk_articulo").autocomplete({
                source: "jqas.php",
                minLength: 1,
                select: function(event, ui) {
                    // log("Selected: " + ui.item.id + " aka " + ui.item.descripcion);

                    var linea = '<td>';
                        linea += ui.item.label;    
                        linea += '</td>';
                        linea += '<td id="cantidad" contenteditable="true">';
                        linea += '</td>';
                        linea += '<td id="preciounitario" contenteditable="true">';
                        linea += '</td>';
                        linea += '<td id="total" contenteditable="true">';
                        linea += '</td>';
                        linea += '<td style="text-align: center;">';
                        linea += '<i class="btn btn-danger oi oi-circle-x">';
                        linea += '</i>';
                        linea += '</a>';
                        linea += '</td>';
            
                    /* var linea = '<div class="form-group col-md-6 table table-hover">' + ui.item.id + " - " + ui.item.label + '</div>';
                             linea += '<div class="form-group col-md-2">';
                             linea += '<label for="numero_comprobante">Cantidad</label>';
                             linea += '<input type="text" name="numero_comprobante" class="form-control" aria-describedby="numeroComprobanteHelp" />';
                             linea += '</div>';

                             linea += '<div class="form-group col-md-2">';
                             linea += '<label for="numero_comprobante">Precio Unitario</label>';
                             linea += '<input type="text" name="numero_comprobante" class="form-control" aria-describedby="numeroComprobanteHelp" />';
                             linea += '</div>';

                             linea += '<div class="form-group col-md-2">';
                             linea += '<label for="solicitud_elementos">Total</label>';
                             linea += '<input type="text" name="solicitud_elementos" class="form-control" aria-describedby="solicitudElementosHelp" />';
                             linea += '</div>';*/
                    $("#tbody").after('<tr>'+linea+'</tr>');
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
                                <select id="combobox" name="fk_proveedor" class="form-control" aria-describedby="emailHelp" required>
                                    <?php foreach ($ColeccionProveedores->getColeccion() as $ItemNomenclador) { ?>
                                        <option value="<?= $ItemNomenclador->getId() ?>"><?= $ItemNomenclador; ?></option>
                                    <?php } ?>
                                </select>
                                <small><i class="bi bi-exclamation-diamond text-warning"> </i> El proveedor no se encuentra en el listado.</small>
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
                            <label for="fk_articulo">Detalle / Nombre del Art&iacute;culo</label>
                            <div class="ui-widget">
                                <input id="fk_articulo" name="fk_articulo" class="form-control" />
                            </div>
                        </div>

                        <table id="csvtable" class="table table-striped table-hover table-responsive-sm table-sm btn-lg">
                            <thead>
                                <tr>
                                    <th>Articulo</th>
                                    <th>Cantidad</th>
                                    <th>Precio Unitario</th>
                                    <th>total</th>
                                    <th style="width: 10%; text-align: center;">Eliminar</th>
                                </tr>
                            </thead>
                            <tbody id="tbody">
                            </tbody>
                        </table>

                        <!--
                    <div class="form-group col-md-2">
                            <label for="numero_comprobante">Cantidad</label>
                            <input type="text" name="numero_comprobante" class="form-control" aria-describedby="numeroComprobanteHelp" />
                        </div>

                        <div class="form-group col-md-2">
                            <label for="numero_comprobante">Precio Unitario</label>
                            <input type="text" name="numero_comprobante" class="form-control" aria-describedby="numeroComprobanteHelp" />
                        </div>

                        <div class="form-group col-md-2">
                            <label for="solicitud_elementos">Total</label>
                            <input type="text" name="solicitud_elementos" class="form-control" aria-describedby="solicitudElementosHelp" />
                        </div>
                    </div>
                                    -->

                </form>
            </div>

        </div>
    </div>
    <?php include_once "../gui/footer.php"; ?>
</body>

</html>