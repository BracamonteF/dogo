<?php
include_once __DIR__ . '/../Cruda/Core.Init.php';
\Cruda\SessionManager::checkPermisosGeneralyEspecificoRedirect(\Cruda\Permisos::VER_SALIDAS, \Cruda\Permisos::EDITAR_SALIDAS);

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
    <?php if (\Cruda\SessionManager::checkPermiso(\Cruda\Permisos::EDITAR_SALIDAS)) { ?>
        <script type="text/javascript" src="../gui/tablaSubfilasSalida.js"></script>
    <?php } else { ?>
        <script type="text/javascript" src="../gui/tablaSubfilasSalidaSinEditar.js"></script>
    <?php } ?>
    <title><?= Cruda\Constantes::NOMBRE_SISTEMA; ?> - Salidas</title>
</head>

<body>
    <script>
        var idObjeto = 0;

        function cambiaHrefBottonEliminar(idObjetoAEliminar) {
            $("#enlaceEliminar").attr("href", "Salida.Eliminar.php?id=" + idObjetoAEliminar);
        }
    </script>
    <?php include_once '../gui/navbar.php'; ?>
    <div class="container-fluid">
        <div class="card ">
            <div class="card-header">
                <h5 class="card-title">
                    <i class="oi oi-list"> </i> Panel de Control - Salidas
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
                            <th class="exporta">Nº</th>
                            <th class="exporta">Fecha Salida</th>
                            <th class="exporta" style="width: 25%">Destinatario
                                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                            </th>
                            <th class="exporta">Tipo Comprobante</th>
                            <!-- <th class="exporta">Nº Comprobante</th>-->
                            <th class="exporta">Total Comprobante</th>
                            <?php if (\Cruda\SessionManager::checkPermiso(\Cruda\Permisos::EDITAR_ENTRADAS)) { ?>
                                <th style="text-align: center; width: 13%">Opciones</th>
                            <?php } ?>
                        </tr>
                    </thead>
                </table>
                <?php include_once "Clave.Administrador.Modal.php"; ?>
            </div>
        </div>
    </div>
    <?php include_once "../gui/footer.php"; ?>

</body>
</html>

<script type="text/javascript" src="../gui/genericoVerificarClaveAdministrador.js"></script>

<script>
    function verificarClave() {

        let clave = $("#clave").val();
        let id = $("#idElemento").val();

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
                        window.location.href = "Salida.Eliminar.php?id=" + $("#idElemento").val();
                    } else {
                        switch (id) {
                            case '5':
                                window.location.href = "SalidaBienes.Editar.php?id=" + $("#idElemento").val();
                                break;
                            case '6':
                                window.location.href = "OrdenDeTrabajo.Editar.php?id=" + $("#idElemento").val();
                                break;
                            case '7':
                                window.location.href = "SalidaCombustible.Editar.php?id=" + $("#idElemento").val();
                                break;
                        }
                    }

                } else {
                    document.getElementById("invalido").innerHTML = "¡Clave incorrecta!";
                }
            }
        });
    }
</script>