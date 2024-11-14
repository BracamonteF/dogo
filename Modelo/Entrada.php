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
    protected $fk_tipo_comprobante, $fk_area_solicita, $fk_distrito_recepcion, $numero, $fk_deposito,
        $fk_proveedor, $fk_distrito, $numero_orden_compra, $numero_comprobante, $derivado_total_comprobante, $autorizacion_ingreso;

    /**
     *
     * @var ArticuloMovimiento[]
     */
    protected $articulos_movimiento; //$fk_movimiento, $fk_articulo, $cantidad, $estado, $precio_unitario

    /**
     *
     * @var string
     */
    protected $anio_orden_compra, $fecha_movimiento, $razon_social, $cuit_cuil, $tipo_comprobante, $tipo;

    function __construct($arrayDatos)
    {
        parent::mapeoAtributosArray($arrayDatos);
    }

    public function getComprobante()
    {
        return $this->tipo_comprobante . " (" . $this->numero_comprobante . ")";
    }

    public function getProveedor()
    {
        return $this->razon_social . " (" . $this->cuit_cuil . ")";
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
     * Get the value of fk_deposito
     */
    public function getFk_deposito()
    {
        return $this->fk_deposito;
    }

    /**
     * Set the value of fk_deposito
     */
    public function setFk_deposito($fk_deposito)
    {
        $this->fk_deposito = $fk_deposito;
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

    /**
     * Get the value of derivado_total_comprobante
     */
    public function getTotal_comprobante()
    {
        return $this->derivado_total_comprobante;
    }

    /**
     * Set the value of derivado_total_comprobante
     */
    public function setTotal_comprobante($derivado_total_comprobante)
    {
        $this->derivado_total_comprobante = $derivado_total_comprobante;
    }

    /**
     * Get the value of numero
     *
     * @return  int
     */
    public function getNumero()
    {
        return $this->numero;
    }

    /**
     * Set the value of numero
     *
     * @param  int  $numero
     */
    public function setNumero(int $numero)
    {
        $this->numero = $numero;
    }

    /**
     * Get the value of autorizacion_ingreso
     */
    public function getAutorizacion_ingreso()
    {
        return $this->autorizacion_ingreso;
    }

    /**
     * Set the value of autorizacion_ingreso
     */
    public function setAutorizacion_ingreso($autorizacion_ingreso)
    {
        $this->autorizacion_ingreso = $autorizacion_ingreso;
    }

    /**
     * Get the value of tipo
     *
     * @return  string
     */
    public function getTipo()
    {
        return $this->tipo;
    }

    /**
     * Set the value of tipo
     *
     * @param  string  $tipo
     */
    public function setTipo(string $tipo)
    {
        $this->tipo = $tipo;
    }
}
