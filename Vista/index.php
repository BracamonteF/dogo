<?php 
include_once '../vendor/autoload.php'; 
$Mapper = new \Mappers\Mesa();
$Mesas = $Mapper->findAll();
?>
<html>
    <head>
        <?php include_once '../lib/includesCss.php'; ?>
        <?php include_once '../lib/includesJs.php'; ?>
        <?php include_once '../lib/Constantes.Class.php'; ?>
        <title>Mesas de Examen UNPA/UARG</title>
        <!--<script src="https://code.jquery.com/jquery-3.1.1.slim.min.js" integrity="sha256-/SIrNqv8h6QGKDuNoLGA4iret+kyesCkHGzVUUV0shc=" crossorigin="anonymous"></script>-->
    </head>
    <body>
        <?php include_once '../gui/navbar.php'; ?>
        <div class="container-fluid">
            <div class="card ">
                <div class="card-header">
                    <h5 class="card-title">
                        <i class="oi oi-home"> </i> Bienvenida</h5>
                </div>
                <div class="card-body">
                    <!--<h5>Le damos la bienvenida al sistema de consulta en l&iacute;nea de las Mesas de Examen UNPA/UARG.</h5>-->
                    <!--<h5>Ingrese el nombre de la carrera, el nombre de la asignatura y/o el apellido del Docente en el campo <b>Buscar</b>.</h5>-->
                    <p class="lead">Le damos la bienvenida al sistema de consulta en l&iacute;nea de las Mesas de Examen UNPA/UARG.</p>
                    <p class="lead">Ingrese el nombre de la carrera, el nombre de la asignatura y/o el apellido del Docente en el campo <b>Buscar</b>.</p>
                    <script>var columnasSinSort = [5];</script>
                    <script src="../gui/tablaSort.js"></script>
                    <table id="csvtable" class="table table-striped table-hover table-bordered table-responsive-lg btn-lg">
                        <!--<thead class="thead-light">-->
                        <thead>
                            <tr class="bg-success text-white">
                                <th>Carrera</th>
                                <th>Asignatura</th>
                                <th>Presidente</th> 
                                <th>Vocales</th> 
                                <th>Suplentes</th> 
                                <th nowrap>1er Llamado</th>
                                <th nowrap>2do Llamado</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($Mesas as $Mesa) { ?>
                                <tr>
                                    <td><?= $Mesa->getCarrera(); ?></td>
                                    <td><?= $Mesa->getAsignatura(); ?></td>
                                    <td><?= $Mesa->getDocente_presidente(); ?></td>
                                    <td><?= $Mesa->getDocentesVocales(); ?></td>
                                    <td><?= $Mesa->getDocentesSuplentes(); ?></td>
                                    <td><?= $Mesa->getLlamado1_fecha() . " <br />" . $Mesa->getLlamado1_hora(); ?></td>
                                    <td><?= $Mesa->getLlamado2_fecha() . " <br />" . $Mesa->getLlamado2_hora(); ?></td>
                                </tr>
                            <?php } ?>

                        </tbody>
                    </table>           
                </div>
                <div class="card-footer text-center">
                    <?php $ParametrosSistema = new Modelo\ParametrosSistema(); ?>
                    <p><i class="oi oi-info"> </i> Turno Actual : <?= $ParametrosSistema->getTurno($Mesas[0]->getTurno()) ?>. <i class="oi oi-calendar"> </i> Ultima actualizaci&oacute;n: <?= $Mesa->getFechaCarga(); ?>. <i class="oi oi-warning"></i> Datos sujetos a modificaci&oacute;n sin aviso previo. Secretar&iacute;a Acad&eacute;mica UNPA / UARG.</p>
                    <p><a href="login.php">Acceso Restringido Secretar&iacute;a Acad&eacute;mica</a></p>
                </div>
            </div>
        </div>
    </body>
</html>
