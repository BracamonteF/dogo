<?php
include_once '../vendor/autoload.php';

try {
    /* Paso 1      */
    // Alternativa estática para parsear el CSV.
    $csvAsArray = \Uargflow\HandlerCSV::parsearArchivo();

    // Alternativa Dinámica (instanciando objeto).
    //$Handler = new Uargflow\HandlerDinamico();
    //$csvAsArray = $Handler->parsearArchivo();

    /* Paso 2 - Crear Objetos  */
    /* 2.1. Carga de los Select Options */
    $arrayDatos["turno"] = $_POST['turno']; // preguntar ??????? - es el encabezado del csv ????
    $arrayDatos["departamento"] = $_POST['departamento'];

    /* 2.2. Creación de objetos y ejecución de setters */
    foreach ($csvAsArray as $numeroFila => $arrayFila) {
        $MesaExamen = new \Modelo\Mesa($arrayDatos);
        $MesaExamen->setCarrera($arrayFila[$_POST["selectCarrera"] - 1]);
        $MesaExamen->setAsignatura($arrayFila[$_POST["selectAsignatura"] - 1]);
        $MesaExamen->setDocente_presidente($arrayFila[$_POST["selectPresidente"] - 1]);
        $MesaExamen->setDocente_vocal1($arrayFila[$_POST["selectVocal1"] - 1]);
        $MesaExamen->setDocente_vocal2($arrayFila[$_POST["selectVocal2"] - 1]);
        $MesaExamen->setDocente_suplente1($arrayFila[$_POST["selectSuplente1"] - 1]);
        $MesaExamen->setDocente_suplente2($arrayFila[$_POST["selectSuplente2"] - 1]);
        $MesaExamen->setDocente_suplente3($arrayFila[$_POST["selectSuplente3"] - 1]);
        $MesaExamen->setLlamado1_fecha($arrayFila[$_POST["selectFecha1"] - 1]);
        $MesaExamen->setLlamado1_hora($arrayFila[$_POST["selectHora1"] - 1]);
        $MesaExamen->setLlamado2_fecha($arrayFila[$_POST["selectFecha2"] - 1]);
        $MesaExamen->setLlamado2_hora($arrayFila[$_POST["selectHora2"] - 1]);
        $MesasExamen[] = $MesaExamen;
    }

    /* Paso 3 - BD     */
    /* 3.1. Limpiar tabla */
    $MesaMappers = new \Mappers\Mesa();
    $MesaMappers->deleteAll($_POST['departamento']);

    /* 3.2. Incluir datos en la BD */
    foreach ($MesasExamen as $Mesa) {
        $MesaMappers->insert($Mesa);
    }
} catch (Exception $ex) {
    $mensajeError = true;
}


/*
 * 
 * El if y el header implementan el patrón de diseño PRG.
 * @see https://www.phptutorial.net/php-tutorial/php-prg/
 * @todo 11/05/2022 Ese redirect debería ser a un mensaje de confirmación, luego de que este script procese el archivo.
 * @internal NO se debe aplicar el uso de sesión para este caso, pues se procesan archivos grandes.
 * 
 */

//if ($_SERVER['REQUEST_METHOD'] === "POST") {
//    $csvAsArray = HandlerCSV::subirArchivo();
//    header("Location: {$_SERVER['REQUEST_URI']}", true, 303);
//}
?>
<?php include_once '../lib/ControlAcceso.class.php'; ?>
<html>
    <head>
        <?php include_once '../lib/includesCss.php'; ?>
        <?php include_once '../lib/includesJs.php'; ?>
        <?php include_once '../lib/Constantes.Class.php'; ?>
        <title>Subir Mesas</title>
        <script src="https://code.jquery.com/jquery-3.1.1.slim.min.js" integrity="sha256-/SIrNqv8h6QGKDuNoLGA4iret+kyesCkHGzVUUV0shc=" crossorigin="anonymous"></script>
        <script src="../lib/PapaParse-5.0.2/papaparse.min.js" type="text/javascript"></script>
        <script src="../gui/previewCSV.js" type="text/javascript"></script>
    </head>
    <body>
        <?php include_once '../gui/navbar.php'; ?>
        <form action="subida.procesar.php" method="post" enctype="multipart/form-data">
            <div class="container-fluid">
                <!--<div class="row">-->
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title"><i class="oi oi-data-transfer-upload"> </i> Subir Mesas</h5>
                    </div>
                    <div class="card-body">
                        <?php if (isset($mensajeError)) { ?>
                            <p class="alert alert-danger">Hubo un error</p>
                            <p>No fue posible realizar la operaci&oacute;n. Por favor, intente nuevamente. Si el problema persiste, contacte el administrador del sistema.</p>
                        <?php } ?>      
                        <?php if (!isset($mensajeError)) { ?>
                            <p class="alert alert-success">Operaci&oacute;n realizada con &eacute;xito.</p>
                            <p>Elija una de las opciones a continuaci&oacute;n.</p>
                        <?php } ?>
                    </div>
                    <div class="card-footer">
                        <p>Opciones:</p>
                        <p><a href="index.php"><input type="button"  class="btn btn-outline-danger" value="Salir" /></a></p>
                    </div>
                </div>
                <!--</div>-->
            </div>
        </form>
    </body>
</html>
