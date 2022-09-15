<?php

namespace Modelo;

/**
 * Description of DestinoMovil
 *
 * @author usuario
 */
class DestinoMovil extends \Uargflow\ModeloGenerico {

    /**
     *
     * @var int
     */
    private $destino;

    /**
     *
     * @var string
     */
    private $dominio;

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
        return $this->destino;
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
     * Set the value of destino
     *
     * @param  int  $destino
     *
     * @return  self
     */ 
    public function setDestino(int $destino)
    {
        $this->destino = $destino;

        return $this;
    }

    /**
     * Set the value of dominio
     *
     * @param  string  $dominio
     *
     * @return  self
     */ 
    public function setDominio(string $dominio)
    {
        $this->dominio = $dominio;

        return $this;
    }
    
}
