<?php
include_once __DIR__ . '/../Cruda/Core.Init.php';
\Cruda\SessionManager::checkPermisoRedirect(\Cruda\Permisos::ABM_PROVEEDORES);

$Mapper = new \Mappers\Proveedor();
$Array = $Mapper->findByDistrito();
$Coleccion = new \Modelo\ProveedorColeccion($Array);
?>
<html lang="es">

<head>
    <?php include_once '../lib/includesCss.php'; ?>
    <?php include_once '../lib/includesJs.php'; ?>

    <title><?= Cruda\Constantes::NOMBRE_SISTEMA; ?> - Proveedores</title>
</head>

<body>
    <script>
        var idObjeto = 0;

        function cambiaHrefBottonEliminar(idObjetoAEliminar) {
            $("#enlaceEliminar").attr("href", "Proveedor.Eliminar.php?id=" + idObjetoAEliminar);
        }
    </script>
    <?php include_once '../gui/navbar.php'; ?>
    <div class="container-fluid">
        <div class="card ">
            <div class="card-header">
                <h5 class="card-title">
                    <i class="oi oi-list"> </i> Panel de Control - Proveedores
                </h5>
            </div>
            <div class="card-body">
                <p>
                    <a href="Proveedor.Agregar.php" class="btn btn-success">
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
                            <th class="exporta">Raz&oacute;n Social</th>
                            <th class="exporta">CUIT/CUIL</th>
                            <th class="exporta">CBU</th>
                            <th class="exporta exporta-oculto">Beneficiario</th>
                            <th style="width: 20%;">Opciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($Coleccion->getColeccion() as $Item) { ?>
                            <tr>
                                <td><?= $Item->getRazonSocial(); ?></td>
                                <td><?= $Item->getCuitCuil(); ?></td>
                                <td><?= $Item->getCbu(); ?></td>
                                <td style="display: none;"><?= $Item->getBeneficiario(); ?></td>
                                <td>
                                    <a name="" id="" class="btn btn-outline-primary" href="#" role="button" onclick="mostrarModalVer(<?= $Item->getId(); ?>)">
                                        <i class="oi oi-magnifying-glass"> </i> Ver</a>

                                    <a name="" id="" class="btn btn-outline-warning" href="Proveedor.Editar.php?id=<?= $Item->getId(); ?>" role="button">
                                        <i class="oi oi-pencil"> </i> Editar</a>

                                    <!--<a name="" id="" class="btn btn-outline-danger" href="Proveedor.Eliminar.php?id=<?= $Item->getId(); ?>" role="button" data-toggle="modal" data-target="#ModalConfirmacionEliminar" onClick="cambiaHrefBottonEliminar(<?= $Item->getId(); ?>);">
                                        <i class="oi oi-circle-x"></i> Eliminar</a>-->
                                </td>
                            </tr>
                        <?php
                        } ?>

                        <!-- Modal Ver -->
                        <div class="modal fade modal-ver" id="ModalVer" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                                <div class="modal-content">
                                    <div class="modal-header bg-secondary">
                                        <h5 class="modal-title" style="color: aliceblue;" id="exampleModalLongTitle">Informaci&oacute;n del Proveedor</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body" id="modal-ver-body">

                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Modal Eliminar -->
                        <div class="modal fade" id="ModalConfirmacionEliminar" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="exampleModalLongTitle">Eliminar</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <p>¿Seguro desea eliminar?</p>
                                        <div class="alert alert-warning" role="alert">
                                            <strong>ATENCI&Oacute;N:</strong> Usted no podr&aacute; recuperar
                                            los datos borrados.
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">No quiero
                                            Eliminar</button>
                                        <a name="" id="enlaceEliminar" class="btn btn-outline-danger" role="button" href="#"><i class="oi oi-trash"> </i> Confirmar</a>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </tbody>
                </table>
            </div>
            <div class="card-footer">
                <p>Opciones</p>
                <p>
                    <a href="Proveedor.Agregar.php" class="btn btn-success">
                        <i class="oi oi-plus"> </i> Agregar
                    </a>
                </p>
            </div>
        </div>
    </div>
    <?php include_once "../gui/footer.php"; ?>
</body>

</html>

<script>
    function mostrarModalVer(id) {
        $('#modal-ver-body').load(('Proveedor.Ver.php?id='+id), function() {
            $('#ModalVer').modal({
                show: true
            });
        });
    }
</script>