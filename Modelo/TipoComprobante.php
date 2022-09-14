<?php

namespace Modelo;

/**
 * Description of TipoComprobante
 *
 * @author usuario
 */
class TipoComprobante extends \Uargflow\ModeloGenerico {

    /**
     *
     * @var boolean
     */
    protected $es_entrada = false, $es_salida = false;

    function __construct($arrayDatos) {
        
        parent::mapeoAtributosArray($arrayDatos);
        $this->es_entrada = (bool) $this->es_entrada;
        $this->es_salida = (bool) $this->es_salida;

    }


    /**
     * Get the value of esEntrada
     *
     * @return  boolean
     */ 
    public function getEsEntrada()
    {
        return $this->es_entrada;
    }

    /**
     * Get the value of esSalida
     *
     * @return  boolean
     */ 
    public function getEsSalida()
    {
        return $this->es_salida;
    }

    /**
     * Set the value of esSalida
     *
     * @param  boolean  $esSalida
     *
     * @return  self
     */ 
    public function setEsSalida($esSalida)
    {
        $this->es_salida = $esSalida;

        return $this;
    }

    /**
     * Set the value of esEntrada
     *
     * @param  boolean  $esEntrada
     *
     * @return  self
     */ 
    public function setEsEntrada($esEntrada)
    {
        $this->es_entrada = $esEntrada;

        return $this;
    }
    
}
