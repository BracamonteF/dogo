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
    ],
    [
        "id" => 7,
        "nombre" => "Entradas o Salidas por rango de movimiento de bienes"
    ],
    [
        "id" => 8,
        "nombre" => "Entradas por orden de compra"
    ]


];

$fechaDesdeDmy = isset($_POST['fecha_desde']) ? $_POST['fecha_desde'] : DateHandler::getFechaMesVencido(DateHandler::FORMATO_DMY);
$fechaDesdeYmd = isset($_POST['fecha_desde']) ? $_POST['fecha_desde'] : DateHandler::getFechaMesVencido(DateHandler::FORMATO_YMD);

$fechaHastaDmy = isset($_POST['fecha_hasta']) ? $_POST['fecha_hasta'] : DateHandler::getFechaActual(DateHandler::FORMATO_DMY);
$fechaHastaYmd = isset($_POST['fecha_hasta']) ? $_POST['fecha_hasta'] : DateHandler::getFechaActual(DateHandler::FORMATO_YMD);

$MapperDepositos = new \Mappers\Deposito();
$ArrayFindAll = $MapperDepositos->findAll(" WHERE fk_distrito = " . $_SESSION['distrito']);
$ColeccionDepositos = new \Modelo\DepositoColeccion($ArrayFindAll);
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
                            <label for="informes">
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
                            <label for="deposito">
                                <h5><b>Seleccionar Deposito</b></h5>
                            </label>
                            <div class="ui-widget">
                                <select id="deposito" name="deposito" class="form-control" aria-describedby="depositoHelp" required>
                                    <option value=0>Todos</option>
                                    <?php foreach ($ColeccionDepositos->getColeccion() as $Deposito) { ?>
                                        <option value="<?= $Deposito->getId() ?>">
                                            <?= ($Deposito->getCombustible() == "SI") ? $Deposito->getDescripcion() . " - (" . $Deposito->getLegajo() . ")" : $Deposito->getDescripcion(); ?>
                                        </option>
                                    <?php } ?>
                                </select>
                            </div>
                            <hr>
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
                            <label for="fk_deposito">
                                <h5><b>Seleccionar Deposito</b></h5>
                            </label>
                            <div class="ui-widget">
                                <select id="fk_deposito" name="fk_deposito" class="form-control" aria-describedby="depositoHelp" required>
                                    <?php foreach ($ColeccionDepositos->getColeccion() as $Deposito) { ?>
                                        <option value="<?= $Deposito->getId() ?>">
                                            <?= ($Deposito->getCombustible() == "SI") ? $Deposito->getDescripcion() . " - (" . $Deposito->getLegajo() . ")" : $Deposito->getDescripcion(); ?>
                                        </option>
                                    <?php } ?>
                                </select>
                            </div>
                            <hr>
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
                    <!-- FIN FORMULARIO ARTICULOS SELECCIONADOS SIN STOCK -->

                    <!-- INICIO FORMULARIO SALIDAS POR DESTINO -->
                    <div class="form-row" id="tablaSalidaDestinos">
                        <div class="form-group col">
                            <h5><b>Seleccionar Periodo</b></h5>
                            <div class="row">
                                <div class="col-md-6 col-sm-12">
                                    <label for="fecha_desde">Desde</label>
                                    <input type="date" name="fecha_desde" id="fecha_desde" class="form-control" aria-describedby="fecha_desdeHelp" value="<?= $fechaDesdeYmd; ?>">
                                </div>
                                <div class="col-md-6 col-sm-12">
                                    <label for="fecha_hasta">Hasta</label>
                                    <input type="date" name="fecha_hasta" id="fecha_hasta" class="form-control" aria-describedby="fecha_desdeHelp" value="<?= $fechaHastaYmd; ?>">
                                </div>
                            </div>
                            <small aria-label="fecha_desdeHelp"><i class="bi bi-info text-primary"> </i>Puede definir un intervalo, el informe incluirá únicamente <b>salidas</b> efectuadas dentro de este. Tenga en cuenta que, <b>puede definir solo una de las dos fechas</b> (“desde” o “hasta”).</small><br />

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
                    <div class="form-row" id="formularioEntradaRangoAutorizacionIngreso">
                        <div class="form-group col">
                            <h5><b>Seleccionar Rango</b></h5>
                            <div class="row">
                                <div class="col-md-6 col-sm-12">
                                    <label for="numero_desde">Desde</label>
                                    <input type="number" id="numero_desde" name="numero_desde" class="form-control" min="0" aria-describedby="numero_desdeHelp" pattern="^[0-9]+" onblur="calcularHasta(); showBotonVer()" required>
                                </div>
                                <div class="col-md-6 col-sm-12">
                                    <label for="numero_hasta">Hasta</label>
                                    <input type="number" id="numero_hasta" name="numero_hasta" class="form-control" aria-describedby="numero_desdeHelp" onblur="calcularHasta(); showBotonVer();" required>
                                </div>
                            </div>
                            <small aria-label="numero_desdeHelp"><i class="bi bi-info text-primary"> </i>Debe definir un rango, el informe incluirá únicamente <b>entradas</b> efectuadas dentro de este. (“desde” o “hasta”).</small><br />
                            <small aria-label="numero_desdeHelp"></i> &nbsp;&nbsp;&nbsp;&nbsp;Recuerde que para generar un PDF del informe el rango <b>no debe ser mayor a 500</b> autorizaciones de ingreso.</small><br />

                        </div>
                    </div>
                    <!-- FIN FORMULARIO ENTRADAS POR RANGO DE AUTORIZACION DE INGRESO -->

                    <!-- INICIO FORMULARIO ENTRADAS/SALIDA POR RANGO DE MOVIMIENTO DE BIENES -->
                    <div class="form-row" id="formularioEntradaSalidaRangoMovimientoBienes">
                        <div class="form-group col">
                            <h5><b>Seleccione rango de fechas</b></h5>
                            <div class="row">
                                <div class="col-md-6 col-sm-12">
                                    <label for="movimiento_desde">Desde</label>
                                    <input type="number" id="movimiento_desde" name="movimiento_desde" class="form-control" min="0" aria-describedby="movimiento_desdeHelp" pattern="^[0-9]+" onblur="calcularHasta(); showBotonVer()">
                                </div>
                                <div class="col-md-6 col-sm-12">
                                    <label for="movimiento_hasta">Hasta</label>
                                    <input type="number" id="movimiento_hasta" name="movimiento_hasta" class="form-control" aria-describedby="movimiento_desdeHelp" onblur="calcularHasta(); showBotonVer();">
                                </div>
                            </div>
                            <small aria-label="movimiento_desdeHelp"><i class="bi bi-info text-primary"> </i>Debe definir un rango, el informe incluirá únicamente <b>entradas</b> efectuadas dentro de este. (“desde” o “hasta”).</small><br />
                            <small aria-label="movimiento_desdeHelp"></i> &nbsp;&nbsp;&nbsp;&nbsp;Recuerde que para generar un PDF del informe el rango <b>no debe ser mayor a 500</b> movimientos de bienes.</small><br />

                            <hr>
                            <h5><b>Seleccione tipo de movimiento</b></h5>
                            <div class="row">
                                <div style="padding-left: 35px;" class="form-check col-md-2 col-sm-12">
                                    <input class="form-check-input" type="radio" name="tipoMovimiento" id="entrada" value="entrada">
                                    <label class="form-check-label" for="entrada">
                                        Entrada
                                    </label>
                                </div>
                            </div>
                            <div class="row">
                                <div style="padding-left: 35px;" class="form-check col-md-2 col-sm-12">
                                    <input class="form-check-input" type="radio" name="tipoMovimiento" id="salida" value="salida" checked>
                                    <label class="form-check-label" for="salida">
                                        Salida
                                    </label>
                                </div>
                            </div>

                            <hr>
                            <h5><b>Seleccione tipo de bien</b></h5>
                            <div class="row">
                                <div style="padding-left: 35px;" class="form-check col-md-2 col-sm-12">
                                    <input class="form-check-input" type="radio" name="tipoBien" id="todos" value="todos" checked>
                                    <label class="form-check-label" for="todos">
                                        Todos
                                    </label>
                                </div>
                            </div>
                            <div class="row">
                                <div style="padding-left: 35px;" class="form-check col-md-2 col-sm-12">
                                    <input class="form-check-input" type="radio" name="tipoBien" id="consumo" value="consumo">
                                    <label class="form-check-label" for="consumo">
                                        Bien de consumo
                                    </label>
                                </div>
                            </div>
                            <div class="row">
                                <div style="padding-left: 35px;" class="form-check col-md-2 col-sm-12">
                                    <input class="form-check-input" type="radio" name="tipoBien" id="fijo" value="fijo">
                                    <label class="form-check-label" for="fijo">
                                        Bien de uso (Activo fijo)
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- FIN FORMULARIO ENTRADAS POR RANGO DE MOVIMIENTO DE BIENES -->

                    <!-- INICIO FORMULARIO ENTRADAS POR NUMERO DE ORDEN DE COMPRA -->
                    <div class="form-row" id="formularioEntradaOrdenCompra">
                        <div class="form-group col">
                            <h5><b>Seleccione Orden de Compra</b></h5>
                            <div class="row">
                                <div class="col-md-6 col-sm-12">
                                    <label for="numeroOrden">Nº Orden de Compra</label>
                                    <input type="number" id="numeroOrden" name="numeroOrden" class="form-control" min="0" aria-describedby="numeroOrden_desdeHelp" pattern="^[0-9]+" required>
                                </div>
                                <div class="col-md-6 col-sm-12">
                                    <label for="anoOrden">Año Orden de Compra</label>
                                    <input type="number" id="anoOrden" name="anoOrden" class="form-control" aria-describedby="anoOrden_desdeHelp" onblur="calcularHasta(); showBotonVer();" required>
                                </div>
                            </div>
                            <small aria-label="movimiento_desdeHelp"><i class="bi bi-info text-primary"> </i>Debe definir un rango, el informe incluirá únicamente <b>entradas</b> efectuadas dentro de este. (“desde” o “hasta”).</small><br />
                            <small aria-label="movimiento_desdeHelp"></i> &nbsp;&nbsp;&nbsp;&nbsp;Recuerde que para generar un PDF del informe el rango <b>no debe ser mayor a 500</b> movimientos de bienes.</small><br />
                        </div>
                    </div>
                    <!-- FIN FORMULARIO ENTRADAS POR RANGO DE MOVIMIENTO DE BIENES -->

                    <!-- INICIO TABLA ENTRADAS POR RANGO DE AUTORIZACION DE INGRESO -->



                    <!-- FIN TABLA ENTRADAS POR RANGO DE AUTORIZACION DE INGRESO -->
                    <input id="submit" type="submit" class="btn btn-success" onclick="" value="Generar PDF" />
                    <span id="error_rango" class="text-danger">El rango exede las 500 autorizaciones solo puede ver las entradas.<br></span>
                </form>
                <hr>
                <div id="tablaEntradaRangoAutorizacionIngreso">

                    <script type="text/javascript" src="../gui/Informe.tablaEntradaRangoAutorizacionIngreso.js"></script>
                    <label>
                        <h5><b>Entradas</b></h5>
                    </label>

                    <input type="hidden" name="distrito" id="distrito" class="form-control" aria-describedby="emailHelp" value="<?= $_SESSION['distrito']; ?>" required>

                    <table id="csvtabletablaEntradaRangoAutorizacionIngreso" class="table table-striped table-hover table-responsive-sm table-sm">
                        <thead>
                            <tr class="table-info">
                                <th class="exporta">Index</th>
                                <th style="width: 5%"></th>
                                <th class="exporta">Nº</th>
                                <th>Autorizaci&oacute;n Ingreso</th>
                                <th class="exporta">Fecha</th>
                                <th class="exporta" style="width: 40%">Proveedor
                                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                </th>
                                <th class="exporta">Comprobante</th>
                                <th class="exporta">Total</th>
                            </tr>
                        </thead>
                    </table>
                </div>
                <input id="listar" type="button" class="btn btn-primary" onclick="listar()" value="Ver Entradas" />

            </div>
            <div class="card-footer">

            </div>
        </div>

    </div>

    <?php include_once "../gui/footer.php"; ?>
