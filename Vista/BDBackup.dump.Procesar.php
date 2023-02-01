<?php
include_once __DIR__ . '/../Cruda/Core.Init.php';
\Cruda\SessionManager::checkPermisoRedirect(\Cruda\PermisosSistema::SUPER_ADMIN);

if (count($_POST) > 0) {

    $handler = new \Cruda\BDBackupHandler();

    if ($_POST["opcion_bd"] == "dump") {
        if (isset($_POST["maindb"]))
            $handler->dumpBinario(\Cruda\BDConfig::SCHEMA);
        if (isset($_POST["logsdb"]))
            $handler->dumpBinario(\Cruda\BDConfig::SCHEMA_LOGS);
        if (isset($_POST["userdb"]))
            $handler->dumpBinario(\Cruda\BDConfig::SCHEMA_USUARIOS);
    }

    if ($_POST["opcion_bd"] == "restore") {
        if (isset($_POST["maindb"]))
            $handler->restoreBinario(\Cruda\BDConfig::SCHEMA);
        if (isset($_POST["logsdb"]))
            $handler->restoreBinario(\Cruda\BDConfig::SCHEMA_LOGS);
        if (isset($_POST["userdb"]))
            $handler->restoreBinario(\Cruda\BDConfig::SCHEMA_USUARIOS);
    }
}
?>
<html lang="es">

<head>
    <?php include_once '../lib/includesCss.php'; ?>
    <?php include_once '../lib/includesJs.php'; ?>
    <title><?= Cruda\Constantes::NOMBRE_SISTEMA; ?> - Articulos</title>
</head>

<body>
    <?php include_once '../gui/navbar.php'; ?>

    <div class="container-fluid">
        <div class="card">
            <div class="card-header">
                <h5><i class="oi oi-pencil"> </i> Editar Articulo</h5>
            </div>
            <div class="card-body">
                <p class="alert alert-success">Operaci&oacute;n realizada con &eacute;xito.</p>
                <?php if ($_POST["opcion_bd"] == "restore") { ?>
                    <p>Bases restaruradas correctamente.</p>
                <?php } ?>
                <?php if ($_POST["opcion_bd"] == "dump") { ?>
                    <p>Bases guardadas correctamente.</p>
                <?php } ?>

            </div>
            <div class="card-footer">
                <p>Opciones:</p>
                <p>
                    <a href="BDBackup.dump.php" class="btn btn-outline-primary">
                        <i class="oi oi-list"> </i> Ir a Panel de Control
                    </a>
                </p>
            </div>
        </div>
        <div class="row">&nbsp;</div>

    </div>
    <?php include_once "../gui/footer.php"; ?>
</body>

</html>