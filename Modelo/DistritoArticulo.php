<?php

namespace Modelo;

/**
 * Description of DistritoArticulo
 *
 * @author usuario
 */
class DistritoArticulo extends \Cruda\ModeloGenerico {

    /**
     *
     * @var int
     */
    protected $fk_distrito, $fk_articulo, $derivado_stock, $estanteria, $posicion;
   
    /**
     *
     * @var double
     */
    protected $derivado_precio, $derivado_saldo;

    /**
     *
     * @var String
     */
    protected $zona, $estante;

    function __construct($arrayDatos) {

        parent::mapeoAtributosArray($arrayDatos);
    }

    /**
     * Get the value of fk_distrito
     *
     * @return  int
     */ 
    public function getFk_distrito()
    {
        return $this->fk_distrito;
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
     * Get the value of derivado_stock
     *
     * @return  int
     */ 
    public function getDerivado_stock()
    {
        return $this->derivado_stock;
    }

    /**
     * Get the value of derivado_precio
     *
     * @return  double
     */ 
    public function getDerivado_precio()
    {
        return $this->derivado_precio;
    }

    /**
     * Get the value of derivado_saldo
     *
     * @return  double
     */ 
    public function getDerivado_saldo()
    {
        return $this->derivado_saldo;
    }

    /**
     * Set the value of fk_distrito
     *
     * @param  int  $fk_distrito
     */ 
    public function setFk_distrito(int $fk_distrito)
    {
        $this->fk_distrito = $fk_distrito;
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
     * Set the value of derivado_stock
     *
     * @param  int  $derivado_stock
     */ 
    public function setDerivado_stock(int $derivado_stock)
    {
        $this->derivado_stock = $derivado_stock;
    }

    /**
     * Set the value of derivado_precio
     *
     * @param  double  $derivado_precio
     */ 
    public function setDerivado_precio($derivado_precio)
    {
        $this->derivado_precio = $derivado_precio;
    }

    /**
     * Set the value of derivado_saldo
     *
     * @param  double  $derivado_saldo
     */ 
    public function setDerivado_saldo($derivado_saldo)
    {
        $this->derivado_saldo = $derivado_saldo;
    }

    /**
     * Get the value of zona
     *
     * @return  String
     */ 
    public function getZona()
    {
        return $this->zona;
    }

    /**
     * Set the value of zona
     *
     * @param  String  $zona
     */ 
    public function setZona(String $zona)
    {
        $this->zona = $zona;
    }

    /**
     * Get the value of estanteria
     *
     * @return  int
     */ 
    public function getEstanteria()
    {
        return $this->estanteria;
    }

    /**
     * Set the value of estanteria
     *
     * @param  int  $estanteria
     */ 
    public function setEstanteria(int $estanteria)
    {
        $this->estanteria = $estanteria;

    }

    /**
     * Get the value of estante
     *
     * @return  String
     */ 
    public function getEstante()
    {
        return $this->estante;
    }

    /**
     * Set the value of estante
     *
     * @param  String  $estante
     */ 
    public function setEstante(String $estante)
    {
        $this->estante = $estante;
    }

    /**
     * Get the value of posicion
     *
     * @return  int
     */ 
    public function getPosicion()
    {
        return $this->posicion;
    }

    /**
     * Set the value of posicion
     *
     * @param  int  $posicion
     */ 
    public function setPosicion(int $posicion)
    {
        $this->posicion = $posicion;

    }

    public function __toString()
    {
        return $this->getZona() . " - " . $this->getEstanteria() . " - " . $this->getEstante() . " - " . $this->getPosicion();
    }
}
