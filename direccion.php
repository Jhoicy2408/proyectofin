<?php

require "php/sesion.php";
require "php/conn.php";



if(!isset($_SESSION["usuario"])){
	header("location:login.php");
	exit;
}

if(isset($_POST["nombre"])){
	//Recuperamos el identificador
	$id = $_SESSION["usuario"]["id"];
	//Recuperamos la información del usuario
	$nombre = $_POST["nombre"];
	$apellidoPaterno = $_POST["apellidoPaterno"];
	$apellidoMaterno = $_POST["apellidoMaterno"];
    $direccion = $_POST["direccion"];
	$ciudad = $_POST["ciudad"];
	$departamento = $_POST["departamento"];
	$correo = $_POST["correo"];

	//Armamos el SQL
	$sql = "UPDATE usuarios SET ";
	$sql .= "nombre='".$nombre."', ";
	$sql .= "apellidoPaterno='".$apellidoPaterno."', ";
	$sql .= "apellidoMaterno='".$apellidoMaterno."', ";
    $sql .= "direccion='".$direccion."', ";
	$sql .= "ciudad='".$ciudad."', ";
	$sql .= "departamento='".$departamento."', ";
	$sql .= "email='".$correo."' ";
	$sql .= "WHERE id=".$id;
	//Ejecutamos el sql
	if(mysqli_query($conn, $sql)){
		//Leemos el registro del usuario
		$sql = "SELECT * FROM usuarios WHERE id=".$id;
		$r = mysqli_query($conn, $sql);
		//pasamos los datos a un objeto
		$usuario = mysqli_fetch_assoc($r);
		//Actualizamos la variable de sesion
		$_SESSION["usuario"]=$usuario;
		//Saltamos a la página de pago
		header("location: formapago.php");
		exit;
	}

}

//variables de trabajo
$nombre = $_SESSION["usuario"]["nombre"];
$apellidoPaterno = $_SESSION["usuario"]["apellidoPaterno"];
$apellidoMaterno = $_SESSION["usuario"]["apellidoMaterno"];
$direccion = $_SESSION["usuario"]["direccion"];
$ciudad = $_SESSION["usuario"]["ciudad"];
$departamento = $_SESSION["usuario"]["departamento"];
$correo = $_SESSION["usuario"]["email"];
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
                    <li><a href="complementos.php">Complemento</a></li>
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
            <div class="col-sm-12">
                <div class="well formulario-caja">
                    <ol class="breadcrumb pasos-checkout">
                       <li><a href="procesarpago.php">Iniciar sesión</a></li>
                        <li class="active">Datos de envío</li>
                        <li>Forma de pago</li>
                        <li>Revisar</li>
                    </ol>
                    <h2 class="text-center">DATOS DE ENVÍO</h2>
                    <form action="direccion.php" method="post">
                        <div class="form-group">
                            <label for="nombre">Nombre:</label>
                            <input type="text"  name="nombre" id="nombre" class="form-control" required placeholder="Ingresar su nombre" value="<?php print $nombre; ?>"/>
                        </div>

                        <div class="form-group">
                            <label for="apellidoPaterno">Apellido Paterno:</label>
                            <input type="text" name="apellidoPaterno" id="apellidoPaterno" class="form-control" required placeholder="Ingresar apellido paterno" value="<?php print $apellidoPaterno; ?>"/>
                        </div>

                        <div class="form-group">
                            <label for="apellidoMaterno">Apellido Materno:</label>
                            <input type="text" name="apellidoMaterno" id="apellidoMaterno" class="form-control"required placeholder="Ingresar apellido materno" value="<?php print $apellidoMaterno; ?>"/>
                        </div>

                        <div class="form-group">
                            <label for="direccion">Dirección:</label>
                            <input type="text" name="direccion" id="direccion"  class="form-control" required placeholder="Ingrese su dirección" value="<?php print $direccion; ?>"/>
                        </div>

                        <div class="form-group">
                            <label for="ciudad">Ciudad:</label>
                            <input type="text" name="ciudad" id="ciudad"  class="form-control" required placeholder="Ingrese su ciudad" value="<?php print $ciudad; ?>"/>
                        </div>

                        <div class="form-group">
                            <label for="departamento">Departamento:</label>
                            <input type="text" name="departamento" id="departamento"  class="form-control" required placeholder="Ingrese su departamento" value="<?php print $departamento; ?>"/>
                        </div>

                        <div class="form-group">
                            <label for="correo">Correo Electrónico:</label>
                            <input type="email" name="correo" id="correo" class="form-control" placeholder="Ingresar correo electronico" value="<?php print $correo; ?>"/>
                        </div>
                        

                         <div class="form-group">
                            <label for="enviar"></label>
                            <input type="submit" class="btn btn-success btn-block" value="Enviar">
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
    
</body>
</html>