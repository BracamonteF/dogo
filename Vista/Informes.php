<?php
include_once __DIR__ . '/../Cruda/Core.Init.php';
\Cruda\SessionManager::checkPermisoRedirect(\Cruda\Permisos::VER_REPORTES);

use \Cruda\DateHandler as DateHandler;

$ColeccionInformes = [
    [
        "id" => 1,
        "nombre" => "Artículos con stock"
    ],
    [
        "id" => 2,
        "nombre" => "Artículos sin stock"
    ],
    [
        "id" => 3,
        "nombre" => "Salidas a destinos por periodo"
    ],
    [
        "id" => 4,
        "nombre" => "Entradas por rango de autorizaciones de ingreso"
    ]

];

$fechaDesdeDmy = isset($_POST['fecha_desde']) ? $_POST['fecha_desde'] : DateHandler::getFechaMesVencido(DateHandler::FORMATO_DMY);
$fechaDesdeYmd = isset($_POST['fecha_desde']) ? $_POST['fecha_desde'] : DateHandler::getFechaMesVencido(DateHandler::FORMATO_YMD);

$fechaHastaDmy = isset($_POST['fecha_hasta']) ? $_POST['fecha_hasta'] : DateHandler::getFechaActual(DateHandler::FORMATO_DMY);
$fechaHastaYmd = isset($_POST['fecha_hasta']) ? $_POST['fecha_hasta'] : DateHandler::getFechaActual(DateHandler::FORMATO_YMD);

?>

<html lang="es">

<head>
    <?php include_once '../lib/includesCss.php'; ?>
    <?php include_once '../lib/includesJs.php'; ?>
    <?php include_once '../lib/includeComboboxJQueryUI.php' ?>
    <script type="text/javascript" src="../gui/InformeStockArticulo.SubformularioDetalle.js"></script>
    <script type="text/javascript" src="../gui/InformeSalidaDestino.SubformularioDetalle.js"></script>
    <title><?= Cruda\Constantes::NOMBRE_SISTEMA; ?> - Informes</title>
</head>

