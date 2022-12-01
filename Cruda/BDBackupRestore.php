<?php

namespace Cruda;

include_once 'Core.Init.CheckOff.php';

class BDBackupRestore extends BDMapper
{
    // Here's a startsWith function
    function startsWith($haystack, $needle)
    {
        $length = strlen($needle);
        return (substr($haystack, 0, $length) === $needle);
    }

    function restore($location)
    {

        $this->query = file_get_contents($location);
        try {
            $this->ejecturaMultyQuery();
        } catch (\Exception $ex) {
            throw $ex;
        }

        //load file
        $commands = file_get_contents($location);

        //delete comments
        $lines = explode("\n", $commands);
        $commands = '';
        foreach ($lines as $line) {
            $line = trim($line);
            if ($line && !$this->startsWith($line, '--')) {
                $commands .= $line . "\n";
            }
        }

        //convert to array
        $commands = explode(";", $commands);
        $asd = "asdasdadad\n";
        //run commands
        //var_dump($commands);
        foreach ($commands as $command) {
            if (trim($command)) {
                $this->query = $command;
                var_dump($this->query);
                var_dump($asd);
                try {
                    $this->ejecutarQuery();
                } catch (\Exception $ex) {
                    throw $ex;
                }
            }
        }


    }
}
