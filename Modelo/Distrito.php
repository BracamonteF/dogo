<?php

namespace Modelo;

/**
 * Description of Distrito
 *
 * @author usuario
 */
class Distrito extends \Cruda\ModeloGenerico {


    function __construct($arrayDatos) {

        parent::mapeoAtributosArray($arrayDatos);
    }

    function __toString()
    {
        return $this->descripcion;
    }
    
    
}