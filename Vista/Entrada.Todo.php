<?php

include_once __DIR__ . '/../Cruda/Core.Init.php';

$Mapper = new \Mappers\Entrada();
$ArrayFindAll = $Mapper->findEntradaPeriodo(\Cruda\DateHandler::fechaActualMenosTreinta(), \Cruda\DateHandler::fechaActual());
$Coleccion = new \Modelo\EntradaColeccion($ArrayFindAll);

/*$Coleccion = cargaEntradas();
function cargaEntradas($fechaDesde = null, $fechaHasta = null)
{
    $Mapper = new \Mappers\Entrada();
    $ArrayFindAll = $Mapper->findEntradaPeriodo(\Cruda\DateHandler::fechaActualMenosTreinta(), \Cruda\DateHandler::fechaActual());
    if ($fechaDesde != null || $fechaHasta != null) {
        $ArrayFindAll = $Mapper->findEntradaPeriodo($fechaDesde, $fechaHasta);
    }
        
        $Coleccion = new \Modelo\EntradaColeccion($ArrayFindAll);
        return $Coleccion;
}*/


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
                <p>
                    <a href="Entrada.Agregar.php" class="btn btn-success">
                        <i class="oi oi-plus"> </i> Agregar
                    </a>
                </p>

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
                                    <?= \Cruda\DateHandler::ymdTOdmy($Item->getFecha_movimiento()) ?>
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