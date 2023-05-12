<?php

namespace Modelo;

/**
 * Description of Articulo
 *
 * @author usuario
 */
class Articulo extends \Cruda\ModeloGenerico {

    /**
     *
     * @var int
     */
    protected $fk_nomenclador,$fk_marca_modelo, $fk_unidad_medida, $distrito;


    /**
     *
     * @var boolean
     */
    protected $numerado = false, $resumen = false;


    /**
     *
     * @var Nomenclador;
     */
    protected $nomenclador;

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
     * Get the value of nomenclador
     *
     * @return  Nomenclador
     */ 
    public function getNomenclador()
    {
        return $this->nomenclador;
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
     * Get the value of fechaAlta
     *
     * @return  int
     */ 
    public function getDistrito()
    {
        return $this->distrito;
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
     * Get the value of fk_nomenclador
     *
     * @return  int
     */ 
    public function getFk_nomenclador()
    {
        return $this->fk_nomenclador;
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
     * Set the value of nomenclador
     *
     * @param  Nomenclador  $nomenclador
     *
     */ 
    public function setNomenclador($nomenclador)
    {
        $this->nomenclador = $nomenclador;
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
     * Set the value of fk_nomenclador
     *
     * @param  int  $fk_nomenclador
     *
     */ 
    public function setFk_nomenclador(int $fk_nomenclador)
    {
        $this->fk_nomenclador = $fk_nomenclador;
    }

    /**
     * Set the value of fk_nomenclador
     *
     * @param  int  $distrito
     *
     */ 
    public function setDistrito(int $distrito)
    {
        $this->distrito = $distrito;
    }

    /**
     * Set the value of fk_unidadMedida
     *
     * @param  int  $fk_unidad_medida
     *
     */ 
    public function setFk_unidadMedida(int $fk_unidad_medida)
    {
        $this->fk_unidad_medida = $fk_unidad_medida;
    }

    public function __toString()
    {
        return $this->fk_nomenclador . " - " . $this->getDescripcion();
    }

    /**
     * Get the value of fk_marca_modelo
     *
     * @return  int
     */ 
    public function getFk_marca_modelo()
    {
        return $this->fk_marca_modelo;
    }

    /**
     * Set the value of fk_marca_modelo
     *
     * @param  int  $fk_marca_modelo
     */ 
    public function setFk_marca_modelo(int $fk_marca_modelo)
    {
        $this->fk_marca_modelo = $fk_marca_modelo;

    }
}
