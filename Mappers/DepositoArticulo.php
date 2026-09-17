<?php

namespace Mappers;

/**
 * Mapper de la clase DepositoArticulo
 * @author Facundo Bracamonte
 */
class DepositoArticulo extends \Cruda\BDMapper implements \Cruda\MapperInterface
{

    protected $nombreView;

    function __construct()
    {
        $this->nombreTabla = "deposito_articulo";
        $this->nombreView = "vw_deposito_articulo";
        $this->nombreAtributoId = "id";
        parent::__construct();
    }

    public function findByIdMovimiento($idMovimiento)
    {
        return $this->findAll(' WHERE fk_movimiento = ' . $idMovimiento);
    }

    public function findBydistrito($distrito){
        return $this->findAll(
            " INNER JOIN deposito ON " . $this->nombreTabla . ".fk_deposito = deposito.id" .
            " WHERE fk_distrito = " . $distrito);
    }

    public function findAll($filtrosBusqueda = null)
    {
        return parent::findAll($filtrosBusqueda);
    }

    public function findEstanteriasByZona($zona)
    {

        $this->query = "SELECT zona, estanteria FROM " . $this->nombreTabla . " WHERE zona='" . $zona . "' GROUP BY zona, estanteria";

        $this->resultset = $this->bdconexion->query($this->query);
        if (!$this->resultset) {
            throw new \Exception($this->bdconexion->error, $this->bdconexion->errno);
        }

        return $this->resultset->fetch_all(MYSQLI_ASSOC);
    }

    public function findArticulos($filtrosBusqueda = null)
    {

        $this->query = "SELECT * FROM " . $this->nombreTabla . $this->bdconexion->escape_string($filtrosBusqueda);

        $this->resultset = $this->bdconexion->query($this->query);
        if (!$this->resultset) {
            throw new \Exception($this->bdconexion->error, $this->bdconexion->errno);
        }

        $fila = mysqli_num_rows($this->resultset);

        if ($fila != 0) {

            $articuloBuscado = $this->resultset->fetch_all(MYSQLI_ASSOC);
            $this->query = "SELECT descripcioncompleta FROM vw_articulo_descripcion_completa WHERE id = " . $articuloBuscado[0]["fk_articulo"];

            $this->resultset = $this->bdconexion->query($this->query);
            if (!$this->resultset) {
                throw new \Exception($this->bdconexion->error, $this->bdconexion->errno);
            }
            $descripcion = $this->resultset->fetch_all(MYSQLI_ASSOC)[0]["descripcioncompleta"];

            $articuloBuscado[0]["descripcioncompleta"] = $descripcion;

            $this->query = "SELECT unidad_medida.descripcion AS descripcion FROM unidad_medida JOIN articulo ON unidad_medida.id = articulo.fk_unidad_medida WHERE articulo.id = " . $articuloBuscado[0]["fk_articulo"];

            $this->resultset = $this->bdconexion->query($this->query);
            if (!$this->resultset) {
                throw new \Exception($this->bdconexion->error, $this->bdconexion->errno);
            }
            $unidad = $this->resultset->fetch_all(MYSQLI_ASSOC)[0]["descripcion"];

            $articuloBuscado[0]["unidad_medida"] = $unidad;

            return $articuloBuscado[0];
        } else {
            return false;
        }
    }

    public function findAllFKArticulos()
    {
        $this->query = "SELECT DISTINCT fk_articulo FROM " . $this->nombreTabla;

        $this->resultset = $this->bdconexion->query($this->query);
        if (!$this->resultset) {
            throw new \Exception($this->bdconexion->error, $this->bdconexion->errno);
        }

        return $this->resultset->fetch_all(MYSQLI_ASSOC);
    }

