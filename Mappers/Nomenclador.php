<?php

namespace Mappers;

/**
 * Mapper de la clase Nomenclador
 * @author Eder dos Santos - esantos@uarg.unpa.edu.ar
 */
class Nomenclador extends \Uargflow\BDMapper implements \Uargflow\MapperInterface
{

    function __construct()
    {
        $this->nombreTabla = "nomenclador.nomenclador";
        $this->nombreAtributoId = "id";
        parent::__construct();
    }

    public function findAll($filtrosBusqueda = null)
    {
        return parent::findAll($filtrosBusqueda);
    }

    public function findById($id)
    {
        return parent::findById($id);
    }

    public function delete($idObjeto)
    {
        ;
    }

    public function insert($Objeto)
    {
        ;
    }

    public function update($Objeto)
    {
        ;
    }
    
}
