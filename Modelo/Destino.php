<?php

namespace Modelo;

/**
 * Description of Destino
 *
 * @author usuario
 */
class Destino extends \Cruda\ModeloGenerico {

    const SUBTIPO_DESTINO_GENERICO = 1; 
    const SUBTIPO_DESTINO_AGENTE = 2; 
    const SUBTIPO_DESTINO_AREA = 3; 
    const SUBTIPO_DESTINO_DISTRITO = 4; 
    const SUBTIPO_DESTINO_MOVIL = 5; 
    const SUBTIPO_DESTINO_OBRA = 6; 

    /**
     *
     * @var string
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
     * @return  string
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
     * @return  string
     */ 
    public function getObservaciones()
    {
        return $this->observaciones;
    }

    /**
     * Set the value of legajo
     *
     * @param  string  $legajo
     *
     */ 
    public function setLegajo(string $legajo)
    {
        $this->legajo = $legajo;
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

     /**
     * Set the value of tipo
     *
     * @param  int  $tipo
     *
     */ 
    public function setTipo(string $tipo)
    {
        $this->tipo = $tipo;
    }

     /**
     * Set the value of distrito
     *
     * @param  int  $distrito
     *
     */ 
    public function setDistrito(string $distrito)
    {
        $this->distrito = $distrito;
    }

    
}
