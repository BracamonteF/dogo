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
        <div class="col-lg-3 col-md-6 col-sm-12 casillero-boton">
                <p>&nbsp;</p>
                <a class="jumbo-link" href="../Vista/Entrada.Agregar.php" role="button"><i class="jumbo-icon bi bi-box-arrow-in-right btn-jumbo"> </i> 
                <h2 class="jumbo-tittle-card">Registros de Entradas</h2></a>
                <p class="lead">Ingreso de Elementos<br />&Oacute;rdenes de Compra</p>
                <br />
        </div>
        <div class="col-lg-3 col-md-6 col-sm-12 casillero-boton">
                <p>&nbsp;</p>
                <a class="jumbo-link" href="../Vista/SalidaCombustible.Agregar.php" role="button"><i class="jumbo-icon admin-bi bi bi-fuel-pump btn-jumbo"> </i> 
                <h2 class="jumbo-tittle-card">Salida de Combustible</h2></a>
                <p class="lead">Vales de Gasoil<br />Cami&oacute;n Cisterna</p>
                <br />
        </div>
        <div class="col-lg-3 col-md-6 col-sm-12 casillero-boton">
                <p>&nbsp;</p>
                <a class="jumbo-link" href="../Vista/SalidaBienes.Agregar.php" role="button"><i class="jumbo-icon btn-jumbo admin-bi bi bi-arrow-left-right"> </i> 
                <h2 class="jumbo-tittle-card">Movimiento de Bienes</h2></a>
                <p class="lead">Entrega de Bienes<br />hacia otras Dependencias</p>
                <br />
        </div>
        <div class="col-lg-3 col-md-6 col-sm-12 casillero-boton">
                <p>&nbsp;</p>
                <a class="jumbo-link" href="../Vista/Articulo.Todo.php" role="button"><i class="jumbo-icon admin-bi bi bi-tools btn-jumbo"></i>
                <h2 class="jumbo-tittle-card" >&Oacute;rdenes de Trabajo </h2></a>
                <p class="lead">Ordenes de trabajo<br />En construccion</p>
        </div>
    </div>
</div>