<?php

namespace Modelo;

/**
 * Description of Articulo
 *
 * @author usuario
 */
class Articulo extends \Uargflow\ModeloGenerico {

    /**
     *
     * @var int
     */
    private $cuenta, $subcuenta, $unidadMedida, $fechaAlta;

    /**
     *
     * @var string
     */
    private $numerado, $resumen, $ubicacion;

    function __construct($arrayDatos) {

        parent::mapeoAtributosArray($arrayDatos);
    }

    /**
     * Get the value of cuenta
     *
     * @return  int
     */ 
    public function getCuenta()
    {
        return $this->cuenta;
    }

    /**
     * Get the value of subcuenta
     *
     * @return  int
     */ 
    public function getSubcuenta()
    {
        return $this->subcuenta;
    }

    /**
     * Get the value of unidadMedida
     *
     * @return  int
     */ 
    public function getUnidadMedida()
    {
        return $this->unidadMedida;
    }

    /**
     * Get the value of fechaAlta
     *
     * @return  int
     */ 
    public function getFechaAlta()
    {
        return $this->fechaAlta;
    }

    /**
     * Get the value of numerado
     *
     * @return  string
     */ 
    public function getNumerado()
    {
        return $this->numerado;
    }

    /**
     * Get the value of resumen
     *
     * @return  string
     */ 
    public function getResumen()
    {
        return $this->resumen;
    }

    /**
     * Get the value of ubicacion
     *
     * @return  string
     */ 
    public function getUbicacion()
    {
        return $this->ubicacion;
    }

    /**
     * Set the value of cuenta
     *
     * @param  int  $cuenta
     *
     * @return  self
     */ 
    public function setCuenta(int $cuenta)
    {
        $this->cuenta = $cuenta;

        return $this;
    }

    /**
     * Set the value of subcuenta
     *
     * @param  int  $subcuenta
     *
     * @return  self
     */ 
    public function setSubcuenta(int $subcuenta)
    {
        $this->subcuenta = $subcuenta;

        return $this;
    }

    /**
     * Set the value of unidadMedida
     *
     * @param  int  $unidadMedida
     *
     * @return  self
     */ 
    public function setUnidadMedida(int $unidadMedida)
    {
        $this->unidadMedida = $unidadMedida;

        return $this;
    }

    /**
     * Set the value of fechaAlta
     *
     * @param  int  $fechaAlta
     *
     * @return  self
     */ 
    public function setFechaAlta(int $fechaAlta)
    {
        $this->fechaAlta = $fechaAlta;

        return $this;
    }

    /**
     * Set the value of numerado
     *
     * @param  string  $numerado
     *
     * @return  self
     */ 
    public function setNumerado(string $numerado)
    {
        $this->numerado = $numerado;

        return $this;
    }

    /**
     * Set the value of resumen
     *
     * @param  string  $resumen
     *
     * @return  self
     */ 
    public function setResumen(string $resumen)
    {
        $this->resumen = $resumen;

        return $this;
    }

    /**
     * Set the value of ubicacion
     *
     * @param  string  $ubicacion
     *
     * @return  self
     */ 
    public function setUbicacion(string $ubicacion)
    {
        $this->ubicacion = $ubicacion;

        return $this;
    }
}
