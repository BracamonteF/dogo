<?php include_once __DIR__ . '/../Cruda/Core.Init.php'; ?>
<html lang="es">

<head>
    <?php include_once __DIR__ . '/../lib/includesCss.php'; ?>
    <?php include_once __DIR__ . '/../lib/includesJs.php'; ?>
    <title><?= Cruda\Constantes::NOMBRE_SISTEMA; ?> - Portada</title>
</head>

<body>
    <?php
    $enElMenu = True;
    $mapperDistrito = new \Mappers\Distrito();
    $objetoDistrito = new \Modelo\Distrito($mapperDistrito->findById($_SESSION['distrito']));
    $id_distirto_contrario = Cruda\Constantes::DISTRITO_SEDE_CENTRA;
    $claseJumbo = "jumbo-distrito";
    if ($_SESSION['distrito'] == Cruda\Constantes::DISTRITO_SEDE_CENTRA) {
        $id_distirto_contrario = Cruda\Constantes::DISTRITO_RIO_GALLEGOS;
        $claseJumbo = "jumbo-sede";
    }
    $objetoDistritoContrario = new \Modelo\Distrito($mapperDistrito->findById($id_distirto_contrario));
    $DistritoDesc = $objetoDistrito->getDescripcion();
    $DistritoContrarioDesc = $objetoDistritoContrario->getDescripcion();
    $PermisoCargarEntradas = (\Cruda\SessionManager::checkPermiso(\Cruda\Permisos::CARGAR_ENTRADAS));
    $PermisoCargarSalidas = (\Cruda\SessionManager::checkPermiso(\Cruda\Permisos::CARGAR_SALIDAS));
    $PermisoNomenclador = (\Cruda\SessionManager::checkPermiso(\Cruda\Permisos::ABM_NOMENCLADOR));
    $PermisoProveedoeres = (\Cruda\SessionManager::checkPermiso(\Cruda\Permisos::ABM_PROVEEDORES));
    $PermisoTiposDeComprobante = (\Cruda\SessionManager::checkPermiso(\Cruda\Permisos::ABM_TIPOS_DE_COMPROBANTE));
    $PermisoUnidadMedida = (\Cruda\SessionManager::checkPermiso(\Cruda\Permisos::ABM_UNIDAD_DE_MEDIDA));



    include_once __DIR__ . '/../gui/navbar.php';
    ?>

    <div id="jumbo" class="jumbotron p-0 jumbo-pic jumbotron-fluid text-white <?php echo $claseJumbo ?>">
        <div id="contenedor" class="container">
            <h1 class="display-4 jumbotron-titulo">¡Hola, <?php echo $_SESSION['nombre_completo'] ?>!</h1>
            <p class="lead">Usted est&aacute; en el sistema de Dep&oacute;sitos</p>
            <?php if ($DistritoDesc == "Sede Central") { ?>
                <p class="lead" id="sistema-distrito">
                <h3 id="ubicacion">Sede Central</h3>
                </p>
            <?php } else { ?>
                <p class="lead" id="sistema-distrito">
                <h3 id="ubicacion">Distrito <?php echo $DistritoDesc; ?></h3>
                </p>
            <?php } ?>
            <!--
            El viejo botón de cambio de distrito:     
            <?php if (\Cruda\SessionManager::checkPermiso(\Cruda\Permisos::CAMBIO_DE_DISTRITO_RG_SC)) { ?>
                <button id="boton-cambio-distrito" class="btn btn-secondary" onclick="CambiarDistrito();">
                    <i class="bi bi-arrow-clockwise"></i>
                    Cambiar a <?php echo $objetoDistritoContrario->getDescripcion(); ?>
                </button>
            <?php } ?>
            -->
            <div>
                <img class="logo-santacruz" src="../lib/img/logo_santacruz.png" alt="">
            </div>
            <div>
                <img class="logo-vialidad a" src="../lib/img/logo_vialidad.png" alt="">
            </div>
        </div>
    </div>


    <?php include './menu.jumbo.php' ?>
    <br />
    <?php include_once __DIR__ . '/../gui/footer.php'; ?>
</body>

</html>