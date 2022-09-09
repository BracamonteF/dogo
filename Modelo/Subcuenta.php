<?php

namespace Modelo;

/**
 * Description of Subcuenta
 *
 * @author usuario
 */
class Subcuenta extends \Uargflow\ModeloGenerico {

    /**
     *
     * @var int
     */
    private $cuenta;

    function __construct($arrayDatos) {

        parent::mapeoAtributosArray($arrayDatos);
    }


    /**
     * Get the value of cuenta
     *
     * @return  int
     */ 
    public function getCuenta()
    {
        return $this->cuenta;
    }

    /**
     * Set the value of cuenta
     *
     * @param  int  $cuenta
     *
     * @return  self
     */ 
    public function setCuenta(int $cuenta)
    {
        $this->cuenta = $cuenta;

        return $this;
    }

}
