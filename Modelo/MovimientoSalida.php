<?php

namespace Modelo;

/**
 * Description of MovimientoSalida
 *
 * @author usuario
 */
class MovimientoSalida extends \Modelo\Movimiento {

    /**
     *
     * @var int
     */
    private $movimiento, $destino;

    function __construct($arrayDatos) {

        parent::mapeoAtributosArray($arrayDatos);
    }
    
    /**
     * Get the value of movimiento
     *
     * @return  int
     */ 
    public function getMovimiento()
    {
        return $this->movimiento;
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
     * Set the value of movimiento
     *
     * @param  int  $movimiento
     *
     * @return  self
     */ 
    public function setMovimiento(int $movimiento)
    {
        $this->movimiento = $movimiento;

        return $this;
    }

    /**
     * Set the value of destino
     *
     * @param  int  $destino
     *
     * @return  self
     */ 
    public function setDestino(int $destino)
    {
        $this->destino = $destino;

        return $this;
    }
}
