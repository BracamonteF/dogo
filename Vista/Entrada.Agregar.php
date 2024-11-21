<?php
include_once __DIR__ . '/../Cruda/Core.Init.php';
\Cruda\SessionManager::checkPermisoRedirect(\Cruda\Permisos::CARGAR_ENTRADAS);

?>

<html lang="es">

<head>
    <?php include_once '../lib/includesCss.php'; ?>
    <?php include_once '../lib/includesJs.php'; ?>
    <?php include_once '../lib/includeComboboxJQueryUI.php' ?>
    <script type="text/javascript" src="../gui/Movimiento.SubformularioDetalle.js"></script>
    <script type="text/javascript" src="../gui/Entrada.VerificaComprobante.js"></script>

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
                <form action="Entrada.Agregar.Procesar.php" method="post">
                    <?php include_once 'Entrada.Formulario.php'; ?>
                </form>
            </div>
        </div>
    </div>
    <script>
        $('#tablaArticulos').hide();
        $('#error_comprobante').hide();

        function comprobarComprobante() {
            verificaDatosComprobante();
        }

        $(document).keydown(function(e) {
            if (e.keyCode === 107) {
                e.preventDefault();
                if (!$("#tablaArticulos").is(":hidden"))
                    $("#fk_articulo").focus();
            }
            if (e.key === '-') {
                // Obtener el nombre del elemento HTML activo
                const activeElementParent = document.activeElement.closest('[id^="formRow_"]');
                // Extraer el valor de x
                const regex = /formRow_(\d+)/;
                const match = activeElementParent.id.match(regex);

                if (match) {
                    const x = match[1];
                    removerLinea(x);
                    $("#fk_articulo").focus();
                }
            }
            if (e.keyCode === 9) {
                // Obtener el nombre del elemento HTML activo
                const activeElementParent = document.activeElement.id;
                if (!$("#tablaArticulos").is(":hidden")) {
                    if (activeElementParent.substring(0, 15) === "preciounitario_") {
                        e.preventDefault();
                        $("#guardar").focus();
                    }
                }
            }

        });

        let previousValue = null;

        // Almacenar el valor previo cuando el select gana el foco
        $("#fk_deposito").focus(function() {
            previousValue = $(this).val(); // Captura el valor antes del cambio
        });

        // Detectar el cambio y usar el valor previo
        $("#fk_deposito").change(function() {

            if (!listaVacia()) {
                let mensajeConfirmacion = "Se borraran los articulos ingresados hasta ahora, ¿Está seguro de continuar?"
                let confirmacion = window.confirm(mensajeConfirmacion);
                if (confirmacion) {
                    limpiarLineas(); // Ejecutar tu función
                    previousValue = $(this).val();
                }
                $(this).val(previousValue);
            }

        });
    </script>
    <?php include_once "../gui/footer.php"; ?>

</body>

</html>