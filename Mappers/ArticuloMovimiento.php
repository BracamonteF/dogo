<?php

namespace Mappers;

/**
 * Mapper de la clase ArtículoMovimiento
 * @author Eder dos Santos - esantos@uarg.unpa.edu.ar
 */
class ArticuloMovimiento extends \Cruda\BDMapper implements \Cruda\MapperInterface
{

    protected $nombreView;

    function __construct()
    {
        $this->nombreTabla = "movimiento_articulo";
        $this->nombreView = "vw_movimiento_articulo";
        $this->nombreAtributoId = "id";
        parent::__construct();
    }

    public function findByIdMovimiento($idMovimiento)
    {
        return $this->findAll(' WHERE fk_movimiento = ' . $idMovimiento);
    }

    public function findArticuloEntradaByIdMovimientoAndTipoBien($idMovimiento, $tipoBien)
    {
        if ($tipoBien == 'todos') {
            $this->query = "SELECT * FROM vw_movimiento_articulo_entrada Where fk_movimiento = $idMovimiento AND distrito = '{$_SESSION['distrito']}' ORDER BY fk_movimiento ASC ";
        } else if ($tipoBien == 'consumo') {
            $this->query = "SELECT * FROM vw_movimiento_articulo_entrada Where fk_movimiento = $idMovimiento AND SUBSTRING(descripcion, 1, 1) = '2' AND distrito = '{$_SESSION['distrito']}' ORDER BY fk_movimiento ASC ";
        } else if ($tipoBien == 'fijo') {
            $this->query = "SELECT * FROM vw_movimiento_articulo_entrada Where fk_movimiento = $idMovimiento AND SUBSTRING(descripcion, 1, 1) = '4' AND distrito = '{$_SESSION['distrito']}' ORDER BY fk_movimiento ASC ";
        }

        $this->resultset = $this->bdconexion->query($this->query);
        if (!$this->resultset) {
            throw new \Exception($this->bdconexion->error, $this->bdconexion->errno);
        }

        return $this->resultset->fetch_all(MYSQLI_ASSOC);
    }

    public function findArticuloEntradaByIdMovimiento($idMovimiento)
    {

        $this->query = "SELECT * FROM vw_movimiento_articulo_entrada Where fk_movimiento = $idMovimiento AND distrito = '{$_SESSION['distrito']}' ORDER BY fk_movimiento ASC ";


        $this->resultset = $this->bdconexion->query($this->query);
        if (!$this->resultset) {
            throw new \Exception($this->bdconexion->error, $this->bdconexion->errno);
        }

        return $this->resultset->fetch_all(MYSQLI_ASSOC);
    }

    public function findArticuloSalidaByIdMovimientoAndTipoBien($idMovimiento, $tipoBien)
    {
        if ($tipoBien == 'todos') {
            $this->query = "SELECT * FROM vw_movimiento_articulo_salida Where fk_movimiento = $idMovimiento AND distrito = '{$_SESSION['distrito']}' ORDER BY fk_movimiento ASC ";
        } else if ($tipoBien == 'consumo') {
            $this->query = "SELECT * FROM vw_movimiento_articulo_salida Where fk_movimiento = $idMovimiento AND SUBSTRING(descripcion, 1, 1) = '2' AND distrito = '{$_SESSION['distrito']}' ORDER BY fk_movimiento ASC ";
        } else if ($tipoBien == 'fijo') {
            $this->query = "SELECT * FROM vw_movimiento_articulo_salida Where fk_movimiento = $idMovimiento AND SUBSTRING(descripcion, 1, 1) = '4' AND distrito = '{$_SESSION['distrito']}' ORDER BY fk_movimiento ASC ";
        }

        $this->resultset = $this->bdconexion->query($this->query);
        if (!$this->resultset) {
            throw new \Exception($this->bdconexion->error, $this->bdconexion->errno);
        }

        return $this->resultset->fetch_all(MYSQLI_ASSOC);
    }

    public function findByRangoAutorizaciónIngreso($numeroInicial, $numeroFinal)
    {
        $this->query = "SELECT * FROM vw_movimiento_articulo_entrada Where autorizacion_ingreso >= {$numeroInicial} AND autorizacion_ingreso <= {$numeroFinal} AND distrito = '{$_SESSION['distrito']}' ORDER BY fk_movimiento ASC ";

        $this->resultset = $this->bdconexion->query($this->query);
        if (!$this->resultset) {
            throw new \Exception($this->bdconexion->error, $this->bdconexion->errno);
        }

        return $this->resultset;
    }

    public function findByIdMovimientoIdArticulo($idMovimiento, $idartuclo)
    {
        return $this->findAll(' WHERE fk_movimiento = ' . $idMovimiento . ' AND fk_articulo = ' . $idartuclo);
    }

    public function findAll($filtrosBusqueda = null)
    {
        $this->query = "SELECT * FROM " . $this->nombreView . $this->bdconexion->escape_string($filtrosBusqueda);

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

    /**
     * 
     * @param \Modelo\ArticuloMovimiento $Objeto
     * @return Int 
     */
    public function insert($Objeto)
    {

        $this->query = "INSERT INTO {$this->nombreTabla} "
            . "VALUES (NULL, '"
            . $this->bdconexion->escape_string($Objeto->getFk_movimiento())
            . $this->bdconexion->escape_string($Objeto->getFk_articulo())
            . $this->bdconexion->escape_string($Objeto->getCantidad())
            . $this->bdconexion->escape_string($Objeto->getEstado())
            . $this->bdconexion->escape_string($Objeto->getPrecio_unitario())
            . $this->bdconexion->escape_string($Objeto->getDescripcion()) . "')";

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
