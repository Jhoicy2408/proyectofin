<?php
if (isset($_SESSION["carrito"])) {
	print '<li><a href="carrito.php"><span class="glyphicon glyphicon-shopping-cart"></span>&nbsp;Carrito</a></li>';
}
//Validamos si hay sesión
if(isset($_SESSION['usuario'])){
    print '<li ><a href="#">'.$nombre." ".$apellidoPaterno." ".$apellidoMaterno.'</a></li>';
    echo '<li><a href="logout.php"><span class="glyphicon glyphicon-log-out"></span>&nbsp;Cerrar sesión</a></li>';

} else {
    print '<li><a href="login.php"><span class="glyphicon glyphicon-log-in"></span>&nbsp;Iniciar Sesión</a></li>';
}
?>