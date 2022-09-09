<?php

namespace Modelo;

/**
 * Description of Destino
 *
 * @author usuario
 */
class Destino extends \Uargflow\ModeloGenerico {

    /**
     *
     * @var string
     */
    private $legajo, $observaciones;

    function __construct($arrayDatos) {

        parent::mapeoAtributosArray($arrayDatos);
    }

    /**
     * Get the value of legajo
     *
     * @return  string
     */ 
    public function getLegajo()
    {
        return $this->legajo;
    }

    /**
     * Get the value of observaciones
     *
     * @return  string
     */ 
    public function getObservaciones()
    {
        return $this->observaciones;
    }

    /**
     * Set the value of legajo
     *
     * @param  string  $legajo
     *
     * @return  self
     */ 
    public function setLegajo(string $legajo)
    {
        $this->legajo = $legajo;

        return $this;
    }

    /**
     * Set the value of observaciones
     *
     * @param  string  $observaciones
     *
     * @return  self
     */ 
    public function setObservaciones(string $observaciones)
    {
        $this->observaciones = $observaciones;

        return $this;
    }
    
}
