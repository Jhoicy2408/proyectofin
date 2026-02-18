<?php
require "../php/conn.php"; 
if(isset($_POST["usuario"])){
	$usuario = $_POST["usuario"];
	$clave = $_POST["clave"];
	$clave = substr(hash_hmac("sha512",$clave,"mimamamemima"),0,50);
	//Creamos el query
	$sql = "SELECT * FROM admon WHERE usuario='".$usuario."' AND clave='".$clave."'";
	$r = mysqli_query($conn, $sql);
	$n = mysqli_num_rows($r);
	if($n==1){
		//Iniciar la sesion
		session_start();
		//Creamos la variable de sesion
		$_SESSION['admon']=$usuario;
		//Saltamos a index
		header("location:usuariosABC.php");
	} else {
		$error = "Usuario o clave de acceso errónea";
	}
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ADMINISTRATIVO</title>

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
              
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row content">
            <div class="col-sm-12 ">
                <div class="well formulario-caja">

                     <?php
                        if(isset($error)>0){
                            print '<div class="alert alert-danger">';
                            print "<strong>*".$error."</strong>";
                            print '</div>';
                        }
				    ?>

                    <h2 class="text-center">INICIAR SESIÓN ADMINISTRATIVA</h2>
                    <form class="text-left" action="index.php" method="post">
                        <div class="form-group">
                            <label for="usuario">Usuario:</label>
                            <input type="text" name="usuario" id="usuario" class="form-control" required placeholder="Escribe tu usuario administrativo">
                        </div>

                        <div class="form-group">
                            <label for="clave">Clave de acceso:</label>
                            <input type="password" name="clave" id="clave" class="form-control" required placeholder="Escribe tu clave de acceso">
                        </div>

                        <div class="form-group text-left">
                            <label for="entrar"></label>
                            <input type="submit" name="entrar" value="Entrar" class="btn btn-success" role="button"/>
                        </div>

                    </form>                
                </div> 
            </div>
        </div>
    </div>
    
</body>
</html>