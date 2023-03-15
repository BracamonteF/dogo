<?php

namespace Modelo;

/**
 * Description of MovimientoSalida
 *
 * @author usuario
 */
class MovimientoSalida extends \Modelo\Movimiento
{

    /**
     *
     * @var ArticuloMovimiento[]
     */
    protected $articulos_movimiento;

    /**
     *
     * @var int
     */
    private $movimiento, $destino;

    function __construct($arrayDatos)
    {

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
     */
    public function setMovimiento(int $movimiento)
    {
        $this->movimiento = $movimiento;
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

    /**
     * Get the value of articulos_movimiento
     *
     * @return  ArticuloMovimiento[]
     */
    public function getArticulos_movimiento()
    {
        return $this->articulos_movimiento;
    }

    /**
     * Set the value of articulos_movimiento
     *
     * @param  array  $articulos_movimiento
     */
    public function setArticulos_movimiento($articulos_movimiento)
    {
        foreach ($articulos_movimiento as $articulo_movimiento) {
            $this->articulos_movimiento[] = new \Modelo\ArticuloMovimiento($articulo_movimiento);
        }
    }
}
