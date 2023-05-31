<?php

include_once __DIR__ . '/../Cruda/Core.Init.php';
\Cruda\SessionManager::checkPermisoRedirect(\Cruda\Permisos::ABM_NOMENCLADOR); 

$Mapper = new \Mappers\Destino();
$ArrayFindAll = $Mapper->findAll();
$Coleccion = new \Modelo\DestinoColeccion($ArrayFindAll);

?>
<html lang="es">

<head>
    <?php include_once '../lib/includesCss.php'; ?>
    <?php include_once '../lib/includesJs.php'; ?>
    
    <title><?= Cruda\Constantes::NOMBRE_SISTEMA; ?> - Distritos</title>
</head>

<body>
    <script>
        var idObjeto = 0;

        function cambiaHrefBottonEliminar(idObjetoAEliminar) {
            $("#enlaceEliminar").attr("href", "Distrito.Eliminar.php?id=" + idObjetoAEliminar);
        }
    </script>
    <?php include_once '../gui/navbar.php'; ?>
    <div class="container-fluid">
        <div class="card ">
            <div class="card-header">
                <h5 class="card-title">
                    <i class="oi oi-list"> </i> Panel de Control - Distritos
                </h5>
            </div>
            <div class="card-body">
                <p>
                    <a href="Distrito.Agregar.php" class="btn btn-success">
                        <i class="oi oi-plus"> </i> Agregar
                    </a>
                </p>

                <script>
                    var columnasSinSort = [3];
                </script>
                <script src="../gui/tablaSort.js"></script>
                <table id="csvtable" class="table table-striped table-hover table-responsive-sm table-sm btn-lg">
                    <thead>
                        <tr class="table-info">
                            <th class="exporta">Legajo</th>
                            <th class="exporta">Descripci&oacute;n</th>
                            <th class="exporta">Observaciones</th>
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
                                <td>
                                    <?= $Item->getLegajo() ?>
                                </td>
                                <td>
                                    <?= $Item->getDescripcion(); ?>
                                </td>
                                <td>
                                    <?= $Item->getObservaciones(); ?>
                                </td>
                            </tr>
                        <?php
                        } ?>

                    </tbody>
                </table>
            </div>
            <div class="card-footer">
                <p>Opciones</p>
                <p>
                    <a href="Distrito.Agregar.php" class="btn btn-success">
                        <i class="oi oi-plus"> </i> Agregar
                    </a>
                </p>
            </div>
        </div>
    </div>
    <?php include_once "../gui/footer.php"; ?>
</body>

</html>