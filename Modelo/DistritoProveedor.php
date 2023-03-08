<?php

namespace Modelo;

/**
 * Description of DistritoProveedor
 *
 * @author usuario
 */
class DistritoProveedor extends \Cruda\ModeloGenerico {

    /**
     *
     * @var int
     */
    protected $proveedor, $distrito, $telefono;

    /**
     *
     * @var string
     */
    protected $domicilio, $localidad, $email;

    function __construct($arrayDatos) {

        parent::mapeoAtributosArray($arrayDatos);
    }

    /**
     * Get the value of proveedor
     *
     * @return  int
     */ 
    public function getProveedor()
    {
        return $this->proveedor;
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
     * Get the value of telefono
     *
     * @return  int
     */ 
    public function getTelefono()
    {
        return $this->telefono;
    }

    /**
     * Get the value of domicilio
     *
     * @return  string
     */ 
    public function getDomicilio()
    {
        return $this->domicilio;
    }

    /**
     * Get the value of localidad
     *
     * @return  string
     */ 
    public function getLocalidad()
    {
        return $this->localidad;
    }

    /**
     * Get the value of email
     *
     * @return  string
     */ 
    public function getEmail()
    {
        return $this->email;
    }

    /**
     * Set the value of proveedor
     *
     * @param  int  $proveedor
     *
     */ 
    public function setProveedor(int $proveedor)
    {
        $this->proveedor = $proveedor;
    }

    /**
     * Set the value of distrito
     *
     * @param  int  $distrito
     *
     */ 
    public function setDistrito(int $distrito)
    {
        $this->distrito = $distrito;
    }

    /**
     * Set the value of telefono
     *
     * @param  int  $telefono
     *
     */ 
    public function setTelefono(int $telefono)
    {
        $this->telefono = $telefono;
    }

    /**
     * Set the value of domicilio
     *
     * @param  string  $domicilio
     *
     */ 
    public function setDomicilio(string $domicilio)
    {
        $this->domicilio = $domicilio;
    }

    /**
     * Set the value of localidad
     *
     * @param  string  $localidad
     *
     */ 
    public function setLocalidad(string $localidad)
    {
        $this->localidad = $localidad;
    }

    /**
     * Set the value of email
     *
     * @param  string  $email
     *
     */ 
    public function setEmail(string $email)
    {
        $this->email = $email;
    }
}
