<!-- Los estilos de navbar son definidos en la libreria css de Bootstrap -->
<?php
/**
 * @see https://getbootstrap.com/docs/4.0/components/navbar/
 * 
 */
/*$distritoCambio = ($_SESSION['distrito'] == \Cruda\Constantes::DISTRITO_RIO_GALLEGOS) ? \Cruda\Constantes::DISTRITO_SEDE_CENTRA : \Cruda\Constantes::DISTRITO_RIO_GALLEGOS;
$mapperDistrito = new \Mappers\Distrito();
$objetoDistrito = new \Modelo\Distrito($mapperDistrito->findById($distritoCambio));
*/
$permisos = [
    'CargarEntradas' => \Cruda\Permisos::CARGAR_ENTRADAS,
    'CargarSalidas' => \Cruda\Permisos::CARGAR_SALIDAS,
    'Nomenclador' => \Cruda\Permisos::ABM_NOMENCLADOR,
    'Proveedores' => \Cruda\Permisos::ABM_PROVEEDORES,
    'TiposDeComprobante' => \Cruda\Permisos::ABM_TIPOS_DE_COMPROBANTE,
    'UnidadMedida' => \Cruda\Permisos::ABM_UNIDAD_DE_MEDIDA,
];

$permisosChequeados = [];
foreach ($permisos as $clave => $permiso) {
    $permisosChequeados["Permiso{$clave}"] = \Cruda\SessionManager::checkPermiso($permiso);
}

$PermisoCargarEntradas = $permisosChequeados['PermisoCargarEntradas'];
$PermisoCargarSalidas = $permisosChequeados['PermisoCargarSalidas'];
$PermisoNomenclador = $permisosChequeados['PermisoNomenclador'];
$PermisoProveedores = $permisosChequeados['PermisoProveedores'];
$PermisoTiposDeComprobante = $permisosChequeados['PermisoTiposDeComprobante'];
$PermisoUnidadMedida = $permisosChequeados['PermisoUnidadMedida'];
?>
<style>
    .navbar {
        border-bottom-color: #ffc107 !important;
        border-bottom-width: 2px !important;
    }
