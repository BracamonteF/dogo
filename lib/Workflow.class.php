<?php


include_once 'Constantes.Class.php';
include_once 'ObjetoDatos.class.php';

class Permiso {

    public $idpermiso;
    public $nombre;

    /**
     *
     * @var mysqli_result 
     */
    protected $datos;

}

class Rol {

    public $idrol;
    public $nombre;

    /**
     *
     * @var Permiso[]
     */
    public $permisos = array();

    /**
     *
     * @var mysqli_result 
     */
    protected $datos;

    public function __construct() {
        $this->setPermisos();
    }

    public function setPermisos() {

        $this->datos = ObjetoDatos::getInstancia()->ejecutarQuery(""
                . "SELECT p.idpermiso, nombre "
                . "FROM " . Cruda\Constantes::BD_USERS . ".PERMISO p "
                . "JOIN " . Cruda\Constantes::BD_USERS . ".ROL_PERMISO rp ON p.idpermiso = rp.idpermiso "
                . "WHERE rp.idrol = {$this->idrol} ");

        for ($x = 0; $x < $this->datos->num_rows; $x++) {
            $this->permisos[] = $this->datos->fetch_object("Permiso");
        }
    }

}

class Usuario {

    const METODO_MANUAL = "Manual";
    const METODO_GOOGLE = "Google";
    const USUARIO_INHABILITADO = 'Inhabilitado';
    const USUARIO_ACTIVO = 'Activo';

    public $idusuario;
    public $email;
    public $nombre;
    public $metodologin;
    public $estado;

    /**
     *
     * @var mysqli_result 
     */
    protected $datos;

    /**
     *
     * @var Rol[] 
     */
    public $roles;

    function __construct($email_, $metodo_ = self::METODO_MANUAL) {

        $this->datos = ObjetoDatos::getInstancia()->ejecutarQuery(""
                . "SELECT idusuario, nombre "
                . "FROM " . Cruda\Constantes::BD_USERS . ".USUARIO "
                . "WHERE email = '{$email_}' "
                . "AND metodologin = '{$metodo_}'");

        if (!$this->datos->num_rows) {
            return null;
        }

        /*
         * 2. Datos Encontrados. OK
         */
        foreach ($this->datos->fetch_assoc() as $atributo => $valor) {
            $this->{$atributo} = $valor;
        }

        $this->setRoles();
	$this->datos = null;

        /*
         * 
         */
    }

    public function setRoles() {

        $this->datos = ObjetoDatos::getInstancia()->ejecutarQuery(""
                . "SELECT r.idrol, r.nombre "
                . "FROM " . Cruda\Constantes::BD_USERS . ".USUARIO u "
                . "JOIN " . Cruda\Constantes::BD_USERS . ".USUARIO_ROL ur ON (u.idusuario = ur.idusuario) "
                . "JOIN " . Cruda\Constantes::BD_USERS . ".ROL r ON (r.idrol = ur.idrol) "
                . "WHERE u.idusuario = {$this->idusuario} ");


        for ($x = 0; $x < $this->datos->num_rows; $x++) {
            $this->roles[] = $this->datos->fetch_object("Rol");
        }
    }

}

class UsuarioGoogle extends Usuario {

    public $googleid;
    public $imagen;

    function __construct($email_, $googleid_, $imagen_, $nombre_) {

        parent::__construct($email_, Usuario::METODO_GOOGLE);
        $this->email = $email_;
        $this->googleid = $googleid_;
        $this->imagen = $imagen_;
        $this->nombre = $nombre_;
        $this->metodologin = Usuario::METODO_GOOGLE;

        if ($this->idusuario == null) {
            header("Location: " . Cruda\Constantes::APPURL . "/Vista/errorSistema_1.php");
            die("Usuario no registrado.");
//            $this->registraUsuarioGoogle();
        }

        parent::__construct($email_, Usuario::METODO_GOOGLE);
        $this->email = $email_;
        $this->googleid = $googleid_;
        $this->imagen = $imagen_;
        $this->nombre = $nombre_;
        $this->metodologin = Usuario::METODO_GOOGLE;

	$this->datos = null;

    }

    /**
     * 
     * Método para crear un usuario estándar a partir del login con una cuenta Google.
     * Registra los datos en la base de datos. Tablas: usuario, usuario_google, usuario_rol.
     * 
     * @todo [15/06] Generar la tabla en la base de datos y generar el insert correspondiente.
     * @return Int id del usuario creado en la base de datos.
     * 
     */
    function registraUsuarioGoogle() {

        ObjetoDatos::getInstancia()->ejecutarQuery(""
                . "INSERT INTO " . Cruda\Constantes::BD_USERS . ".USUARIO "
                . "VALUES (NULL, '{$this->email}', '{$this->nombre}', '" . Usuario::METODO_GOOGLE . "')");

        $this->idusuario = (Int) ObjetoDatos::getInstancia()->insert_id;

        ObjetoDatos::getInstancia()->ejecutarQuery(""
                . "INSERT INTO " . Cruda\Constantes::BD_USERS . ".USUARIO_GOOGLE "
                . "VALUES ({$this->idusuario}, {$this->googleid}, '{$this->imagen}')");


        ObjetoDatos::getInstancia()->ejecutarQuery(""
                . "INSERT INTO " . Cruda\Constantes::BD_USERS . ".USUARIO_ROL "
                . "SELECT idrol, {$this->idusuario} "
                . "FROM " . Cruda\Constantes::BD_USERS . ".ROL "
                . "WHERE nombre = '" . PermisosSistema::ROL_ESTANDAR . "'");
    }

}
