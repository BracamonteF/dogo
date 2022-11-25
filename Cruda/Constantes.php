<?php
namespace Cruda;

setlocale(LC_TIME, 'es_AR.utf8');

/**
 * 
 * Clase para mantener las directivas de sistema.
 * Deben coincidir con las configuraciones del proyecto.
 * 
 */
 class Constantes {

    
    const NOMBRE_SISTEMA = "D.O.G.O";
    const ID_SISTEMA = "DOGO";
    
    const WEBROOT = "/var/www/html/agvp_dogo";
    const APPDIR = "agvp_dogo";
        
    const SERVER = "http://localhost";
    const APPURL = "http://localhost/agvp_dogo";
    const URL_LOGIN = "http://localhost/agvp_dogo/Vista/index.php";
    const URL_USUARIO = "http://localhost/agvp_dogo/Vista/menu.php";

    const HOMEURL = "http://localhost/agvp_dogo/Vista/";
    const HOMEAUTH = "http://localhost/agvp_dogo";
    const HOMEADMIN = "http://localhost/agvp_dogo";
    
    const BD_SCHEMA = "dogo";
    const BD_USERS = "dogo";

}