</style>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <a class="navbar-brand text-warning" href="../Vista/menu.php">
        <i class="oi oi-home"></i>
        <?= Cruda\Constantes::NOMBRE_SISTEMA; ?>
    </a>

    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent-333" aria-controls="navbarSupportedContent-333" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent-333">
        <ul class="navbar-nav mr-auto">
            <?php if ($PermisoCargarEntradas || $PermisoCargarSalidas) { ?>
                <li class="nav-item dropdown">
                    <a class="nav-link" id="navbarDropdownMenuLink-333" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="oi oi-bolt"> </i>
                        Acciones Rápidas
                        <i class="fa fa-caret-down"></i>
                    </a>
                    <div class="dropdown-menu dropdown-default" aria-labelledby="navbarDropdownMenuLink-333">
                        <?php if ($PermisoCargarEntradas) { ?>

                            <a class="dropdown-item" href="../Vista/Entrada.Agregar.php"><i class="bi bi-box-arrow-in-right"></i> Entradas</a>
                        <a class="dropdown-item" href="../Vista/Transito.Agregar.php"><i class="bi bi-box-arrow-in-right"></i> Transito [Entradas]</a>
                        <?php } ?>
                        <?php if ($PermisoCargarSalidas) { ?>
                            <a class="dropdown-item" href="../Vista/SalidaCombustible.Agregar.php"><i class="bi bi-fuel-pump"></i></i> Combustible</a>
                            <a class="dropdown-item" href="../Vista/SalidaBienes.Agregar.php"><i class="bi bi-arrow-left-right"></i> Bienes</a>
                            <a class="dropdown-item" href="../Vista/OrdenDeTrabajo.Agregar.php"><i class="bi bi-tools"></i> &Oacute;rdenes</a>
                        <?php } ?>
                    </div>
                </li>
            <?php } ?>
            <li class="nav-item dropdown">
                <a class="nav-link" id="navbarDropdownMenuLink-333" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="bi bi-arrow-left-right"> </i>
                    Movimientos
                    <i class="fa fa-caret-down"></i>
                </a>
                <div class="dropdown-menu dropdown-default" aria-labelledby="navbarDropdownMenuLink-333">
                    <?php if (\Cruda\SessionManager::checkPermisosGeneralyEspecifico(\Cruda\Permisos::VER_ENTRADAS, \Cruda\Permisos::EDITAR_ENTRADAS)) { ?>
                        <a class="dropdown-item" href="../Vista/Entrada.Todo.php"><i class="bi bi-box-arrow-in-right"></i> Entradas</a>
                    <?php } ?>
                    <?php if (\Cruda\SessionManager::checkPermisosGeneralyEspecifico(\Cruda\Permisos::VER_SALIDAS, \Cruda\Permisos::EDITAR_SALIDAS)) { ?>
                        <a class="dropdown-item" href="../Vista/Salida.Todo.php"><i class="bi bi-box-arrow-in-left"></i></i> Salidas</a>
                    <?php } ?>
                </div>
            </li>
            <?php if ($PermisoNomenclador || $PermisoUnidadMedida || $PermisoProveedoeres || $PermisoTiposDeComprobante) { ?>
                <li class="nav-item dropdown">
                    <a class="nav-link" id="navbarDropdownMenuLink-333" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="oi oi-cog"> </i>
                        Par&aacute;metros
                        <i class="fa fa-caret-down"></i>
                    </a>
                    <div class="dropdown-menu dropdown-default" aria-labelledby="navbarDropdownMenuLink-333">
                        <?php if (\Cruda\SessionManager::checkPermiso(\Cruda\Permisos::ABM_NOMENCLADOR)) { ?>

                            <a class="dropdown-item" href="../Vista/Articulo.Todo.php">
                                <i class="bi bi-box2"></i>
                                Art&iacute;culos
                            </a>
                            <a class="dropdown-item" href="../Vista/Modelo.Todo.php">
                                <i class="bi bi-gear-wide-connected"></i>
                                Modelos
                            </a>
                            <a class="dropdown-item" href="../Vista/Marca.Todo.php">
                                <i class="bi bi-patch-check"></i>
                                Marcas
                            </a>
                        <?php } ?>
                        <?php if (\Cruda\SessionManager::checkPermiso(\Cruda\Permisos::ABM_PROVEEDORES)) { ?>
                            <a class="dropdown-item" href="../Vista/Proveedor.Todo.php">
                                <i class="bi bi-truck"></i></i>
                                Proveedores
                            </a>
                        <?php } ?>
                        <?php if (\Cruda\SessionManager::checkPermiso(\Cruda\Permisos::ABM_TIPOS_DE_COMPROBANTE)) { ?>
                            <a class="dropdown-item" href="../Vista/TipoComprobante.Todo.php">
                                <i class="bi bi-receipt-cutoff"></i>
                                Tipos de Comprobantes
                            </a>
                        <?php } ?>
                        <?php if (\Cruda\SessionManager::checkPermiso(\Cruda\Permisos::ABM_UNIDAD_DE_MEDIDA)) { ?>
                            <a class="dropdown-item" href="../Vista/UnidadMedida.Todo.php">
                                <i class="bi bi-rulers"></i>
                                Unidades de Medida
                            </a>
                        <?php } ?>
                    </div>
                </li>
            <?php } ?>
            <?php if (\Cruda\SessionManager::checkPermiso(\Cruda\Permisos::ABM_DESTINATARIOS)) { ?>
                <li class="nav-item dropdown">
                    <a class="nav-link" id="navbarDropdownMenuLink-333" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="oi oi-share-boxed"> </i>
                        Destinatarios
                        <i class="fa fa-caret-down"></i>
                    </a>
                    <div class="dropdown-menu dropdown-default" aria-labelledby="navbarDropdownMenuLink-333">
                        <a class="dropdown-item" href="../Vista/DestinoMovil.Todo.php">
                            <i class="bi bi-car-front-fill"></i>
                            M&oacute;viles
                        </a>
                        <a class="dropdown-item" href="../Vista/DestinoAgente.Todo.php">
                            <i class="bi bi-people-fill"></i>
                            Personas
                        </a>
                        <a class="dropdown-item" href="../Vista/DestinoArea.Todo.php">
                            <i class="bi bi-diagram-3"></i>
                            &Aacute;reas
                        </a>
                        <a class="dropdown-item" href="../Vista/DestinoObra.Todo.php">
                            <i class="bi bi-cone-striped"></i>
                            Obras
                        </a>
                    </div>
                </li>
            <?php } ?>

            <?php if ($PermisoCargarEntradas || $PermisoCargarSalidas) { ?>
                <li class="nav-item dropdown">
                    <a class="nav-link" id="navbarDropdownMenuLink-333" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="oi oi-plus"> </i>
                        Adicionales
                        <i class="fa fa-caret-down"></i>
                    </a>
                    <div class="dropdown-menu dropdown-default" aria-labelledby="navbarDropdownMenuLink-333">
                        <a class="dropdown-item" href="../Vista/Ubicacion.Todo.php">
                            <i class="bi bi-car-front-fill"></i>
                            Ubicaciones
                        </a>
                        <a class="dropdown-item" data-toggle="modal" data-target="#modalClave" onclick="foco()">
                            <i class="bi bi-ladder"></i>
                            Mover Estantería
                        </a>
                        <a class="dropdown-item" href="../Vista/Historial.Articulo.php">
                            <i class="bi bi-people-fill"></i>
                            Historial
                        </a>
                    </div>
                </li>
            <?php } ?>
            <?php if (\Cruda\SessionManager::checkPermiso(\Cruda\Permisos::VER_REPORTES)) { ?>
                <li class="navbar-item">
                    <a class="nav-link" href="../Vista/Informes.php">
                        <i class="bi bi-file-earmark-text"></i>
                        Reportes
                    </a>
                </li>
            <?php } ?>
            <?php if (\Cruda\SessionManager::checkPermiso(\Cruda\Permisos::CAMBIO_DE_DISTRITO_RG_SC) && isset($enElMenu)) { ?>
                <li class="navbar-item">
                    <button id="boton-cambio-distrito" class="btn btn-combio-distrito" onclick="CambiarDistrito();">
                        <i class="bi bi-arrow-clockwise"></i>
                        Cambiar a <?php echo $DistritoContrarioDesc; ?>
                    </button>
                </li>
            <?php } ?>
            <!-- Por si algun dia se quiere implementar un switch: 
            <label class="switch">
                <label for="switch">RG:</label>
                <input id="switch" name="switch" type="checkbox">
                <span class="slider round"></span>
            </label>-->
        </ul>

        <ul class="navbar-nav ml-auto nav-flex-icons">
            <li class="nav-item dropdown avatar">
                <a class="nav-link" id="navbarDropdownMenuLink-333" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <img src="../gui/favicon.ico" class="rounded-circle z-depth-0" alt="Opciones de Usuario" height="25">
                    <i class="fa fa-caret-down"></i>
                </a>
                <div class="dropdown-menu dropdown-menu-right dropdown-default" aria-labelledby="navbarDropdownMenuLink-333">
                    <a class="dropdown-item" target="_blank" href="https://www.agvp.gob.ar/"><i class="bi bi-geo-alt"> </i> Portal AGVP </a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" target="_blank" href="https://www.agvp.gob.ar:2096/"><i class="bi bi-envelope-at"> </i> Webmail </a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="http://<?php echo \Cruda\Constantes::IP; ?>/intranet"><i class="bi bi-check-square"> </i> Intranet </a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="http://<?php echo \Cruda\Constantes::IP; ?>/flow/Vista/Usuario.Blanqueo.php?id=<?php echo $_SESSION['id_usuario']; ?>&from=agvp_dogo"><i class="bi bi-key"></i> Blanquear Contraseña</a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="../Vista/Sesion.Salir.php"><i class="oi oi-account-logout"></i> Salir</a>
                </div>
            </li>
        </ul>
    </div>
    <?php include_once "Clave.Administrador.Modal.php"; ?>
</nav>
<!--/.Navbar -->

<script type="text/javascript" src="../gui/genericoVerificarClaveAdministrador.js"></script>

<script>
    function foco() {
        $('#modalClave').on('shown.bs.modal', function() {
            $('#clave').trigger('focus')
        })
    }

    function verificarClave() {

        let clave = $("#clave").val();

        $.ajax({
            type: 'POST',
            url: 'Ubicacion.VerificarClave.php',
            data: {
                administrador: clave
            },
            dataType: 'json',
            success: function(data) {
                if (data['data']['clave'] == "valida") {
                    window.location.href = "Ubicacion.Mover.Estanteria.php";
                } else {
                    document.getElementById("invalido").innerHTML = "¡Clave incorrecta!";
                }
            }
        });

    }
</script>