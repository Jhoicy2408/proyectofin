<?php
    require "../php/conn.php";
    require "../php/funciones.php";

    session_start();
    $errores = array();

//
if(!isset($_SESSION["admon"])){
	header("location:index.php");
}


if (isset($_GET["m"])) {
	$m = $_GET["m"];
} else {
	$m = "S";
}

if ($m=="B") {
    $id = $_GET["id"];

    // Verificar que el usuario no tenga registros en carrito
    $sql = "SELECT count(*) as num FROM carrito WHERE idUsuario=".$id;
    $r = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($r);
    $n = ($row) ? $row["num"] : 0;

    if($n > 0){
        $errores[] = "Este usuario tiene ".$n." registros en el carrito de compras y no puede ser eliminado.";
        $m = "S";
    } else {
        // Borrar usuario
        $sql = "DELETE FROM usuarios WHERE id=".$id;
        if(mysqli_query($conn, $sql)){
            header("location:usuariosABC.php");
            exit;
        } else {
            $errores[] = "Error al borrar el registro.";
            $m = "S";
        }
    }
}


if(isset($_POST["nombre"])){

    $id = isset($_POST["id"]) ? $_POST["id"] : "";

    $nombre = $_POST["nombre"];
    $apellidoPaterno = $_POST["apellidoPaterno"];
    $apellidoMaterno = $_POST["apellidoMaterno"];
    $direccion = $_POST["direccion"];
    $ciudad = $_POST["ciudad"];
    $departamento = $_POST["departamento"];
    $correo = $_POST["correo"];

    if($id==""){  
        // 👉 INSERT (usuario nuevo)
        $sql = "INSERT INTO usuarios 
        (nombre, apellidoPaterno, apellidoMaterno, direccion, ciudad, departamento, email)
        VALUES(
        '$nombre',
        '$apellidoPaterno',
        '$apellidoMaterno',
        '$direccion',
        '$ciudad',
        '$departamento',
        '$correo'
        )";
    } else {
        // 👉 UPDATE (usuario existente)
        $sql = "UPDATE usuarios SET 
        nombre='$nombre',
        apellidoPaterno='$apellidoPaterno',
        apellidoMaterno='$apellidoMaterno',
        direccion='$direccion',
        ciudad='$ciudad',
        departamento='$departamento',
        email='$correo'
        WHERE id=$id";
    }

    if(mysqli_query($conn, $sql)){
        header("location:usuariosABC.php");
        exit;
    } else {
        echo "Error SQL: ".$sql;
    }
}


//lee la tabla productos
if ($m=="S") {
	$sql = "SELECT * FROM usuarios ";
	$r = mysqli_query($conn, $sql);
	$usuarios = array();
	while($data = mysqli_fetch_assoc($r)){
		array_push($usuarios, $data);
	}
}

