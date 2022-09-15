<?php

namespace Modelo;

/**
 * Description of ArticulosMovimiento
 *
 * @author usuario
 */
class ArticulosMovimiento extends \Uargflow\ModeloGenerico {

    /**
     *
     * @var int
     */
    private $movimiento, $articulo, $cantidad, $estado;

     /**
     *
     * @var double
     */
    private $precioUnitario;

    /**
     *
     * @var string
     */
    private $observaciones;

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
     * Get the value of articulo
     *
     * @return  int
     */ 
    public function getArticulo()
    {
        return $this->articulo;
    }

    /**
     * Get the value of cantidad
     *
     * @return  int
     */ 
    public function getCantidad()
    {
        return $this->cantidad;
    }

    /**
     * Get the value of estado
     *
     * @return  int
     */ 
    public function getEstado()
    {
        return $this->estado;
    }

    /**
     * Get the value of precioUnitario
     *
     * @return  double
     */ 
    public function getPrecioUnitario()
    {
        return $this->precioUnitario;
    }

    /**
     * Get the value of observaciones
     *
     * @return  string
     */ 
    public function getObservaciones()
    {
        return $this->observaciones;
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
     * Set the value of articulo
     *
     * @param  int  $articulo
     *
     * @return  self
     */ 
    public function setArticulo(int $articulo)
    {
        $this->articulo = $articulo;

        return $this;
    }

    /**
     * Set the value of cantidad
     *
     * @param  int  $cantidad
     *
     * @return  self
     */ 
    public function setCantidad(int $cantidad)
    {
        $this->cantidad = $cantidad;

        return $this;
    }

    /**
     * Set the value of estado
     *
     * @param  int  $estado
     *
     * @return  self
     */ 
    public function setEstado(int $estado)
    {
        $this->estado = $estado;

        return $this;
    }

    /**
     * Set the value of precioUnitario
     *
     * @param  double  $precioUnitario
     *
     * @return  self
     */ 
    public function setPrecioUnitario(double $precioUnitario)
    {
        $this->precioUnitario = $precioUnitario;

        return $this;
    }

    /**
     * Set the value of observaciones
     *
     * @param  string  $observaciones
     *
     * @return  self
     */ 
    public function setObservaciones(string $observaciones)
    {
        $this->observaciones = $observaciones;

        return $this;
    }
}
