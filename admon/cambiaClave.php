<?php
session_start();
if(!isset($_SESSION["admon"])){
	header("location:index.php");
}
require "../php/conn.php";

if(isset($_POST["clave1"])){
	$clave1 = $_POST["clave1"];
	$clave2 = $_POST["clave2"];
	//verificamos las claves
	if ($clave1==$clave2) {
		$clave = hash_hmac("sha512",$clave1,"mimamamemima");
		$sql = "UPDATE admon SET clave='".$clave."' WHERE id=1";
		if(mysqli_query($conn, $sql)){
			header("location:index.php");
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
    <title>ADMINISTRATIVA</title>

    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <link rel="shortcut icon" href="../img/icono.png">
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
	<link rel="stylesheet" href="../css/estilo.css">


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
                <a href="#" class="navbar-brand">ADMINISTRATIVA</a>
            </div>
            <div class="collapse navbar-collapse" id="menu">
                <ul class="nav navbar-nav">
                    <li><a href="usuariosABC.php">Usuarios</a></li>
                    <li><a href="pedidosABC.php">Pedidos</a></li>
                    <li><a href="productosABC.php">Productos</a></li>
                    <li><a href="complementoABC.php">Complementos</a></li>
                    <li class="active"><a href="cambiaClave.php">Cambio clave</a></li>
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
                    <h2 class="text-center">Cambia clave de acceso</h2>
                    <form action="cambiaClave.php" method="post">

                        <div class="form-group text-left">
                            <label for="clave1">Clave de acceso:</label>
                            <input type="password" name="clave1" id="clave1" class="form-control" placeholder="Escriba su clave de acceso"/>
                        </div>

                        <div class="form-group text-left">
                            <label for="clave2">Repetir clave de acceso:</label>
                            <input type="password" name="clave2" id="clave2" class="form-control" placeholder="Confirme su clave de acceso"/>
                        </div>

                        <div class="form-group text-left">
                            <label for="enviar"></label>
                            <input type="submit" name="enviar" value="Enviar" class="btn btn-success" role="button"/>
                        </div>

                    </form>
                 
                </div>
            </div>
        </div>
    </div>
    
</body>
</html>