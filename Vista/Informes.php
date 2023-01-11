<?php
include_once __DIR__ . '/../Cruda/Core.Init.php';
$ColeccionInformes = [
    [
        "id" => 1,
        "nombre" => "Articulos con stock"
    ],
    [
        "id" => 2,
        "nombre" => "Otro informe"
    ]
];
?>

<html>

<head>
    <?php include_once '../lib/includesCss.php'; ?>
    <?php include_once '../lib/includesJs.php'; ?>

    <title><?= Cruda\Constantes::NOMBRE_SISTEMA; ?> - Informes</title>
</head>

<body>
    <?php include_once '../gui/navbar.php'; ?>

    <div class="container-fluid">
        <div class="card ">
            <div class="card-header">
                <h5 class="card-title">
                    <i class="oi oi-list"> </i> Panel de Control - Informes
                </h5>
            </div>
            <div class="card-body">
                <form action="../lib/generar_informe.php?tipo=1" id="Informes" method="POST">
                    <div class="form-group col-md-12">
                        <label for="combobox">Informes</label>
                        <div class="ui-widget">
                            <select id="informes" name="informes" class="form-control" aria-describedby="emailHelp" required onchange="cambiarAction(this.value);">
                                <?php foreach ($ColeccionInformes as $Informe) { ?>
                                    <option value="../lib/generar_informe.php?tipo=<?= $Informe['id']; ?>"><?= $Informe['nombre']; ?></option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                    <input type="submit" class="btn btn-success" value="Generar" style="margin-left: 15;" />
                </form>
            </div>
        </div>
    </div>
    <?php include_once "../gui/footer.php"; ?>
</body>

<script>
    function cambiarAction(val) {
        $("#Informes").attr("action", val);
    }
</script>

</html>