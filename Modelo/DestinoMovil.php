<?php

namespace Modelo;

/**
 * Description of DestinoMovil
 *
 * @author usuario
 */
class DestinoMovil extends Destino {

    /**
     *
     * @var int
     */
    protected $fk_destino;

    /**
     *
     * @var string
     */
    protected $dominio, $habilitado, $legajo;

    function __construct($arrayDatos) {

        parent::mapeoAtributosArray($arrayDatos);
    }

    /**
     * Get the value of destino
     *
     * @return  int
     */ 
    public function getDestino()
    {
        return $this->fk_destino;
    }

    /**
     * Get the value of dominio
     *
     * @return  string
     */ 
    public function getDominio()
    {
        return $this->dominio;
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
     * Set the value of destino
     *
     * @param  int  $fk_destino
     *
     */ 
    public function setDestino(int $fk_destino)
    {
        $this->fk_destino = $fk_destino;
    }

    /**
     * Set the value of dominio
     *
     * @param  string  $dominio
     *
     */ 
    public function setDominio(string $dominio)
    {
        $this->dominio = $dominio;
    }

     /**
     * Set the value of legajo
     *
     * @param  string  $dominio
     *
     */ 
    public function setLegajo(string $legajo)
    {
        $this->legajo = $legajo;
    }

     /**
     * Get the value of habilitado
     *
     * @return  string
     */ 
    public function getHabilitado()
    {
        return $this->habilitado;
    }

    /**
     * Set the value of habilitado
     *
     * @param  string  $habilitado
     *
     */ 
    public function setHabilitado(string $habilitado)
    {
        $this->habilitado = $habilitado;
    }
    
}
