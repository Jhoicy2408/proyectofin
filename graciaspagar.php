<?php
require "php/sesion.php";
require "php/conn.php";
if (isset($_SESSION["carrito"])) {
	$carrito = $_SESSION["carrito"];
} else {
	header("location:login.php");
	exit;
}
$sql = "UPDATE carrito ";
$sql .= "SET estado='1', idUsuario=".$_SESSION["usuario"]["id"];
$sql .= " WHERE num='".$carrito."'";
//Ejecutamos el query
if(mysqli_query($conn, $sql)){
	//Borramos las variables
	unset($carrito);
	unset($_SESSION["carrito"]);
} else {
	//Mensaje de error
	$error = "Error al actualizar el carrito";
}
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
   <div class="container" style="margin-top:15px; margin-bottom:30px;">
    <div class="row">
        <div class="col-sm-10 col-sm-offset-1 col-md-6 col-md-offset-3">
            <div class="graciascontacto text-center" style="
                background: #ffffff;
                border-radius: 20px;
                padding: 30px 25px;
                box-shadow: 0 10px 25px rgba(0,0,0,0.12);
                border-top: 6px solid #4caf50;
            ">
                <?php 
                if(isset($error)){
                    echo '<div class="alert alert-danger" style="font-size:1.2rem; font-weight:600;">';
                    echo '<i class="fa fa-exclamation-circle"></i> '.$error;
                    echo '</div>';
                } else {
                    // Título principal con icono
                    echo '<div style="font-size:1.8rem; font-weight:700; color:#333; margin-bottom:15px;">';
                    echo '<i class="fa fa-check-circle" style="color:#4caf50; margin-right:8px;"></i>¡GRACIAS POR SU COMPRA!</div>';

                    // Texto de agradecimiento
                    echo '<p style="font-size:1.2rem; color:#555; line-height:1.6;">';
                    echo 'Gracias por confiar en <strong>INPLASET</strong>. Su pedido ha sido registrado correctamente y en breve nos comunicaremos con usted para coordinar la entrega de sus productos.<br><br>';
                    echo 'Si tiene alguna consulta adicional, no dude en contactarnos.';
                    echo '</p>';

                    // Icono SVG de éxito
                    echo '<svg xmlns="http://www.w3.org/2000/svg" width="100" height="100" viewBox="0 0 24 24" fill="none" stroke="#4caf50" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin:15px auto; display:block;">
                        <circle cx="12" cy="12" r="10"></circle>
                        <path d="M9 12l2 2 4-4"></path>
                    </svg>';

                    // Botón elegante
                    echo '<a href="index.php" class="btn btn-success btn-lg" style="
                        border-radius:12px;
                        font-weight:700;
                        padding:10px 35px;
                        margin-top:15px;
                        box-shadow: 0 5px 12px rgba(0,0,0,0.15);
                        font-size:1.1rem;
                    ">Regresar al inicio</a>';
                }
                ?>  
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