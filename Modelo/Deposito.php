<?php

namespace Modelo;

/**
 * Description of Deposito
 *
 * @author usuario
 */
class Deposito extends \Cruda\ModeloGenerico
{

    /**
     *
     * @var string
     */
    protected $combustible, $legajo;

    function __construct($arrayDatos)
    {

        parent::mapeoAtributosArray($arrayDatos);
    }

    

    /**
     * Get the value of combustible
     *
     * @return  string
     */ 
    public function getCombustible()
    {
        return $this->combustible;
    }

    /**
     * Set the value of combustible
     *
     * @param  string  $combustible
     */ 
    public function setCombustible(string $combustible)
    {
        $this->combustible = $combustible;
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
     * Set the value of legajo
     *
     * @param  string  $legajo
     */ 
    public function setLegajo(string $legajo)
    {
        $this->legajo = $legajo;
    }

    function __toString()
    {
        return $this->descripcion;
    }
}
