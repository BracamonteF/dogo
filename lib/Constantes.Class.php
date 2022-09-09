<?php
/*
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_NONE);
*/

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

    
    const NOMBRE_SISTEMA = "DOGO AGVP";
    const ID_SISTEMA = "AGVPDOGO";
    
    const WEBROOT = "/var/www/html/eMesas";
    const APPDIR = "eMesas";
        
    const SERVER = "https://www.uarg.unpa.edu.ar";
    const APPURL = "https://localhost/DogoUargFlow";
    const HOMEURL = "https://www.uarg.unpa.edu.ar/eMesas/Vista/login.php";
    const HOMEAUTH = "https://www.uarg.unpa.edu.ar/eMesas/Vista/subida.php";
    const HOMEADMIN = "https://www.uarg.unpa.edu.ar/eMesas/Vista/subida.php";
    
    const BD_SCHEMA = "eMesas";
    const BD_USERS = "eMesas";
    

}
