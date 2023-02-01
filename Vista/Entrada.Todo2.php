<?php
include_once __DIR__ . '/../Cruda/Core.Init.php';

use \Cruda\DateHandler as DateHandler;

$fechaDesdeDmy = isset($_POST['fecha_desde']) ? $_POST['fecha_desde'] : DateHandler::getFechaMesVencido(DateHandler::FORMATO_DMY);
$fechaDesdeYmd = isset($_POST['fecha_desde']) ? $_POST['fecha_desde'] : DateHandler::getFechaMesVencido(DateHandler::FORMATO_YMD);

$fechaHastaDmy = isset($_POST['fecha_hasta']) ? $_POST['fecha_hasta'] : DateHandler::getFechaActual(DateHandler::FORMATO_DMY);
$fechaHastaYmd = isset($_POST['fecha_hasta']) ? $_POST['fecha_hasta'] : DateHandler::getFechaActual(DateHandler::FORMATO_YMD);

$Mapper = new \Mappers\Entrada();
$ArrayFindAll = $Mapper->findEntradaPeriodo($fechaDesdeYmd, $fechaHastaYmd);
$Coleccion = new \Modelo\EntradaColeccion($ArrayFindAll);
?>

<html lang="es">

<head>
    <?php include_once '../lib/includesCss.php'; ?>
    <?php include_once '../lib/includesJs.php'; ?>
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
                    var columnasSinSort = [0, 5];
                </script>

                <script src="../gui/tablaSort.js"></script>

                <table id="csvtable" class="table table-striped table-hover table-responsive-sm table-sm">
                    <thead>
                        <tr class="table-info">
                            <th class="exporta">Fecha Entrada</th>
                            <th class="exporta">Autorizacion Ingreso</th>
                            <th class="exporta">Proveedor</th>
                            <th class="exporta">Comprobante</th>
                            <th class="exporta">Total Comprobante</th>
                            <th>Opciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($Coleccion->getColeccion() as $Item) { ?>
                            <tr>
                                <td><?= DateHandler::convertYmdTOdmy($Item->getFecha_movimiento()) ?></td>
                                <td><?= $Item->getNumero(); ?></td>
                                <td><?= $Item->getProveedor(); ?></td>
                                <td><?= $Item->getComprobante() ?></td>
                                <td>$ <?= $Item->getTotal_comprobante(); ?></td>
                                <td></td>
                            </tr>
                            <tr>
                                <td colspan="4">
                                    <?php
                                    $MapperArtculos = new \Mappers\ArticuloMovimiento();
                                    $ArticulosByMovimiento = $MapperArtculos->findByIdMovimiento($Item->getId());

                                    foreach ($ArticulosByMovimiento as $Articulo) {
                                    ?>

                                        <table style="width: 100%;">
                                            <tr>
                                                <td style="width: 600; border: none; background: #FFF;">
                                                    <?php print_r($Articulo["descripcion"]); ?>
                                                </td>
                                                <td style="width: 80;border: none; background: #FFF;">
                                                    <?php print_r($Articulo["cantidad"]); ?>
                                                </td>
                                                <td style="width: 100;border: none; background: #FFF; text-align: justified;">
                                                    $ <?php print_r($Articulo["precio_unitario"]); ?>
                                                </td>
                                            </tr>
                                        </table>
                                    <?php

                                    }
                                    ?>

                                </td>
                            </tr>
                        <?php
                        } ?>

                    </tbody>
                </table>

            </div>
        </div>
        <?php include_once "../gui/footer.php"; ?>
</body>

</html>