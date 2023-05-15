<?php

namespace Mappers;


class Modelo_marca extends \Cruda\BDMapper implements \Cruda\MapperInterface
{

    function __construct()
    {
        $this->nombreTabla = "modelo_marca";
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
