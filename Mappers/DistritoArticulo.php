<?php

namespace Mappers;

/**
 * Mapper de la clase DistritoArtículo
 * @author Eder dos Santos - esantos@uarg.unpa.edu.ar
 */
class DistritoArticulo extends \Cruda\BDMapper implements \Cruda\MapperInterface
{

    protected $nombreView;

    function __construct()
    {
        $this->nombreTabla = "distrito_articulo";
        $this->nombreView = "vw_distrito_articulo";
        $this->nombreAtributoId = "id";
        parent::__construct();
    }

    public function findByIdMovimiento($idMovimiento)
    {
        return $this->findAll(' WHERE fk_movimiento = ' . $idMovimiento);
    }

    public function findAll($filtrosBusqueda = null)
    {
        $this->query = "SELECT * FROM " . $this->nombreTabla . $this->bdconexion->escape_string($filtrosBusqueda);

        $this->resultset = $this->bdconexion->query($this->query);
        if(!$this->resultset){
            throw New \Exception($this->bdconexion->error, $this->bdconexion->errno);
        }

        return $this->resultset->fetch_all(MYSQLI_ASSOC);
    }

    public function findById($id)
    {
        return parent::findById($id);
    }

    public function delete($idObjeto)
    {
        return parent::delete($idObjeto);
    }

    /**
     * 
     * @param \Modelo\DistritoArticulo $Objeto
     * @return Int 
     */
    public function insert($Objeto)
    {

        $this->query = "INSERT INTO {$this->nombreTabla} "
            . "VALUES (NULL, "
            . $this->bdconexion->escape_string($Objeto->getFk_distrito()) . ", "
            . $this->bdconexion->escape_string($Objeto->getFk_articulo()) . ", "
            . $this->bdconexion->escape_string($Objeto->getDerivado_stock()) . ", "
            . $this->bdconexion->escape_string($Objeto->getDerivado_precio()) . ", "
            . $this->bdconexion->escape_string($Objeto->getDerivado_saldo()). ")";

        try {
            $this->ejecutarQuery();
        } catch (\Exception $ex) {
            throw $ex;
        }

        return $this->bdconexion->insert_id;
    }

    public function update($Objeto)
    {;
    }
}
