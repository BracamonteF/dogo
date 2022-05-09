<?php

namespace Modelo;

/**
 * Description of Permiso
 *
 * Esta clase contiene, además de la implementación genérica, 
 * una colección de elementos de otra Clase (Permiso), y el método de asociación correspondiente (setPermisos).
 * 
 * @author Eder
 */
class Rol extends \Uargflow\ModeloGenerico {

    /**
     *
     * @var Permiso[]
     */
    private $Permisos;

    function __construct($arrayDatos) {

        parent::mapeoAtributosArray($arrayDatos);
    }

    /**
     * 
     * @return Permiso[]
     */
    function getPermisos() {
        return $this->Permisos;
    }

    /**
     * 
     * @param array $Permisos
     */
    function setPermisos($Permisos) {
        foreach ($Permisos as $Permiso) {
            $this->Permisos[] = new \Modelo\Permiso($Permiso);
        }
    }

}
