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
            <div class="row">
                <div class="col-12">
                    <div class="card ">
                        <div class="card-header">
                            <h5 class="card-title">
                                <i class="oi oi-home"> </i> Bienvenida</h5>
                        </div>
                        <div class="card-body">
                            <p>Para buscar la/s mesa/s que desea averiguar, ingrese el nombre de la carrera, el nombre de la asignatura y/o el apellido del Docente en el campo <b>Buscar</b>.</p>
                            <p>Opciones:</p>
                            <script>var columnasSinSort = [5];</script>
                            <script src="../gui/tablaSort.js"></script>
                            <table id="csvtable" class="table table-striped table-hover table-bordered table-responsive-lg btn-lg">
                                <!--<thead class="thead-light">-->
                                <thead>
                                    <tr class="bg-success text-white">
                                        <th>Carrera / Asignatura</th>
                                        <th>Presidente</th> 
                                        <th>Vocales</th> 
                                        <th>Suplentes</th> 
                                        <th>1er Llamado</th>
                                        <th>2do Llamado</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $Filas[] = array("AdeS", "BD", "Walter Altamirano", "Bianchiotti F", "dos Santos", "Gonzalez", "", "", "02/05", "16:00", "", ""); ?>
                                    <?php $Filas[] = array("AdeS", "BD", "Walter Altamirano", "Bianchiotti F", "dos Santos", "Gonzalez", "", "", "3-may", "17:00", "", ""); ?>
                                    <?php $Filas[] = array("AdeS", "BD", "Walter Altamirano", "Bianchiotti F", "dos Santos", "Gonzalez", "", "", "4-may", "18:00", "", ""); ?>
                                    <?php $Filas[] = array("AdeS", "BD", "Walter Altamirano", "Bianchiotti F", "dos Santos", "Gonzalez", "", "", "5-may", "16:00", "", ""); ?>
                                    <?php $Filas[] = array("AdeS", "BD", "Walter Altamirano", "Bianchiotti F", "dos Santos", "Gonzalez", "", "", "23-abr", "16:00", "", ""); ?>
                                    <?php $Filas[] = array("AdeS", "BD", "Walter Altamirano", "Bianchiotti F", "dos Santos", "Gonzalez", "", "", "23-abr", "17:00", "", ""); ?>
                                    <?php $Filas[] = array("AdeS", "BD", "Walter Altamirano", "Bianchiotti F", "dos Santos", "Gonzalez", "", "", "23-abr", "18:00", "", ""); ?>
                                    <?php $Filas[] = array("AdeS", "BD", "Walter Altamirano", "Bianchiotti F", "dos Santos", "Gonzalez", "", "", "23-abr", "16:00", "", ""); ?>
                                    <?php $Filas[] = array("AdeS", "BDD", "Altamirano", "Bianchiotti Franco", "dossSantos", "González", "", "", "24-abr",  "", "23-abr", "16:00"); ?>
                                    <?php $Filas[] = array("Licenciatura en Sistemas", "BDD", "Altamirano", "Bianchiotti Franco", "dossSantos", "", "", "González", "21/04", "Hora a definir", "23-abr", "16:00"); ?>
                                    <?php $Filas[] = array("Enfermeria", "BDD", "Ojeda S", "Altamirano G", "dossSantos", "", "González", "", "19/04/2022", "15:00", "22-abr", "16:00"); ?>
                                    <?php $Filas[] = array("AdeS", "BDD", "Altamirano", "Bianchiotti Franco", "dossSantos", "", "González", "", "24 de Marzo", "23-abr", "16:00", "", ""); ?>
                                    <?php $Filas[] = array("Licenciatura en Sistemas", "BDD", "Altamirano", "Bianchiotti Franco", "dossSantos", "", "", "González", "21/04", "Hora a definir", "23-abr", "16:00"); ?>
                                    <?php $Filas[] = array("Enfermeria", "BDD", "Ojeda S", "Altamirano G", "dossSantos", "", "González", "", "19/04/2022", "15:00", "23-abr", "16:00"); ?>
                                    <?php $Filas[] = array("AdeS", "BDD", "Altamirano", "Bianchiotti Franco", "dossSantos", "", "González", "", "24 de Marzo", "23-abr", "16:00", "", ""); ?>
                                    <?php $Filas[] = array("Licenciatura en Sistemas", "BDD", "Altamirano", "Bianchiotti Franco", "dossSantos", "", "", "González", "21/04", "Hora a definir", "23-abr", "16:00"); ?>
                                    <?php $Filas[] = array("Enfermeria", "BDD", "Ojeda S", "Altamirano G", "dossSantos", "", "González", "", "19/04/2022", "15:00", "23-abr", "16:00"); ?>
                                    <?php $Filas[] = array("AdeS", "BDD", "Altamirano", "Bianchiotti Franco", "dossSantos", "", "González", "", "24 de Marzo", "23-abr", "16:00", "", ""); ?>
                                    <?php $Filas[] = array("Licenciatura en Sistemas", "BDD", "Altamirano", "Bianchiotti Franco", "dossSantos", "", "", "González", "21/04", "Hora a definir", "23-abr", "16:00"); ?>
                                    <?php $Filas[] = array("Enfermeria", "BDD", "Ojeda S", "Altamirano G", "dossSantos", "", "González", "", "19/04/2022", "15:00", "23-abr", "16:00"); ?>
                                    <?php foreach ($Filas as $Fila) { ?>
                                        <tr>
                                            <td><?= $Fila[0] . " / <br />" . $Fila[1]; ?></td>
                                            <td><?= $Fila[2]; ?></td>
                                            <td><?= $Fila[3] . " / <br />" . $Fila[4]; ?></td>
                                            <td><?= $Fila[5] . " / <br />" . $Fila[6] . " / <br />" . $Fila[7]; ?></td>
                                            <td><?= $Fila[8] . " / <br /> " . $Fila[9]; ?></td>
                                            <td><?= $Fila[10] . "<br /> " . $Fila[11]; ?></td>
                                        </tr>
                                    <?php } ?>

                                </tbody>
                            </table>           
                        </div>
                        <div class="card-footer text-center">
                            <p><i class="oi oi-info"> </i> Turno Actual : Marzo de 2022. <i class="oi oi-calendar"> </i> Ultima actualizaci&oacute;n: 04/05/2002. <i class="oi oi-warning"></i> Datos sujetos a modificaci&oacute;n sin aviso previo. Secretar&iacute;a Acad&eacute;mica UNPA / UARG.</p>
                            <p><a href="login.php">Acceso Restringido Secretar&iacute;a Acad&eacute;mica</a></p>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </body>
</html>