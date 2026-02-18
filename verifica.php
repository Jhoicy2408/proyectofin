<?php
require "php/sesion.php";
require "php/conn.php";
require "php/carrito.php";

if(!isset($_SESSION["usuario"])){
	header("location:login.php");
	exit;
}
 if (!isset($_POST["pago"])) {
    header("location:formapago.php");
    exit;
}

$pago = $_POST["pago"];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tienda Online</title>

    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

    <link rel="shortcut icon" href="img/icono.png">
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
   <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
	<link rel="stylesheet" href="css/estilo.css">

	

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

    <div class="container">
        <div class="row">
            <div class="col-sm-10 col-sm-offset-1">
                <div class="well" id="contenedor">
                    <ol class="breadcrumb pasos-checkout">
                        <li><a href="procesarpago.php">Iniciar sesión</a></li>
					    <li><a href="direccion.php">Datos de envío</a></li>
					    <li><a href="formapago.php">Forma de pago</a></li>
					    <li class="active">Revisar</li>
                    </ol>

                    <div class="datos-validacion">
                        <h3 style="font-weight: bold;">VALIDAR DATOS</h3>
                        <p><i class="fa fa-credit-card"></i> <strong>Modo de pago</strong> :
                            <?php
                                if ($pago == "tc1") {
                                    echo "Tarjeta de crédito";
                                } elseif ($pago == "tc3") {
                                    echo "Tarjeta de débito";
                                } elseif ($pago == "efectivo") {
                                    echo "Efectivo";
                                } elseif ($pago == "payPal") {
                                    echo "Pay Pal";
                                } else {
                                    echo $pago;
                                }
                                ?>
                        </p>

                        <p><i class="fa fa-user"></i> <strong>Nombre</strong> : <?php print $_SESSION["usuario"]["nombre"]." ".$_SESSION["usuario"]["apellidoPaterno"]." ".$_SESSION["usuario"]["apellidoMaterno"]; ?></p>
                        <p><i class="fa fa-home"></i> <strong>Dirección</strong> : <?php print $_SESSION["usuario"]["direccion"] . ", " . $_SESSION["usuario"]["ciudad"] . ", " . $_SESSION["usuario"]["departamento"]; ?>

                    </div>
                    <?php $carrito = isset($_SESSION["carrito"]) ? $_SESSION["carrito"] : array();
                    despliegaCarritoCompleto($carrito, true, $conn); ?>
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
    
</body>
</html>