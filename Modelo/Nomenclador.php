<?php

namespace Modelo;

/**
 * Description of Nomenclador
 *
 * @author usuario
 */
class Nomenclador extends \Uargflow\ModeloGenerico
{

    /**
     *
     * @var int
     */
    protected $fk_inciso, $fk_partida_principal, $fk_partida_parcial;

    /**
     *
     * @var String
     */
    protected $inciso, $partida_principal, $partida_parcial;


    function __construct($arrayDatos)
    {

        parent::mapeoAtributosArray($arrayDatos);
    }
    
    /**
     * Get the value of fk_partida_parcial
     *
     * @return  int
     */ 
    public function getFk_partida_parcial()
    {
        return $this->fk_partida_parcial;
    }

    function __toString()
    {
        if($this->getFk_partida_parcial()== NULL){
            return sprintf("%04d", $this->getId()) . " - " . $this->partida_principal . " (En " . $this->fk_inciso . " - " . $this->inciso . ")";
        }
        return sprintf("%04d", $this->getId()) . " - " . $this->partida_parcial . " (En " . $this->fk_inciso . " - " . $this->inciso . " / " . $this->fk_partida_principal . " - " . $this->partida_principal . ")";
    }
}
