<?php
include_once __DIR__ . '/../Cruda/Core.Init.php';
\Cruda\SessionManager::checkPermisosGeneralyEspecificoRedirect(\Cruda\Permisos::VER_ENTRADAS, \Cruda\Permisos::EDITAR_ENTRADAS);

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
    <?php if (\Cruda\SessionManager::checkPermiso(\Cruda\Permisos::EDITAR_ENTRADAS)) { ?>
        <script type="text/javascript" src="../gui/tablaSubfilas.js"></script>
    <?php } else { ?>
        <script type="text/javascript" src="../gui/tablaSubfilasSinEditar.js"></script>
    <?php } ?>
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
                <input type="hidden" name="distrito" class="form-control" aria-describedby="emailHelp" value="<?= $_SESSION['distrito']; ?>" required>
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
                <?php if (\Cruda\SessionManager::checkPermiso(\Cruda\Permisos::EDITAR_ENTRADAS)) { ?>
                    <script>
                        var columnasSinSort = [1, 7];
                    </script>
                <?php } else { ?>
                    <script>
                        var columnasSinSort = [1, 6];
                    </script>
                <?php } ?>

                <table id="csvtable" class="table table-striped table-hover table-responsive-sm table-sm">
                    <thead>
                        <tr class="table-info">
                            <th class="exporta">Index</th>
                            <th style="width: 3%"></th>
                            <th class="exporta">Fecha Entrada</th>
                            <th>Autorizaci&oacute;n Ingreso</th>
                            <th class="exporta" style="width: 30%">Proveedor
                                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                            </th>
                            <th class="exporta">Comprobante</th>
                            <th class="exporta">Total Comprobante</th>
                            <?php if (\Cruda\SessionManager::checkPermiso(\Cruda\Permisos::EDITAR_ENTRADAS)) { ?>
                                <th style="text-align: center; width: 13%">Opciones</th>
                            <?php } ?>
                        </tr>
                    </thead>
                </table>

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
                                    <input type="hidden" name="idEntrada" id="idEntrada" class="form-control">
                                    <div>
                                        <label for="clave" class="form-label">Clave Administrador</label>
                                        <input type="password" name="clave" id="clave" class="form-control" required onload="this.focus()">
                                    </div>
                                    <span id="invalido" style="color:brown; font-size:small;"></span>
                                    </br>
                                    <button type="submit" class="btn btn-primary" onclick="verificarClave()">Verificar Clave</button>
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                                </form>
                            </div>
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
    $('#modalForm').submit(function(event) {
        event.preventDefault();
        verificarClave();
    });

    function verificarClave() {

        let clave = $("#clave").val();
        let id = $("#idEntrada").val();

        $.ajax({
            type: 'POST',
            url: 'Movimiento.VerificarClave.php',
            data: {
                administrador: clave,
                id: id
            },
            dataType: 'json',
            success: function(data) {
                if (data['data']['clave'] == "valida") {
                    let eliminar = $("#eliminar").val();
                    let id = data['data']['id'];

                    if (eliminar == 'true') {
                        window.location.href = "Entrada.Eliminar.php?id=" + $("#idEntrada").val();
                    } else {
                        window.location.href = "Entrada.Editar.php?id=" + $("#idEntrada").val();
                    }

                } else {
                    document.getElementById("invalido").innerHTML = "¡Clave incorrecta!";
                }
            }
        });
    }

    function enviaID(id, eliminar) {
        $('#idEntrada').val(id);
        $('#eliminar').val(eliminar);

        $('#modalClave').on('shown.bs.modal', function() {
            $('#clave').trigger('focus')
        })

    }
</script>