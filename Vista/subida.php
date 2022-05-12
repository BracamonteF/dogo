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
                <div class="row">
                    <div class="col-lg-9 col-sm-12">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title"><i class="oi oi-data-transfer-upload"> </i> Subir Mesas</h5>
                            </div>
                            <div class="card-body">
                                <p>Elija el turno, departamento y archivo que desea subir.</p>
                                <p>Recuerde que el archivo debe estar en formato CSV.</p>
                                <div class="form-row">
                                    <div class="form-group col-md-4">
                                        <label for="turno">Turno</label>
                                        <select name="turno" id="turno" class="form-control" required="">
                                            <option value="">Elija el Turno correspondiente</option>
                                            <?php foreach (Constantes::TURNOS_MESAS as $idTurno => $mesesTurno) { ?>
                                                <option value="<?= $idTurno ?>"><?= $mesesTurno ?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="departament">Departamento</label>
                                        <select name="departamento" id="departamento" class="form-control" required="">
                                            <option value="">Elija el Departamento correspondiente</option>
                                            <?php foreach (Constantes::DEPARTAMENTOS as $departamento) { ?>
                                                <option value="<?= $departamento ?>"><?= $departamento ?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="csvfile">Archivo</label>
                                        <input type="file" name="csvfile" id="csvfile" accept=".csv" required="" class="form-control" />
                                    </div>
                                </div>
                                <!--
                                <p>Turno: 
                                    <select name="turno">
                                <?php foreach (Constantes::TURNOS_MESAS as $idTurno => $mesesTurno) { ?>
                                                <option value="<?= $idTurno ?>"><?= $mesesTurno ?></option>
                                <?php } ?>
                                    </select>
                                </p><p>
                                    <select name="turno">
                                <?php foreach (Constantes::TURNOS_MESAS as $idTurno => $mesesTurno) { ?>
                                                <option value="<?= $idTurno ?>"><?= $mesesTurno ?></option>
                                <?php } ?>
                                    </select>
                                </p>
                                <p></p>
                                <p>Elija el archivo que desea subir. Luego, siga los pasos a continuaci&oacute;n.</p>
                                <p>Recuerde que el archivo debe estar en formato CSV.</p>
                                <input type="file" name="csvfile" id="csvfile" accept=".csv" required="" />  <br />
                                <!--<input type="button" id="viewfile" value="Previsualizar" />-->  
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-12">
                        <?php include_once './bloque.usuario.php'; ?>
                    </div>
                </div>

                <br />

                <div class="row" id="rowPreview">
                    <div class="col-lg-9 col-sm-12">
                        <div class="card border-success">
                            <div class="card-header bg-dark">
                                <h3 class="card-title text-warning">Paso 1. Vista Previa</h3>
                            </div>
                            <div class="card-body">                            
                                <p>A continuaci&oacute;n obtendr&aacute; una vista previa del archivo. Corrobore que la tabla se vea correctamente.</p>
                                <table id="csvtable" class="table table-striped table-hover table-responsive">  
                                    <tbody></tbody>  
                                </table>
                                <!--<input type="button" class="btn btn-outline-success btn-lg" value="Ir al Siguiente Paso" onclick="paso2();" />-->
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-sm-12">
                        <div class="card border-success">
                            <div class="card-header bg-dark text-warning">
                                <!--<h3 class="card-title">Paso 2. Selecci&oacute;n de Campos</h3>-->
                                <h3 class="card-title">Paso 2. Selecci&oacute;n de Campos</h3>
                            </div>
                            <div class="card-body">
                                <p>Por favor elija la columna para cada campo.</p>
                                <table id="tablaSelectPreview" class="table table-striped table-hover table-responsive table-responsive-lg">
                                    <thead>
                                        <tr>
                                            <th>Campo del Sistema</th>
                                            <th>Columna del CSV correspondiente</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <th>Carrera</th>
                                            <td><select name="selectCarrera" id="selectCarrera" class="selectPreview" required /></td>
                                        </tr>
                                        <tr>
                                            <th>Asignatura</th>
                                            <td><select name="selectAsignatura" id="selectAsignatura" class="selectPreview" required /></td>
                                        </tr>
                                        <tr>
                                            <th>Presidente</th>
                                            <td><select name="selectPresidente" id="selectPresidente" class="selectPreview" required /></td>
                                        </tr>
                                        <tr>
                                            <th>Vocal 1</th>
                                            <td><select name="selectVocal1" id="selectVocal1" class="selectPreview" required /></td>
                                        </tr>
                                        <tr>
                                            <th>Vocal 2</th>
                                            <td><select name="selectVocal2" id="selectVocal2" class="selectPreview" required /></td>
                                        </tr>
                                        <tr>
                                            <th>Suplente 1</th>
                                            <td><select name="selectSuplente1" id="selectSuplente1" class="selectPreview" required /></td>
                                        </tr>
                                        <tr>
                                            <th>Suplente 2</th>
                                            <td><select name="selectSuplente2" id="selectSuplente2" class="selectPreview" required /></td>
                                        </tr>
                                        <tr>
                                            <th>Suplente 3</th>
                                            <td><select name="selectSuplente3" id="selectSuplente3" class="selectPreview" required /></td>
                                        </tr>
                                        <tr>
                                            <th>1er Llamado Fecha</th>
                                            <td><select name="selectFecha1" id="selectFecha1" class="selectPreview" required /></td>
                                        </tr>
                                        <tr>
                                            <th>1er Llamado Hora</th>
                                            <td><select name="selectHora1" id="selectHora1" class="selectPreview" required /></td>
                                        </tr>
                                        <tr>
                                            <th>2do Llamado Fecha</th>
                                            <td><select name="selectFecha2" id="selectFecha2" class="selectPreview" /></td>
                                        </tr>
                                        <tr>
                                            <th>2do Llamado Hora</th>
                                            <td><select name="selectHora2" id="selectHora2" class="selectPreview" /></td>
                                        </tr>
                                    </tbody>
                                </table>
                                <input type="hidden" name="delimitador" id="delimitador" />
                                <input type="submit" class="btn btn-success btn-lg btn-block" value="CONFIRMAR ENV&Iacute;O" />
                                <!--<input type="button" class="btn btn-outline-danger" value="Volver a Inicio" onclick="paso1();" />-->
                            </div>
                        </div>
                    </div>
                </div>
                <script type="text/javascript">$('#rowPreview').hide();</script>
            </div>
        </form>
    </body>
</html>