<?php

namespace Modelo;

/**
 * Description of MovimientoEntrada
 *
 * @author usuario
 */
class MovimientoEntrada extends \Modelo\Movimiento {

    /**
     *
     * @var int
     */
    private $movimiento, $areaSolicita, $distritoRecepcion, $proveedor, $numeroOrdenCompra, $anioOrdenCompra;

    /**
     *
     * @var string
     */
    private $autorizacionIngreso;

     /**
     *
     * @var double
     */
    private $totalComprobante;

    function __construct($arrayDatos) {

        parent::mapeoAtributosArray($arrayDatos);
    }

    

    /**
     * Get the value of movimiento
     *
     * @return  int
     */ 
    public function getMovimiento()
    {
        return $this->movimiento;
    }

    /**
     * Get the value of areaSolicita
     *
     * @return  int
     */ 
    public function getAreaSolicita()
    {
        return $this->areaSolicita;
    }

    /**
     * Get the value of distritoRecepcion
     *
     * @return  int
     */ 
    public function getDistritoRecepcion()
    {
        return $this->distritoRecepcion;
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
     * Get the value of numeroOrdenCompra
     *
     * @return  int
     */ 
    public function getNumeroOrdenCompra()
    {
        return $this->numeroOrdenCompra;
    }

    /**
     * Get the value of anioOrdenCompra
     *
     * @return  int
     */ 
    public function getAnioOrdenCompra()
    {
        return $this->anioOrdenCompra;
    }

    /**
     * Get the value of autorizacionIngreso
     *
     * @return  string
     */ 
    public function getAutorizacionIngreso()
    {
        return $this->autorizacionIngreso;
    }

    /**
     * Get the value of totalComprobante
     *
     * @return  double
     */ 
    public function getTotalComprobante()
    {
        return $this->totalComprobante;
    }

    /**
     * Set the value of movimiento
     *
     * @param  int  $movimiento
     *
     * @return  self
     */ 
    public function setMovimiento(int $movimiento)
    {
        $this->movimiento = $movimiento;

        return $this;
    }

    /**
     * Set the value of areaSolicita
     *
     * @param  int  $areaSolicita
     *
     * @return  self
     */ 
    public function setAreaSolicita(int $areaSolicita)
    {
        $this->areaSolicita = $areaSolicita;

        return $this;
    }

    /**
     * Set the value of distritoRecepcion
     *
     * @param  int  $distritoRecepcion
     *
     * @return  self
     */ 
    public function setDistritoRecepcion(int $distritoRecepcion)
    {
        $this->distritoRecepcion = $distritoRecepcion;

        return $this;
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
     * Set the value of numeroOrdenCompra
     *
     * @param  int  $numeroOrdenCompra
     *
     * @return  self
     */ 
    public function setNumeroOrdenCompra(int $numeroOrdenCompra)
    {
        $this->numeroOrdenCompra = $numeroOrdenCompra;

        return $this;
    }

    /**
     * Set the value of anioOrdenCompra
     *
     * @param  int  $anioOrdenCompra
     *
     * @return  self
     */ 
    public function setAnioOrdenCompra(int $anioOrdenCompra)
    {
        $this->anioOrdenCompra = $anioOrdenCompra;

        return $this;
    }

    /**
     * Set the value of autorizacionIngreso
     *
     * @param  string  $autorizacionIngreso
     *
     * @return  self
     */ 
    public function setAutorizacionIngreso(string $autorizacionIngreso)
    {
        $this->autorizacionIngreso = $autorizacionIngreso;

        return $this;
    }

    /**
     * Set the value of totalComprobante
     *
     * @param  double  $totalComprobante
     *
     * @return  self
     */ 
    public function setTotalComprobante(double $totalComprobante)
    {
        $this->totalComprobante = $totalComprobante;

        return $this;
    }
    
}
