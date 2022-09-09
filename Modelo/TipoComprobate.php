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
    private $esEntrada, $esSalida;

    function __construct($arrayDatos) {

        parent::mapeoAtributosArray($arrayDatos);
    }


    /**
     * Get the value of esEntrada
     *
     * @return  boolean
     */ 
    public function getEsEntrada()
    {
        return $this->esEntrada;
    }

    /**
     * Get the value of esSalida
     *
     * @return  boolean
     */ 
    public function getEsSalida()
    {
        return $this->esSalida;
    }

    /**
     * Set the value of esSalida
     *
     * @param  boolean  $esSalida
     *
     * @return  self
     */ 
    public function setEsSalida(boolean $esSalida)
    {
        $this->esSalida = $esSalida;

        return $this;
    }

    /**
     * Set the value of esEntrada
     *
     * @param  boolean  $esEntrada
     *
     * @return  self
     */ 
    public function setEsEntrada(boolean $esEntrada)
    {
        $this->esEntrada = $esEntrada;

        return $this;
    }
    
}
