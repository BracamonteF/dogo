<?php

namespace Mappers;

/**
 * Mapper de la clase Deposito
 * @author Victor Valentin
 */
class Deposito extends \Cruda\BDMapper implements \Cruda\MapperInterface
{

    function __construct()
    {
        $this->nombreTabla = "deposito";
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

}
