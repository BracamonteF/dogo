<?php include_once '../lib/ControlAcceso.class.php'; ?>
<html>
    <head>
        <?php include_once '../lib/includesCss.php'; ?>
        <?php include_once '../lib/includesJs.php'; ?>
        <?php include_once '../lib/Constantes.Class.php'; ?>
        <meta name="google-signin-client_id" content="356408280239-7airslbg59lt2nped9l4dtqm2rf25aii.apps.googleusercontent.com" />
        <script type="text/javascript" src="https://apis.google.com/js/platform.js" async defer></script>
        <script type="text/javascript" src="../lib/jQuery/jquery.redirect.js"></script>
        <script type="text/javascript" src="../lib/login.js"></script>
        <title>Ingreso al &Aacute;rea restringida - <?= Constantes::NOMBRE_SISTEMA; ?></title>
        <!--<script src="https://code.jquery.com/jquery-3.1.1.slim.min.js" integrity="sha256-/SIrNqv8h6QGKDuNoLGA4iret+kyesCkHGzVUUV0shc=" crossorigin="anonymous"></script>-->
    </head>
    <body>
        <?php include_once '../gui/navbar.php'; ?>
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card ">
                        <div class="card-header">
                            <h5 class="card-title"><i class="oi oi-account-login"> </i> Acceso al &aacute;rea restringida </h5>
                        </div>
                        <div class="card-body">
                            <h4>Bienvenido</h4>
                            <p>Estimado agente: Bienvenido a la aplicaci&oacute;n eRecibo, a trav&eacute;s de la cual podr&aacute; consultar sus recibos de haberes y solicitar su impresi&oacute;n.</p>
                            <p><span style="color: red">Importante: Los recibos no tienen validez sin la firma correspondiente.</span></p>
                            <h4>Ingreso al Sistema</h4>
                            <p>Ud. puede consultar el sistema si est&aacute; conectado a su e-mail Institucional. Por favor haga click en el bot&oacute;n a continuaci&oacute;n y elija su cuenta institucional.</p>
                            <!--<div class="botonGoogle" onclick="window.open('../Instructivo.pdf', '_blank');" title="Ver Manual de Uso">-->
                            <div id="okgoogle" class="g-signin2" data-onsuccess="onSignIn" title="Acceder al Sistema"></div>
                            <br /><a class="btn btn-outline-danger" href="../Vista/index.php">Salir / Volver a Inicio</a>                            
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>