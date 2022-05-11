<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

setlocale(LC_TIME, 'es_AR.utf8');

/**
 * 
 * Clase para mantener las directivas de sistema.
 * Deben coincidir con las configuraciones del proyecto.
 * 
 * @author Eder dos Santos <esantos@uarg.unpa.edu.ar>
 * 
 */
class Constantes {

    
    const NOMBRE_SISTEMA = "eMesas";
    
    const WEBROOT = "/var/www/psr4/";
    const APPDIR = "psr4";
        
    const SERVER = "http://localhost";
    const APPURL = "http://localhost/psr4";
    const HOMEURL = "http://localhost/psr4/Vista/login.php";
    const HOMEAUTH = "http://localhost/psr4/Vista/subida.php";
    const HOMEADMIN = "http://localhost/psr4/Vista/subida.php";
    
    const BD_SCHEMA = "eMesas";
    const BD_USERS = "eMesas";
    
    const TURNOS_MESAS = array(2=>"Febrero / Marzo", 4 => "Abril", 5=>"Mayo", 6 => "Junio", 7 => "Julio / Agosto", 9 => "Septiembre", 10 => "Octubre", 12 => "Diciembre");
    const DEPARTAMENTOS = array("Exactas", "Sociales");
    
}
