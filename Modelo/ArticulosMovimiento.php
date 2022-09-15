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
     */ 
    public function setMovimiento(int $movimiento)
    {
        $this->movimiento = $movimiento;
    }

    /**
     * Set the value of articulo
     *
     * @param  int  $articulo
     *
     */ 
    public function setArticulo(int $articulo)
    {
        $this->articulo = $articulo;
    }

    /**
     * Set the value of cantidad
     *
     * @param  int  $cantidad
     *
     */ 
    public function setCantidad(int $cantidad)
    {
        $this->cantidad = $cantidad;
    }

    /**
     * Set the value of estado
     *
     * @param  int  $estado
     *
     */ 
    public function setEstado(int $estado)
    {
        $this->estado = $estado;
    }

    /**
     * Set the value of precioUnitario
     *
     * @param  double  $precioUnitario
     *
     */ 
    public function setPrecioUnitario($precioUnitario)
    {
        $this->precioUnitario = $precioUnitario;
    }

    /**
     * Set the value of observaciones
     *
     * @param  string  $observaciones
     *
     */ 
    public function setObservaciones(string $observaciones)
    {
        $this->observaciones = $observaciones;
    }
}
