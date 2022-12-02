<!DOCTYPE html>
<html>

<head>
    <?php include_once '../lib/includesCss.php'; ?>
    <?php include_once '../lib/includesJs.php'; ?>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
    <title>Backup Database in PHP</title>
    <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
</head>

<body>
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card">
                <div class="card-header bg">
                    <h1>Backup Database in PHP</h1>
                </div>
                <div class="card-body">
                    <a href="backup.php" class="btn btn-success">Backup Database</a>
                    <a href="levantabackup.php" class="btn btn-success">Up Backup Database</a>
                </div>
            </div>
        </div>
    </div>
</body>

<?php
/*
try {
    $handler = new BDBackupHandler();
    $handler->restoreBinario(BDConfig::SCHEMA_USUARIOS, '../docs/sql/usuarios_1_15_1.sql');
    $handler->dumpBinario(BDConfig::SCHEMA);
} catch (\Exception $ex) {
    echo $ex->getMessage();
    die();
}
*/
?>

</html>