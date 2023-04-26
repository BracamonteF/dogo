<?php

namespace Modelo;

/**
 * Description of Modelo
 *
 * @author usuario
 */
class Modelo extends \Cruda\ModeloGenerico {

    /**
     *
     * @var String
     */
    protected $marca_descripcion;

    /**
     *
     * @var int
     */
    protected $fk_marca;

    
    function __construct($arrayDatos) {

        parent::mapeoAtributosArray($arrayDatos);
       
    }

    /**
     * Get the value of marca_descripcion
     *
     * @return  String
     */ 
    public function getMarca()
    {
        return $this->marca_descripcion;
    }

    /**
     * Get the value of fk_marca
     *
     * @return  int
     */ 
    public function getFk_marca()
    {
        return $this->fk_marca;
    }

}
