<?php
include_once __DIR__ . '/../Cruda/Core.Init.php';
\Cruda\SessionManager::checkPermisoRedirect(\Cruda\Permisos::ABM_PROVEEDORES);
/*if (!isset($_SERVER["HTTP_REFERER"]) || ($_SERVER["HTTP_REFERER"] != Cruda\Constantes::APPURL . "/Vista/Proveedor.Todo.php")) {
    header("Location: Proveedor.Todo.php");
    die();
}*/

include_once __DIR__ . '/../Cruda/Core.Init.php';


$Mapper = new \Mappers\Proveedor();
try {
   
    $ObjetoEliminado = $Mapper->delete($_GET['id']);
} catch (\Exception $th) {
    $ObjetoEliminado = false;
}


?>

<html lang="es">

<head>
    <?php include_once '../lib/includesCss.php'; ?>
    <?php include_once '../lib/includesJs.php'; ?>
    <title><?= Cruda\Constantes::NOMBRE_SISTEMA; ?> - Proveedores</title>
</head>

<body>
    <?php include_once '../gui/navbar.php'; ?>

    <div class="container-fluid">

        <div class="card">
            <div class="card-header">
                <h5>
                    <i class="oi oi-circle-x"> </i> Eliminar Proveedor
                </h5>
            </div>
            <div class="card-body">
                <?php include_once "GuiABM.MensajeEliminar.php" ?>
            </div>
            <div class="card-footer">
                <p>Opciones:</p>
                <p>
                    <a href="Proveedor.Todo.php" class="btn btn-outline-primary">
                        <i class="oi oi-list"> </i> Ir a Panel de Control
                    </a>
                </p>
            </div>
        </div>
    </div>

    <?php include_once '../gui/footer.php'; ?>
</body>

</html>