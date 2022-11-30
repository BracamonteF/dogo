<?php
/*
$command = "mysql --user='agvp' --password='agvp' "
 . "-h localhost -D dogo_2_0_2 < ../dogo_2_0_2_backup.sql";

$output = shell_exec($command . '/shellexec.sql');


$commands = file_get_contents("dogo_2_0_2_backup.sql");   
$this->_connection->multi_query($commands);
*/
function run_sql_file($location)
{
    $host = "localhost";
    $username = "agvp";
    $password = "agvp";
    $database_name = "dogo";


    // Get connection object and set the charset
    $conn = mysqli_connect($host, $username, $password, $database_name);
    $conn->set_charset("utf8");
    //load file
    $commands = file_get_contents($location);

    //delete comments
    $lines = explode("\n", $commands);
    $commands = '';
    foreach ($lines as $line) {
        $line = trim($line);
        if ($line && !startsWith($line, '--')) {
            $commands .= $line . "\n";
        }
    }

    //convert to array
    $commands = explode(";", $commands);

    //run commands
    $total = $success = 0;
    foreach ($commands as $command) {
        if (trim($command)) {
            $success += (@mysqli_query($conn ,$command) == false ? 0 : 1);
            $total += 1;
        }
    }

    //return number of successful queries and total number of queries found
    return array(
        "success" => $success,
        "total" => $total
    );
}


// Here's a startsWith function
function startsWith($haystack, $needle)
{
    $length = strlen($needle);
    return (substr($haystack, 0, $length) === $needle);
}

run_sql_file("dogo_2_0_2_backup.sql");

?>
