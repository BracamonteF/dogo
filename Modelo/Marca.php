<?php

namespace Modelo;

/**
 * Description of Marca
 *
 * @author usuario
 */
class Marca extends \Cruda\ModeloGenerico {


    function __construct($arrayDatos) {

        parent::mapeoAtributosArray($arrayDatos);
       
    }
    public function __toString()
    {
        return $this-> $this->getDescripcion();
    }

}
