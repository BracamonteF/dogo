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
    protected $fk_cuenta, $fk_subcuenta, $fk_unidad_medida;


    /**
     *
     * @var boolean
     */
    protected $numerado = false, $resumen = false;


    /**
     *
     * @var Cuenta;
     */
    protected $cuenta;

    /**
     *
     * @var Subcuenta;
     */
    protected $subcuenta;

    /**
     *
     * @var UnidadMedida;
     */
    protected $unidadMedida;

    /**
     *
     * @var string
     */
    protected $ubicacion, $fechaAlta;

    function __construct($arrayDatos) {

        parent::mapeoAtributosArray($arrayDatos);
        $this->numerado = (bool) $this->numerado;
        $this->resumen = (bool) $this->resumen;
    }

    /**
     * Get the value of cuenta
     *
     * @return  Cuenta
     */ 
    public function getCuenta()
    {
        return $this->cuenta;
    }

    /**
     * Get the value of subcuenta
     *
     * @return  Subcuenta
     */ 
    public function getSubcuenta()
    {
        return $this->subcuenta;
    }

    /**
     * Get the value of unidadMedida
     *
     * @return  UnidadMedida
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
     * @return  boolean
     */ 
    public function getNumerado()
    {
        return $this->numerado;
    }

    /**
     * Get the value of resumen
     *
     * @return  boolean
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
     * Get the value of fk_cuenta
     *
     * @return  int
     */ 
    public function getFk_cuenta()
    {
        return $this->fk_cuenta;
    }

    /**
     * Get the value of fk_subcuenta
     *
     * @return  int
     */ 
    public function getFk_subcuenta()
    {
        return $this->fk_subcuenta;
    }
    
    /**
     * Get the value of fk_unidadMedida
     *
     * @return  int
     */ 
    public function getFk_unidadMedida()
    {
        return $this->fk_unidad_medida;
    }

    /**
     * Set the value of cuenta
     *
     * @param  Cuenta  $cuenta
     *
     */ 
    public function setCuenta($cuenta)
    {
        $this->cuenta = $cuenta;
    }

    /**
     * Set the value of subcuenta
     *
     * @param  Subcuenta  $subcuenta
     *
     */ 
    public function setSubcuenta($subcuenta)
    {
        $this->subcuenta = $subcuenta;
    }

    /**
     * Set the value of unidadMedida
     *
     * @param  UnidadMedida  $unidadMedida
     *
     */ 
    public function setUnidadMedida($unidadMedida)
    {
        $this->unidadMedida = $unidadMedida;
    }

    /**
     * Set the value of fechaAlta
     *
     * @param  string                                                                                                                                                                                                                                                                                             $fechaAlta
     *
     */ 
    public function setFechaAlta($fechaAlta)
    {
        $this->fechaAlta = $fechaAlta;
    }

    /**
     * Set the value of numerado
     *
     * @param  boolean  $numerado
     * 
     */ 
    public function setNumerado($numerado)
    {
        $this->numerado = $numerado;
    }

    /**
     * Set the value of resumen
     *
     * @param  boolean  $resumen
     *
     */ 
    public function setResumen($resumen)
    {
        $this->resumen = $resumen;
    }

    /**
     * Set the value of ubicacion
     *
     * @param  string  $ubicacion
     *
     */ 
    public function setUbicacion(string $ubicacion)
    {
        $this->ubicacion = $ubicacion;
    }

    /**
     * Set the value of fk_cuenta
     *
     * @param  int  $fk_cuenta
     *
     */ 
    public function setFk_cuenta(int $fk_cuenta)
    {
        $this->fk_cuenta = $fk_cuenta;
    }

    /**
     * Set the value of fk_subcuenta
     *
     * @param  int  $fk_subcuenta
     *
     */ 
    public function setFk_subcuenta(int $fk_subcuenta)
    {
        $this->fk_subcuenta = $fk_subcuenta;
    }

    /**
     * Set the value of fk_unidadMedida
     *
     * @param  int  $fk_unidadMedida
     *
     */ 
    public function setFk_unidadMedida(int $fk_unidadMedida)
    {
        $this->fk_unidadMedida = $fk_unidadMedida;
    }
}
