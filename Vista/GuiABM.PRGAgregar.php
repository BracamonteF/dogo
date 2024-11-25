<?php

include_once __DIR__ . '/../Cruda/Core.Init.php';

?>
<html lang="es">

<head>
    <?php include_once '../lib/includesCss.php'; ?>
    <?php include_once '../lib/includesJs.php'; ?>
    <title>
        <?= Cruda\Constantes::NOMBRE_SISTEMA; ?> Agregar Elemento
    </title>
</head>

<body>
    <?php include_once '../gui/navbar.php'; ?>
    <div class="container-fluid">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">
                    <i class="oi oi-plus"> </i> Agregar elemento
                </h5>
            </div>
            <div class="card-body">

                <?php
                /*  Escenario 1: Ya fue cargado anteriormente (Refresh). No vuelve a cargar.  */
                if ($_SESSION[Cruda\Constantes::ID_SISTEMA]['idObjetoPRG'] == \Cruda\BDMapper::PRG_OK) {
                ?>

                    <p class="alert alert-warning">Hubo un error</p>
                    <p>No es posible cargar dos veces el mismo elemento. Esto puede suceder por una actualizaci&oacute;n de
                        p&aacute;gina.</p>

                <?php
                } ?>

                <?php
                /* Escenario 2: Se cargó exitosamente. Se carga flag PRG_OK en sesion. */
                if (substr($_SESSION[Cruda\Constantes::ID_SISTEMA]['idObjetoPRG'], -6, 1) == "/") {
                    
                    $temporal = str_replace("'", "", $_SESSION[Cruda\Constantes::ID_SISTEMA]['idObjetoPRG']);
                    $movimientoBien = str_replace(",", "", $temporal);
                   
                    $_SESSION[Cruda\Constantes::ID_SISTEMA]['idObjetoPRG'] = \Cruda\BDMapper::PRG_OK;

                ?>
                    <p class="alert alert-success">Operaci&oacute;n realizada con &eacute;xito.</p>
                    <p>Los datos fueron cargados correctamente.</p>

                    <?php
                    if ($_GET['modelo'] === "SalidaBienes") {
                        $_SESSION[Cruda\Constantes::ID_SISTEMA]['MovimientoBien'] = $movimientoBien;
                    ?>
                        <p>
                        <h3>Movimiento de Bienes: <?php echo $movimientoBien ?></h3>
                        </p>
                        <a name="movimiento" id="movimiento" class="btn btn-success" href="../lib/generar_informe.php?tipo=5" onclick=""><i class="oi oi-print"> </i> Imprimir Movimieno de Bienes</a>

                <?php
                    }
                }
                ?>


                <?php
                if (is_int($_SESSION[Cruda\Constantes::ID_SISTEMA]['idObjetoPRG']) && $_SESSION[Cruda\Constantes::ID_SISTEMA]['idObjetoPRG'] >= 0) {
                    $autorizacionIngreso = $_SESSION[Cruda\Constantes::ID_SISTEMA]['idObjetoPRG'];
                    $_SESSION[Cruda\Constantes::ID_SISTEMA]['idObjetoPRG'] = \Cruda\BDMapper::PRG_OK;

                ?>

                    <p class="alert alert-success">Operaci&oacute;n realizada con &eacute;xito.</p>
                    <p>Los datos fueron cargados correctamente.</p>

                    <?php
                    if ($_GET['modelo'] === 'Entrada') {
                    ?>
                        <p>
                        <h3>Autorización de Ingreso: <?php echo $autorizacionIngreso ?></h3>
                        </p>
                        <!--<a name="autorizacion" id="autorizacion" class="btn btn-success" href="../lib/generar_informe.php?tipo=6" onclick=""><i class="oi oi-print"> </i> Imprimir Autorización de Ingreso</a>-->

                <?php
                    }
                }
                ?>

                <?php
                /*  Escenario 3: Error capturado por excepción.  */
                if ($_SESSION[Cruda\Constantes::ID_SISTEMA]['idObjetoPRG'] == \Cruda\BDMapper::PRG_ERROR) {
                ?>

                    <p class="alert alert-danger">Hubo un error</p>
                    <p>No fue posible cargar los datos en el sistema. Por favor, intente nuevamente. Si el problema
                        persiste, contacte el administrador del sistema.</p>

                <?php

                } ?>
            </div>
            <div class="card-footer">
                <p>Opciones:</p>
                <p>
                    <a id="Agregar_otro" href="<?= $_GET['modelo']; ?>.Agregar.php" class="btn btn-outline-success">
                        <i class="oi oi-plus"> </i> Agregar otro elemento
                    </a>
                    <?php if (isset($_GET['modelo']) && ($_GET['modelo'] === "SalidaBienes" || $_GET['modelo'] === "SalidaCombustible" || $_GET['modelo'] === "OrdenDeTrabajo")) { ?>
                        <a href="Salida.Todo.php" class="btn btn-outline-primary">
                            <i class="oi oi-list"> </i> Ir a Panel de Control
                        </a>
                    <?php } else { ?>
                        <a href="<?= $_GET['modelo']; ?>.Todo.php" class="btn btn-outline-primary">
                            <i class="oi oi-list"> </i> Ir a Panel de Control
                        </a>
                    <?php } ?>

                </p>
            </div>
        </div>
        <div class="row">&nbsp;</div>
    </div>

    <?php include_once '../gui/footer.php'; ?>
</body>

</html>
<script>
    $(document).ready(function() {
        $("#Agregar_otro").focus();
    });
</script>