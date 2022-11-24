<?php

namespace Modelo;

/**
 * Description of Permiso
 *
 * @author usuario
 */
class Permiso extends \Cruda\ModeloGenerico {

    function __construct($arrayDatos) {

        parent::mapeoAtributosArray($arrayDatos);
    }

}
