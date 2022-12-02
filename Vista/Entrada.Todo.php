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

<html>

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
                                <input type="date" name="fecha_desde" class="form-control" aria-describedby="emailHelp" value="<?= $fechaDesdeDmy; ?>" required>
                            </div>
                        </div>

                        <div class="col-md-4 col-sm-12">
                            <div class="form-group">
                                <label for="fecha_hasta">Hasta</label>
                                <input type="date" name="fecha_hasta" class="form-control" aria-describedby="emailHelp" value="<?= $fechaHastaDmy; ?>">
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
                    var columnasSinSort = [5];
                </script>
                <script src="../gui/tablaSort.js"></script>
                <table id="csvtable" class="table table-striped table-hover table-responsive-sm table-sm btn-lg">
                    <thead>
                        <tr class="table-info">
                            <th></th>
                            <th class="exporta">Fecha Entrada</th>
                            <th class="exporta">Proveedor</th>
                            <th class="exporta">Comprobante</th>
                            <th class="exporta">Total Comprobante</th>
                            <th>Opciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($Coleccion->getColeccion() as $Item) { ?>
                            <?php
                            /*
                            Explicación - descripción
                            $idCuenta = $Item->getFk_cuenta();
                            $arrayBD = $Mapper->findCuentaById($idCuenta);
                            $CuentaInstanciada = new \Modelo\Cuenta($arrayBD);
                            $Item->setCuenta($CuentaInstanciada);
                            */
                            ?>
                            <tr>
                                <td></td>
                                <td>
                                    <?= DateHandler::convertYmdTOdmy($Item->getFecha_movimiento()) ?>
                                </td>
                                <td>
                                    <?= $Item->getProveedor(); ?>
                                </td>
                                <td>
                                    <?= $Item->getComprobante() ?>
                                </td>
                                <td>
                                    $ <?= $Item->getTotal_comprobante(); ?>
                                </td>
                                <td>
                                    <a name="" id="" class="btn btn-outline-warning" href="Entrada.Editar.php?id=<?= $Item->getId(); ?>" role="button"><i class="oi oi-pencil"> </i> Editar</a>
                                </td>
                            </tr>
                        <?php
                        } ?>

                    </tbody>
                </table>
            </div>
            <div class="card-footer">
                <p>Opciones</p>

            </div>
        </div>
    </div>
    <?php include_once "../gui/footer.php"; ?>
</body>

</html>