<?php

namespace Modelo;

/**
 * Description of MovimientoSalida
 *
 * @author usuario
 */
class MovimientoSalida extends \Modelo\Movimiento
{


    /**
     *
     * @var ArticuloMovimiento[]
     */
    protected $articulos_movimiento;

    /**
     *
     * @var int
     */
    protected $numero_comprobante, $movimiento, $fk_destino, $transportista, $fk_deposito, $derivado_total_comprobante, $fk_solicitante, $fk_tipo_comprobante, $Tipo_comprobante_asociado, $Numero_comprobante_asociado;

    /**
     *
     * @var string
     */
    protected $fecha_movimiento, $Fecha_comprobante_asociado, $tipo,  $transito, $nombre_destino;

    function __construct($arrayDatos)
    {

        parent::mapeoAtributosArray($arrayDatos);
    }

    /**
     * Get the value of fk_tipo_comprobante
     *
     * @return int
     */
    public function getFkTipoComprobante()
    {
        return $this->fk_tipo_comprobante;
    }

    /**
     * Set the value of fk_tipo_comprobante
     *
     * @param int $fk_tipo_comprobante
     */
    public function setFkTipoComprobante($fk_tipo_comprobante)
    {
        $this->fk_tipo_comprobante = $fk_tipo_comprobante;

    }
    
    /**
     * Get the value of fk_solicitante
     *
     * @return int
     */
    public function getFkSolicitante()
    {
        return $this->fk_solicitante;
    }

    /**
     * Set the value of fk_solicitante
     *
     * @param int $fk_solicitante
     */
    public function setFkSolicitante($fk_solicitante)
    {
        $this->fk_solicitante = $fk_solicitante;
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
     * Get the value of destino
     *
     * @return  int
     */
    public function getDestino()
    {
        return $this->fk_destino;
    }

    /**
     * Get the value of fecha_movimiento
     *
     * @return  string
     */
    public function getFecha_movimiento()
    {
        return $this->fecha_movimiento;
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
     * Get the value of articulos_movimiento
     *
     * @return  ArticuloMovimiento[]
     */
    public function getArticulos_movimiento()
    {
        return $this->articulos_movimiento;
    }

    /**
     * Set the value of articulos_movimiento
     *
     * @param  array  $articulos_movimiento
     */
    public function setArticulos_movimiento($articulos_movimiento)
    {
        foreach ($articulos_movimiento as $articulo_movimiento) {
            $this->articulos_movimiento[] = new \Modelo\ArticuloMovimiento($articulo_movimiento);
        }
    }
    /**
     * Get the value of derivado_total_comprobante
     */
    public function getTotal_comprobante()
    {
        return $this->derivado_total_comprobante;
    }

    /**
     * Set the value of derivado_total_comprobante
     */
    public function setTotal_comprobante($derivado_total_comprobante)
    {
        $this->derivado_total_comprobante = $derivado_total_comprobante;
    }

    /**
     * Get the value of Tipo_comprobante_asociado
     *
     * @return  int
     */ 
    public function getTipo_comprobante_asociado()
    {
        return $this->Tipo_comprobante_asociado;
    }

    /**
     * Set the value of Tipo_comprobante_asociado
     *
     * @param  int  $Tipo_comprobante_asociado
     */ 
    public function setTipo_comprobante_asociado(int $Tipo_comprobante_asociado)
    {
        $this->Tipo_comprobante_asociado = $Tipo_comprobante_asociado;

    }

    /**
     * Get the value of Numero_comprobante_asociado
     *
     * @return  int
     */ 
    public function getNumero_comprobante_asociado()
    {
        return $this->Numero_comprobante_asociado;
    }

    /**
     * Set the value of Numero_comprobante_asociado
     *
     * @param  int  $Numero_comprobante_asociado
     */ 
    public function setNumero_comprobante_asociado(int $Numero_comprobante_asociado)
    {
        $this->Numero_comprobante_asociado = $Numero_comprobante_asociado;

    }

    /**
     * Get the value of Fecha_comprobante_asociado
     *
     * @return  string
     */ 
    public function getFecha_comprobante_asociado() 
    {
        return $this->Fecha_comprobante_asociado;
    }

    /**
     * Set the value of Fecha_comprobante_asociado
     *
     * @param  string  $Fecha_comprobante_asociado
     */ 
    public function setFecha_comprobante_asociado($Fecha_comprobante_asociado)
    {
        $this->Fecha_comprobante_asociado = $Fecha_comprobante_asociado;

    }

    /**
     * Get the value of numero_comprobante
     *
     * @return  int
     */ 
    public function getNumero_comprobante()
    {
        return $this->numero_comprobante;
    }

    /**
     * Set the value of numero_comprobante
     *
     * @param  int  $numero_comprobante
     */ 
    public function setNumero_comprobante($numero_comprobante)
    {
        $this->numero_comprobante = $numero_comprobante;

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

    /**
     * Get the value of transportista
     *
     * @return  int
     */ 
    public function getTransportista()
    {
        return $this->transportista;
    }

    /**
     * Set the value of transportista
     *
     * @param  int  $transportista
     */ 
    public function setTransportista(string $transportista)
    {
        $this->transportista = $transportista;
    }

    /**
     * Get the value of transito
     *
     * @return  string
     */ 
    public function getTransito()
    {
        return $this->transito;
    }

    /**
     * Set the value of transito
     *
     * @param  string  $transito
     */ 
    public function setTransito(string $transito)
    {
        $this->transito = $transito;
    }

    /**
     * Get the value of fk_deposito
     *
     * @return  int
     */ 
    public function getFk_deposito()
    {
        return $this->fk_deposito;
    }

    /**
     * Set the value of fk_deposito
     *
     * @param  int  $fk_deposito
     */ 
    public function setFk_deposito(int $fk_deposito)
    {
        $this->fk_deposito = $fk_deposito;
    }

    /**
     * Get the value of nombre_destino
     *
     * @return  string
     */ 
    public function getNombre_destino()
    {
        return $this->nombre_destino;
    }

    /**
     * Set the value of nombre_destino
     *
     * @param  string  $nombre_destino
     *
     * @return  self
     */ 
    public function setNombre_destino(string $nombre_destino)
    {
        $this->nombre_destino = $nombre_destino;

        return $this;
    }
}
