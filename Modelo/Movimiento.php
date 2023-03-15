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
    private $tipoComprobante, $fechaMovimiento, $fechaRegistro, $numero_comprobante;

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
     */
    public function setTipoComprobante(int $tipoComprobante)
    {
        $this->tipoComprobante = $tipoComprobante;
    }

    /**
     * Set the value of fechaMovimiento
     *
     * @param  int  $fechaMovimiento
     *
     */
    public function setFechaMovimiento(int $fechaMovimiento)
    {
        $this->fechaMovimiento = $fechaMovimiento;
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
     * Set the value of fechaRegistro
     *
     * @param  int  $fechaRegistro
     *
     */
    public function setNumero_comprobante($numero_comprobante)
    {
        $this->numero_comprobante = $numero_comprobante;
    }
}
