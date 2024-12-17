<?php
include_once __DIR__ . '/../Cruda/Core.Init.php';
\Cruda\SessionManager::checkPermisoRedirect(\Cruda\Permisos::CARGAR_SALIDAS);
?>

<html lang="es">

<head>
    <?php include_once '../lib/includesCss.php'; ?>
    <?php include_once '../lib/includesJs.php'; ?>
    <?php include_once '../lib/includeComboboxJQueryUI.php' ?>
    <script type="text/javascript" src="../gui/MovimientoSalida.SubformularioDetalle.js"></script>
    <script type="text/javascript" src="../gui/Salida.VerificarComprobante.js"></script>

    <!--<script type="text/javascript" src="../gui/MovimientoSalida.FiltrarDestino.js"></script>-->
    <!--<script type="text/javascript" src="../gui/Entrada.VerificaComprobante.js"></script> -->

    <title><?= Cruda\Constantes::NOMBRE_SISTEMA; ?> - Salida de Elementos</title>
    <style>
        .custom-combobox-input[disabled] {
            background-color: #f0f0f0;
            cursor: not-allowed;
        }

        input[readonly],
        textarea[readonly],
        select[readonly] {
            pointer-events: none;
        }

        a[aria-disabled="true"] {
            color: gray;
            cursor: not-allowed;
            text-decoration: none;
            pointer-events: none;
        }
    </style>
</head>

<body>
    <?php include_once '../gui/navbar.php'; ?>
    <div class="container-fluid">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">
                    <i class="bi bi-arrow-left-right"> </i> Movimiento de Bienes
                </h5>
            </div>
            <div class="card-body">
                <!--<p class="alert alert-danger">
                    <b> -- IMPORTANTE, MUY IMPORTANTE : -- </b><br />
                    Se parte de la idea de que NO HAY n&uacute;meros de Solicitud iguales hechas por diferentes &aacute;reas. <br />
                    Es FUNDAMENTAL corroborar esto con Valeria CUANTO ANTES. <br />
                    Si hay distintas solicitudes con el mismo n&uacute;mero, para el To-Do CERO se debe chequear por la combinaci&oacute;n / clave UNIQUE (Ej.: anio + num + solicitante).
                </p>-->
                <h5>Informaci&oacute;n sobre la Solicitud</h5>
                <form action="SalidaBienes.Agregar.Procesar.php" method="post">
                    <?php include_once 'SalidaBienes.Formulario.php'; ?>
                </form>
            </div>
        </div>
    </div>
    <script>
        $('#tablaArticulos').hide();
        $('#error_comprobante').hide();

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

        function imprimirUbicaciones() {

            const contenidoModal = document.querySelector('#tblResumen').innerHTML;

            const ventanaImpresion = window.open('', '_blank');

            ventanaImpresion.document.write('<html><head><title>Impresión</title>');

            // Cargar estilos 
            ventanaImpresion.document.write('<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">');
            ventanaImpresion.document.write('<link rel="stylesheet" href="../lib/imprimirUbicacion.css">');

            ventanaImpresion.document.write('</head><body><table class="table table-striped table-hover table-responsive table-sm btn-lg">');
            ventanaImpresion.document.write(contenidoModal);
            ventanaImpresion.document.write('</table></body></html>');

            ventanaImpresion.document.close();

            ventanaImpresion.addEventListener('afterprint', function() {
                ventanaImpresion.close();
            });

            ventanaImpresion.onload = function() {
                ventanaImpresion.print();
            }
        }


        function visibilidadTransportista() {
            // Obtener el estado del switch
            var enTransito = document.getElementById('transito').checked;

            // Obtener el select de tipo comprobante
            var tipoComprobante = document.getElementById('fk_tipo_comprobante');

            //Obtener el input de transportista 
            var transportista = document.getElementById('transportista');

            //Obtener el select de transportista
            var select_transportista = document.getElementById('combobox3');

            //Obtener el boton de transportista 
            var btntransportista = document.getElementById('btntransportista');

            // Buscar la opción "Movimiento de Bienes"
            var opciones = tipoComprobante.getElementsByTagName('option');
            var movimientoBienesOption = null;

            // Buscar la opción "Movimiento de Bienes" en las opciones
            for (var i = 0; i < opciones.length; i++) {
                if (opciones[i].text === 'Movimiento de Bienes') {
                    movimientoBienesOption = opciones[i];
                    break;
                }
            }


            // Si está en tránsito, seleccionar "Movimiento de Bienes" y deshabilitar el select
            if (enTransito && movimientoBienesOption) {
                transportista.disabled = false;
                transportista.setAttribute('required', true);
                select_transportista.setAttribute('required', true);
                btntransportista.ariaDisabled = false;
                tipoComprobante.value = movimientoBienesOption.value; // Seleccionar "Movimiento de Bienes"
                tipoComprobante.setAttribute('readonly', true); // Hacer readonly (deshabilitar)
                comprobarComprobante();
            } else {
                transportista.disabled = true;
                transportista.removeAttribute('required');
                select_transportista.removeAttribute('required');
                transportista.value = "";
                btntransportista.ariaDisabled = true;
                tipoComprobante.removeAttribute('readonly'); // Habilitar para que se pueda cambiar
            }
        }

        // Ejecutar la función al cargar la página
        $(document).ready(function() {
            visibilidadTransportista(); // Ejecutar al inicio para establecer el estado correcto
        });

        function comprobarComprobante() {

            if ($('#fk_tipo_comprobante').val() === '5') {
                $('#numero_comprobante').val("");
                $('#label_numero_comprobante').hide();
                $('#numero_comprobante').hide();
                $("#tablaArticulos").show();
                asignarTipoComprobanteAsociado();
            } else {
                $('#label_numero_comprobante').show();
                $('#numero_comprobante').show();
                verificaDatosComprobante();
            }

        }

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