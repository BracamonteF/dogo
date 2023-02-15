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
        <div class="col-lg-3 col-md-6 col-sm-12 container-boton">
            <div class="card casillero-boton " onclick="window.location.assign('../Vista/Entrada.Agregar.php');">
                <div class="card-header bg-warning casillero-header">
                    <p class="jumbo-icon-container"><i class="jumbo-icon bi bi-box-arrow-in-right text-white"> </i> </p>
                </div>
                <div class="card-body">
                    <h2 class="card-title">Registros de Entradas</h2>
                    <p class="card-text lead">Ingreso de Elementos<br />&Oacute;rdenes de Compra</p>
                </div>
                <div class="card-footer bg-warning casillero-footer">
                    <p><i class="bi bi-box-arrow-in-right"> </i> Registrar Entrada</p>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-12">
            <div class="card casillero-boton">
                <div class="card-header casillero-header">
                    <p class="jumbo-icon-container"><i class="jumbo-icon shadow-lg admin-bi bi bi-fuel-pump text-white bg-warning rounded-circle border-secondary"> </i> </p>
                </div>
                <div class="card-body">
                    <h2 class="jumbo-tittle-card">Salida de Combustible</h2>
                    <p class="lead">Vales de Gasoil<br />Cami&oacute;n Cisterna</p>
                </div>
                <div class="card-footer">
                    <p><a class="btn btn-warning btn-lg shadow-lg" href="../Vista/SalidaCombustible.Agregar.php" role="button"> <i class="bi bi-fuel-pump"> </i> Ir a Combustible</a></p>

                </div>

            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-12">
            <div class="card casillero-boton">
                <p>&nbsp;</p>
                <p><i class="jumbo-icon shadow-lg admin-bi bi bi-arrow-left-right text-white bg-warning rounded-circle border-secondary"> </i> </p>
                <h2 class="jumbo-tittle-card">Movimiento de Bienes</h2>
                <p class="lead">Entrega de Bienes<br />hacia otras Dependencias</p>
                <p><a class="btn btn-warning btn-lg shadow-lg" href="../Vista/SalidaBienes.Agregar.php" role="button"> <i class="bi bi-arrow-left-right"> </i> Ir a Bienes</a></p>
                <br />
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-12">
            <button class="card casillero-boton prototipo-boton-enorme text-white btn" onclick="window.location.assign('../Vista/Entrada.Agregar.php');">
            <div>
                <p>&nbsp;</p>
                <p><i class="jumbo-icon admin-bi bi bi-tools btn-jumbo" style="color: #212529 !important;"> </i> </p>
                <h2 class="">&Oacute;rdenes de Trabajo </h2>
                <p class="lead">Ordenes de trabajo<br />En construccion</p>
                <br />
            </div>
            </button>
        </div>
    </div>
</div>