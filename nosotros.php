<?php
require "php/sesion.php";
require "php/conn.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tienda Online</title>

    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <link rel="shortcut icon" href="img/icono.png">
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
	<link rel="stylesheet" href="css/estilo.css">

    <!-- FontAwesome para iconos -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Animate.css para animaciones -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>


</head>
<body>
    <nav class="navbar navbar-inverse">
        <div class="container-fluid">
            <div class="navbar-header">
                <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#menu">
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                </button>
                <a href="#" class="navbar-brand">Tienda Online</a>
            </div>
            <div class="collapse navbar-collapse" id="menu">
                <ul class="nav navbar-nav">
                    <li><a href="index.php">Inicio</a></li>
                    <li class="active"><a href="nosotros.php">Nosotros</a></li>
                    <li><a href="envases.php">Envases</a></li>
                    <li><a href="complementos.php">Complementos</a></li>
                    <li><a href="contacto.php">Contactos</a></li>
                </ul>
                <ul class="nav navbar-nav navbar-right">
                   <?php
                       require "php/navbar.php";
                    ?>
                </ul>
            </div>
        </div>
    </nav>


    <section class="py-5 bg-light">
        <center><h1 style="color: #068fa4; font-weight: bold;">¿QUIENES SOMOS?</h1></center>
        <div class="container">
           
                <div class="row align-items-center">
                    <div class="col-md-6 text-start texto-animado" style="text-align: justify;">
                        <h4 style="color: #3a6066; font-weight: bold;"><strong>FABRICACIÓN Y VENTA DE ENVASES PET</strong></h4>
                        <p>Contamos con más de seis años de experiencia en nuestro sector. Nos dedicamos a 
                            la fabricación y comercialización de productos plásticos de primera calidad. Esto 
                            se debe a nuestra capacidad productiva, que nos ha permitido desarrollar y mejorar
                            progresivamente, brindando hoy en día el servicio de diseño de envases y fabricación 
                            de moldes.
                        </p>
                        <p>Nuestro principal objetivo es escuchar a nuestros clientes y cumplir con sus expectativas 
                            de calidad y servicio. Muchos confían en nosotros, y buscamos seguir llevando nuestra 
                            cultura de atención a más empresas.</p>
                        <h4 style="color: #3a6066; font-weight: bold;"><strong>FILOSOFIA</strong></h4>
                        <p>Ser una empresa comprometida con nuestros clientes nos lleva a escucharlos continuamente para poder cumplir con sus expectativas y satisfacerlas. Con ello buscamos ofrecer una atención rápida y personalizada para lograr ser el aliado estratégico que tu organización necesita.</p>
                    </div>
                   <div class="col-md-6 text-center imagen-animada">
                    <img src="img/imagennosotros.jpg" alt="Imagen Nosotros" class="rounded" style="width: 100%; max-width: 450px; height: auto; border-radius: 15px;";>
                   </div>
                </div>
            
        </div>
    </section>

    <article class="py-5" style="background-color: #d6dff1;">
        <div class="container">
            <div class="row g-4">
                <!-- Misión -->
                <div class="col-md-6">
                    <div class="card h-100 shadow rounded border-0 animate__animated animate__bounceInLeft animate__faster">
                        <div class="card-body text-center p-4">
                            <!-- Icono con movimiento -->
                            <div class="mb-3 icon-move">
                                <i class="fa-solid fa-bullseye fa-3x text-primary"></i>
                            </div>
                            <h4 class="card-title mb-3"><strong>MISIÓN</strong></h4>
                            <p class="card-text" style="font-size: 15px;">Producir y comercializar plásticos que se adapten a los requerimientos, 
                                                necesidades y estándares de calidad de nuestros clientes. Ofrecemos productos 
                                                y servicios con altos niveles de productividad y servicios técnicos integrales, 
                                                con personal proactivo, altamente capacitado y con visión integral de calidad 
                                                para el logro de objetivos.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Visión -->
                <div class="col-md-6">
                    <div class="card h-100 shadow rounded border-0 animate__animated animate__bounceInRight animate__faster">
                        <div class="card-body text-center p-4">
                            <!-- Icono con movimiento -->
                            <div class="mb-3 icon-move">
                                <i class="fa-solid fa-eye fa-3x text-success"></i>
                            </div>
                            <h4 class="card-title mb-3"><strong>VISIÓN</strong></h4>
                            <p class="card-text" style="font-size: 15px;">Ser una empresa líder en el sector de plásticos, reconocida por su innovación, 
                                                calidad y compromiso con el cliente, manteniendo altos estándares de sostenibilidad 
                                                y desarrollo de talento humano.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </article>


    <section class="valores">
        <h2 class="valorestitulo" style="font-weight: bold;">NUESTROS VALORES</h2>
        <div class="container">
            <div class="row">
                <!-- Artículo 1 -->
                <article class="col-sm-6">
                    <div class="valoresarticulo">
                        <div class="row">
                            <div class="col-xs-4">
                                <img class="imagen4 img-responsive" src="img/responsabilidad.jpg" alt="responsabilidad" style="margin-top: 15px;">
                            </div>
                            <div class="col-xs-8 valorescontenedor">
                                <h3 class="valorestituloarticulo">RESPONSABILIDAD</h3>
                                <p class="valoresdescripcion">
                                    Garantizando el cumplimiento de los compromisos que adquirimos.
                                </p>
                            </div>
                        </div>
                    </div>
                </article>

                <!-- Artículo 2 -->
                <article class="col-sm-6">
                    <div class="valoresarticulo">
                        <div class="row">
                            <div class="col-xs-4">
                                <img class="imagen4 img-responsive" src="img/integridad.jpg" alt="integridad" style="margin-top: 15px;">
                            </div>
                            <div class="col-xs-8 valorescontenedor">
                                <h3 class="valorestituloarticulo">INTEGRIDAD</h3>
                                <p class="valoresdescripcion">
                                    Trabajamos en concordancia con los estándares más elevados.
                                </p>
                            </div>
                        </div>
                    </div>
                </article>

                <!-- Artículos 3 a 6 igual -->
                <article class="col-sm-6">
                    <div class="valoresarticulo">
                        <div class="row">
                            <div class="col-xs-4">
                                <img class="imagen4 img-responsive" src="img/compromiso.jpg" alt="compromiso" style="margin-top: 15px;">
                            </div>
                            <div class="col-xs-8 valorescontenedor">
                                <h3 class="valorestituloarticulo">COMPROMISO</h3>
                                <p class="valoresdescripcion">
                                    Nuestra capacidad de cumplir con lo estipulado.
                                </p>
                            </div>
                        </div>
                    </div>
                </article>

                <article class="col-sm-6">
                    <div class="valoresarticulo">
                        <div class="row">
                            <div class="col-xs-4">
                                <img class="imagen4 img-responsive" src="img/comunicacion.jpg" alt="comunicacion" style="margin-top: 15px;">
                            </div>
                            <div class="col-xs-8 valorescontenedor">
                                <h3 class="valorestituloarticulo">COMUNICACIÓN</h3>
                                <p class="valoresdescripcion">
                                    Es el intercambio en forma efectiva que nos permite compartir lo necesario 
                                    entre las partes interesadas.
                                </p>
                            </div>
                        </div>
                    </div>
                </article>

                <article class="col-sm-6">
                    <div class="valoresarticulo">
                        <div class="row">
                            <div class="col-xs-4">
                                <img class="imagen4 img-responsive" src="img/solidaridad.jpg" alt="solidaridad" style="margin-top: 15px;">
                            </div>
                            <div class="col-xs-8 valorescontenedor">
                                <h3 class="valorestituloarticulo">SOLIDARIDAD</h3>
                                <p class="valoresdescripcion">
                                    Es la base de nuestra colaboración mutua.
                                </p>
                            </div>
                        </div>
                    </div>
                </article>

                <article class="col-sm-6">
                    <div class="valoresarticulo">
                        <div class="row">
                            <div class="col-xs-4">
                                <img class="imagen4 img-responsive" src="img/liderazgo.jpg" alt="liderazgo" style="margin-top: 15px;">
                            </div>
                            <div class="col-xs-8 valorescontenedor">
                                <h3 class="valorestituloarticulo">LIDERAZGO</h3>
                                <p class="valoresdescripcion">
                                    Dirigido hacia el crecimiento de nuestro equipo y partes interesadas.
                                </p>
                            </div>
                        </div>
                    </div>
                </article>

            </div>
        </div>
    </section>

    <div class="container galeria">
        <h2 class="text-center" style="margin-bottom: 50px;font-weight: bold;color: #34486e;">GALERÍA</h2>
        <div class="row">
            <div class="col-sm-4 col-xs-6" >
                <img src="img/galeria1.png" class="img-responsive" alt="Foto 1">
            </div>

            <div class="col-sm-4 col-xs-6">
                <img src="img/galeria2.jpg" class="img-responsive" alt="Foto 2">
            </div>

            <div class="col-sm-4 col-xs-6">
                <img src="img/galeria3.jpg" class="img-responsive" alt="Foto 3">
            </div>

            <div class="col-sm-4 col-xs-6">
                <img src="img/galeria5.jpg" class="img-responsive" alt="Foto 5">
            </div>

            <div class="col-sm-4 col-xs-6">
                <img src="img/galeria6.jpg" class="img-responsive" alt="Foto 6">
            </div>

            <div class="col-sm-4 col-xs-6">
                <img src="img/galeria7.jpg" class="img-responsive" alt="Foto 7">
            </div>
        </div>
    </div>

    <footer class="main-footer">
        <div class="container-fluid">
            <div class="row">
                <div class="col-xs-12 col-sm-6 col-md-3 footer__section">
                    <h3 class="footer__title">¿QUIÉNES SOMOS?</h3>
                    <p class="footer__txt" style="text-align: justify;">
                        Nuestro principal objetivo es escuchar a nuestros clientes y 
                        cumplir con sus expectativas de calidad y servicio, ya muchos 
                        confían en nosotros y buscamos seguir llevando nuestra cultura de 
                        atención a más empresas.
                    </p>
                </div>
                <div class="col-xs-12 col-sm-6 col-md-3 footer__section">
                    <h3 class="footer__title">DIRECCIÓN</h3>
                    <p class="footer__txt">
                        Av.Gran Separador MZ E8 LT28 Parque Industrial – La Esperanza, Trujillo
                    </p>
                    <h3 class="footer__title">CONTACTENOS</h3>
                    <p class="footer__txt">Celular : +51 947402090</p>
                    <p class="footer__txt">Celular : +51 959457002</p>
                    <p class="footer__txt">E-mail: inplaset@gmail.com</p>
                </div>
                <div class="col-xs-12 col-sm-6 col-md-3 footer__section">
                    <h3 class="footer__title">INPLASET S.A.C</h3>
                    <a href="#"class="footer__link">INICIO</a>
                    <a href="#" class="footer__link">NOSOTROS</a>
                    <a href="#" class="footer__link">ENVASES</a>
                    <a href="#" class="footer__link">COMPLEMENTOS</a>
                    <a href="#" class="footer__link">CONTACTANOS</a>
                </div>
                <div class="col-xs-12 col-sm-6 col-md-3 footer__section">
                    <h3 class="footer__title">REDES SOCIALES</h3>
                    <p class="footer__txt">
                        <a href="https://web.facebook.com/ipetsac" target="_blank">
                            <img src="img/Redes/facebook.png" style="height:26px;width:25px;margin-bottom:5px;">
                        </a> <br> Facebook
                    </p>
                    <p class="footer__txt">
                        <a href="https://instagram.com/inplaset?igshid=MzRlODBiNWFlZA==" target="_blank">
                            <img src="img/Redes/instagram.png" style="height:26px;width:25px;margin-bottom:5px;">
                        </a> <br> Instagram
                    </p>
                </div>
            </div>
            <div class="row">
                <div class="col-xs-12">
                    <p class="copy">Copyrights ©2026. INPLASET S.A.C. Todos los derechos reservados |</p>
                </div>
            </div>
        </div>
    </footer>
    
</body>
</html>