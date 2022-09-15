<?php

namespace Modelo;

/**
 * Description of StockDistrito
 *
 * @author usuario
 */
class StockDistrito extends \Uargflow\ModeloGenerico {

    /**
     *
     * @var int
     */
    private $distrito, $articulo, $stock;

    /**
     *
     * @var double
     */
    private $precio, $saldo;

    function __construct($arrayDatos) {

        parent::mapeoAtributosArray($arrayDatos);
    }

    /**
     * Get the value of distrito
     *
     * @return  int
     */ 
    public function getDistrito()
    {
        return $this->distrito;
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
     * Get the value of stock
     *
     * @return  int
     */ 
    public function getStock()
    {
        return $this->stock;
    }

    /**
     * Get the value of precio
     *
     * @return  double
     */ 
    public function getPrecio()
    {
        return $this->precio;
    }

    /**
     * Get the value of saldo
     *
     * @return  double
     */ 
    public function getSaldo()
    {
        return $this->saldo;
    }

    /**
     * Set the value of distrito
     *
     * @param  int  $distrito
     *
     * @return  self
     */ 
    public function setDistrito(int $distrito)
    {
        $this->distrito = $distrito;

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
     * Set the value of stock
     *
     * @param  int  $stock
     *
     * @return  self
     */ 
    public function setStock(int $stock)
    {
        $this->stock = $stock;

        return $this;
    }

    /**
     * Set the value of precio
     *
     * @param  double  $precio
     *
     * @return  self
     */ 
    public function setPrecio(double $precio)
    {
        $this->precio = $precio;

        return $this;
    }

    /**
     * Set the value of saldo
     *
     * @param  double  $saldo
     *
     * @return  self
     */ 
    public function setSaldo(double $saldo)
    {
        $this->saldo = $saldo;

        return $this;
    }
}
