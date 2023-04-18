<?php
include_once __DIR__ . '/../vendor/autoload.php'; 

use Cruda\SessionManager as SM;

$handler = new SM();
session_set_save_handler($handler, true);
if(session_status() === PHP_SESSION_NONE){
    session_destroy(); 
    SM::start_session('cruda', true); 
}
SM::checkUsuario();