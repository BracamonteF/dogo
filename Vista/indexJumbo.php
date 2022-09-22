<?php
include_once '../vendor/autoload.php';
?>

<html>

<head>
    <?php include_once '../lib/includesCss.php'; ?>
    <?php include_once '../lib/includesJs.php'; ?>
    <?php include_once '../lib/Constantes.Class.php'; ?>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css">
    <title><?= Constantes::NOMBRE_SISTEMA; ?> - Cuentas</title>
</head>

<body>
    <?php include_once '../gui/navbar.php'; ?>

    <div class="jumbotron bg-warning">
        <div class="row">
            <div class="col-9">
                <h1 class="display-4"><i class="bi-check-square"></i> Bienvenidos a la Intranet Vial</h1>
                <p class="lead">M&oacute;dulo de Dep&oacute;sitos Online - Gesti&oacute;n y Operativo (D.O.G.O.)</p>
            </div>
            <div class="col-3">
                <div class="card">
                    <div class="card-header">
                        <h5><i class="bi bi-person"> </i> Inform&aacute;tica AGVP</h5>
                    </div>
                    <div class="card-body">
                        <p><i class="bi bi-geo-alt"> </i> R&iacute;o Gallegos</p>
                    </div>
                </div>
            </div>
        </div>
        <!-- <p>It uses utility classes for typography and spacing to space content out within the larger container.</p> -->
        <!-- <p class="lead"> -->
        <!-- <a class="btn btn-primary btn-lg" href="#" role="button">Learn more</a> -->
        <!-- </p> -->
    </div>



    <!-- </div> -->

    <?php // include_once './indexJumboIncludeAppmenu1.php' 
    ?>
    <?php include './indexJumboIncludeAppmenu2.php' ?>
    <br />
    <?php include_once '../gui/footer.php'; ?>
</body>

</html>