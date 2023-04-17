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

    
    const NOMBRE_SISTEMA = "Dep&oacutesitos";
    const ID_SISTEMA = "DOGO";
    
    const WEBROOT = "/var/www/html/agvp_dogo";
    const APPDIR = "agvp_dogo";
        
    const SERVER = "http://192.168.0.23";
    const APPURL = "http://192.168.0.23/agvp_dogo";
    const URL_LOGIN = "http://192.168.0.23/agvp_dogo/Vista/index.php";
    const URL_USUARIO = "http://192.168.0.23/agvp_dogo/Vista/menu.php";

}
