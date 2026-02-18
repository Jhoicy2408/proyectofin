<?php

    session_start();
    //
if(!isset($_SESSION["admon"])){
	header("location:index.php");
}
    require "../php/conn.php";
    require "../php/funciones.php";
    require "../php/carrito.php";

    $errores = array();



if (isset($_GET["m"])) {
	$m = $_GET["m"];
} else {
	$m = "S";
}

//lee la tabla productos
if ($m=="D") {
	$id = $_GET["id"];
	//Verificar que el usuario no tenga ningún registro en la tabla "carrito"
	$sql = "SELECT * FROM carrito WHERE num='".$id."'";
	$r = mysqli_query($conn, $sql);
	//Trasladamos los registros a la tabla histórica
	// Trasladamos los registros a la tabla histórica
while($data = mysqli_fetch_assoc($r)){
    $sql = "INSERT INTO historicopedidos 
        (num, estado, idUsuario, idProducto, cantidad, precio, descuento, envio, fecha)
        VALUES (
            '".$data["num"]."',
            '".$data["estado"]."',
            ".$data["idUsuario"].",
            ".$data["idProducto"].",
            ".$data["cantidad"].",
            ".$data["precio"].",
            ".$data["descuento"].",
            ".$data["envio"].",
            NOW()
        )";
    if (!mysqli_query($conn, $sql)) {
        print "Error al insertar el producto en histórico: ".mysqli_error($conn);
    }
}

	//Borramos el registro
	$sql = "DELETE FROM carrito WHERE num='".$id."'";
	if(mysqli_query($conn, $sql)){
		header("location:pedidosABC.php");
	}
	$errores = array("Error al borrar el registro");
	
}

//lee la tabla productos
if ($m=="S") {
	$sql = "SELECT 
    num, 
    estado, 
    SUM(precio * cantidad) AS importe,
    SUM(cantidad) AS cantidad,
    SUM(descuento) AS descuento,
    envio AS envio,
    idUsuario,
    fecha
	FROM carrito
	GROUP BY num
	ORDER BY fecha";

	$r = mysqli_query($conn, $sql);
	$pedidos = array();
	while($data = mysqli_fetch_assoc($r)){
		array_push($pedidos, $data);
	}
}
//lee un producto antes de ser borrado
if ($m=="B") {
	$carrito = $_GET["id"];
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
                <a href="#" class="navbar-brand">Administracion</a>
            </div>
            <div class="collapse navbar-collapse" id="menu">
                <ul class="nav navbar-nav">
                    <li ><a href="usuariosABC.php">Usuarios</a></li>
                    <li class="active"><a href="pedidosABC.php">Pedidos</a></li>
                    <li ><a href="productosABC.php">Productos</a></li>
                    <li ><a href="complementoABC.php">Complementos</a></li>
					<li><a href="cambiaClave.php">Cambio clave</a></li>
                </ul>
				<ul class="nav navbar-nav navbar-right">
                    <?php
                       require "php/navbar.php";
                    ?>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid text-center">
	<div class="row content">
		<div class="col-sm-2 sidenav">
		</div>
		<div class="col-sm-8 text-left">
			<div class="well" id="contenedor">
				<h2 class="text-center">GESTIÓN DE PEDIDOS</h2>
                <br>
				<?php
				if(!empty($errores)){
					print '<div class="alert alert-danger">';
					foreach ($errores as $key => $valor) {
						print "<strong>* ".$valor."</strong>";
					}
					print '</div>';
				}
				//Mostramos el pedido antes de ser borrado
				if($m=="B"){
					print '<div class="alert alert-danger">';
					print "¿Desea borrar este pedido? ";
					print "<a href='pedidosABC.php'>No</a>&nbsp;";
					print "<a href='pedidosABC.php?m=D&id=".$carrito."'>Si</a>";
					print "<p>Los datos del pedido se traspasarán al histórico.</p>";
					print "</div>";
					despliegaCarritoConsulta($carrito, $conn);
				} 
				if ($m=="S") {
					print "<div class='table-responsive'>";
					print "<div class='shadow rounded-4 overflow-hidden'>";

					print "<table class='table table-bordered table-hover align-middle text-center mb-0' width='100%'>";

					print "<thead style='background-color:#394e62; color:white;'>";
					print "<tr class='text-center'>";
					print "<th class='text-center py-3 fs-6 fw-semibold'>Estado</th>";
					print "<th class='text-center py-3 fs-6 fw-semibold'>Importe</th>";
					print "<th class='text-center py-3 fs-6 fw-semibold'>Cantidad</th>";
					print "<th class='text-center py-3 fs-6 fw-semibold'>Descuento</th>";
					print "<th class='text-center py-3 fs-6 fw-semibold'>Envío</th>";
					print "<th class='text-center py-3 fs-6 fw-semibold'>Total</th>";
					print "<th class='text-center py-3 fs-6 fw-semibold'>Cliente</th>";
					print "<th class='text-center py-3 fs-6 fw-semibold'>Fecha</th>";
					print "<th class='text-center py-3 fs-6 fw-semibold'>Acción</th>";

					print "</tr>";
					print "</thead>";

					print "<tbody>";

					for ($i=0; $i < count($pedidos) ; $i++) {

						$total = $pedidos[$i]["importe"] - $pedidos[$i]["descuento"] + $pedidos[$i]["envio"];

						if($pedidos[$i]["estado"]=="0"){
							print "<tr style='background-color:#fffdf5;'>";
							$estado = "<span class='badge px-3 py-2' style='background-color:#ffc107; color:#000;'>Abierto</span>";
						}

						if($pedidos[$i]["estado"]=="1"){
							print "<tr style='background-color:#f1fff5;'>";
							$estado = "<span class='badge px-3 py-2' style='background-color:#198754;'>Aprobado</span>";
						}

						print "<td>".$estado."</td>";
						print "<td>S/ ".number_format($pedidos[$i]["importe"],2)."</td>";
						print "<td>".number_format($pedidos[$i]["cantidad"])."</td>";
						print "<td>S/ ".number_format($pedidos[$i]["descuento"],2)."</td>";
						print "<td>S/ ".number_format($pedidos[$i]["envio"],2)."</td>";

						print "<td class='fw-bold fs-5' style='color:#ffffff; background-color:#394e62;'>
								S/ ".number_format($total,2)."
							</td>";

						print "<td>".$pedidos[$i]["idUsuario"]."</td>";
						print "<td>".$pedidos[$i]["fecha"]."</td>";
						print "<td>
								<a class='btn btn-sm btn-danger px-3' 
								href='pedidosABC.php?m=B&id=".$pedidos[$i]["num"]."'>
								Borrar
								</a>
							</td>";

						print "</tr>";
					    }

						print "</tbody>";
						print "</table>";
						print "</div>";
						print "</div>";
                    }
                ?>
			</div>
		</div>
		<div class="col-sm-2 sidenav">
		
		</div>
	</div>
</div>

</body>
</html>