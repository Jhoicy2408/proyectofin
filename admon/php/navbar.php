<?php
// Validamos si hay sesión
if(isset($_SESSION['admon'])){
    // Usuario logueado: mostrar "Cerrar sesión"
    echo '<li><a href="logout.php"><span class="glyphicon glyphicon-log-out"></span>&nbsp;Cerrar sesión</a></li>';
} else {
    // No hay sesión: mostrar "Iniciar sesión"
    echo '<li><a href="index.php"><span class="glyphicon glyphicon-log-in"></span>&nbsp;Iniciar sesión</a></li>';
}
?>