</body>

<script>
    $(document).ready(function() {
        //alert("CAMBIAR"); //Oculta los componentes de los informes al inicio
        //$('#tablaStockArticulos').hide();
        $("#tablaSinStockArticulos").hide();
        $("#error_rango").hide();
        $("#tablaEntradaRangoAutorizacionIngreso").hide();
        $("#listar").hide();
        $("#submit").show();
        $("#formularioEntradaRangoAutorizacionIngreso").hide();
        $("#formularioEntradaOrdenCompra").hide();
        $("#formularioEntradaSalidaRangoMovimientoBienes").hide();
        $("#numero_desde").removeAttr("required");
        $("#numero_hasta").removeAttr("required");
        $("#numeroOrden").removeAttr("required");
        $("#anoOrden").removeAttr("required");
        $("#tablaSalidaDestinos").hide();
        $("#informes").prop("selectedIndex", 0);
    });

    function calcularHasta() {
        var submitBtn = document.getElementById("submit");
        var listarBtn = document.getElementById("listar");
        var entradaTbl = document.getElementById("tablaEntradaRangoAutorizacionIngreso");
        var errorStocks = document.getElementById("error_rango");
        errorStocks.style.display = "none";
        submitBtn.hidden = false;
        entradaTbl.hidden = true;
        $('#numero_hasta').removeClass('is-invalid');
        if (($("#numero_hasta").val() * 1 - $("#numero_desde").val() * 1) > 500) {
            submitBtn.hidden = true;
            listarBtn.hidden = false;
            $('#numero_hasta').addClass('is-invalid');
            errorStocks.style.display = "block";

            //submitBtn.disabled = true;
        }
    }

    function nuevoRango() {
        let desde = $("#numero_desde").val();
        let nuevoDesde = desde * 1 + 501;
        $("#numero_desde").val(nuevoDesde);
        let nuevoHasta = nuevoDesde * 1 + 500;
        $("#numero_hasta").val(nuevoHasta);

    }

    function showBotonVer() {
        if ($("#numero_desde").val() != "" && $("#numero_hasta").val() != "") {
            $("#listar").show();
            $("#submit").show();
        }
    }

    function cambiarAction(val) {
        //Obtiene el id del informe seleccionado
        let id = val.substring(32);

        //Oculta los componentes de los informes no seleccionados
        $("#fk_articulo_sin_stock").val("");
        $("#fk_articulo_stock").val("");
        $('#tablaStockArticulos').hide();
        $("#tablaSinStockArticulos").hide();
        $("#tablaSalidaDestinos").hide();
        $("#tablaEntradaRangoAutorizacionIngreso").hide();
        $("#listar").hide();
        $("#formularioEntradaRangoAutorizacionIngreso").hide();
        $("#formularioEntradaOrdenCompra").hide();
        $("#formularioEntradaSalidaRangoMovimientoBienes").hide();
        $("#numero_desde").removeAttr("required");
        $("#numero_hasta").removeAttr("required");
        $("#movimiento_desde").removeAttr("required");
        $("#movimiento_hasta").removeAttr("required");



        //Modifica el action del formulario segun informe correspondiente
        $("#Informes").attr("action", val);

        //Muestra los componentes del informe seleccionado
        if (id == 1) {
            $("#tablaStockArticulos").show();
        } else if (id == 2) {
            $("#tablaSinStockArticulos").show();
        } else if (id == 3) {
            $("#tablaSalidaDestinos").show();
        } else if (id == 4) {
            $("#formularioEntradaRangoAutorizacionIngreso").show();
            $("#submit").hide();
            $("#numero_desde").val("");
            $("#numero_hasta").val("");
            $("#numero_desde").prop("required", true);
            $("#numero_hasta").prop("required", true);
        } else if (id == 7) {
            $("#formularioEntradaSalidaRangoMovimientoBienes").show();
            $("#movimiento_desde").val("");
            $("#movimiento_hasta").val("");
            $("#movimiento_desde").prop("required", true);
            $("#movimiento_hasta").prop("required", true);
        } else if (id == 8) {
            $("#formularioEntradaOrdenCompra").show();
        }
    }
</script>

</html>