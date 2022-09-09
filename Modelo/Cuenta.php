<?php

namespace Modelo;

/**
 * Description of Cuenta
 *
 * @author usuario
 */
class Cuenta extends \Uargflow\ModeloGenerico {


    function __construct($arrayDatos) {

        parent::mapeoAtributosArray($arrayDatos);
    }

}