    //Función que busca por distritos
    public function stockArticulos($deposito = null, $distrito = null, $articulos = null)
    {

        $articulosEncontrados = array();
        $articulosBD = array();
        $articulosAInformar = array();
        $articuloBuscado = null;

        if (isset($articulos) && !empty($articulos)) {
            // Asegurar que $articulos es un array, incluso si viene un solo valor
            if (!is_array($articulos)) {
                $articulosAInformar = [$articulos];
            } else {
                $articulosAInformar = $articulos;
            }
        } else {
            $articulosTodos = $this->findAllFKArticulos();

            foreach ($articulosTodos as $articuloTodo) {
                $articulosBD[] =  $articuloTodo["fk_articulo"];
            }

            $articulosAInformar = $articulosBD;
        }

        foreach ($articulosAInformar as $articuloAInformar) {
            if ($distrito == 0) { // BUSCA ARTICULOS CON STOCK EN TODOS LOS DISTRITOS
                $articuloBuscado = $this->findArticulos(' WHERE fk_articulo = '
                    . $articuloAInformar
                    . ' AND derivado_stock > 0');
            } else { // BUSCA ARTICULOS CON STOCK EN EL DISTRITO SELECCIONADO
                if ($deposito == 0) { // BUSCA ARTICULOS CON STOCK EN TODOS LOS DEPOSITOS DEL DISTRITO SELECCIONADO
                    $articuloBuscado = $this->findArticulos(
                        " INNER JOIN deposito ON " . $this->nombreTabla . ".fk_deposito = deposito.id" .
                            " INNER JOIN distritos.distritos ON deposito.fk_distrito = distritos.distritos.id" .
                            " WHERE fk_articulo = " . $articuloAInformar .
                            " AND distritos.distritos.id = " . $distrito .
                            " AND derivado_stock > 0"
                    );
                } else { // BUSCA ARTICULOS CON STOCK EN EL DEPOSITO SELECCIONADO DEL DISTRITO SELECCIONADO
                    $articuloBuscado = $this->findArticulos(
                        " INNER JOIN deposito ON " . $this->nombreTabla . ".fk_deposito = deposito.id" .
                            " INNER JOIN distritos.distritos ON deposito.fk_distrito = distritos.distritos.id" .
                            " WHERE fk_articulo = " . $articuloAInformar .
                            " AND distritos.distritos.id = " . $distrito .
                            " AND fk_deposito = " . $deposito .
                            " AND derivado_stock > 0"
                    );
                }
            }
            if ($articuloBuscado != null) {
                $articulosEncontrados[] = $articuloBuscado;
            }
        }

        return $articulosEncontrados;
    }


    //Función que busca por distritos
    public function sinStockArticulos($distrito = null, $articulos = null)
    {
        $articulosEncontrados = array();
        $articulosBD = array();
        $articulosAInformar = array();

        if (isset($articulos) && !empty($articulos)) {
            $articulosAInformar = $articulos;
        } else {

            $articulosTodos = $this->findAllFKArticulos();

            foreach ($articulosTodos as $articuloTodo) {

                $articulosBD[] =  $articuloTodo["fk_articulo"];
            }

            $articulosAInformar = $articulosBD;
        }

        foreach ($articulosAInformar as $articuloAInformar) {

            if ($distrito == null) {
                $articuloBuscado = $this->findArticulos(' WHERE fk_articulo = ' . $articuloAInformar . ' AND derivado_stock = 0');
            }
            if ($distrito != null) {
                $articuloBuscado = $this->findArticulos(
                    " INNER JOIN deposito ON " . $this->nombreTabla . ".fk_deposito = deposito.id " .
                        " INNER JOIN distritos.distritos ON deposito.fk_distrito = distritos.distritos.id " .
                        " WHERE fk_articulo = " . $articuloAInformar .
                        " AND distritos.distritos.id = " . $distrito .
                        " AND derivado_stock = 0"
                );
            }
            if ($articuloBuscado != false) {
                $articulosEncontrados[] = $articuloBuscado;
            }
        }

        return $articulosEncontrados;
    }

    public function findById($id)
    {
        return parent::findById($id);
    }

    public function findUbicacionById($id)
    {
        $this->query = "SELECT * FROM " . $this->nombreTabla .
            " INNER JOIN deposito ON " . $this->nombreTabla . ".fk_deposito = deposito.id
               INNER JOIN distritos ON deposito.fk_distrito = distritos.id
               WHERE distritos.id = " . $_SESSION['distrito'] .
            " AND " . $this->nombreTabla . ".fk_articulo = " . $id;
        
        //var_dump($this->query);

        $this->resultset = $this->bdconexion->query($this->query);
        if (!$this->resultset) {
            throw new \Exception($this->bdconexion->error, $this->bdconexion->errno);
        }

        return $this->resultset->fetch_all(MYSQLI_ASSOC);
    }

