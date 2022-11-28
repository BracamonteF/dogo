<?php

namespace Modelo;

/**
 * Description of Entrada
 *
 * @author usuario
 */
class Entrada extends \Cruda\ModeloGenerico
{

    /**
     *
     * @var int
     */
    protected $fk_tipo_comprobante, $fk_movimiento, $fk_articulo, $fk_area_solicita, $fk_distrito_recepcion,
        $fk_proveedor, $fk_distrito, $numero_orden_compra, $numero_comprobante, $cantidad, $estado;


    /**
     *
     * @var float
     */
    protected $precio_unitario;

    /**
     *
     * @var string
     */
    protected $anio_orden_compra, $fecha_movimiento;

    function __construct($arrayDatos)
    {
        parent::mapeoAtributosArray($arrayDatos);
    }


    /**
     * Get the value of fk_tipo_comprobante
     *
     * @return  int
     */
    public function getFk_tipo_comprobante()
    {
        return $this->fk_tipo_comprobante;
    }

    /**
     * Set the value of fk_tipo_comprobante
     *
     * @param  int  $fk_tipo_comprobante
     */
    public function setFk_tipo_comprobante(int $fk_tipo_comprobante)
    {
        $this->fk_tipo_comprobante = $fk_tipo_comprobante;
    }

    /**
     * Get the value of fk_movimiento
     *
     * @return  int
     */
    public function getFk_movimiento()
    {
        return $this->fk_movimiento;
    }

    /**
     * Set the value of fk_movimiento
     *
     * @param  int  $fk_movimiento
     */
    public function setFk_movimiento(int $fk_movimiento)
    {
        $this->fk_movimiento = $fk_movimiento;
    }

    /**
     * Get the value of fk_articulo
     *
     * @return  int
     */
    public function getFk_articulo()
    {
        return $this->fk_articulo;
    }

    /**
     * Set the value of fk_articulo
     *
     * @param  int  $fk_articulo
     */
    public function setFk_articulo(int $fk_articulo)
    {
        $this->fk_articulo = $fk_articulo;
    }

    /**
     * Get the value of fk_area_solicita
     *
     * @return  int
     */
    public function getFk_area_solicita()
    {
        return $this->fk_area_solicita;
    }

    /**
     * Set the value of fk_area_solicita
     *
     * @param  int  $fk_area_solicita
     */
    public function setFk_area_solicita(int $fk_area_solicita)
    {
        $this->fk_area_solicita = $fk_area_solicita;
    }

    /**
     * Get the value of fk_distrito_recepcion
     *
     * @return  int
     */
    public function getFk_distrito_recepcion()
    {
        return $this->fk_distrito_recepcion;
    }

    /**
     * Set the value of fk_distrito_recepcion
     *
     * @param  int  $fk_distrito_recepcion
     */
    public function setFk_distrito_recepcion(int $fk_distrito_recepcion)
    {
        $this->fk_distrito_recepcion = $fk_distrito_recepcion;
    }

    /**
     * Get the value of fk_proveedor
     */
    public function getFk_proveedor()
    {
        return $this->fk_proveedor;
    }

    /**
     * Set the value of fk_proveedor
     */
    public function setFk_proveedor($fk_proveedor)
    {
        $this->fk_proveedor = $fk_proveedor;
    }

    /**
     * Get the value of fk_distrito
     */
    public function getFk_distrito()
    {
        return $this->fk_distrito;
    }

    /**
     * Set the value of fk_distrito
     */
    public function setFk_distrito($fk_distrito)
    {
        $this->fk_distrito = $fk_distrito;
    }

    /**
     * Get the value of numero_orden_compra
     */
    public function getNumero_orden_compra()
    {
        return $this->numero_orden_compra;
    }

    /**
     * Set the value of numero_orden_compra
     */
    public function setNumero_orden_compra($numero_orden_compra)
    {
        $this->numero_orden_compra = $numero_orden_compra;
    }

    /**
     * Get the value of numero_comprobante
     */
    public function getNumero_comprobante()
    {
        return $this->numero_comprobante;
    }

    /**
     * Set the value of numero_comprobante
     */
    public function setNumero_comprobante($numero_comprobante)
    {
        $this->numero_comprobante = $numero_comprobante;
    }

    /**
     * Get the value of cantidad
     */
    public function getCantidad()
    {
        return $this->cantidad;
    }

    /**
     * Set the value of cantidad
     */
    public function setCantidad($cantidad)
    {
        $this->cantidad = $cantidad;
    }

    /**
     * Get the value of precio_unitario
     *
     * @return  double
     */
    public function getPrecio_unitario()
    {
        return $this->precio_unitario;
    }

    /**
     * Set the value of precio_unitario
     *
     * @param  double  $precio_unitario
     */
    public function setPrecio_unitario($precio_unitario)
    {
        $this->precio_unitario = $precio_unitario;
    }

    /**
     * Get the value of anio_orden_compra
     *
     * @return  string
     */
    public function getAnio_orden_compra()
    {
        return $this->anio_orden_compra;
    }

    /**
     * Set the value of anio_orden_compra
     *
     * @param  string  $anio_orden_compra
     */
    public function setAnio_orden_compra(string $anio_orden_compra)
    {
        $this->anio_orden_compra = $anio_orden_compra;
    }

    /**
     * Get the value of fecha_movimiento
     *
     * @return  string
     */
    public function getFecha_movimiento()
    {
        return $this->fecha_movimiento;
    }

    /**
     * Set the value of fecha_movimiento
     *
     * @param  string  $fecha_movimiento
     */
    public function setFecha_movimiento(string $fecha_movimiento)
    {
        $this->fecha_movimiento = $fecha_movimiento;
    }

    /**
     * Get the value of estado
     */
    public function getEstado()
    {
        return $this->estado;
    }

    /**
     * Set the value of estado
     */
    public function setEstado($estado)
    {
        $this->estado = $estado;
    }
}
