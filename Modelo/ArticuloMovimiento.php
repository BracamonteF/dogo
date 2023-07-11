<?php

namespace Modelo;

/**
 * Description of ArticuloMovimiento
 *
 * @author usuario
 */
class ArticuloMovimiento extends \Cruda\ModeloGenerico {

    /**
     *
     * @var int
     */
    protected $fk_movimiento, $fk_articulo, $estado;

     /**
     *
     * @var float
     */
    protected $precio_unitario, $cantidad;

     /**
     *
     * @var String
     */
    protected $ubicacion;

    function __construct($arrayDatos) {

        parent::mapeoAtributosArray($arrayDatos);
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
     * Get the value of cantidad
     *
     * @return  int
     */ 
    public function getCantidad()
    {
        return $this->cantidad;
    }

    /**
     * Set the value of cantidad
     *
     * @param  int  $cantidad
     */ 
    public function setCantidad(int $cantidad)
    {
        $this->cantidad = $cantidad;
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
     * Set the value of estado
     *
     * @param  int  $estado
     */ 
    public function setEstado(int $estado)
    {
        $this->estado = $estado;
    }

    /**
     * Get the value of precio_unitario
     *
     * @return  float
     */ 
    public function getPrecio_unitario()
    {
        return $this->precio_unitario;
    }

    /**
     * Set the value of precio_unitario
     *
     * @param  float  $precio_unitario
     */ 
    public function setPrecio_unitario(float $precio_unitario)
    {
        $this->precio_unitario = $precio_unitario;
    }

    /**
     * Get the value of ubicacion
     *
     * @return  String
     */ 
    public function getUbicacion()
    {
        return $this->ubicacion;
    }

    /**
     * Set the value of ubicacion
     *
     * @param  String  $ubicacion
     *
     */ 
    public function setUbicacion(String $ubicacion)
    {
        $this->ubicacion = $ubicacion;
    }
}
