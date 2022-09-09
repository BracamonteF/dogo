<?php

namespace Modelo;

/**
 * Description of CodigoBarra
 *
 * @author usuario
 */
class CodigoBarra extends \Uargflow\ModeloGenerico {

    /**
     *
     * @var int
     */
    private $articulo, $numero;

    function __construct($arrayDatos) {

        parent::mapeoAtributosArray($arrayDatos);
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
     * Get the value of numero
     *
     * @return  int
     */ 
    public function getNumero()
    {
        return $this->numero;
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
     * Set the value of numero
     *
     * @param  int  $numero
     *
     * @return  self
     */ 
    public function setNumero(int $numero)
    {
        $this->numero = $numero;

        return $this;
    }
}
