<?php
include_once '../vendor/autoload.php';
?>

<html>

<head>
    <?php include_once '../lib/includesCss.php'; ?>
    <?php include_once '../lib/includesJs.php'; ?>
    <?php include_once '../lib/Constantes.Class.php'; ?>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css">
    <title><?= Constantes::NOMBRE_SISTEMA; ?> - Cuentas</title>
</head>

<body>
    <?php include_once '../gui/navbar.php'; ?>

    <div class="jumbotron bg-warning">
        <div class="row">
            <div class="col-9">
                <h1 class="display-4"><i class="bi-check-square"></i> Bienvenidos a la Intranet Vial.</h1>
                <p class="lead">Ingrese al sistema que desea abajo.</p>
                <hr class="my-4">
            </div>
            <div class="col-3">
                <div class="card">
                    <div class="card-header">
                        <h5><i class="bi bi-person"> </i> Eder</h5>
                    </div>
                    <div class="card-body">
                        <p><i class="bi bi-geo-alt"> </i> R&iacute;o Gallegos</p>
                    </div>
                </div>
            </div>
        </div>
        <!-- <p>It uses utility classes for typography and spacing to space content out within the larger container.</p> -->
        <!-- <p class="lead"> -->
        <!-- <a class="btn btn-primary btn-lg" href="#" role="button">Learn more</a> -->
        <!-- </p> -->
    </div>



    <!-- </div> -->

    <style>
        /* GLOBAL STYLES
-------------------------------------------------- */
        /* Padding below the footer and lighter body text */

        /* CUSTOMIZE THE CAROUSEL
-------------------------------------------------- */

        /* Carousel base class */
        /* .carousel { */
        /* margin-bottom: 4rem; */
        /* } */

        /* Since positioning the image, we need to help out the caption */
        .carousel-caption {
            bottom: 3rem;
            z-index: 10;
            color: black;
            padding-bottom: 0 !important;
        }

        /* Declare heights because of positioning of img element */
        .carousel-item {
            height: 32rem;
            /* background-color: #777; */
        }

        .carousel-item>img {
            position: absolute;
            top: 0;
            left: 0;
            min-width: 100%;
            height: 32rem;
        }


        /* MARKETING CONTENT
-------------------------------------------------- */

        /* Center align the text within the three columns below the carousel */
        .marketing .col-lg-4 {
            margin-bottom: 1.5rem;
            text-align: center;
        }

        .marketing h2 {
            font-weight: 400;
        }

        .marketing .col-lg-4 p {
            margin-right: .75rem;
            margin-left: .75rem;
        }


        /* Featurettes
------------------------- */

        .featurette-divider {
            margin: 5rem 0;
            /* Space out the Bootstrap <hr> more */
        }

        /* Thin out the marketing headings */
        .featurette-heading {
            font-weight: 300;
            line-height: 1;
            letter-spacing: -.05rem;
        }


        /* RESPONSIVE CSS
-------------------------------------------------- */

        @media (min-width: 40em) {

            /* Bump up size of carousel content */
            .carousel-caption p {
                margin-bottom: 1.25rem;
                font-size: 1.25rem;
                line-height: 1.4;
            }

            .featurette-heading {
                font-size: 50px;
            }
        }

        @media (min-width: 62em) {
            .featurette-heading {
                margin-top: 7rem;
            }
        }
    </style>

    <?php include_once './indexJumboIncludeAppmenu1.php' ?>
    <hr class="my-4">
    <?php include_once './indexJumboIncludeAppmenu2.php' ?>
    <br /><br />

    <!-- <footer class="footer"> -->
    <!-- <div class="container"> -->
    <div id="myCarousel" class="carousel slide bg-warning text-dark footer" data-ride="carousel">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <!-- <img class="first-slide" src="data:image/gif;base64,R0lGODlhAQABAIAAAHd3dwAAACH5BAAAAAAALAAAAAABAAEAAAICRAEAOw==" alt="First slide"> -->
                <div class="container">
                    <div class="carousel-caption text-left">
                        <h1 class="display-4">Bienvenidos a la Intranet Vial.</h1>
                        <p class="lead">Nos estamos modernizando y sos parte de ello.</p>
                        <hr class="my-4">
                        <p>Ingresa a los sistemas en el men&uacute;.</p>
                        <p><a class="btn btn-lg btn-primary" href="#" role="button">Sign up today</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- </div> -->
    <!-- </footer> -->
</body>

</html>