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

        return parent::findAll($filtrosBusqueda = null);
        /*$this->query = "SELECT * FROM " . $this->nombreTabla . $this->bdconexion->escape_string($filtrosBusqueda);

        $this->resultset = $this->bdconexion->query($this->query);
        if (!$this->resultset) {
            throw new \Exception($this->bdconexion->error, $this->bdconexion->errno);
        }

        return $this->resultset->fetch_all(MYSQLI_ASSOC);*/
    }

    public function stockArticulos($distrito = null, $articulos = null)
    {
        $articulosEncontrados = array();
        $articulosBD = array();
        $articulosAInformar = array();

        if ($articulos != "") {
            $articulosAInformar = $articulos;
        } else {

            $articulosTodos = $this->findAll();
var_dump($articulosTodos);
die;
            foreach ($articulosTodos as $articuloTodo) {

                $articulosBD[] =  $articuloTodo["fk_articulo"];
                
            }

            $articulosAInformar = $articulosBD;
        }

        foreach ($articulosAInformar as $articuloAInformar) {

            if ($distrito == null) {
                $articuloBuscado = $this->findAll(' WHERE fk_articulo = ' . $articuloAInformar . ' AND derivado_stock > 0');
            }
            if ($distrito != null) {
                $articuloBuscado = $this->findAll(' WHERE fk_articulo = ' . $articuloAInformar . ' AND fk_distrito = ' . $distrito . ' AND derivado_stock > 0');
            }

            $articulosEncontrados[] = $articuloBuscado;
        }

        return $articulosEncontrados;
    }

    public function findById($id)
    {
        return parent::findById($id);
    }

    public function deleteArticulo($idObjeto)
    {
        $this->query = "DELETE FROM {$this->nombreTabla} "
            . "WHERE {$this->nombreAtributoId} = '{$idObjeto}'";

        try {
            $this->ejecutarQuery();
        } catch (\Exception $ex) {
            throw $ex;
        }

        return true;
    }

    /**
     * 
     * @param \Modelo\DistritoArticulo $Objeto
     * @return Int 
     */
    public function insert($Objeto)
    {

        $this->query = "INSERT INTO {$this->nombreTabla} "
            . "VALUES ( "
            . $this->bdconexion->escape_string($Objeto->getFk_distrito()) . ", "
            . $this->bdconexion->escape_string($Objeto->getFk_articulo()) . ", "
            . $this->bdconexion->escape_string($Objeto->getDerivado_stock()) . ", "
            . $this->bdconexion->escape_string($Objeto->getDerivado_precio()) . ", "
            . $this->bdconexion->escape_string($Objeto->getDerivado_saldo()) . ")";

        try {
            $this->ejecutarQuery();
        } catch (\Exception $ex) {
            throw $ex;
        }

        return $this->bdconexion->insert_id;
    }
    
    function findArticuloDistrito($fk_distrito, $fk_articulo) {

        $this->query = "SELECT * FROM ".
        $this->nombreTabla .
        " WHERE fk_articulo = " .
        $fk_articulo .
        " AND fk_distrito = ". 
        $fk_distrito;
        $this->resultset = $this->bdconexion->query($this->query);

        if(!$this->resultset){
            throw New \Exception($this->bdconexion->error, $this->bdconexion->errno);
        }

        return $this->resultset->fetch_assoc();
    }

   
}
