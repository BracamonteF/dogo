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
    private $autorizacionIngreso, $tipo;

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
     */ 
    public function setMovimiento(int $movimiento)
    {
        $this->movimiento = $movimiento;
    }

    /**
     * Set the value of areaSolicita
     *
     * @param  int  $areaSolicita
     *
     */ 
    public function setAreaSolicita(int $areaSolicita)
    {
        $this->areaSolicita = $areaSolicita;
    }

    /**
     * Set the value of distritoRecepcion
     *
     * @param  int  $distritoRecepcion
     *
     */ 
    public function setDistritoRecepcion(int $distritoRecepcion)
    {
        $this->distritoRecepcion = $distritoRecepcion;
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
     * Set the value of numeroOrdenCompra
     *
     * @param  int  $numeroOrdenCompra
     * 
     */ 
    public function setNumeroOrdenCompra(int $numeroOrdenCompra)
    {
        $this->numeroOrdenCompra = $numeroOrdenCompra;
    }

    /**
     * Set the value of anioOrdenCompra
     *
     * @param  int  $anioOrdenCompra
     *
     */ 
    public function setAnioOrdenCompra(int $anioOrdenCompra)
    {
        $this->anioOrdenCompra = $anioOrdenCompra;
    }

    /**
     * Set the value of autorizacionIngreso
     *
     * @param  string  $autorizacionIngreso
     *
     */ 
    public function setAutorizacionIngreso(string $autorizacionIngreso)
    {
        $this->autorizacionIngreso = $autorizacionIngreso;
    }

    /**
     * Set the value of totalComprobante
     *
     * @param  double  $totalComprobante
     *
     */ 
    public function setTotalComprobante($totalComprobante)
    {
        $this->totalComprobante = $totalComprobante;
    }
    

    /**
     * Get the value of tipo
     *
     * @return  string
     */ 
    public function getTipo()
    {
        return $this->tipo;
    }

    /**
     * Set the value of tipo
     *
     * @param  string  $tipo
     */ 
    public function setTipo(string $tipo)
    {
        $this->tipo = $tipo;
    }
}
