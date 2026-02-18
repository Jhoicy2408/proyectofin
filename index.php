<?php
require "php/sesion.php";
require "php/conn.php";

$sql = "SELECT * FROM productos";
$r = mysqli_query($conn, $sql);
$productos = array();
while($row = mysqli_fetch_array($r)){
	array_push($productos, $row);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tienda Online</title>

    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="shortcut icon" href="img/icono.png">
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
	<link rel="stylesheet" href="css/estilo.css"/>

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
                    <li class="active"><a href="index.php">Inicio</a></li>
                    <li><a href="nosotros.php">Nosotros</a></li>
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

   <div class="jumbotron py-5">
        <div class="container text-center">
            <h1 class="moving-text">FABRICACIÓN Y VENTA DE ENVASES PET</h1>
        </div>
    </div>

    <section id="info">
        <h2  class="info-title animate">BIENVENIDOS A INPLASET S.A.C</h2>
        <p class="info-text animate">
            Somos una empresa líder del sector de producción de envases PET, satisfaciendo las 
            necesidades de nuestros clientes, brindándoles productos con excelente calidad, precio 
            y servicio. Nuestras principales actividades son: Diseño y fabricación de moldes y logos 
            en aluminio, fabricación de envases PET desde 100 ml hasta 20L, venta de tapas en diferentes 
            colores, pulverizadores para alcohol, caños y tapas para bidones 20 L, maquinaria para envases 
            de agua en bidones. Nuestros productos están categorizados de la siguiente manera.
        </p>

        <div class="info-container text-center">
            <div class="info-prod animate">
                <img src="img/tapas.PNG" class="info-img" alt="Tapas">
            </div>
            <div class="info-prod animate">
                <img src="img/botella0.jpg" class="info-img" alt="Botella">
            </div>
            <div class="info-prod animate">
                <img src="img/precinto.jpg" class="info-img" alt="Precinto">
            </div>
            <div class="info-prod animate">
                <img src="img/caño.jpg" class="info-img" alt="Caño">
            </div>
        </div>
    </section>


    <main class="main" style="padding: 35px;">
        <div class="container">
            <div class="row">
                <div class="col-xs-12 col-sm-6 editor__item">
                    <img src="img/inicio1.png" class="img-responsive editor__img" alt="">
                    <p class="editor__circle">ENVASES PET</p>
                </div>
                <div class="col-xs-12 col-sm-6 editor__item">
                    <img src="img/inicio2.jpg" class="img-responsive editor__img" alt="">
                    <p class="editor__circle">ENVASES PET</p>
                </div>
            </div>

            <div class="row" style="margin-top:20px;">
                <div class="col-xs-12 col-sm-6 editor__item">
                    <img src="img/inicio3.PNG" class="img-responsive editor__img" alt="">
                    <p class="editor__circle">ENVASES PET</p>
                </div>
                <div class="col-xs-12 col-sm-6 editor__item">
                    <img src="img/inicio4.jpg" class="img-responsive editor__img" alt="">
                    <p class="editor__circle">ENVASES PET</p>
                </div>
            </div>
        </div>
        
        <div class="factores" style="position: relative; overflow: hidden; ">
            <div class="text-center">
                <h2 style="color: #068fa4;"><strong>LOS FACTORES QUE RESPALDAN NUESTRO CRECIMIENTO SON:</strong></h2>
            </div>

            <!-- Círculo animado -->
            <div class="circle"></div>

            <div class="container">
                <div class="row text-center">
                    <div class="col-xs-12 col-sm-4 tip">
                        <i class="fa-solid fa-person fa-2x" style="margin-bottom:15px;"></i>
                        <h3 >PERSONAL</h3>
                        <p>Personal continuamente capacitado y comprometido. Estricto control de calidad.</p>
                    </div>
                    <div class="col-xs-12 col-sm-4 tip">
                        <i class="fa-solid fa-rocket fa-2x" style="margin-bottom:15px;"></i>
                        <h3>VERSATILIDAD</h3>
                        <p>Versatilidad en el número de modelos y tamaños de envases.</p>
                    </div>
                    <div class="col-xs-12 col-sm-4 tip">
                        <i class="fa-solid fa-cog fa-2x" style="margin-bottom:15px;"></i>
                        <h3>SERVICIO</h3>
                        <p>Actitud de servicio enfocada a la satisfacción de nuestros clientes.</p>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <div class="columnas">
        <div class="columna">
            <video controls class="media-item"><source src="video.mp4" type="video/mp4">
                Tu navegador no soporta la etiqueta de video.
            </video>
        </div>
        <div class="columna">
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d987.601989206876!2d-79.0591577!3d-8.059803!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x91ad3f2f777829ff%3A0x19da343381990a9e!2sINPLASET%20SAC!5e0!3m2!1ses!2spe!4v1683940437803!5m2!1ses!2spe" 
                    class="media-item" 
                    allowfullscreen="" 
                    loading="lazy" 
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
        const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if(entry.isIntersecting) {
                entry.target.classList.add('active'); // activa animación al entrar
            } else {
                entry.target.classList.remove('active'); // desactiva animación al salir
            }
            });
        }, { threshold: 0.2 }); // se activa cuando 20% del elemento está visible

        document.querySelectorAll('.animate').forEach(elem => {
        observer.observe(elem);
            });
        });
    </script>

    <footer class="main-footer">
    <div class="container-fluid">
        <div class="row">
            <div class="col-xs-12 col-sm-6 col-md-3 footer__section">
                <h3 class="footer__title">¿QUIÉNES SOMOS?</h3>
                <p class="footer__txt"style="text-align: justify;">
                    Nuestro principal objetivo es escuchar a nuestros clientes y 
                    cumplir con sus expectativas de calidad y servicio, ya muchos 
                    confían en nosotros y buscamos seguir llevando nuestra cultura de 
                    atención a más empresas.
                </p>
            </div>

            <div class="col-xs-12 col-sm-6 col-md-3 footer__section">
                <h3 class="footer__title">DIRECCIÓN</h3>
                <p class="footer__txt">
                    Av. Gran Separador MZ E8 LT28 Parque Industrial – La Esperanza, Trujillo
                </p>
                <h3 class="footer__title">CONTÁCTENOS</h3>
                <p class="footer__txt">Celular: +51 947402090</p>
                <p class="footer__txt">Celular: +51 959457002</p>
                <p class="footer__txt">E-mail: inplaset@gmail.com</p>
            </div>

            <div class="col-xs-12 col-sm-6 col-md-3 footer__section">
                <h3 class="footer__title">INPLASET S.A.C</h3>
                <a href="index.php" class="footer__link">INICIO</a>
                <a href="#" class="footer__link">NOSOTROS</a>
                <a href="#" class="footer__link">ENVASES</a>
                <a href="#" class="footer__link">COMPLEMENTOS</a>
                <a href="#" class="footer__link">CONTÁCTANOS</a>
            </div>

            <div class="col-xs-12 col-sm-6 col-md-3 footer__section">
                <h3 class="footer__title">REDES SOCIALES</h3>
                <p class="footer__txt">
                    <a href="https://web.facebook.com/ipetsac" target="_blank">
                        <img src="img/Redes/facebook.png" style="height:26px;width:25px;margin-bottom:5px;">
                    </a><br>Facebook
                </p>
                <p class="footer__txt">
                    <a href="https://instagram.com/inplaset?igshid=MzRlODBiNWFlZA==" target="_blank">
                        <img src="img/Redes/instagram.png" style="height:26px;width:25px;margin-bottom:5px;">
                    </a><br>Instagram
                </p>
            </div>
        </div>

        <div class="row">
            <div class="col-xs-12">
                <p class="copy">
                    Copyright © 2026. INPLASET S.A.C. Todos los derechos reservados.
                </p>
            </div>
        </div>
    </div>
</footer>


</body>
</html>