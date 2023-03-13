<?php

namespace Mappers;

/**
 * 
 * @author @edersantos1981
 * @author @BracamonteF
 * @author @VictorHValentin
 * 
 */
class ClaveEditar extends \Cruda\BDMapper implements \Cruda\MapperInterface
{

    protected $tablaRoles;
    protected $nombreAtributoIdSistema;
    protected $nombreAtributoIdUsuario;

    function __construct()
    {
        $this->nombreAtributoIdSistema = "fk_sistema";
        $this->nombreAtributoIdUsuario = "fk_usuario";
        $this->nombreTabla = \Cruda\BDConfig::SCHEMA_USUARIOS . ".clave_edision";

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
        return parent::delete($idObjeto);
    }

    /**
     * 
     * @param \Modelo\ClaveEditar $Objeto
     * @return Int 
     */
    public function insert($Objeto)
    {;
    }

    /**
     * @param \modelo\ClaveEditar $Objeto
     */
    public function update($Objeto)
    {;
    }

    /**
     * @return array 
     */
    function verificarClaveEdision($clave)
    {
        try {

            $this->query = "SELECT * "
                . "FROM {$this->nombreTabla} AS CV "
                . "WHERE CV.clave = " . $clave;

            $this->ejecutarQuery();

        } catch (\Exception $ex) {
            throw $ex;
        }

        return (bool) $this->resultset->num_rows;
    }

}
