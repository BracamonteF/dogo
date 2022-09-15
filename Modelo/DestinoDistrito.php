<?php

namespace Modelo;

/**
 * Description of DestinoDistrito
 * @author usuario
 */
class DestinoDistrito extends \Uargflow\ModeloGenerico {

    /**
     *
     * @var int
     */
    private $destino;

    function __construct($arrayDatos) {

        parent::mapeoAtributosArray($arrayDatos);
    }

    /**
     * Get the value of destino
     *
     * @return  int
     */ 
    public function getDestino()
    {
        return $this->destino;
    }

    /**
     * Set the value of destino
     *
     * @param  int  $destino
     *
     */ 
    public function setDestino(int $destino)
    {
        $this->destino = $destino;
    }
}
