<?php

include_once '../vendor/autoload.php';

$Mapper = new \Mappers\Articulo();
$ArrayFindAll = $Mapper->findAll();
$Coleccion = new \Modelo\ArticuloColeccion($ArrayFindAll);

?>
<html>

<head>
    <?php include_once '../lib/includesCss.php'; ?>
    <?php include_once '../lib/includesJs.php'; ?>
    <?php include_once '../lib/Constantes.Class.php'; ?>
    <title><?= Constantes::NOMBRE_SISTEMA; ?> - Articulos</title>
</head>

<body>
    <script>
        var idObjeto = 0;

        function cambiaHrefBottonEliminar(idObjetoAEliminar) {
            $("#enlaceEliminar").attr("href", "Articulo.Eliminar.php?id=" + idObjetoAEliminar);
        }
    </script>
    <?php include_once '../gui/navbar.php'; ?>
    <div class="container-fluid">
        <div class="card ">
            <div class="card-header">
                <h5 class="card-title">
                    <i class="oi oi-list"> </i> Panel de Control - Articulos
                </h5>
            </div>
            <div class="card-body">
                <p>
                    <a href="Articulo.Agregar.php" class="btn btn-success">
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
                            <th class="exporta">Nomenclador</th>
                            <th class="exporta">Descripci&oacute;n</th>
                            <th class="exporta">Unidad</th>
                            <th >Opciones</th>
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
                            $Item->setNomenclador(new \Modelo\Nomenclador($Mapper->findNomencladorById($Item->getFk_nomenclador())));
                            if($Item->getFk_unidadMedida())
                                $Item->setUnidadMedida(new \Modelo\UnidadMedida($Mapper->findUnidadMedidaById($Item->getFk_unidadMedida())));
                            ?>
                            <tr>
                                <td title="<?= $Item->getNomenclador(); ?>">
                                    <?= $Item->getNomenclador()->getId(); ?>
                                </td>
                                <td>
                                    <?= $Item->getDescripcion(); ?>
                                </td>
                                <td>
                                    <?= $Item->getUnidadMedida(); ?>
                                </td>
                                <td>
                                    <a name="" id="" class="btn btn-outline-warning" href="Articulo.Editar.php?id=<?= $Item->getId(); ?>" role="button"><i class="oi oi-pencil"> </i> Editar</a>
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
                    <a href="Articulo.Agregar.php" class="btn btn-success">
                        <i class="oi oi-plus"> </i> Agregar
                    </a>
                </p>
            </div>
        </div>
    </div>
    <?php include_once "../gui/footer.php"; ?>
</body>

</html>