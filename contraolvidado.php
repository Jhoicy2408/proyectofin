<?php
require "php/sesion.php";
require "php/conn.php";

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

if (isset($_POST["email"])) {
    $email = $_POST["email"];

    $sql = "SELECT * FROM usuarios WHERE email='".$email."'";
    $r = mysqli_query($conn, $sql);

    if(mysqli_num_rows($r) == 1){
        $data = mysqli_fetch_assoc($r);
        $id = $data["id"];

        $mensaje = "Entra a la siguiente liga para cambiar tu clave de acceso.<br>";
        $mensaje .= "<a href='http://localhost/TiendaOnline/cambiaclave.php?id=".$id."'>CAMBIAR CONTRASEÑA</a>";

        $mail = new PHPMailer(true);

        try {
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'jhoicyidrogo@gmail.com';
            $mail->Password = 'edexjbaziurmqbxr';
            $mail->SMTPSecure = 'tls';
            $mail->Port = 587;

            $mail->setFrom('jhoicyidrogo@gmail.com', 'INPLASET');
            $mail->addAddress($email);

            $mail->isHTML(true);
            $mail->Subject = 'Cambiar la clave de acceso';
            $mail->Body = $mensaje;

            $mail->send();
            $exito = true;

        } catch (Exception $e) {
            $error = "No se pudo enviar el correo: " . $mail->ErrorInfo;
        }

    } else {
        $error = "El correo no existe en la base de datos";
    }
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
                    <?php
                    if(isset($error)){
                        echo '<div class="alert alert-danger">';
                        echo "<strong>* $error</strong>";
                        echo '</div>';
                    }
                    ?>
                    <h2 class="text-center">¿OLVIDE MI CONTRASEÑA?</h2>
                    <form action="contraolvidado.php" method="post">
                        <div class="form-group">
                            <label for="email">Correo electrónico:</label>
                            <input type="email" name="email" id="email"  class="form-control" required placeholder="Ingrese su correo electronico" >
                        </div>

                        <div class="form-group text-left">
                            <label for="entrar"></label>
                            <input type="submit" name="enviar" value="Enviar" class="btn btn-success" role="button"/>
					    </div>

                    </form>

                    <div class="botones" >
                        <a href="registrarse.php">Registrarse</a>
                    </div>                    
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
    <!-- MODAL ÉXITO -->
<div class="modal fade" id="modalExito" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content" style="border-radius:16px; overflow:hidden;">

      <div class="modal-body text-center" style="
            background:#ffffff;
            padding:45px 40px;
        ">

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

        <h2 style="color:#394e62; font-weight:700; margin-bottom:20px;">
            “Solicitud enviada correctamente”
        </h2>

        <p style="color:#6c757d; font-size:15px; line-height:1.7;">
            En breve se enviará un correo electrónico a su dirección registrada con las
            instrucciones necesarias para restablecer su clave de acceso.
        </p>

        <p style="color:#6c757d; font-size:15px; line-height:1.7; margin-bottom:25px;">
            Por favor, revise su bandeja de entrada (o la carpeta de correo no deseado) y
            siga los pasos indicados para cambiar su contraseña.
        </p>

        <a href="index.php" 
           class="btn btn-success"
           style="padding:10px 35px; border-radius:10px; font-weight:600;">
           Regresar
        </a>

      </div>
    </div>
  </div>
</div>
<?php if(isset($exito)) { ?>
<script>
$(document).ready(function(){
    $("#modalExito").modal("show");
});
</script>
<?php } ?>

    
</body>
</html>