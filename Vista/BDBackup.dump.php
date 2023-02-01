<?php include_once __DIR__ . '/../Cruda/Core.Init.php'; ?>
<?php \Cruda\SessionManager::checkPermisoRedirect(\Cruda\PermisosSistema::SUPER_ADMIN);?>


<html lang="es">

<head>
    <?php include_once '../lib/includesCss.php'; ?>
    <?php include_once '../lib/includesJs.php'; ?>    
    <title><?= Cruda\Constantes::NOMBRE_SISTEMA; ?> - Guardar bases de datos</title>
</head>

<body>
    <?php include_once '../gui/navbar.php'; ?>
    <div class="container-fluid">
        <div class="card ">
            <div class="card-header">
                <h5 class="card-title">
                    <i class="bi bi-database-fill"> </i> Gestor de Bases de Datos
                </h5>
            </div>
            <div class="card-body">
                <form action="BDBackup.dump.Procesar.php" method="post">
            
                    <?php include_once './BDBackup.formulario.php'; ?>

                </form>
            </div>

        </div>
    </div>
    <?php include_once "../gui/footer.php"; ?>
</body>

</html>