<?php
include_once __DIR__ . '/../vendor/autoload.php';

use Cruda\SessionManager as SM;

$handler = new SM();
if (session_status() != PHP_SESSION_ACTIVE) {
    session_set_save_handler($handler, true);
}
SM::start_session('cruda', false);
SM::checkUsuario();
