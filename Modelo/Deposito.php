<?php

namespace Modelo;

/**
 * Description of Deposito
 *
 * @author usuario
 */
class Deposito extends \Cruda\ModeloGenerico {


    function __construct($arrayDatos) {

        parent::mapeoAtributosArray($arrayDatos);
    }

    function __toString()
    {
        return $this->descripcion;
    }
    
    
}