if ($m=="C") {
	$id = $_GET["id"];
	//Leemos el registro del usuario
	$sql = "SELECT * FROM usuarios WHERE id=".$id;
	$r = mysqli_query($conn, $sql);
	//pasamos los datos a un objeto
	$data = mysqli_fetch_assoc($r);
	//Variables de trabajo
	$nombre = $data["nombre"];
	$apellidoPaterno = $data["apellidoPaterno"];
	$apellidoMaterno = $data["apellidoMaterno"];
	$direccion = $data["direccion"];
	$ciudad = $data["ciudad"];
	$departamento = $data["departamento"];
	$correo = $data["email"];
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
                    <li class="active"><a href="usuariosABC.php">Usuarios</a></li>
                    <li><a href="pedidosABC.php">Pedidos</a></li>
                    <li ><a href="productosABC.php">Productos</a></li>
                    <li ><a href="complementoABC.php">Complementos</a></li>
                    <li ><a href="cambiaClave.php">Cambio clave</a></li>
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
            <br>
            <div class="col-sm-2 sidenav">
            
            </div>

           <div class="col-sm-8 text-left">
                <div class="well" id="contenedor">
                    <h2 class="text-center">GESTIÓN DE USUARIOS</h2>
                    <br>
                    <?php
                       
                        if(count($errores)>0){
                            print '<div class="alert alert-danger">';
                            foreach ($errores as $key => $valor) {
                                print "<strong>* ".$valor."</strong>";
                            }
                            print '</div>';
                        }
                        if($m=="C"){
                    ?>
                    <form action="usuariosABC.php" method="post">
                        <input type="hidden" name="id" value="<?php echo isset($id)?$id:''; ?>">
                        <div class="form-group">
                            <label for="nombre">Nombre:</label>
                            <input type="text"  name="nombre" id="nombre" class="form-control" required placeholder="Ingresar su nombre" value="<?php print $nombre; ?>"/>
                        </div>

                        <div class="form-group">
                            <label for="apellidoPaterno">Apellido Paterno:</label>
                            <input type="text" name="apellidoPaterno" id="apellidoPaterno" class="form-control" required placeholder="Ingresar apellido paterno" value="<?php print $apellidoPaterno; ?>"/>
                        </div>

                        <div class="form-group">
                            <label for="apellidoMaterno">Apellido Materno:</label>
                            <input type="text" name="apellidoMaterno" id="apellidoMaterno" class="form-control"required placeholder="Ingresar apellido materno" value="<?php print $apellidoMaterno; ?>"/>
                        </div>

                        <div class="form-group">
                            <label for="direccion">Dirección:</label>
                            <input type="text" name="direccion" id="direccion"  class="form-control" required placeholder="Ingrese su dirección" value="<?php print $direccion; ?>"/>
                        </div>

                        <div class="form-group">
                            <label for="ciudad">Ciudad:</label>
                            <input type="text" name="ciudad" id="ciudad"  class="form-control" required placeholder="Ingrese su ciudad" value="<?php print $ciudad; ?>"/>
                        </div>

                        <div class="form-group">
                            <label for="departamento">Departamento:</label>
                            <input type="text" name="departamento" id="departamento"  class="form-control" required placeholder="Ingrese su departamento" value="<?php print $departamento; ?>"/>
                        </div>

                        <div class="form-group">
                            <label for="correo">Correo Electrónico:</label>
                            <input type="email" name="correo" id="correo" class="form-control" placeholder="Ingresar correo electronico" value="<?php print $correo; ?>"/>
                        </div>
                        

                         <div class="form-group">
                            <label for="enviar"></label>
                            <input type="submit" class="btn btn-success btn-block" value="Enviar">
                        </div>
                    </form>  

                    <?php } 
                        if ($m=="S") {
                            print "<div class='table-responsive'>";
                            print "<div class='shadow-lg rounded-4 overflow-hidden bg-white'>";

                            print "<table class='table align-middle mb-0 text-center' width='100%'>";

                            print "<thead style='background: linear-gradient(90deg,#394e62,#2c3e50); color:white;'>";
                            print "<tr>";
                            print '<th class="text-center py-3 fs-6 fw-semibold">ID</th>';
                            print '<th class="text-center py-3 fs-6 fw-semibold">Nombre</th>';
                            print '<th class="text-center py-3 fs-6 fw-semibold">Apellido Paterno</th>';
                            print '<th class="text-center py-3 fs-6 fw-semibold">Apellido Materno</th>';
                            print '<th class="text-center py-3 fs-6 fw-semibold">Modificar</th>';
                            print '<th class="text-center py-3 fs-6 fw-semibold">Borrar</th>';

                            print "</tr>";
                            print "</thead>";

                            print "<tbody>";

                            for ($i=0; $i < count($usuarios) ; $i++) { 

                                print "<tr style='border-bottom:1px solid #f0f0f0;'>";

                                print "<td class='fw-semibold text-secondary'>".$usuarios[$i]["id"]."</td>";
                                print "<td class='fw-semibold' style='color:#394e62;'>".$usuarios[$i]["nombre"]."</td>";
                                print "<td>".$usuarios[$i]["apellidoPaterno"]."</td>";
                                print "<td>".$usuarios[$i]["apellidoMaterno"]."</td>";

                                // BOTÓN MODIFICAR MÁS ELEGANTE
                                print "<td>
                                        <a class='btn btn-sm px-4 py-2' 
                                        style='background-color:#17a2b8; color:white; border-radius:25px; font-weight:500;'
                                        href='usuariosABC.php?m=C&id=".$usuarios[$i]["id"]."'>
                                        Modificar
                                        </a>
                                    </td>";

                                // BOTÓN BORRAR MÁS MODERNO
                                print "<td>
                                        <a class='btn btn-sm px-4 py-2' 
                                        style='background-color:#dc3545; color:white; border-radius:25px; font-weight:500;'
                                        href='usuariosABC.php?m=B&id=".$usuarios[$i]["id"]."'>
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
        </div>
    </div>

    
</body>
</html>