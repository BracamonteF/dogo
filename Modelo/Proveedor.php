<?php

namespace Modelo;

/**
 * Description of Proveedor
 *
 * @author usuario
 */
class Proveedor extends \Uargflow\ModeloGenerico {

    /**
     *
     * @var int
     */
    private $cuitCuil, $categoria, $exento, $convenio, $iva, $cbu;

    /**
     *
     * @var string
     */
    private $razonSocial, $iibb, $beneficiario;

    function __construct($arrayDatos) {

        parent::mapeoAtributosArray($arrayDatos);
    }

    /**
     * Get the value of cuitCuil
     *
     * @return  int
     */ 
    public function getCuitCuil()
    {
        return $this->cuitCuil;
    }

    /**
     * Get the value of categoria
     *
     * @return  int
     */ 
    public function getCategoria()
    {
        return $this->categoria;
    }

    /**
     * Get the value of exento
     *
     * @return  int
     */ 
    public function getExento()
    {
        return $this->exento;
    }

    /**
     * Get the value of convenio
     *
     * @return  int
     */ 
    public function getConvenio()
    {
        return $this->convenio;
    }

    /**
     * Get the value of iva
     *
     * @return  int
     */ 
    public function getIva()
    {
        return $this->iva;
    }

    /**
     * Get the value of cbu
     *
     * @return  int
     */ 
    public function getCbu()
    {
        return $this->cbu;
    }

    /**
     * Get the value of razonSocial
     *
     * @return  string
     */ 
    public function getRazonSocial()
    {
        return $this->razonSocial;
    }

    /**
     * Get the value of iibb
     *
     * @return  string
     */ 
    public function getIibb()
    {
        return $this->iibb;
    }

    /**
     * Get the value of beneficiario
     *
     * @return  string
     */ 
    public function getBeneficiario()
    {
        return $this->beneficiario;
    }

    /**
     * Set the value of cuitCuil
     *
     * @param  int  $cuitCuil
     * 
     */ 
    public function setCuitCuil(int $cuitCuil)
    {
        $this->cuitCuil = $cuitCuil;
    }

    /**
     * Set the value of categoria
     *
     * @param  int  $categoria
     *
     */ 
    public function setCategoria(int $categoria)
    {
        $this->categoria = $categoria;
    }

    /**
     * Set the value of exento
     *
     * @param  int  $exento
     *
     */ 
    public function setExento(int $exento)
    {
        $this->exento = $exento;
    }

    /**
     * Set the value of convenio
     *
     * @param  int  $convenio
     *
     */ 
    public function setConvenio(int $convenio)
    {
        $this->convenio = $convenio;
    }

    /**
     * Set the value of iva
     *
     * @param  int  $iva
     *
     */ 
    public function setIva(int $iva)
    {
        $this->iva = $iva;
    }

    /**
     * Set the value of cbu
     *
     * @param  int  $cbu
     *
     */ 
    public function setCbu(int $cbu)
    {
        $this->cbu = $cbu;
    }

    /**
     * Set the value of razonSocial
     *
     * @param  string  $razonSocial
     *
     */ 
    public function setRazonSocial(string $razonSocial)
    {
        $this->razonSocial = $razonSocial;
    }

    /**
     * Set the value of iibb
     *
     * @param  string  $iibb
     *
     */ 
    public function setIibb(string $iibb)
    {
        $this->iibb = $iibb;
    }

    /**
     * Set the value of beneficiario
     *
     * @param  string  $beneficiario
     *
     */ 
    public function setBeneficiario(string $beneficiario)
    {
        $this->beneficiario = $beneficiario;
    }
}
