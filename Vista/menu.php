<?php include_once __DIR__ . '/../Cruda/Core.Init.php'; ?>
<html lang="es">

<head>
    <?php include_once __DIR__ . '/../lib/includesCss.php'; ?>
    <?php include_once __DIR__ . '/../lib/includesJs.php'; ?>
    <title><?= Cruda\Constantes::NOMBRE_SISTEMA; ?> - Portada</title>
</head>

<body>
    <?php include_once __DIR__ . '/../gui/navbar.php';
    $mapperDistrito = new \Mappers\Distrito();
    $objetoDistrito = new \Modelo\Distrito($mapperDistrito->findById($_SESSION['distrito']));
    $id_distirto_contrario = Cruda\Constantes::DISTRITO_RIO_GALLEGOS;
    if ($_SESSION['distrito'] == Cruda\Constantes::DISTRITO_RIO_GALLEGOS)
        $id_distirto_contrario = Cruda\Constantes::DISTRITO_SEDE_CENTRA;
    $objetoDistritoContrario = new \Modelo\Distrito($mapperDistrito->findById($id_distirto_contrario));
    ?>

    <div class="jumbo-pic text-white">
        <h1 class="jumbotron-titulo">¡Hola, <?php echo $_SESSION['nombre_completo'] ?>!</h1>
        <h3 class="jumbotron-subtitulo">Usted est&aacute; en el sistema de Dep&oacute;sitos</h3>
        <h3 class="jumbotron-subtitulo" id="sistema-distrito">Distrito: <?php echo $objetoDistrito->getDescripcion(); ?>.</h3>
        <?php if (\Cruda\SessionManager::checkPermiso(\Cruda\Permisos::CAMBIO_DE_DISTRITO_RG_SC)) { ?>
            <button id="boton-cambio-distrito" class="btn btn-secondary" onclick="CambiarDistrito();">
                <i class="bi bi-arrow-clockwise"></i>
                Cambiar a <?php echo $objetoDistritoContrario->getDescripcion(); ?>
            </button>
        <?php } ?>
        <div>
            <img class="logo-santacruz" src="../lib/img/logo_santacruz.png" alt="">
        </div>
        <div>
            <img class="logo-vialidad a" src="../lib/img/logo_vialidad.png" alt="">
        </div>
    </div>
    <br />
    <?php include './menu.jumbo.php' ?>
    <br />
    <?php include_once __DIR__ . '/../gui/footer.php'; ?>
</body>

</html>