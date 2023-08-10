<?php

namespace Modelo;

/**
 * Description of DestinoAgente
 *
 * @author usuario
 */
class DestinoAgente extends Destino {

    /**
     *
     * @var int
     */
    protected $fk_destino, $documento;

    /**
     *
     * @var string
     */
    protected $nombre, $cuit;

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
     * Get the value of documento
     *
     * @return  int
     */ 
    public function getDocumento()
    {
        return $this->documento;
    }

    /**
     * Get the value of nombre
     *
     * @return  string
     */ 
    public function getNombre()
    {
        return $this->nombre;
    }

    /**
     * Set the value of destino
     *
     * @param  int  $destino
     *
     */ 
    public function setDestino(int $destino)
    {
        $this->fk_destino = $destino;
    }

    /**
     * Set the value of documento
     *
     * @param  int  $documento
     *
     */ 
    public function setDocumento(int $documento)
    {
        $this->documento = $documento;
    }

    /**
     * Set the value of nombre
     *
     * @param  string  $nombre
     *
     */ 
    public function setNombre(string $nombre)
    {
        $this->nombre = $nombre;
    }
    

    /**
     * Get the value of cuit
     *
     * @return  string
     */ 
    public function getCuit()
    {
        return $this->cuit;
    }

    /**
     * Set the value of cuit
     *
     * @param  string  $cuit
     */ 
    public function setCuit(string $cuit)
    {
        $this->cuit = $cuit;
    }
}
