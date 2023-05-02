<?php

namespace Modelo;

/**
 * Description of Movimiento
 *
 * @author usuario
 */
class Movimiento extends \Cruda\ModeloGenerico
{

    /**
     *
     * @var int
     */
    protected $fk_tipo_comprobante, $fechaRegistro, $numero_comprobante;

    /**
     *
     * @var string
     */
    protected $fecha_movimiento;

    function __construct($arrayDatos)
    {

        parent::mapeoAtributosArray($arrayDatos);
    }

    /**
     * Get the value of tipoComprobante
     *
     * @return  int
     */
    public function getTipoComprobante()
    {
        return $this->fk_tipo_comprobante;
    }

    /**
     * Get the value of fechaMovimiento
     *
     * @return  int
     */
    public function getFechaMovimiento()
    {
        return $this->fecha_movimiento;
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
     */
    public function setTipoComprobante(int $tipoComprobante)
    {
        $this->fk_tipo_comprobante = $tipoComprobante;
    }

    /**
     * Set the value of fechaMovimiento
     *
     * @param  int  $fechaMovimiento
     *
     */
    public function setFechaMovimiento(int $fechaMovimiento)
    {
        $this->fecha_movimiento = $fechaMovimiento;
    }

    /**
     * Set the value of fechaRegistro
     *
     * @param  int  $fechaRegistro
     *
     */
    public function setFechaRegistro(int $fechaRegistro)
    {
        $this->fechaRegistro = $fechaRegistro;
    }

    /**
     * Get the value of tipoComprobante
     *
     * @return  int
     */
    public function getNumero_comprobante()
    {
        return $this->numero_comprobante;
    }

    /**
     * Set the value of numero_comprobante
     *
     * @param  int  $numero_comprobante
     *
     */
    public function setNumero_comprobante($numero_comprobante)
    {
        $this->numero_comprobante = $numero_comprobante;
    }
}
