<?php

namespace Modelo;

/**
 * Description of Destino
 *
 * @author usuario
 */
class Destino extends \Cruda\ModeloGenerico {

    const SUBTIPO_DESTINO_AGENTE = 1; 
    const SUBTIPO_DESTINO_AREA = 2; 
    const SUBTIPO_DESTINO_EXTERNO = 3; 
    const SUBTIPO_DESTINO_DISTRITO = 4; 
    const SUBTIPO_DESTINO_DELEGACION = 5; 
    const SUBTIPO_DESTINO_MOVIL = 6; 
    const SUBTIPO_DESTINO_OBRA = 7; 
    const SUBTIPO_DESTINO_GENERICO = 8; 


    /**
     *
     * @var String
     */
    protected $legajo, $observaciones;

    /**
     *
     * @var int
     */
    protected $tipo, $distrito;

    function __construct($arrayDatos) {

        parent::mapeoAtributosArray($arrayDatos);
    }

    /**
     * Get the value of legajo
     *
     * @return  String
     */ 
    public function getLegajo()
    {
        return $this->legajo;
    }

    /**
     * Get the value of tipo
     *
     * @return  int
     */ 
    public function getTipo()
    {
        return $this->tipo;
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
     * Get the value of observaciones
     *
     * @return  String
     */ 
    public function getObservaciones()
    {
        return $this->observaciones;
    }

    /**
     * Set the value of legajo
     *
     * @param  String  $legajo
     *
     */ 
    public function setLegajo(String $legajo)
    {
        $this->legajo = $legajo;
    }

    /**
     * Set the value of observaciones
     *
     * @param  String  $observaciones
     *
     */ 
    public function setObservaciones(String $observaciones)
    {
        $this->observaciones = $observaciones;
    }

     /**
     * Set the value of tipo
     *
     * @param  int  $tipo
     *
     */ 
    public function setTipo(String $tipo)
    {
        $this->tipo = $tipo;
    }

     /**
     * Set the value of distrito
     *
     * @param  int  $distrito
     *
     */ 
    public function setDistrito(String $distrito)
    {
        $this->distrito = $distrito;
    }    
}
