<?php

namespace Modelo;

/**
 * Description of UnidadMedida
 *
 * @author usuario
 */
class UnidadMedida extends \Cruda\ModeloGenerico {


    function __construct($arrayDatos) {

        parent::mapeoAtributosArray($arrayDatos);
    }

    function __toString()
    {
        return $this->descripcion;
    }
    
}