<body>
    <?php include_once '../gui/navbar.php'; ?>

    <div class="container-fluid">
        <div class="card ">
            <div class="card-header">
                <h5 class="card-title">
                    <i class="oi oi-list"> </i> Panel de Control - Informes
                </h5>
            </div>
            <div class="card-body">
                <form action="../lib/generar_informe.php?tipo=1" id="Informes" method="POST">
                    <div class="form-row">
                        <div class="form-group col">
                            <label for="combobox">
                                <h5><b>Seleccione el informe</b></h5>
                            </label>
                            <div class="ui-widget">
                                <select id="informes" name="informes" class="form-control" aria-describedby="emailHelp" required onchange="cambiarAction(this.value);">
                                    <?php foreach ($ColeccionInformes as $Informe) { ?>
                                        <option value="../lib/generar_informe.php?tipo=<?= $Informe['id']; ?>"><?= $Informe['nombre']; ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <hr>

                    <!-- INICIO FORMULARIO ARTICULOS SELECCIONADOS CON STOCK -->
                    <div class="form-row" id="tablaStockArticulos">
                        <div class="form-group col">
                            <label for="fk_articulo_stock">
                                <h5><b>Seleccionar Art&iacute;culos</b></h5>
                            </label>
                            <div class="ui-widget">
                                <input id="fk_articulo_stock" name="fk_articulo_stock" class="form-control" onfocus="this.value=''" aria-describedby="articuloHelp" />
                                <small aria-label="articuloHelp"><i class="bi bi-info text-primary"> </i>Ingrese el nombre o c&oacute;digo del Art&iacute;culo. Ejemplos: 256.1, Toyota 256, Toyota Filtro</small><br />
                            </div>
                            <table class="table table-striped table-hover table-responsive table-sm btn-lg">
                                <thead>
                                    <tr>
                                        <th colspan="5">Art&iacute;culos seleccionados para el informe</th>
                                    </tr>
                                    <tr>
                                        <th class="col-md-12">Articulo</th>
                                        <th style="width: 10%; text-align: center;">Opciones</th>
                                    </tr>
                                </thead>
                                <tbody id="tBody">
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <!-- FIN FORMULARIO ARTICULOS SELECCIONADOS CON STOCK -->

                    <!-- INICIO FORMULARIO ARTICULOS SELECCIONADOS SIN STOCK -->
                    <div class="form-row" id="tablaSinStockArticulos">
                        <div class="form-group col">
                            <label for="fk_articulo">
                                <h5><b>Seleccionar Art&iacute;culos</b></h5>
                            </label>
                            <div class="ui-widget">
                                <input id="fk_articulo" name="fk_articulo" class="form-control" onfocus="this.value=''" aria-describedby="articuloHelp" />
                                <small aria-label="articuloHelp"><i class="bi bi-info text-primary"> </i>Ingrese el nombre o c&oacute;digo del Art&iacute;culo. Ejemplos: 256.1, Toyota 256, Toyota Filtro</small><br />
                            </div>
                            <table class="table table-striped table-hover table-responsive table-sm btn-lg">
                                <thead>
                                    <tr>
                                        <th colspan="5">Art&iacute;culos seleccionados para el informe</th>
                                    </tr>
                                    <tr>
                                        <th class="col-md-12">Articulo</th>
                                        <th style="width: 10%; text-align: center;">Opciones</th>
                                    </tr>
                                </thead>
                                <tbody id="tBody">
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <!-- FIN FORMULARIO ARTICULOS SELECCIONADOS SIN STOCK -->

                    <!-- INICIO FORMULARIO SALIDAS POR DESTINO -->
                    <div class="form-row" id="tablaSalidaDestinos">
                        <div class="form-group col">
                            <h5><b>Seleccionar Periodo</b></h5>
                            <div class="row">
                                <div class="col-md-6 col-sm-12">
                                    <label for="fecha_desde">Desde</label>
                                    <input type="date" name="fecha_desde" class="form-control" aria-describedby="emailHelp" value="<?= $fechaDesdeYmd; ?>">
                                </div>
                                <div class="col-md-6 col-sm-12">
                                    <label for="fecha_hasta">Hasta</label>
                                    <input type="date" name="fecha_hasta" class="form-control" aria-describedby="emailHelp" value="<?= $fechaHastaYmd; ?>">
                                </div>
                            </div>
                            <small aria-label="articuloHelp"><i class="bi bi-info text-primary"> </i>Puede definir un intervalo, el informe incluirá únicamente <b>salidas</b> efectuadas dentro de este. Tenga en cuenta que, <b>puede definir solo una de las dos fechas</b> (“desde” o “hasta”).</small><br />

                            <hr>

                            <label for="fk_destinos">
                                <h5><b>Seleccionar Destinos</b></h5>
                                <p>Tenga en cuenta que si desea listar <b>todos</b> los destinos <b>no</b> debe filtrar <b>ninguno</b></p>
                            </label>
                            <div class="ui-widget">
                                <input id="fk_destinos" name="fk_destinos" class="form-control" onfocus="this.value=''" aria-describedby="articuloHelp" />
                                <small aria-label="articuloHelp"><i class="bi bi-info text-primary"> </i>Ingrese el [nombre / documento / dominio / legajo] del Destino. Ejemplos: Perez josé, VP-PT437, Rio Gallegos</small><br />
                            </div>
                            <table class="table table-striped table-hover table-responsive table-sm btn-lg">
                                <thead>
                                    <tr>
                                        <th colspan="5">Destinos seleccionados para el informe</th>
                                    </tr>
                                    <tr>
                                        <th class="col-md-12">Destino</th>
                                        <th style="width: 10%; text-align: center;">Opciones</th>
                                    </tr>
                                </thead>
                                <tbody id="tBodySD">
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <!-- FIN FORMULARIO SALIDAS POR DESTINO -->

                    <!-- INICIO FORMULARIO ENTRADAS POR RANGO DE AUTORIZACION DE INGRESO -->
                    <div class="form-row" id="tablaEntradaRangoAutorizacionIngreso">
                        <div class="form-group col">
                            <h5><b>Seleccionar Rango</b></h5>
                            <div class="row">
                                <div class="col-md-6 col-sm-12">
                                    <label for="numero_desde">Desde</label>
                                    <input type="number" id="numero_desde" name="numero_desde" class="form-control" min="0" aria-describedby="emailHelp" pattern="^[0-9]+" onblur="calcularHasta()" required>
                                </div>
                                <div class="col-md-6 col-sm-12">
                                    <label for="numero_hasta">Hasta</label>
                                    <input type="number" id="numero_hasta" name="numero_hasta" class="form-control" aria-describedby="emailHelp" onblur="calcularHasta()" required>
                                </div>
                            </div>
                            <small aria-label="articuloHelp"><i class="bi bi-info text-primary"> </i>Debe definir un rango, el informe incluirá únicamente <b>entradas</b> efectuadas dentro de este. (“desde” o “hasta”).</small><br />
                        </div>
                    </div>
                    <!-- FIN FORMULARIO ENTRADAS POR RANGO DE AUTORIZACION DE INGRESO -->

                    <input id="submit" type="submit" class="btn btn-success" onclick="" value="Generar" />
                    <span id="error_rango" class="text-danger">El rango exede las 500 autorizaciones.<br></span>

                </form>
            </div>
            <div class="card-footer">

            </div>
        </div>
    </div>

    <?php include_once "../gui/footer.php"; ?>
</body>

<script>
    $(document).ready(function() {
        //Oculta los componentes de los informes al inicio
        $("#tablaSinStockArticulos").hide();
        $("#error_rango").hide();
        $("#tablaEntradaRangoAutorizacionIngreso").hide();
        $("#numero_desde").removeAttr("required");
        $("#numero_hasta").removeAttr("required");
        $("#tablaSalidaDestinos").hide();
    });

    function calcularHasta() {
        var submitBtn = document.getElementById("submit");
        var errorStocks = document.getElementById("error_rango");
        errorStocks.style.display = "none";
        submitBtn.disabled = false;
        $('#numero_hasta').removeClass('is-invalid');
        if (($("#numero_hasta").val() * 1 - $("#numero_desde").val() * 1) > 500) {
            $('#numero_hasta').addClass('is-invalid');
            errorStocks.style.display = "block";
            submitBtn.disabled = true;
        }
    }

    function nuevoRango() {
        let desde = $("#numero_desde").val();
        let nuevoDesde = desde * 1 + 501;
        $("#numero_desde").val(nuevoDesde);
        let nuevoHasta = nuevoDesde * 1 + 500;
        $("#numero_hasta").val(nuevoHasta);

    }


    function cambiarAction(val) {
        //Obtiene el id del informe seleccionado
        let id = val.substring(32);

        //Oculta los componentes de los informes no seleccionados
        $('#tablaStockArticulos').hide();
        $("#tablaSinStockArticulos").hide();
        $("#tablaSalidaDestinos").hide();
        $("#tablaEntradaRangoAutorizacionIngreso").hide();
        $("#numero_desde").removeAttr("required");
        $("#numero_hasta").removeAttr("required");


        //Modifica el action del formulario segun informe correspondiente
        $("#Informes").attr("action", val);

        //Muestra los componentes del informe seleccionado
        if (id == 1) {
            $("#tablaStockArticulos").show();
        }
        if (id == 2) {
            $("#tablaSinStockArticulos").show();
        }
        if (id == 3) {
            $("#tablaSalidaDestinos").show();
        }
        if (id == 4) {
            $("#tablaEntradaRangoAutorizacionIngreso").show();
            $("#numero_desde").prop("required", true);
            $("#numero_hasta").prop("required", true);

        }
    }
</script>

</html>