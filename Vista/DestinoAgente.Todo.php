<?php
include_once __DIR__ . '/../Cruda/Core.Init.php';
//\Cruda\SessionManager::checkPermisoRedirect(\Cruda\Permisos::ABM_NOMENCLADOR); 

$Mapper = new \Mappers\DestinoAgente();
$Array = $Mapper->findAll();
$Coleccion = new \Modelo\DestinoAgenteColeccion($Array);

?>
<html lang="es">

<head>
    <?php include_once '../lib/includesCss.php'; ?>
    <?php include_once '../lib/includesJs.php'; ?>
    <title><?= Cruda\Constantes::NOMBRE_SISTEMA; ?> - Agentes</title>
</head>

<body>
    <?php include_once '../gui/navbar.php'; ?>
    <div class="container-fluid">
        <div class="card ">
            <div class="card-header">
                <h5 class="card-title">
                    <i class="oi oi-list"> </i> Panel de Control - Agentes
                </h5>
            </div>
            <div class="card-body">
                <p>
                    <a href="DestinoAgente.Agregar.php" class="btn btn-success">
                        <i class="oi oi-plus"> </i> Agregar
                    </a>
                </p>

                <script>
                    var columnasSinSort = [4];
                </script>
                <script src="../gui/tablaSort.js"></script>
                <table id="csvtable" class="table table-striped table-hover table-responsive-sm table-sm btn-lg">
                    <thead>
                        <tr class="table-info">
                            <th class="exporta" Style="width: 90%;">Nombre</th>
                            <th class="exporta" Style="width: 90%;">Documento</th>
                            <th class="exporta" Style="width: 90%;">CUIL</th>
                            <th class="exporta" Style="width: 90%;">Legajo</th>
                            <th>Opciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($Coleccion->getColeccion() as $Item) { ?>
                            <?php
                            $MapperDestino = new \Mappers\Destino();
                            $destino = new \Modelo\Destino($MapperDestino->findById($Item->getDestino()));
                            $Item->setLegajo($destino->getLegajo()); ?>
                            <tr>
                                <td>
                                    <?= $Item->getNombre(); ?>
                                </td>
                                <td>
                                    <?= $Item->getDocumento(); ?>
                                </td>
                                <td>
                                    <?= $Item->getCuil(); ?>
                                </td>
                                <td>
                                    <?= $Item->getLegajo(); ?>
                                </td>
                                <td>
                                    <a name="" id="" class="btn btn-outline-warning" href="DestinoAgente.Editar.php?id=<?= $Item->getId(); ?>" role="button"><i class="oi oi-pencil"> </i> Editar</a>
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
                    <a href="DestinoAgente.Agregar.php" class="btn btn-success">
                        <i class="oi oi-plus"> </i> Agregar
                    </a>
                </p>
            </div>
        </div>
    </div>
    <?php include_once "../gui/footer.php"; ?>
</body>

</html>