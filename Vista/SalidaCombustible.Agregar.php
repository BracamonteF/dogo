<?php
include_once __DIR__ . '/../Cruda/Core.Init.php';

// @todo 11/12/2022 Hacer los 2 Combobox a continuación. No usar AJAX, en principio no es data que deban manejar desde depósito.
// @todo 11/12/2022 Hacer buscador de Destinos SEGÚN DISTRITO. 
// @todo 11/12/2022 Hacer buscador de Solicitantes que incluya agentes / áreas según distrito, y otros Distritos.

//FALTATESSSSSS------------------------------------//////

// @todo 11/12/2022 Revisar cuales son los tipos de Comprobantes de Salida (qué documentos usan, Cisterna, Vale) de Combustible, crearlos en el ABM y recuperar valores de la BD Manualmente para el SELECT.
// -- NO MODIFICAR ABM TIPOS DE COMPROBANTE POR EL MOMENTO. A FUTURO SE PUEDE INCLUIR TIPO ADICIONAL (Entrada, Salida, E/S, Combustible) y modificar el ABM. NO ES PRIORITARIO.
// @todo 11/12/2022 Verificar si el comprobante ya ha sido cargado para evitar errores de tipeo. Para ello:
// -- Revisar ejemplo de búsqueda en Vista/Entrada.Agregar.php y gui/Entrada.VerificaComprobante.js
// -- Mantener el botón Submit desactivado caso la verificación falle, y mostrar un alert danger caso sea un comprobante inválido.
// -- CORROBORAR claves UNIQUE. Ej.: la numeración es única independiente del año o del distrito?
// 

?>

<html lang="es">

<head>
    <?php include_once '../lib/includesCss.php'; ?>
    <?php include_once '../lib/includesJs.php'; ?>
    <?php include_once '../lib/includeComboboxJQueryUI.php' ?>
    <script type="text/javascript" src="../gui/SalidaCombustible.FiltrarSolicitante.js"></script>
    <script type="text/javascript" src="../gui/SalidaCombustible.FiltrarMovilDestino.js"></script>
    <script type="text/javascript" src="../gui/SalidaCombustible.VerificaComprobante.js"></script>
    <title><?= Cruda\Constantes::NOMBRE_SISTEMA; ?> - Salida de Combustible</title>

</head>

<body>
    <?php include_once '../gui/navbar.php'; ?>
    <div class="container-fluid">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">
                    <i class="bi bi-fuel-pump"> </i> Salida Combustible
                </h5>
            </div>
            <div class="card-body">
                <h5>Datos del Comprobante</h5>
                <form action="SalidaCombustible.Agregar.Procesar.php" method="post">

                    <div class="form-row">
                        <div class="form-group col-md-4">
                            <label for="combobox">Tipo de Salida</label>
                            <div class="ui-widget">
                                <select id="fk_tipo_comprobante" name="fk_tipo_comprobante" class="form-control" aria-describedby="emailHelp" required onchange="verificaDatosComprobante();">
                                    <option value="3">Vale Gas Oil</option>
                                    <option value="1">Vale Nafta</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group col-md-4">
                            <label for="numero_comprobante">N&uacute;mero del Comprobante</label>
                            <input id="numero_comprobante" type="text" name="numero_comprobante" class="form-control" aria-describedby="numeroComprobanteHelp" onchange="verificaDatosComprobante();" />
                        </div>

                        <div class="form-group col-md-4">
                            <label for="combobox">Fecha de Salida</label>
                            <div class="ui-widget">
                                <input type="date" name="fecha_movimiento" class="form-control" id="fecha_movimiento" value="<?= date('d/m/Y', time()); ?>" />
                            </div>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="fk_solicitante">Solicitante</label>
                            <div class="ui-widget">
                                <input id="fk_solicitante" name="fk_solicitante" class="form-control" onfocus="this.value=''" aria-describedby="articuloHelp" required />
                                <small aria-label="articuloHelp"><i class="bi bi-info text-primary"> </i>Ingrese el nombre del Agente o del &Aacute;rea., Ej.: Jos&eacute; P&eacute;rez o Ingenier&iacute;a Vial.</small><br />
                                <small aria-label="articuloHelp"><i class="bi bi-exclamation-diamond text-warning"> </i>Si el agente / &aacute;rea no se encuentra en el listado, contacte la Direcci&oacute;n de Inform&aacute;tica.</small>
                            </div>
                        </div>
                        <div class="form-group col-md-4">
                            <label for="fk_destino">M&oacute;vil de Destino</label>
                            <div class="ui-widget">
                                <input id="fk_destino" name="fk_destino" class="form-control" ondblclick="this.value=''" aria-describedby="fk_articuloHelp" required />
                                <small aria-label="fk_articuloHelp">
                                    <i class="bi bi-info text-primary"> </i>Ingrese el legajo del m&oacute;vil.<br />
                                    <i class="bi bi-exclamation-diamond text-warning"> </i>Si el legajo no se encuentra en el listado, contacte la Direcci&oacute;n de Inform&aacute;tica.
                                </small>
                            </div>
                        </div>
                        <div class="form-group col-md-2">
                            <label for="cantidad">Cantidad de Litros</label>
                            <div class="ui-widget">
                                <input id="cantidad" name="cantidad" type="number" class="form-control" onfocus="this.value=''" required />
                            </div>
                        </div>
                    </div>
                    <input type="submit" id="btnConfirmar" class="btn btn-success" value="Confirmar" />

                </form>
            </div>
        </div>
    </div>
    <script>
        $('#btnConfirmar').hide();
    </script>
    <?php include_once "../gui/footer.php"; ?>

</body>

</html>