<?php
require "php/conn.php";
require "php/sesion.php";

//Detectamos si se envía la información
if(isset($_GET["id"])){
	$id = $_GET["id"];
	//Leer los datos del usuario
	$sql = "SELECT * FROM usuarios WHERE id=".$id;
	$r = mysqli_query($conn, $sql);
	$n = mysqli_num_rows($r);
	if($n!=1){
		//No existe ese usuario
		header("location:index.php");
	}
}
if(isset($_POST["id"])){
	$id = $_POST["id"];
	$clave1 = $_POST["clave1"];
	$clave2 = $_POST["clave2"];
	//verificamos las claves
	if ($clave1==$clave2) {
		$clave = hash_hmac("sha512",$clave1,"inplaset");
		$sql = "UPDATE usuarios SET clave='".$clave."' WHERE id=".$id;
		if(mysqli_query($conn, $sql)){
            $cambioExito = true;
        } else {

			$error = "Error al actualizar la clave de acceso";
		}
	} else {
		$error = "Las claves de acceso no coinciden";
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
						print '<div class="alert alert-danger">';
						print "<strong>* ".$error."</strong>";
						print '</div>';
					}
				?>
                    <h2 class="text-center">CAMBIAR CONTRASEÑA </h2>
                    <form action="cambiaclave.php" method="post">
                        <div class="form-group text-left">

                            <label for="clave1">Contraseña:</label>
                            <input type="password" name="clave1" id="clave1" class="form-control" placeholder="Ingrese su contraseña"/>
                        </div>

                        <div class="form-group text-left">
                            <label for="clave2">Repetir coontraseña:</label>
                            <input type="password" name="clave2" id="clave2" class="form-control" placeholder="Confirme su clave de acceso"/>
                        </div>

                        <div class="form-group text-left">
                            <label for="enviar"></label>
                            <input type="submit" name="enviar" value="Enviar" class="btn btn-success" role="button"/>
                        </div>

					    <input type="hidden" name="id" id="id" value="<?php print $id; ?>">
                        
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

    <!-- MODAL CAMBIO DE CLAVE EXITOSO -->
<div class="modal fade" id="modalCambio" tabindex="-1">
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
            “Cambio de contraseña realizado correctamente.”
        </h2>

        <p style="color:#6c757d; font-size:15px; line-height:1.7;">
            Su contraseña ha sido actualizada de manera satisfactoria.
        </p>

        <p style="color:#6c757d; font-size:15px; line-height:1.7; margin-bottom:25px;">
            Por favor, utilice sus nuevas credenciales en su próximo inicio de sesión.
        </p>

        <a href="login.php" 
           class="btn btn-success"
           style="padding:10px 35px; border-radius:10px; font-weight:600;">
           Ir a iniciar sesión
        </a>

      </div>
    </div>
  </div>
</div>

<?php if(isset($cambioExito)) { ?>
<script>
$(document).ready(function(){
    $("#modalCambio").modal("show");
});
</script>
<?php } ?>

    
</body>
</html>