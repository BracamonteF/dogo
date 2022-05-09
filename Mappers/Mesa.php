<?php

namespace Mappers;
/**
 * Mapper de la clase Mesa
 * 
 * @author Eder dos Santos - esantos@uarg.unpa.edu.ar
 * @todo 06/05/2022 Crear método deleteAll(), A diferencia de delete, no filtra clausula WHERE ni tiene parámetro.
 * 
 * 
 */
class Mesa extends \Uargflow\BDMapper implements \Uargflow\MapperInterface  {
    
    function __construct() {
        $this->nombreTabla = "mesa";
        $this->nombreAtributoId = "id";
    }

    public function findAll($filtrosBusqueda = null) {
        parent::findAll($filtrosBusqueda);
    }

    /**
     * 
     * @todo Codificar
     */
    public function findById($id) {
        parent::findById($id);
    }

    /**
     * 
     * @param Int $idObjeto 
     */
    public function delete($idObjeto) {
        parent::delete($idObjeto);
    }

    /**
     * @param \Modelo\Mesa $Objeto 
     * @todo Codificar
     */
    public function insert($Objeto) {
        ;
    }

    /**
     * @param \Modelo\Mesa $Objeto 
     * @todo Codificar
     */
    public function update($Objeto) {
        ;
    }

    
}
