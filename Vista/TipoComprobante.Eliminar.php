<?php
include_once __DIR__ . '/../Cruda/Core.Init.php';
use PHPUnit\Framework\IncompleteTest;
\Cruda\SessionManager::checkPermisoRedirect(\Cruda\Permisos::ABM_TIPOS_DE_COMPROBANTE);


/*if (!isset($_SERVER["HTTP_REFERER"]) || ($_SERVER["HTTP_REFERER"] != Cruda\Constantes::APPURL . "/Vista/TipoComprobante.Todo.php")) {
    header("Location: TipoComprobante.Todo.php");
    die();
}*/


$Mapper = new \Mappers\TipoComprobante();
try {
    $ObjetoEliminado = $Mapper->delete($_GET['id']);
} catch (\Exception $th) {
    echo $th->getMessage();
}


?>

<html lang="es">

<head>
    <?php include_once '../lib/includesCss.php'; ?>
    <?php include_once '../lib/includesJs.php'; ?>
    <title><?= Cruda\Constantes::NOMBRE_SISTEMA; ?> - Tipos de Comprobante</title>
</head>

<body>
    <?php include_once '../gui/navbar.php'; ?>

    <div class="container-fluid">

        <div class="card">
            <div class="card-header">
                <h5>
                    <i class="oi oi-circle-x"> </i> Eliminar Tipo de Comprobate
                </h5>
            </div>
            <div class="card-body">
                <?php include_once "GuiABM.MensajeEliminar.php" ?>
            </div>
            <div class="card-footer">
                <p>Opciones:</p>
                <p>
                    <a href="TipoComprobante.Todo.php" class="btn btn-outline-primary">
                        <i class="oi oi-list"> </i> Ir a Panel de Control
                    </a>
                </p>
            </div>
        </div>
    </div>

    <?php include_once '../gui/footer.php'; ?>
</body>

</html>