<?php

namespace Mappers;

class EntradaAjax
{

    // DB table to use
    protected $table, $primaryKey, $sql_details, $columns;


    function __construct()
    {


        // Table's primary key
        $this->primaryKey = 'id';

        // Array of database columns which should be read and sent back to DataTables.
        // The `db` parameter represents the column name in the database, while the `dt`
        // parameter represents the DataTables column identifier. In this case simple
        // indexes



        // SQL server connection information
        $this->sql_details = array(
            'host' => \Cruda\BDConfig::HOST,
            'user' => \Cruda\BDConfig::USUARIO,
            'pass' => \Cruda\BDConfig::PASS,
            'db'   => \Cruda\BDConfig::SCHEMA,
        );

        $this->columns = array(
            array('db' => 'fecha_movimiento',  'dt' => 2),
            array('db' => 'autorizacion_ingreso',  'dt' => 3),
            array('db' => 'razon_social',  'dt' => 4),
            array('db' => 'orden_compra',  'dt' => 5),
            array('db' => 'tipo_comprobante',  'dt' => 6,
            'formatter' => function ($d) {
                return  $d . ' ('.$d.')';
            }),
            array('db' => 'derivado_total_comprobante',  'dt' => 7),
            array('db' => 'articulo',  'dt' => 8),
            array('db' => 'id',  'dt' => 10),
            array(
                'db' => 'id',
                'dt' => 0,
                'formatter' => function ($d) {
                    return '<a class="btn btn-outline-warning" href="#" onclick="enviaID('. $d .', false)" data-toggle="modal" data-target="#modalClave" role="button"><i class="oi oi-pencil"></i>Editar</a>
                            <a class="btn btn-outline-danger" href="#" onclick="enviaID('. $d .', true)" data-toggle="modal" data-target="#modalClave" role="button"><i class="oi oi-circle-x"></i>Eliminar</a>';
                }
            )
        );


        $this->table = 'vw_movimiento_entrada_nueva';
    }


    /**
     * Get the value of table
     */
    public function getTable()
    {
        return $this->table;
    }

    /**
     * Get the value of primaryKey
     */ 
    public function getPrimaryKey()
    {
        return $this->primaryKey;
    }

    /**
     * Get the value of columns
     */ 
    public function getColumns()
    {
        return $this->columns;
    }

    /**
     * Get the value of sql_details
     */ 
    public function getSqlDetails()
    {
        return $this->sql_details;
    }
}
