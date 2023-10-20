<?php
$mapperDistritoFooter = new \Mappers\Distrito();
$objetoDistritoFooter = new \Modelo\Distrito($mapperDistritoFooter->findById($_SESSION['distrito']));
$DistritoDescFooter = ($_SESSION['distrito'] == 8) ? "" : "Distrito ";
$DistritoDescFooter = $DistritoDescFooter.$objetoDistritoFooter->getDescripcion();
?>
<footer class="footer">
    <div class="card-footer border-warning bg-dark">
        <div class="row footer-text">
            <div class="col-md-4 col-sm-12">
                <p id="footer_distrito" class="text-center text-warning">
                    Usted está en: <b><?php echo $DistritoDescFooter ?></b>
                </p>
            </div>
            <div class="col-md-4 col-sm-12">
                <p class="text-center text-warning">
                    Desarrollado por Inform&aacute;tica AGVP
                </p>
            </div>
            <div class="col-md-4 col-sm-12">
                <a class="footer-text footer-link text-right" target="_blank" href="https://agvp.sd.cloud.invgate.net/auth/login">¿Errores? ¿Sugerencias? Env&iacute;e un tiket a soporte <i class="fas fa-headset"></i></a>
            </div>
        </div>

    </div>
</footer>