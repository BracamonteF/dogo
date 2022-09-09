<?php

namespace Modelo;

/**
 * Description of Movimiento
 *
 * @author usuario
 */
class Movimiento extends \Uargflow\ModeloGenerico {

    /**
     *
     * @var int
     */
    private $tipoComprobante, $fechaMovimiento, $fechaRegistro;

    function __construct($arrayDatos) {

        parent::mapeoAtributosArray($arrayDatos);
    }

    /**
     * Get the value of tipoComprobante
     *
     * @return  int
     */ 
    public function getTipoComprobante()
    {
        return $this->tipoComprobante;
    }

    /**
     * Get the value of fechaMovimiento
     *
     * @return  int
     */ 
    public function getFechaMovimiento()
    {
        return $this->fechaMovimiento;
    }

    /**
     * Get the value of fechaRegistro
     *
     * @return  int
     */ 
    public function getFechaRegistro()
    {
        return $this->fechaRegistro;
    }

    /**
     * Set the value of tipoComprobante
     *
     * @param  int  $tipoComprobante
     *
     * @return  self
     */ 
    public function setTipoComprobante(int $tipoComprobante)
    {
        $this->tipoComprobante = $tipoComprobante;

        return $this;
    }

    /**
     * Set the value of fechaMovimiento
     *
     * @param  int  $fechaMovimiento
     *
     * @return  self
     */ 
    public function setFechaMovimiento(int $fechaMovimiento)
    {
        $this->fechaMovimiento = $fechaMovimiento;

        return $this;
    }

    /**
     * Set the value of fechaRegistro
     *
     * @param  int  $fechaRegistro
     *
     * @return  self
     */ 
    public function setFechaRegistro(int $fechaRegistro)
    {
        $this->fechaRegistro = $fechaRegistro;

        return $this;
    }
    
}
