<?php
include_once __DIR__ . '/../Cruda/Core.Init.php';

\Cruda\SessionManager::checkPermisoRedirect(\Cruda\Permisos::ABM_NOMENCLADOR);

$Mapper = new \Mappers\DistritoArticulo();
$Array = $Mapper->findAll(" WHERE fk_distrito = " . $_SESSION['distrito']);
$Coleccion = new \Modelo\DistritoArticuloColeccion($Array);
$MapperArticulo = new \Mappers\Articulo();

?>
<html lang="es">

<head>
    <?php include_once '../lib/includesCss.php'; ?>
    <?php include_once '../lib/includesJs.php'; ?>
    <title><?= Cruda\Constantes::NOMBRE_SISTEMA; ?> - Ubicaciones</title>
</head>

<body>
    <?php include_once '../gui/navbar.php'; ?>
    <div class="container-fluid">
        <div class="card ">
            <div class="card-header">
                <h5 class="card-title">
                    <i class="oi oi-list"> </i> Panel de Control - Ubicaciones
                </h5>
            </div>
            <div class="card-body">
                <script>
                    var columnasSinSort = [2];
                </script>
                <script src="../gui/tablaUbicacion.js"></script>
                <table id="csvtable" class="table table-striped table-hover table-responsive-sm table-sm btn-lg">
                    <thead>
                        <tr class="table-info">
                            <th class="exporta">Descripci&oacute;n</th>
                            <th class="exporta">Ubicacion</th>
                            <th style="text-align: center; width: 13%">Opciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($Coleccion->getColeccion() as $Item) { ?>
                            <tr>
                                <td>
                                    <?= $MapperArticulo->findDescripcionCompleta($Item->getFk_articulo())[0]["descripcioncompleta"] ?>
                                </td>
                                <td>
                                    <?= $Item->getUbicacion(); ?>
                                </td>
                                <td style="text-align: center; width: 13%">
                                    <a name="" id="" class="btn btn-outline-warning" onclick="enviaID(<?= $Item->getFk_articulo();?>);" href="#" data-toggle="modal" data-target="#modalClave" role="button"><i class="oi oi-pencil"> </i> Editar</a>
                                </td>
                            </tr>
                        <?php
                        } ?>

                    </tbody>
                </table>
            </div>
        </div>
        <!-- Modal -->
        <div class="modal fade" id="modalClave" aria-hidden="true" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header bg-danger">
                        <h5 class="modal-title" style="color: aliceblue;">Requiere autorización</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form action="#" id="modalForm" method="post">
                            <input type="hidden" name="eliminar" id="eliminar" class="form-control">
                            <input type="hidden" name="idUbicacion" id="idUbicacion" class="form-control">
                            <div>
                                <label for="clave" class="form-label">Clave Administrador</label>
                                <input type="password" name="clave" id="clave" class="form-control" required onload="this.focus()">
                            </div>
                            <span id="invalido" style="color:brown; font-size:small;"></span>
                        </form>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary" onclick="verificarClave()">Verificar Clave</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
    <?php include_once "../gui/footer.php"; ?>
</body>

</html>
<script>
    function verificarClave() {

        let clave = $("#clave").val();
        let id = $("#idUbicacion").val();
alert(clave);
        $.ajax({
            type: 'POST',
            url: 'Ubicacion.VerificarClave.php',
            data: {
                administrador: clave,
                id: id
            },
            dataType: 'json',
            success: function(data) {
                if (data['data']['clave'] == "valida") {
                    window.location.href = "Ubicacion.Editar.php?id=" + $("#idUbicacion").val();

                } else {
                    document.getElementById("invalido").innerHTML = "¡Clave incorrecta!";
                }
            }
        });
    }

    function enviaID(id) {
        $('#idUbicacion').val(id);
       alert(id);
        $('#modalClave').on('shown.bs.modal', function() {
            $('#clave').trigger('focus');
        })

    }
</script>