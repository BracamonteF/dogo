<?php
include_once __DIR__ . '/../Cruda/Core.Init.php';

use \Cruda\DateHandler as DateHandler;

$fechaDesdeDmy = isset($_POST['fecha_desde']) ? $_POST['fecha_desde'] : DateHandler::getFechaMesVencido(DateHandler::FORMATO_DMY);
$fechaDesdeYmd = isset($_POST['fecha_desde']) ? $_POST['fecha_desde'] : DateHandler::getFechaMesVencido(DateHandler::FORMATO_YMD);

$fechaHastaDmy = isset($_POST['fecha_hasta']) ? $_POST['fecha_hasta'] : DateHandler::getFechaActual(DateHandler::FORMATO_DMY);
$fechaHastaYmd = isset($_POST['fecha_hasta']) ? $_POST['fecha_hasta'] : DateHandler::getFechaActual(DateHandler::FORMATO_YMD);

?>

<html lang="es">

<head>
    <?php include_once '../lib/includesCss.php'; ?>
    <?php include_once '../lib/includesJs.php'; ?>
    <script type="text/javascript" src="../gui/Movimiento.SubformularioDetalle.js"></script>
    <script type="text/javascript" src="../gui/tablaSubfilas.js"></script>
    <title><?= Cruda\Constantes::NOMBRE_SISTEMA; ?> - Entradas</title>
</head>

<body>
    <script>
        var idObjeto = 0;

        function cambiaHrefBottonEliminar(idObjetoAEliminar) {
            $("#enlaceEliminar").attr("href", "Entrada.Eliminar.php?id=" + idObjetoAEliminar);
        }
    </script>
    <?php include_once '../gui/navbar.php'; ?>
    <div class="container-fluid">
        <div class="card ">
            <div class="card-header">
                <h5 class="card-title">
                    <i class="oi oi-list"> </i> Panel de Control - Entradas
                </h5>
            </div>
            <div class="card-body">

                <form method="POST">
                    <div class="row">
                        <div class="col-md-4 col-sm-12">
                            <div class="form-group">
                                <label for="fecha_desde">Desde</label>
                                <input type="date" name="fecha_desde" class="form-control" aria-describedby="emailHelp" value="<?= $fechaDesdeYmd; ?>" required>
                            </div>
                        </div>

                        <div class="col-md-4 col-sm-12">
                            <div class="form-group">
                                <label for="fecha_hasta">Hasta</label>
                                <input type="date" name="fecha_hasta" class="form-control" aria-describedby="emailHelp" value="<?= $fechaHastaYmd; ?>">
                            </div>
                        </div>

                        <div class="col-md-4 col-sm-12">
                            <div class="form-group">
                                <label for="legajo">Presione para buscar por el per&iacute;odo</label>
                                <input type="submit" name="legajo" class="form-control btn-primary btn-block" id="legajo" aria-describedby="emailHelp" value="Filtrar por Fecha">
                            </div>
                        </div>
                    </div>
                </form>

                <script>
                    var columnasSinSort = [1, 7];
                </script>

                <table id="csvtable" class="table table-striped table-hover table-responsive-sm table-sm">
                    <thead>
                        <tr class="table-info">
                            <th class="exporta">Index</th>
                            <th style="width: 3%"></th>
                            <th class="exporta">Fecha Entrada</th>
                            <th >Autorizaci&oacute;n Ingreso</th>
                            <th class="exporta">Proveedor</th>
                            <th class="exporta">Comprobante</th>
                            <th class="exporta">Total Comprobante</th>
                            <th>Opciones</th>
                        </tr>
                    </thead>
                </table>

            </div>
        </div>
    </div>
    <?php include_once "../gui/footer.php"; ?>
</body>

</html>