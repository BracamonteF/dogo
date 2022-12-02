<?php

namespace Cruda;

include_once 'Core.Init.CheckOff.php';

class BDBackupHandler extends BDMapper
{

    function dumpBinario($schema)
    {
        exec("C:/xampp/mysql/bin/mysqldump.exe " .
            "--opt --add-drop-database"
            . " -u " . BDConfig::USUARIO
            . " -p" . BDConfig::PASS
            . " {$schema} > C:/xampp/htdocs/agvp_dogo/docs/sql/{$schema}.sql");
    }

    function startsWith($haystack, $needle)
    {
        $length = strlen($needle);
        return (substr($haystack, 0, $length) === $needle);
    }

    function restoreBinario($schema)
    {
        $location = ("../docs/sql/". $schema . ".sql"); 
        try {

            $this->query = "DROP SCHEMA IF EXISTS `" . $schema . "`;\n\n";
            $this->ejecutarQuery();
            $this->query = "CREATE SCHEMA IF NOT EXISTS `" . $schema . "`;";
            $this->ejecutarQuery();
            $this->query = "USE `" . $schema . "`;";
            $this->ejecutarQuery();

        } catch (\Exception $ex) {
            throw $ex;
        }

        $lines = explode("\n", file_get_contents($location));
        $commands = '';
        foreach ($lines as $line) {
            $line = trim($line);
            if ($line && !$this->startsWith($line, '--')) {
                $commands .= $line . "\n";
            }
        }

        //convert to array
        $commands = explode(";", $commands);

        foreach ($commands as $command) {
            if (trim($command)) {
                $this->query = $command;
                try {
                    $this->ejecutarQuery();
                } catch (\Exception $ex) {
                    throw $ex;
                }
            }
        }
    }
}
