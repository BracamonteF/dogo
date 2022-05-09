<div class="card">
    <div class="card-header">
        <h5><span class="oi oi-person"></span> Usuario</h5>
    </div>
    <div class="card-body">        
        <p>Usuario: <?= $_SESSION['usuarioEMesas']->nombre; ?>.</p>
        <!--<small>Si Ud. no es Eder, por favor click en el bot&oacute;n <b>Salir</b></small>-->
        <p>Opciones</p>
        <div class="list-group">
            <a href="#" class="list-group-item list-group-item-action list-group-item-danger"><span class="oi oi-account-logout"></span> Salir del Sistema</a>
            <a href="index.php" class="list-group-item list-group-item-action list-group-item-danger"><span class="oi oi-home"></span> Ir a Inicio</a>
        </div>                            
    </div>
</div>
