<?php
namespace Cruda;
include_once 'Core.Init.CheckOff.php';

class BDBackupHandler extends BDMapper
{

    function dumpBinario($schema) {
        exec("C:/xampp/mysql/bin/mysqldump.exe --opt --add-drop-database -u " . BDConfig::USUARIO . "  -p" . BDConfig::PASS . " {$schema} > C:/xampp/htdocs/agvp_dogo/docs/sql/{$schema}.sql");
    }

    function restoreBinario($schema) {
        // Ejectuar query estilo Mapper - drop schema if exists
        // Ejecutar query estilo Mapper - create schema if not exists
        // LUEGO, ejecutar Restore
    }

}

$handler = new BDBackupHandler();
$handler->dumpBinario(BDConfig::SCHEMA);
$handler->dumpBinario(BDConfig::SCHEMA_LOGS);
$handler->dumpBinario(BDConfig::SCHEMA_SESIONES);
$handler->dumpBinario(BDConfig::SCHEMA_USUARIOS);