<?php
include_once __DIR__ . '/../Cruda/Core.Init.php';
//\Cruda\SessionManager::checkPermisoRedirect(\Cruda\Permisos::ABM_NOMENCLADOR); 

$Mapper = new \Mappers\Destino();
$Array = $Mapper->findbyTipo(\Modelo\Destino::SUBTIPO_DESTINO_AREA);
$Coleccion = new \Modelo\DestinoColeccion($Array);

?>
<html lang="es">

<head>
    <?php include_once '../lib/includesCss.php'; ?>
    <?php include_once '../lib/includesJs.php'; ?>
    <title><?= Cruda\Constantes::NOMBRE_SISTEMA; ?> - Areas</title>
</head>

<body>
    <?php include_once '../gui/navbar.php'; ?>
    <div class="container-fluid">
        <div class="card ">
            <div class="card-header">
                <h5 class="card-title">
                    <i class="oi oi-list"> </i> Panel de Control - Areas
                </h5>
            </div>
            <div class="card-body">
                <p>
                    <a href="DestinoArea.Agregar.php" class="btn btn-success">
                        <i class="oi oi-plus"> </i> Agregar
                    </a>
                </p>

                <script>
                    var columnasSinSort = [2];
                </script>
                <script src="../gui/tablaSort.js"></script>
                <table id="csvtable" class="table table-striped table-hover table-responsive-sm table-sm btn-lg">
                    <thead>
                        <tr class="table-info">
                            <th class="exporta" Style="width: 90%;">Descripcion</th>
                            <th>Opciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($Coleccion->getColeccion() as $Item) { ?>
                            <tr>
                                <td>
                                    <?= $Item->getDescripcion(); ?>
                                </td>
                                <td>
                                    <a name="" id="" class="btn btn-outline-warning" href="DestinoArea.Editar.php?id=<?= $Item->getId(); ?>" role="button"><i class="oi oi-pencil"> </i> Editar</a>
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
                    <a href="DestinoArea.Agregar.php" class="btn btn-success">
                        <i class="oi oi-plus"> </i> Agregar
                    </a>
                </p>
            </div>
        </div>
    </div>
    <?php include_once "../gui/footer.php"; ?>
</body>

</html>