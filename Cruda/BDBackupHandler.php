<?php
namespace Cruda;
include_once 'Core.Init.CheckOff.php';

class BDBackupHandler extends BDMapper
{

    function dumpBinario($schema) {
        exec("C:/xampp/mysql/bin/mysqldump.exe ".
        "--opt --add-drop-database"
        . " -u " . BDConfig::USUARIO 
        . " -p" . BDConfig::PASS 
        . " {$schema} > C:/xampp/htdocs/agvp_dogo/docs/sql/{$schema}.sql");
    }

    function restoreBinario($schema) {
        $this->query = "DROP SCHEMA IF EXISTS `" . $schema . "`;\n\n";
        try {
            $this->ejecutarQuery();
        } catch (\Exception $ex) {
            throw $ex;
        }
        $this->query = "CREATE SCHEMA IF NOT EXISTS `" . $schema . "`;";
        try {
            $this->ejecutarQuery();
        } catch (\Exception $ex) {
            throw $ex;
        }
        //$restorer = new BDBackupRestore();
        //$restorer->restore("../docs/sql/" .$schema. ".sql");
        exec("mysql"
        . " -h " . BDConfig::HOST 
        . " -u " . BDConfig::USUARIO 
        . " -p" . BDConfig::PASS 
        . " " . $schema 
        ." < C:/xampp/htdocs/agvp_dogo/docs/sql/". $schema .".sql");
        
        //exec("mysql < C:/xampp/htdocs/agvp_dogo/docs/sql/". $schema .".sql");
    }
}

$handler = new BDBackupHandler();
$handler->restoreBinario(BDConfig::SCHEMA_USUARIOS);
$handler->dumpBinario(BDConfig::SCHEMA);