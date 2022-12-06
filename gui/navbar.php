<!-- Los estilos de navbar son definidos en la libreria css de Bootstrap -->
<?php
/**
 * @see https://getbootstrap.com/docs/4.0/components/navbar/
 */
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
            <li class="nav-item dropdown">
                <a class="nav-link" id="navbarDropdownMenuLink-333" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="oi oi-cog"> </i>
                    Accesos Rápidos
                    <i class="fa fa-caret-down"></i>
                </a>
                <div class="dropdown-menu dropdown-default" aria-labelledby="navbarDropdownMenuLink-333">
                    <?php if (\Cruda\SessionManager::checkPermiso(\Cruda\PermisosSistema::ACCESO_CRUDA)) ?>
                    <a class="dropdown-item" href="../Vista/Entrada.Agregar.php"><i class="oi oi-account-login"></i> Ingreso Art&iacute;culos</a>
                    <?php if (\Cruda\SessionManager::checkPermiso(\Cruda\PermisosSistema::ACCESO_DOGO)) ?>
                    <a class="dropdown-item" href="../Vista/Entrada.Agregar.php"><i class="oi oi-account-logout"></i></i> Salida Art&iacute;culos</a>
                    <?php if (\Cruda\SessionManager::checkPermiso(\Cruda\PermisosSistema::ACCESO_NOMENCLADOR)) ?>
                    <a class="dropdown-item" href="#"><i class="oi oi-file"></i> Reportes</a>
                    <?php if (\Cruda\SessionManager::checkPermiso(\Cruda\PermisosSistema::ACCESO_NOMENCLADOR)) ?>
                    <a class="dropdown-item" href="../Vista/Articulo.Todo.php"><i class="oi oi-list"></i> Nomenclador</a>
                </div>
            </li>
        </ul>
        <ul class="navbar-nav ml-auto nav-flex-icons">
            <li class="nav-item dropdown avatar">
                <a class="nav-link" id="navbarDropdownMenuLink-333" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <img src="../gui/favicon.ico" class="rounded-circle z-depth-0" alt="avatar image" height="25">
                    <i class="fa fa-caret-down"></i>
                </a>
                <div class="dropdown-menu dropdown-menu-right dropdown-default" aria-labelledby="navbarDropdownMenuLink-333">
                    <a class="dropdown-item" href="#" title="<?= $_SESSION['nombre_completo'] ?>"><i class="bi bi-person"> </i> <?= $_SESSION['nombre_usuario'] ?> </a>
                    <a class="dropdown-item" href="#"><i class="bi bi-geo-alt"> </i> Sede Central </a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="#"><i class="bi bi-person"></i> Mis Datos</a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="../Vista/Sesion.Salir.php"><i class="oi oi-account-logout"></i> Salir</a>
                </div>
            </li>
        </ul>
    </div>
</nav>
<!--/.Navbar -->