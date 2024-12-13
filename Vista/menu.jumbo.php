<?php include_once __DIR__ . '/../Cruda/Core.Init.php'; ?>
<style>
    .admin-bi {
        font-size: 3rem;
        padding: 2rem;
    }

    .bi {
        line-height: 1 !important;
        font-style: normal !important;
        font-weight: normal !important;
        font-family: Icons;
    }
</style>

<div class="container-fluid bg-light card card-body">
    <div class="row text-center">
        <?php if (\Cruda\SessionManager::checkPermiso(\Cruda\Permisos::CARGAR_ENTRADAS)) { ?>
            <div class="col-lg-3 col-md-6 col-sm-12 col-xs-12 jumbo-button-container">
                <button class="casillero-boton prototipo-boton-enorme" onclick="window.location.assign('../Vista/Entrada.Agregar.php');">
                    <div>
                        <p>&nbsp;</p>
                        <p><i class="jumbo-icon admin-bi bi bi-box-arrow-in-right btn-jumbo" style="color: #212529 !important;"> </i> </p>
                        <h2 class="">Registros de <br /> Entradas</h2>
                        <p class="lead">Ingreso de Elementos<br />&Oacute;rdenes de Compra</p>
                        <br />
                    </div>
                </button>
            </div>
        <?php } ?>
        <?php if (\Cruda\SessionManager::checkPermiso(\Cruda\Permisos::CARGAR_SALIDAS)) { ?>
            <div class="col-lg-3 col-md-6 col-sm-12 col-xs-12 jumbo-button-container">
                <button class="casillero-boton prototipo-boton-enorme" onclick="window.location.assign('../Vista/SalidaCombustible.Agregar.php');">
                    <div>
                        <p>&nbsp;</p>
                        <p><i class="jumbo-icon admin-bi bi bi-fuel-pump btn-jumbo" style="color: #212529 !important;"> </i> </p>
                        <h2 class="">Salida de <br /> Combustible</h2>
                        <p class="lead">Vales de Gasoil<br />Vales de nafta</p>
                        <br />
                    </div>
                </button>
            </div>

            <div class="col-lg-3 col-md-6 col-sm-12 col-xs-12 jumbo-button-container">
                <button class="casillero-boton prototipo-boton-enorme" onclick="window.location.assign('../Vista/SalidaBienes.Agregar.php');">
                    <div>
                        <p>&nbsp;</p>
                        <p><i class="jumbo-icon admin-bi bi bi-arrow-left-right btn-jumbo" style="color: #212529 !important;"> </i> </p>
                        <h2 class="">Movimiento de <br /> Bienes</h2>
                        <p class="lead">Solicitudes de elementos<br />Salidas</p>
                        <br />
                    </div>
                </button>
            </div>

            <div class="col-lg-3 col-md-6 col-sm-12 col-xs-12 jumbo-button-container">
                <button class="casillero-boton prototipo-boton-enorme" onclick="window.location.assign('../Vista/OrdenDeTrabajo.Agregar.php');">
                    <div>
                        <p>&nbsp;</p>
                        <p><i class="jumbo-icon admin-bi bi bi-tools btn-jumbo" style="color: #212529 !important;"> </i> </p>
                        <h2 class="">&Oacute;rdenes de <br /> Trabajo</h2>
                        <p class="lead">Ordenes de trabajo<br />Talleres y obras</p>
                        <br />
                    </div>
                </button>
            </div>
        <?php } ?>
        <?php if (!($PermisoCargarEntradas || $PermisoCargarSalidas)) { ?>
            
            <div class="col-lg-4 col-md-6 col-sm-12 col-xs-12 jumbo-button-container">
                <button class="casillero-boton prototipo-boton-enorme" onclick="window.location.assign('../Vista/Entrada.Todo.php');">
                    <div>
                        <p>&nbsp;</p>
                        <p><i class="jumbo-icon admin-bi bi bi-box-arrow-in-right btn-jumbo" style="color: #212529 !important;"> </i> </p>
                        <h2 class="">Listado de <br /> Entradas</h2>
                        <p class="lead">Ingreso de Elementos<br />&Oacute;rdenes de Compra</p>
                        <br />
                    </div>
                </button>
            </div>

            <div class="col-lg-4 col-md-6 col-sm-12 col-xs-12 jumbo-button-container">
                <button class="casillero-boton prototipo-boton-enorme" onclick="window.location.assign('../Vista/Salida.Todo.php');">
                    <div>
                        <p>&nbsp;</p>
                        <p><i class="jumbo-icon admin-bi bi bi-arrow-left-right btn-jumbo" style="color: #212529 !important;"> </i> </p>
                        <h2 class="">Listado de <br /> Salidas</h2>
                        <p class="lead">Solicitudes de elementos<br />Salidas</p>
                        <br />
                    </div>
                </button>
            </div>

            <div class="col-lg-4 col-md-6 col-sm-12 col-xs-12 jumbo-button-container">
                <button class="casillero-boton prototipo-boton-enorme" onclick="window.location.assign('../Vista/Informes.php');">
                    <div>
                        <p>&nbsp;</p>
                        <p><i class="jumbo-icon admin-bi bi bi-file-earmark-text btn-jumbo" style="color: #212529 !important;"> </i> 
                        <h2 class="">Reportes</h2>
                        <p class="lead">Informes</p>
                        <br />
                    </div>
                </button>
            </div>

        <?php } ?>
    </div>
</div>