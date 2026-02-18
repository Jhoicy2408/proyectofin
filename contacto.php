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
    <link rel="stylesheet" href="css/estilo.css"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">


    <link rel="shortcut icon" href="img/icono.png">
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
	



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
                    <li ><a href="index.php">Inicio</a></li>
                    <li><a href="nosotros.php">Nosotros</a></li>
                    <li><a href="envases.php">Envases</a></li>
                    <li><a href="complementos.php">Complementos</a></li>
                    <li class="active"><a href="contacto.php">Contactos</a></li>
                </ul>
                <ul class="nav navbar-nav navbar-right">
                    <?php
                       require "php/navbar.php";
                    ?>
                </ul>
            </div>
        </div>
    </nav>

    

    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-5 col-sm-offset-1">
                <div class="well info-empresa">
                    <h3>Información de la empresa</h3>
                    <p>
                    Para nosotros es un placer atenderte. Por eso, te ofrecemos diferentes 
                    medios para responder a cada una de tus consultas de la manera más fácil 
                    para ti. <strong>¡Contáctanos!</strong>
                    </p>
                    <p><i class="fa-solid fa-location-dot"></i> <strong>Dirección:</strong> Av.Gran Separador MZ E8 LT28-Esperanza-Trujillo</p>
                    <p><i class="fa-solid fa-clock"></i> <strong>Horario:</strong> Lunes a Viernes 8:00 am – 5:30pm</p>
                    <p><i class="fa-solid fa-phone"></i> <strong>Celular:</strong> +51 947402090 - +51 959457002 </p>
                    <p><i class="fa-solid fa-envelope"></i> <strong>Correo Electrónico:</strong> ventas@ipetsac.com</p>
                </div>
            </div>
            <div class="col-sm-6">
                <div class="well formulario-caja">
                    <h2 class="text-center">CONTACTO</h2>
                    <p>Porfavor ingresar sus datos</p>

                    <form id="formContacto">
                        <div class="form-group">
                            <label for="nombre">Nombre:</label>
                            <input type="text"  name="nombre" id="nombre" class="form-control" required placeholder="Ingresar su nombre"/>
                        </div>

                        <div class="form-group">
                            <label for="apellidoPaterno">Apellido Paterno:</label>
                            <input type="text" name="apellidoPaterno" id="apellidoPaterno" class="form-control" required placeholder="Ingresar apellido paterno"/>
                        </div>

                        <div class="form-group">
                            <label for="apellidoMaterno">Apellido Materno:</label>
                            <input type="text" name="apellidoMaterno" id="apellidoMaterno" class="form-control"required placeholder="Ingresar apellido materno"/>
                        </div>

                        <div class="form-group">
                            <label for="email">Correo Electronico:</label>
                            <input type="email" name="correo" id="correo" class="form-control" placeholder="Ingresar correo electronico"/>
                        </div>

                        <div class="form-group">
                            <label for="observaciones">Observaciones:</label>
                            <textarea class="form-control"name="observaciones" id="observaciones" rows="4"></textarea>
                        </div>

                        <div class="form-group">
                            <label for="enviar"></label>
                            <input type="button" class="btn btn-success btn-block" value="Enviar"data-toggle="modal" data-target="#modalExito">

                        </div>
                    </form>

                </div>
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
                    <a href="index.php" class="footer__link">INICIO</a>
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

    <div class="modal fade" id="modalExito" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content" style="border-radius:16px;">

            <div class="modal-body text-center" style="padding:45px 40px;">

                <div style="
                    width:75px;
                    height:75px;
                    background:#198754;
                    border-radius:50%;
                    display:flex;
                    align-items:center;
                    justify-content:center;
                    margin:0 auto 25px auto;
                    color:white;
                    font-size:32px;
                ">
                    ✓
                </div>

                <h2 style="
                    color:#394e62;
                    font-weight:700;
                    margin-bottom:20px;
                ">
                    “Solicitud enviada correctamente”
                </h2>

                <p style="
                    color:#6c757d;
                    font-size:15px;
                    line-height:1.7;
                ">
                    En breve se enviará un correo electrónico a su dirección registrada con las
                    instrucciones necesarias para restablecer su clave de acceso.
                </p>

                <p style="
                    color:#6c757d;
                    font-size:15px;
                    line-height:1.7;
                    margin-bottom:25px;
                ">
                    Por favor, revise su bandeja de entrada (o la carpeta de correo no deseado) y
                    siga los pasos indicados para cambiar su contraseña.
                </p>

                <a href="index.php" 
                        class="btn btn-success"
                        style="
                            margin-top:25px;
                            padding:10px 30px;
                            border-radius:10px;
                            font-weight:600;
                        ">
                        Regresar
                </a>

            </div>

            </div>
        </div>
    </div>

</body>
</html>