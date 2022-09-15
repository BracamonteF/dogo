<?php

namespace Modelo;

/**
 * Description of Contacto
 *
 * @author usuario
 */
class Contacto extends \Uargflow\ModeloGenerico {

    /**
     *
     * @var int
     */
    private $proveedor, $distrito, $telefono;

    /**
     *
     * @var string
     */
    private $domicilio, $localidad, $email;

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
     * @return  self
     */ 
    public function setProveedor(int $proveedor)
    {
        $this->proveedor = $proveedor;

        return $this;
    }

    /**
     * Set the value of distrito
     *
     * @param  int  $distrito
     *
     * @return  self
     */ 
    public function setDistrito(int $distrito)
    {
        $this->distrito = $distrito;

        return $this;
    }

    /**
     * Set the value of telefono
     *
     * @param  int  $telefono
     *
     * @return  self
     */ 
    public function setTelefono(int $telefono)
    {
        $this->telefono = $telefono;

        return $this;
    }

    /**
     * Set the value of domicilio
     *
     * @param  string  $domicilio
     *
     * @return  self
     */ 
    public function setDomicilio(string $domicilio)
    {
        $this->domicilio = $domicilio;

        return $this;
    }

    /**
     * Set the value of localidad
     *
     * @param  string  $localidad
     *
     * @return  self
     */ 
    public function setLocalidad(string $localidad)
    {
        $this->localidad = $localidad;

        return $this;
    }

    /**
     * Set the value of email
     *
     * @param  string  $email
     *
     * @return  self
     */ 
    public function setEmail(string $email)
    {
        $this->email = $email;

        return $this;
    }
}
