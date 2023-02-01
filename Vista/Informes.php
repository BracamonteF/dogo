<?php
include_once __DIR__ . '/../Cruda/Core.Init.php';

$ColeccionInformes = [
    [
        "id" => 1,
        "nombre" => "Stock de artículos"
    ],
    [
        "id" => 2,
        "nombre" => "Otro informe"
    ]
];
?>

<html lang="es">

<head>
    <?php include_once '../lib/includesCss.php'; ?>
    <?php include_once '../lib/includesJs.php'; ?>
    <?php include_once '../lib/includeComboboxJQueryUI.php' ?>
    <script type="text/javascript" src="../gui/InformeStockArticulo.SubformularioDetalle.js"></script>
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

                    <!-- INICIO FORMULARIO STOCK POR ARTICULOS SELECCIONADOS -->
                    <div class="form-row" id="tablaStockArticulos">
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
                    <!-- FIN FORMULARIO STOCK POR ARTICULOS SELECCIONADOS -->

                    <input type="submit" class="btn btn-success" value="Generar"/>
                </form>
            </div>
            <div class="card-footer">

            </div>
        </div>
    </div>

    <?php include_once "../gui/footer.php"; ?>
</body>

<script>

    function cambiarAction(val) {
        //Obtiene el id del informe seleccionado
        let id = val.substring(32);

        //Oculta los componentes de los informes no seleccionados
        $('#tablaStockArticulos').hide();

        //Modifica el action del formulario segun informe correspondiente
        $("#Informes").attr("action", val);

        //Muestra los componentes del informe seleccionado
        if (id == 1) {
            $("#tablaStockArticulos").show();
        }
    }
</script>

</html>