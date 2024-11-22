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

    public function findAllCombustible($distrito)
    {
        $this->query = "SELECT * FROM " . $this->nombreTabla . " WHERE fk_distrito = ".$distrito." AND combustible = 'SI'";
        $this->resultset = $this->bdconexion->query($this->query);

        if (!$this->resultset) {
            throw new \Exception($this->bdconexion->error, $this->bdconexion->errno);
        }

        return $this->resultset->fetch_all(MYSQLI_ASSOC);
    }


    public function findById($id)
    {
        return parent::findById($id);
    }

}
