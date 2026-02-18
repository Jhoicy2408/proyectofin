<?php
require "php/sesion.php";
require "php/conn.php";
require "php/carrito.php";

if (!isset($_SESSION["carrito"])) {
    $_SESSION["carrito"] = llaveCarrito(10);
}
$numCarrito = $_SESSION["carrito"];

if (isset($_GET["id"])) {
	$id = $_GET["id"];
	$sql = "SELECT * FROM productos WHERE id=".$id;
	$r = mysqli_query($conn, $sql);
	$data = mysqli_fetch_assoc($r);
}
function muestraProductoRelacionado($id, $conn) {
	$sql = "SELECT nombre, imagen FROM productos WHERE id=".$id;
	$r = mysqli_query($conn, $sql);
	$data = mysqli_fetch_assoc($r);

	print '<div style="
    padding:10px;
    border-radius:12px;
    background:#ffffff;
    box-shadow:0 6px 18px rgba(0,0,0,0.08);
    text-align:center;
    transition:0.3s;
    ">';
    
    print '<div style="
    font-weight:800;
    color:#394e62;
    font-size:clamp(1.3rem, 4vw, 1.6rem);
    margin-bottom:8px;
    word-wrap:break-word;
    line-height:1.3;
">'.$data["nombre"].'</div>';

    print '<a href="producto.php?id='.$id.'" style="display:block;">';
    print '<img src="img/'.$data["imagen"].'" style="
        width:100%;
        height:auto;
        max-width:100%;
        display:block;
        border-radius:12px;
        object-fit:cover;
    ">';
    print '</a>';
    print '</div>';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tienda Online</title>

    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
	<link rel="stylesheet" href="css/estilo.css">
    <link rel="shortcut icon" href="img/icono.png">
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
                    <li class="active"><a href="envases.php">Envases</a></li>
                    <li><a href="complementos.php">Complementos</a></li>
                    <li><a href="contacto.php">Contactos</a></li>
                </ul>
                <ul class="nav navbar-nav navbar-right">
                    <?php require "php/navbar.php"; ?>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid text-center">
        <div class="row content">

            <div class="col-sm-2">
                <!-- IMAGEN -->
                <div style="
                    background:#ffffff;
                    border-radius:12px;
                    padding:10px;
                    box-shadow:0 6px 18px rgba(0,0,0,0.08);
                    margin-top:20px;
                    text-align:center;
                ">
                    <img src="img/<?php echo $data['imagen']; ?>" 
                        class="img-responsive center-block" 
                        style="max-height:180px; border-radius:12px;">
                </div>

                <!-- INFO PRODUCTO -->
                <div style="
                    margin-top:15px;
                    background:#e9eef3;
                    border-radius:12px;
                    padding:15px;
                    box-shadow:0 6px 18px rgba(0,0,0,0.08);
                ">
                    <p style="margin:0; color:#666; font-size:13px;">Nº Producto</p>
                    <p style="font-weight:600; color:#394e62;"><?php print $data['id']; ?></p>

                    <p style="margin-top:10px; font-size:14px; color:#666;">Precio</p>
                    <p style="
                        font-size:20px;
                        font-weight:700;
                        color:#394e62;
                        margin:0;
                    ">S/.<?php print number_format($data['precio'],2); ?></p>
                </div>

                <!-- BOTONES -->
                <div style="margin-top:15px;">
                    <a href="carrito.php?id=<?php print $id; ?>" 
                       class="btn btn-success btn-block"
                       style="border-radius:12px; font-weight:600; transition:0.3s;">
                        🛒 Agregar al carrito
                    </a>

                    <a href="index.php" 
                       class="btn btn-info btn-block"
                       style="border-radius:12px; margin-top:8px; font-weight:600; transition:0.3s;">
                        ← Regresar
                    </a>
                </div>

                <!-- RESUMEN CARRITO -->
                <div style="
                    margin-top:18px;
                    background:#ffffff;
                    border-radius:12px;
                    padding:15px;
                    box-shadow:0 6px 18px rgba(0,0,0,0.08);
                    text-align:center;
                ">
                    <p style="
                        margin:0;
                        font-weight:600;
                        color:#394e62;
                        font-size:15px;
                    ">🛍 Carrito de compras</p>

                    <hr style="margin:8px 0;">

                    <p style="
                        font-size:20px;
                        font-weight:700;
                        color:#2c7be5;
                        margin:0;
                    ">S/.<?php print despliegaCarrito($numCarrito, $conn); ?></p>
                </div>
            </div>


            <div class="col-sm-8">
                <br>
                <!-- TÍTULO -->
                <h2 style="
                    color:#394e62;
                    font-weight:800;
                    letter-spacing:0.5px;
                    margin-bottom:5px;">
                    <?php print $data['nombre']; ?>
                </h2>

                <hr style="margin:18px 0; border-top:1px solid #e5e5e5;">

                <?php
                if($data['tipo']=="0" || $data['tipo']=="1") {
                    print '
                    <div style="
                        background: #e9eef3;
                        padding:25px;
                        border-radius:12px;
                        box-shadow:0 6px 18px rgba(0,0,0,0.08);
                    ">
                        <!-- DESCRIPCIÓN -->
                        <div style="margin-bottom:25px;">
                            <h4 style="color:#394e62; font-weight:700; margin-bottom:8px;">📝 Descripción</h4>
                            <p style="font-size:15px; line-height:1.7; color:#333; margin:0;">'.$data['descripcion'].'</p>
                        </div>

                        <!-- DETALLES -->
                        <div style="display:flex; flex-wrap:wrap; gap:15px;">
                            <div style="flex:1; min-width:180px; background:#ffffff; padding:15px; border-radius:12px; border:1px solid #eee;">
                                <strong style="color:#394e62;">⚖ Capacidad</strong><br>
                                <span style="font-size:15px;">'.$data['capacidad'].'</span>
                            </div>

                            <div style="flex:1; min-width:180px; background:#ffffff; padding:15px; border-radius:12px; border:1px solid #eee;">
                                <strong style="color:#394e62;">🎨 Color</strong><br>
                                <span style="font-size:15px;">'.$data['color'].'</span>
                            </div>

                            <div style="flex:1; min-width:180px; background:#ffffff; padding:15px; border-radius:12px; border:1px solid #eee;">
                                <strong style="color:#394e62;">🛠 Uso</strong><br>
                                <span style="font-size:15px;">'.$data['uso'].'</span>
                            </div>
                        </div>
                    </div>';
                }
                ?>
            </div>

            <div class="col-sm-2 sidenav">
                <?php
                if ($data["tipo"] == "0" || $data['tipo']=="1") {
                    echo '
                    <div style="
                        background:#ffffff;
                        border-radius:12px;
                        padding:15px;
                        box-shadow:0 6px 18px rgba(0,0,0,0.08);
                        margin-top:20px;
                    ">
                        <h5 style="margin-top:0; margin-bottom:15px; color:#394e62; font-weight:700; text-align:center;">🔗 PRODUCTOS RELACIONADOS</h5>
                    ';
                    if ($data["relacion1"] != 0) {
                        echo '<div style="background:#f7f9fc; border-radius:12px; padding:10px; margin-bottom:10px; transition:0.3s;">';
                        muestraProductoRelacionado($data["relacion1"], $conn);
                        echo '</div>';
                    }
                    if ($data["relacion2"] != 0) {
                        echo '<div style="background:#f7f9fc; border-radius:12px; padding:10px; margin-bottom:10px;">';
                        muestraProductoRelacionado($data["relacion2"], $conn);
                        echo '</div>';
                    }
                    if ($data["relacion3"] != 0) {
                        echo '<div style="background:#f7f9fc; border-radius:12px; padding:10px;">';
                        muestraProductoRelacionado($data["relacion3"], $conn);
                        echo '</div>';
                    }
                    echo '</div>';
                }
                ?>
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
