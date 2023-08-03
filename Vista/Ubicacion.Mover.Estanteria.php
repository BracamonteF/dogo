<?php
include_once __DIR__ . '/../Cruda/Core.Init.php';

$Mapper = new \Mappers\DistritoArticulo();
$Array = $Mapper->findAll(" WHERE fk_distrito = " . $_SESSION['distrito']);
$Coleccion = new \Modelo\DistritoArticuloColeccion($Array);
$MapperArticulo = new \Mappers\Articulo();

?>
<html lang="es">

<head>
    <?php include_once '../lib/includesCss.php'; ?>
    <?php include_once '../lib/includesJs.php'; ?>
    <title><?= Cruda\Constantes::NOMBRE_SISTEMA; ?> - Mover Estanter&iacute;a</title>
</head>

<body>
    <?php include_once '../gui/navbar.php'; ?>
    <div class="container-fluid">
        <form action="Ubicacion.Mover.Estanteria.Procesar.php" method="post">
            <div class="card ">
                <div class="card-header">
                    <h5 class="card-title">
                        <i class="oi oi-list"> </i> Mover Estanter&iacute;a
                    </h5>
                </div>
                <div class="card-body">
                    <div class="form-row">
                        <h5>
                            <i class="bi bi-exclamation-lg"> </i> Importante
                        </h5>
                    </div>
                    <br>
                    <div class="form-row">
                        <p>
                            Si se cambió de zona alguna de las estanterias es preciso efectuar un <b>movimiento de estanteria</b>
                            en el sistema de manera tal que se actualice la ubicación de los artículos contenidos en ella.
                        </p>
                    </div>
                    <br>
                    <div class="form-row">
                        <h6>
                            <i class="bi bi-dot"> </i> Seleccione la zona en la que se encuetra actualmente la estantería.
                        </h6>
                    </div>

                    <div class="form-row">
                        <h6>
                            <i class="bi bi-dot"> </i> Seleccione la estantería que desea mover a una nueva zona.
                        </h6>
                    </div>

                    <div class="form-row">
                        <h6>
                            <i class="bi bi-dot"> </i> Seleccione la nueva zona en la que quedará ubicada la estantería.
                        </h6>
                    </div>

                    <div class="form-row">
                        <h6>
                            <i class="bi bi-dot"> </i> Presione confirmar.
                        </h6>
                    </div>
                    <hr>
                    <div class="form-row">
                        <div class="form-group col-md-4">
                            <label for="zonaActual">Zona Actual</label>
                            <select id="zonaActual" name="zonaActual" class="form-control" aria-describedby="zonaHelp" required>
                                <option <?php if (!isset($ObjetoCreado)) echo "selected" ?>></option>
                                <option value="A" <?php if (isset($ObjetoCreado) && ($ObjetoCreado->getZona() == "A")) echo "selected"; ?>>A</option>
                                <option value="B" <?php if (isset($ObjetoCreado) && ($ObjetoCreado->getZona() == "B")) echo "selected"; ?>>B</option>
                                <option value="C" <?php if (isset($ObjetoCreado) && ($ObjetoCreado->getZona() == "C")) echo "selected"; ?>>C</option>
                                <option value="D" <?php if (isset($ObjetoCreado) && ($ObjetoCreado->getZona() == "D")) echo "selected"; ?>>D</option>
                                <option value="E" <?php if (isset($ObjetoCreado) && ($ObjetoCreado->getZona() == "E")) echo "selected"; ?>>E</option>
                                <option value="F" <?php if (isset($ObjetoCreado) && ($ObjetoCreado->getZona() == "F")) echo "selected"; ?>>F</option>
                                <option value="G" <?php if (isset($ObjetoCreado) && ($ObjetoCreado->getZona() == "G")) echo "selected"; ?>>G</option>
                                <option value="H" <?php if (isset($ObjetoCreado) && ($ObjetoCreado->getZona() == "H")) echo "selected"; ?>>H</option>
                                <option value="I" <?php if (isset($ObjetoCreado) && ($ObjetoCreado->getZona() == "I")) echo "selected"; ?>>I</option>
                                <option value="J" <?php if (isset($ObjetoCreado) && ($ObjetoCreado->getZona() == "J")) echo "selected"; ?>>J</option>
                            </select>
                            <small aria-label="zonaHelp"><i class="bi bi-info text-primary"> </i>Seleccione ubicación actual</small>
                        </div>

                        <div class="form-group col-md-4">
                            <label for="estanteria">Estanter&iacute;a a mover</label>
                            <select id="estanteria" name="estanteria" class="form-control" aria-describedby="estanteriaHelp" required></select>
                            <small aria-label="zonaHelp"><i class="bi bi-info text-primary"> </i>Seleccione estantería a mover</small>
                        </div>
                        <div class="form-group col-md-4">
                            <label for="zonaNueva">Zona Nueva</label>
                            <select id="zonaNueva" name="zonaNueva" class="form-control" aria-describedby="zonaHelp" required>
                                <option <?php if (!isset($ObjetoCreado)) echo "selected" ?>></option>
                                <option value="A" <?php if (isset($ObjetoCreado) && ($ObjetoCreado->getZona() == "A")) echo "selected"; ?>>A</option>
                                <option value="B" <?php if (isset($ObjetoCreado) && ($ObjetoCreado->getZona() == "B")) echo "selected"; ?>>B</option>
                                <option value="C" <?php if (isset($ObjetoCreado) && ($ObjetoCreado->getZona() == "C")) echo "selected"; ?>>C</option>
                                <option value="D" <?php if (isset($ObjetoCreado) && ($ObjetoCreado->getZona() == "D")) echo "selected"; ?>>D</option>
                                <option value="E" <?php if (isset($ObjetoCreado) && ($ObjetoCreado->getZona() == "E")) echo "selected"; ?>>E</option>
                                <option value="F" <?php if (isset($ObjetoCreado) && ($ObjetoCreado->getZona() == "F")) echo "selected"; ?>>F</option>
                                <option value="G" <?php if (isset($ObjetoCreado) && ($ObjetoCreado->getZona() == "G")) echo "selected"; ?>>G</option>
                                <option value="H" <?php if (isset($ObjetoCreado) && ($ObjetoCreado->getZona() == "H")) echo "selected"; ?>>H</option>
                                <option value="I" <?php if (isset($ObjetoCreado) && ($ObjetoCreado->getZona() == "I")) echo "selected"; ?>>I</option>
                                <option value="J" <?php if (isset($ObjetoCreado) && ($ObjetoCreado->getZona() == "J")) echo "selected"; ?>>J</option>
                            </select>
                            <small aria-label="zonaHelp"><i class="bi bi-info text-primary"> </i>Seleccione nuevo destino</small>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <div class="form-row">
                        <input type="submit" class="btn btn-success" value="Confirmar" style="margin-right: 4; margin-left: 5;" />
                        <a href="Ubicacion.Todo.php" class="btn btn-outline-danger"><i class="oi oi-account-logout"> </i> Cancelar </a>
                    </div>
                </div>
            </div>
        </form>

    </div>
    <?php include_once "../gui/footer.php"; ?>
</body>

</html>

<script>
    $(document).ready(function() {
        $('#zonaActual').val(1);
        recargarLista();

        $('#zonaActual').change(function() {
            recargarLista();
        });
    })

    function recargarLista() {
        $.ajax({
            type: "POST",
            url: "Ubicacion.VerificarEstanterias.php",
            data: "zonaActual=" + $('#zonaActual').val(),
            dataType: 'json',
            success: function(r) {
                r.forEach(element => {
                    alert(element.estanteria);
                    $("#estanteria").html('<option value="' + element.estanteria + '">' + element.estanteria + '</option>');
                });

            }
        });
    }
</script>