    public function findUbicacionByDistrito()
    {
        $this->query = "SELECT * FROM " . $this->nombreTabla .
            " INNER JOIN deposito ON " . $this->nombreTabla . ".fk_deposito = deposito.id
               INNER JOIN distritos ON deposito.fk_distrito = distritos.id
               WHERE distritos.id = " . $_SESSION['distrito'];
        
        //var_dump($this->query);

        $this->resultset = $this->bdconexion->query($this->query);
        if (!$this->resultset) {
            throw new \Exception($this->bdconexion->error, $this->bdconexion->errno);
        }

        return $this->resultset->fetch_all(MYSQLI_ASSOC);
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
     * @param \Modelo\DepositoArticulo $Objeto
     * @return Int 
     */
    public function insert($Objeto)
    {

        $this->query = "INSERT INTO {$this->nombreTabla} "
            . "VALUES ( "
            . $this->bdconexion->escape_string($Objeto->getFk_deposito()) . ", "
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

    /**
     * 
     * @param \Modelo\DepositoArticulo $Objeto
     *
     */
    function update($Objeto)
    {
        $this->query = "UPDATE {$this->nombreTabla} SET "
            . "zona = '" . $Objeto->getZona() . "', "
            . "estanteria = " . $Objeto->getEstanteria() . ", "
            . "estante = '" . $Objeto->getEstante() . "', "
            . "posicion = " . $Objeto->getPosicion() . " "
            . "WHERE fk_deposito = {$Objeto->getFk_deposito()} AND fk_articulo = {$Objeto->getFk_articulo()}";

        try {
            $this->ejecutarQuery();
        } catch (\Exception $ex) {
            throw $ex;
        }
        return true;
    }

    //Función que busca por distritos
    function findArticuloDistrito($fk_distrito, $fk_articulo)
    {

        $this->query = "SELECT * FROM " . $this->nombreTabla .
            " INNER JOIN deposito ON " . $this->nombreTabla . ".fk_deposito = deposito.id
        INNER JOIN distritos ON deposito.fk_distrito = distritos.id
        WHERE " . $this->nombreTabla . ".fk_articulo = " . $fk_articulo .
            " AND distritos.id = " . $fk_distrito;

        $this->resultset = $this->bdconexion->query($this->query);

        if (!$this->resultset) {
            throw new \Exception($this->bdconexion->error, $this->bdconexion->errno);
        }

        return $this->resultset->fetch_assoc();
    }

    function findArticuloDistritoAll($fk_distrito, $fk_articulo)
{
    $this->query = "SELECT " . $this->nombreTabla . ".* FROM " . $this->nombreTabla .
        " INNER JOIN deposito ON " . $this->nombreTabla . ".fk_deposito = deposito.id
        INNER JOIN distritos ON deposito.fk_distrito = distritos.id
        WHERE " . $this->nombreTabla . ".fk_articulo = " . $fk_articulo .
        " AND distritos.id = " . $fk_distrito;
 
    $this->resultset = $this->bdconexion->query($this->query);
 
    if (!$this->resultset) {
        throw new \Exception($this->bdconexion->error, $this->bdconexion->errno);
    }
 
    return $this->resultset->fetch_all(MYSQLI_ASSOC);
}
 

    function moverEstanteria($zonaActual, $estanteria, $zonaNueva)
    {
        try {
            $this->query = "UPDATE {$this->nombreTabla} SET "
                . "zona = '{$zonaNueva}' "
                . "WHERE zona = '{$zonaActual}' AND estanteria = {$estanteria}'";


            $this->ejecutarQuery();
        } catch (\Exception $ex) {
            throw $ex;
        }
        return true;
    }

    //Función que busca por deposito
    function findArticuloDeposito($fk_deposito, $fk_articulo)
    {

        $this->query = "SELECT * FROM " . $this->nombreTabla .
            " WHERE fk_articulo = " . $fk_articulo .
            " AND fk_deposito = " . $fk_deposito;

        $this->resultset = $this->bdconexion->query($this->query);

        if (!$this->resultset) {
            throw new \Exception($this->bdconexion->error, $this->bdconexion->errno);
        }

        return $this->resultset->fetch_assoc();
    }

    function findArticulo($fk_articulo)
    {

        $this->query = "SELECT * FROM " . $this->nombreTabla .
            " WHERE fk_articulo = " . $fk_articulo;

        $this->resultset = $this->bdconexion->query($this->query);

        if (!$this->resultset) {
            throw new \Exception($this->bdconexion->error, $this->bdconexion->errno);
        }

        return $this->resultset->fetch_all(MYSQLI_ASSOC);
    }
}
