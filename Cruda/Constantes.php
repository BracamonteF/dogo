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
    
    //const WEBROOT = "/var/www/html/agvp_dogo";
    //const APPDIR = "agvp_dogo";
    const REMOTESERVERIP = "192.168.0.119";
    const LOCALSERVERIP = "localhost";
    const IP = Constantes::LOCALSERVERIP;  
    //const SERVER = "http://" . Constantes::IP;
    const APPURL = "http://" . Constantes::IP . "/agvp_dogo";
    const URL_LOGIN = "http://" . Constantes::IP . "/agvp_dogo/Vista/index.php";
    const URL_USUARIO = "http://" . Constantes::IP . "/agvp_dogo/Vista/menu.php";

    const DISTRITO_RIO_GALLEGOS = 1;
    const DISTRITO_SEDE_CENTRA = 8;
    
}
