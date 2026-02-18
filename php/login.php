<?php

$email = "";
$clave = "";
$recordarme = "";
if(isset($_COOKIE["datos"])){
    $aDatos = explode("|", $_COOKIE["datos"]);
    $email = $aDatos[0];
    $clave = $aDatos[1];
    $recordarme = "checked";
}
if (isset($_POST["email"])) {
	$email = $_POST["email"];
	$clave = $_POST["clave"];
	$clave2 = hash_hmac("sha512", $clave, "inplaset");
    $recordarme = isset($_POST["recordarme"]) ? "on" : "";
	//Recuérdame
	$nombre = "datos";
	$valor = $email."|".$clave;
	if($recordarme=="on"){
		$fecha = time() + (60*60*24*7);
	} else {
		$fecha = time() - 1;
	}
	setcookie($nombre, $valor, $fecha);
	//
	//Creamos el query
	$sql = "SELECT * FROM usuarios WHERE email='".$email."' AND clave='".$clave2."'";
	$r = mysqli_query($conn, $sql);
	$n = mysqli_num_rows($r);
	//Clave y usuario correcto
	if($n==1){	
        session_start();
        $_SESSION['usuario'] = mysqli_fetch_assoc($r);
        header("location:".$saltaPagina);

	} else {
		$error = "El correo electrónico o la contraseña ingresados son incorrectos.";
	}
}
?>