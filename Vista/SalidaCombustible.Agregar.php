<?php
include_once __DIR__ . '/../Cruda/Core.Init.php';

// @todo 11/12/2022 Hacer los 2 Combobox a continuación. No usar AJAX, en principio no es data que deban manejar desde depósito.
// @todo 11/12/2022 Hacer buscador de Destinos SEGÚN DISTRITO. 
// @todo 11/12/2022 Hacer buscador de Solicitantes que incluya agentes / áreas según distrito, y otros Distritos.

//FALTATESSSSSS------------------------------------//////

// @todo 11/12/2022 Revisar cuales son los tipos de Comprobantes de Salida (qué documentos usan, Cisterna, Vale) de Combustible, crearlos en el ABM y recuperar valores de la BD Manualmente para el SELECT.
// -- NO MODIFICAR ABM TIPOS DE COMPROBANTE POR EL MOMENTO. A FUTURO SE PUEDE INCLUIR TIPO ADICIONAL (Entrada, Salida, E/S, Combustible) y modificar el ABM. NO ES PRIORITARIO.
// @todo 11/12/2022 Verificar si el comprobante ya ha sido cargado para evitar errores de tipeo. Para ello:
// -- Revisar ejemplo de búsqueda en Vista/Entrada.Agregar.php y gui/Entrada.VerificaComprobante.js
// -- Mantener el botón Submit desactivado caso la verificación falle, y mostrar un alert danger caso sea un comprobante inválido.
// -- CORROBORAR claves UNIQUE. Ej.: la numeración es única independiente del año o del distrito?
// 

?>

<html lang="es">

<head>
    <?php include_once '../lib/includesCss.php'; ?>
    <?php include_once '../lib/includesJs.php'; ?>
    <?php include_once '../lib/includeComboboxJQueryUI.php' ?>
    <script type="text/javascript" src="../gui/SalidaCombustible.VerificaComprobante.js"></script>
    <title><?= Cruda\Constantes::NOMBRE_SISTEMA; ?> - Salida de Combustible</title>

</head>

<body>
    <?php include_once '../gui/navbar.php'; ?>
    <div class="container-fluid">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">
                    <i class="bi bi-fuel-pump"> </i> Salida Combustible
                </h5>
            </div>
            <div class="card-body">
                <h5>Datos del Comprobante</h5>
                <form action="SalidaCombustible.Agregar.Procesar.php" method="post">
                    <?php include_once 'SalidaCombustible.Formulario.php'; ?>
                </form>
            </div>
        </div>
    </div>
    </div>
    <script>
        $('#error_comprobante').hide();

        function comprobarComprobante() {
            var fk_tipo_comprobante = $("#fk_tipo_comprobante").val();
            var numero_comprobante = $("#numero_comprobante").val();
            var fecha = new Date($("#fecha_movimiento").val()).getFullYear();

            var fk_tipo_comprobante_creado = $("#tipo_creado").val();
            var numero_comprobante_creado = $("#comprobante_creado").val();
            var fecha_creada = new Date($("#fecha_creada").val()).getFullYear();

            var tipos_igaules = (fk_tipo_comprobante == fk_tipo_comprobante_creado);
            var numeros_igaules = (numero_comprobante_creado == numero_comprobante);
            var fechas_igaules = (fecha == fecha_creada);

            if (!(tipos_igaules && numeros_igaules && fechas_igaules))
                verificaDatosComprobante();
            else {
                $('#error_comprobante').hide();
            }

        }
    </script>
    <?php include_once "../gui/footer.php"; ?>

</body>

</html>