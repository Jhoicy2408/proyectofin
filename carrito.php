<?php
require "php/sesion.php";
require "php/conn.php";
require "php/carrito.php";

if(isset($_SESSION['carrito'])){
    $carrito = $_SESSION['carrito'];
} else {
    $carrito = null;
}
if (isset($_GET["m"])) {
	//Recuperamos el identificador
	$id = $_GET["id"];
	//Delete
	$sql = "DELETE FROM carrito WHERE idProducto=".$id." AND num='".$carrito."'";
	if(!mysqli_query($conn, $sql)) print "Error al borrar el registro";
}
else if (isset($_GET["id"])) {
    $id = $_GET["id"];
    $sql = "SELECT * FROM productos WHERE id=".$id;
    $r = mysqli_query($conn, $sql);
    $data = mysqli_fetch_assoc($r);
        if($data){  // 👈 AQUÍ está el cambio importante

            if(isset($_SESSION['carrito'])){
                $carrito = $_SESSION['carrito'];
            } else {
                $carrito = llaveCarrito(30);
                $_SESSION['carrito'] = $carrito;
            }

            // Agregamos el producto en el carrito
            agregaProducto($carrito,$id, $data["precio"], $data["descuento"], $data["envio"],$conn);

        }
}
if(isset($_POST["num"]) && isset($_POST["carrito"])){
    $num = $_POST["num"];
    $carrito = $_POST["carrito"];

    for ($i=0; $i < $num; $i++) { 
        $producto = $_POST["i".$i];
        $cantidad = $_POST["c".$i];
        actualizaProducto($carrito, $producto, $cantidad, $conn);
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

    <div class="container">
        <div class="row">
            <div class="col-sm-10 col-sm-offset-1">
                <div class="well" id="contenedor">
                    <ol class="breadcrumb">
                        <li><a href="index.html">Inicio</a></li>
                        <li class="active">Comprar</li>
                    </ol>
                    <?php
                    if($carrito != null){
                        despliegaCarritoCompleto($carrito, false, $conn);
                    } else {
                        echo "<p class='text-center'>Tu carrito está vacío</p>";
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