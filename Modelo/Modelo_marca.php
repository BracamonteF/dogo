<?php

namespace Modelo;

/**
 * Description of Marca
 *
 * @author usuario
 */
class Modelo_marca extends \Cruda\ModeloGenerico {

    /**
     *
     * @var int
     */
    protected $fk_marca, $fk_modelo;

    function __construct($arrayDatos) {

        parent::mapeoAtributosArray($arrayDatos);
       
    }
    public function __toString()
    {
        return $this-> $this->getDescripcion();
    }

    public function getFk_marca(){
        return $this->fk_marca;
    }

    public function getFk_modelo(){
        return $this->fk_modelo;
    }


}