<?php 
include_once __DIR__ . '/../Cruda/Core.Init.php'; 
?>

<html lang="es">

<head>
    <?php include_once '../lib/includesCss.php'; ?>
    <?php include_once '../lib/includesJs.php'; ?>    
    <title><?= Cruda\Constantes::NOMBRE_SISTEMA; ?> - Agregar Agente</title>
</head>

<body>
    <?php include_once '../gui/navbar.php'; ?>
    <script src="../gui/verificarCuit.js"></script>
    <div class="container-fluid">
        <div class="card ">
            <div class="card-header">
                <h5 class="card-title">
                    <i class="oi oi-plus"> </i> Agregar Agente
                </h5>
            </div>
            <div class="card-body">
                <form action="DestinoAgente.Agregar.Procesar.php" method="post">
            
                    <?php include_once './DestinoAgente.Formulario.php'; ?>

                </form>
            </div>

        </div>
    </div>
    <?php include_once "../gui/footer.php"; ?>
</body>

</html>