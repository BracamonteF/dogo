<?php
include_once __DIR__ . '/../Cruda/Core.Init.php';
\Cruda\SessionManager::checkPermisoRedirect(\Cruda\Permisos::CARGAR_ENTRADAS);

?>

<html lang="es">

<head>
    <?php include_once '../lib/includesCss.php'; ?>
    <?php include_once '../lib/includesJs.php'; ?>
    <?php include_once '../lib/includeComboboxJQueryUI.php' ?>
    <script type="text/javascript" src="../gui/Movimiento.Articulos.Transito.js"></script>
    <script type="text/javascript" src="../gui/Transito.VerificaComprobante.js"></script>

    <title><?= Cruda\Constantes::NOMBRE_SISTEMA; ?> - Ingreso de Elementos</title>

</head>

<body>
    <?php include_once '../gui/navbar.php'; ?>
    <div class="container-fluid">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">
                    <i class="oi oi-plus"> </i> Ingreso de Elementos
                </h5>
            </div>
            <div class="card-body">
                <h5><b>1. Datos del Comprobante</b></h5>
                <form action="Transito.Agregar.Procesar.php" method="post">
                    <?php include_once 'Transito.Formulario.php'; ?>
                </form>
            </div>
        </div>
    </div>
    <script>
        //$('#tablaArticulos').hide();
        $('#error_comprobante').hide();

        let previousValue = null;

        // Almacenar el valor previo cuando el select gana el foco
        $("#fk_entrada_transito").focus(function() {
            previousValue = $(this).val(); // Captura el valor antes del cambio
        });

        // Al cambiar de entrada en transito en el select se borran los articulos de la entrada actual
        $("#fk_entrada_transito").change(function() {

            if (!listaVacia()) {
                limpiarLineas(); 
                previousValue = $(this).val();
            }
            $(this).val(previousValue);
        });
    </script>

    <?php include_once "../gui/footer.php"; ?>

</body>

</html>