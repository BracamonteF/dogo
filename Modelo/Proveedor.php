<?php

namespace Modelo;

/**
 * Description of Proveedor
 *
 * @author usuario
 */
class Proveedor extends \Cruda\ModeloGenerico {

    /**
     *
     * @var int
     */
    protected $cuit_cuil, $cbu;

    /**
     *
     * @var string
     */
    protected $razon_social, $iibb, $beneficiario;

    /**
     *
     * @var boolean
     */
    protected $categoria = false, $exento = false, $convenio = false, $iva = false;

    function __construct($arrayDatos) {

        parent::mapeoAtributosArray($arrayDatos);
        $this->categoria = (bool) $this->categoria;
        $this->exento = (bool) $this->exento;
        $this->convenio = (bool) $this->convenio;
        $this->iva = (bool) $this->iva;
    }

    /**
     * Get the value of cuitCuil
     *
     * @return  int
     */ 
    public function getCuitCuil()
    {
        return $this->cuit_cuil;
    }

    /**
     * Get the value of categoria
     *
     * @return  boolean
     */ 
    public function getCategoria()
    {
        return $this->categoria;
    }

    /**
     * Get the value of exento
     *
     * @return  boolean
     */ 
    public function getExento()
    {
        return $this->exento;
    }

    /**
     * Get the value of convenio
     *
     * @return  boolean
     */ 
    public function getConvenio()
    {
        return $this->convenio;
    }

    /**
     * Get the value of iva
     *
     * @return  boolean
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
        return $this->razon_social;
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
        $this->cuit_cuil = $cuitCuil;
    }

    /**
     * Set the value of categoria
     *
     * @param  boolean  $categoria
     *
     */ 
    public function setCategoria($categoria)
    {
        $this->categoria = $categoria;
    }

    /**
     * Set the value of exento
     *
     * @param  boolean  $exento
     *
     */ 
    public function setExento($exento)
    {
        $this->exento = $exento;
    }

    /**
     * Set the value of convenio
     *
     * @param  boolean  $convenio
     *
     */ 
    public function setConvenio($convenio)
    {
        $this->convenio = $convenio;
    }

    /**
     * Set the value of iva
     *
     * @param  boolean  $iva
     *
     */ 
    public function setIva($iva)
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
        $this->razon_social = $razonSocial;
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

    public function __toString()
    {
        return $this->razon_social . " (" . $this->cuit_cuil . ")";
    }
}
