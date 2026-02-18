<?php
    require "../php/conn.php";
    require "../php/funciones.php";

    session_start();
//
if(!isset($_SESSION["admon"])){
	header("location:index.php");
}


if (isset($_GET["m"])) {
	$m = $_GET["m"];
} else {
	$m = "S";
}

if ($m == "B") {
    $id = $_GET["id"];

    // Recuperamos el nombre de la imagen
    $sql = "SELECT imagen FROM productos WHERE id=".$id;
    $r = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($r);
    $imagen = $row["imagen"];

    // Ruta completa del archivo
    $archivo = "../img/".$imagen;

    // Solo borramos si existe
    if(file_exists($archivo)){
        unlink($archivo);
    }

    // Borramos el registro en la base de datos
    $sql = "DELETE FROM productos WHERE id=".$id;
    if(mysqli_query($conn, $sql)){
        header("location:productosABC.php");
        exit;
    }

    $errores = array("Error al borrar el registro");
}



if(isset($_POST["nombre"])){
    $errores = array();
    $id = (isset($_POST["id"]))?$_POST["id"]:"";
    $nombre = $_POST["nombre"];
    $descripcion = $_POST["descripcion"];
    $capacidad = $_POST["capacidad"];
	$color = $_POST["color"];
	$uso = $_POST["uso"];
    //Validacion de los numeros
    $precio = ($_POST["precio"]=="")?0:$_POST["precio"];
	$descuento = ($_POST["descuento"]=="")?0:$_POST["descuento"];
	$envio = ($_POST["envio"]=="")?0:$_POST["envio"];
	$fecha = $_POST["fecha"];
	$relacion1 = $_POST["relacion1"];
	$relacion2 = $_POST["relacion2"];
	$relacion3 = $_POST["relacion3"];

    if($nombre=="") {
        array_push($errores, "El nombre es requerido");
    } else if ($descripcion=="") {
		array_push($errores, "La descripción es requerida");
    } else if ($capacidad=="") {
		array_push($errores, "La capacidad es reuqerida");
    } else if ($color=="") {
		array_push($errores, "El color son requeridos");
    } else if ($uso=="") {
		array_push($errores, "El uso es requerido");
	} else if (is_numeric($precio)==false) {
		array_push($errores, "Error en el precio, debe ser numérico");
    } else if (is_numeric($descuento)==false) {
		array_push($errores, "Error en el descuento debe ser numérico");
	} else if (is_numeric($envio)==false) {
		array_push($errores, "Error en el monto del envío, debe ser numérico");
    } else if ($precio<=0 || $precio>99999.99) {
		array_push($errores, "El precio está fuera de rango");
    } else if ($precio<$descuento) {
		array_push($errores, "El precio no puede ser menor al descuento");
	} else if ($fecha=="") {
		array_push($errores, "La fecha es requerida");
	} else if (validaFecha($fecha)==false) {
		array_push($errores, "Fecha errónea");
	} else {

		if(is_uploaded_file($_FILES['imagen']['tmp_name'])){
            $buscar  = array(' ', '*', '!', '@', '?','á','é', 'í', 'ó','ú','Á','É','Í','Ó','Ú','Ñ','ñ','Ü','ü');
            $reemplazar = array('-', '', '', '', '', 'a','e', 'i', 'o','u','A','E','I','O','U','N','n','U','u');
            $imagen = time()."_".basename($_FILES["imagen"]["name"]);
            if($id != "" && file_exists("../img/".$_POST["imagen_actual"])){
                unlink("../img/".$_POST["imagen_actual"]);
            }
            move_uploaded_file($_FILES['imagen']['tmp_name'], "../img/".$imagen);
            validaImagen($imagen, 240);
        } else {
            // si no sube nueva imagen, conserva la anterior
            $imagen = $_POST["imagen_actual"];
        }

        $desc_escapado = escapaCadena($descripcion);

        if ($id=="") {
            $sql = "INSERT INTO productos VALUES(0,'0','".$nombre."', ";
            $sql .= "'".$desc_escapado."', ";
            $sql .= "'".$capacidad."', ";
            $sql .= "'".$color."', ";
            $sql .= "'".$uso."', ";
            $sql .= $precio.", ";
            $sql .= $descuento.", ";
            $sql .= $envio.", ";
            $sql .= "'".$imagen."', ";   // 👈 ESTA LÍNEA SE AGREGA
            $sql .= "'".$fecha."', ";
            $sql .= "'".$relacion1."', ";
            $sql .= "'".$relacion2."', ";
            $sql .= "'".$relacion3."')";

 		} else {
 			$sql = "UPDATE productos SET ";
 			$sql .= "nombre = '".$nombre."', ";
 			$sql .= "descripcion = '".$desc_escapado."', ";
			$sql .= "capacidad = '".$capacidad."', ";
			$sql .= "color = '".$color."', ";
			$sql .= "uso = '".$uso."', ";
			$sql .= "precio = ".$precio.", ";
            $sql .= "descuento = ".$descuento.", ";
			$sql .= "envio = ".$envio.", ";
			$sql .= "imagen = '".$imagen."', ";
			$sql .= "fecha = '".$fecha."', ";
			$sql .= "relacion1 = '".$relacion1."', ";
			$sql .= "relacion2 = '".$relacion2."', ";
			$sql .= "relacion3 = '".$relacion3."' ";
            $sql .= "WHERE id=".$id;
 		}
		//
		if(mysqli_query($conn, $sql)){
            header("Location: productosABC.php");
            exit;
        } else {
            print "Error al insertar el registro ".$sql;
        }
	}
}
//lee la tabla productos
if ($m=="S") {
	$sql = "SELECT * FROM productos WHERE tipo='0'";
	$r = mysqli_query($conn, $sql);
	$productos = array();
	while($row = mysqli_fetch_assoc($r)){
		array_push($productos, $row);
	}
}
//lee la tabla productos
if ($m=="A" || $m=="C") {
	//Leyendo toda la tabla
	$sql = "SELECT id,nombre FROM productos WHERE tipo='0' ORDER BY nombre";
	$r = mysqli_query($conn, $sql);
	$productos = array();
	while($row = mysqli_fetch_assoc($r)){
		array_push($productos, $row);
	}
}

if ($m=="C") {
    if (isset($_GET["id"]) && is_numeric($_GET["id"])) {
        $id = $_GET["id"];
        $sql = "SELECT * FROM productos WHERE id=".$id;
        $r = mysqli_query($conn, $sql);

        if ($r && mysqli_num_rows($r) > 0) {
            $data = mysqli_fetch_assoc($r);
            // Variables de trabajo
            $nombre = $data["nombre"];
            $descripcion = $data["descripcion"];
            $capacidad = $data["capacidad"];
            $color = $data["color"];
            $uso = $data["uso"];
            $precio = $data["precio"];
            $descuento = $data["descuento"];
            $envio = $data["envio"];
            $imagen = $data["imagen"];
            $fecha = $data["fecha"];
            $relacion1 = $data["relacion1"];
            $relacion2 = $data["relacion2"];
            $relacion3 = $data["relacion3"];
        } else {
            // Si no encuentra el producto, redirige a modo S
            header("Location: productosABC.php?m=S");
            exit;
        }
    } else {
        // Si no hay id o no es numérico, redirige a modo S
        header("Location: productosABC.php?m=S");
        exit;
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
                <a href="#" class="navbar-brand">Administracion</a>
            </div>
            <div class="collapse navbar-collapse" id="menu">
                <ul class="nav navbar-nav">
                    <li><a href="usuariosABC.php">Usuarios</a></li>
                    <li><a href="pedidosABC.php">Pedidos</a></li>
                    <li class="active"><a href="productosABC.php">Productos</a></li>
                    <li><a href="complementoABC.php">Complementos</a></li>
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
            <br>
            <div class="col-sm-2 sidenav">
            <?php if($m=="S") { ?>
                <label for="alta"></label>
                <input type="button" name="alta" value="AGREGAR PRODUCTO" class="btn btn-info" role="button" id="alta" />
            <?php } ?>
            </div>

            <?php if($m=="S") { ?>
                <script>
                document.getElementById("alta").onclick = function(){
                    window.location.href = "productosABC.php?m=A";
                };
                </script>
            <?php } ?>

           <div class="col-sm-8 text-left">
                <div class="well" id="contenedor">
                    <h2 class="text-center">GESTIÓN DE PRODUCTOS</h2>
                    <br>
                    <?php
                        if($m=="A" || $m=="C"){
                        if(!empty($errores)){
                            print '<div class="alert alert-danger">';
                            foreach ($errores as $key => $valor) {
                                print "<strong>* ".$valor."</strong>";
                            }
                            print '</div>';
                        }
                    ?>
                    <form action="productosABC.php" method="post" enctype="multipart/form-data">
                        <input type="hidden" name="id" value="<?php echo isset($id) ? $id : ''; ?>">
                        <div class="form-group">
                            <label for="nombre">Nombre:</label>
                           <input type="text" name="nombre" id="nombre" class="form-control" required placeholder="Ingresar su nombre" value="<?php echo isset($nombre) ? $nombre : ''; ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="descripcion">Descripción:</label>
                            <textarea style="resize: none;"  class="form-control" name="descripcion" id="descripcion" rows="3"><?php echo isset($descripcion) ? $descripcion : ''; ?></textarea>
                        </div>

                        <div class="form-group text-left">
						    <label for="capacidad">Capacidad:</label>
						    <textarea style="resize: none;" class="form-control" name="capacidad" id="capacidad" rows="1"><?php echo isset($capacidad) ? $capacidad : ''; ?></textarea>
					    </div>

                        <div class="form-group text-left">
						    <label for="color">Color :</label>
						    <textarea style="resize: none;" class="form-control" name="color" id="color" rows="1"><?php echo isset($color) ? $color : ''; ?></textarea>
					    </div>

                        <div class="form-group text-left">
                            <label for="uso">Uso: </label>
                            <textarea style="resize: none;" class="form-control" name="uso" id="uso" rows="1"><?php echo isset($uso) ? $uso : ''; ?></textarea>
                        </div>

                        <div class="form-group text-left">
                            <label for="precio">Precio:</label>
                            <input type="text" name="precio" id="precio" class="form-control" placeholder="Escriba el precio" pattern="^(\d|-)?(\d|,)*\.?\d*$" value="<?php echo isset($precio) ? $precio : ''; ?>">
                        </div>

                        <div class="form-group text-left">
                            <label for="descuento">Descuento:</label>
                            <input type="text" name="descuento" id="descuento" class="form-control" placeholder="Escriba el descuento" pattern="^(\d|-)?(\d|,)*\.?\d*$" value="<?php echo isset($descuento) ? $descuento : ''; ?>">
                        </div>

                        <div class="form-group text-left">
                            <label for="envio">Costo de envío:</label>
                            <input type="text" name="envio" id="envio" class="form-control" placeholder="Escriba el costo de envio" pattern="^(\d|-)?(\d|,)*\.?\d*$" value="<?php echo isset($envio) ? $envio : ''; ?>">
                        </div>

                        <div class="form-group text-left">
                            <label for="imagen">* Imagen:</label>
                            <input type="file" name="imagen" id="imagen" accept="image/jpeg" />
                            <input type="hidden" name="imagen_actual" value="<?php echo isset($imagen) ? $imagen : ''; ?>">


                            <?php
                            if (isset($imagen) && $imagen != "") {
                                echo "<img src='../img/".$imagen."' width='150' />";
                                echo "<p>".$imagen."</p>";
                            }
                            ?>
                        </div>


                        <div class="form-group text-left">
                            <label for="fecha">Fecha:</label>
                            <input type="date" name="fecha" id="fecha" class="form-control" placeholder="Escriba la fecha de creacion" value="<?php echo isset($fecha) ? $fecha : ''; ?>">
                        </div>

                        <div class="form-group text-left">
                            <label for="relacion1">Curso relacionado 1:</label>
                            <select id="relacion1" name="relacion1">
                                <option value="0">-No hay cursos relacionados-</option>
                                <?php
                                if(isset($productos)){
                                    for ($i = 0; $i < count($productos); $i++) {
                                        echo "<option value='".$productos[$i]["id"]."'";
                                        if (isset($relacion1) && $productos[$i]["id"] == $relacion1) {
                                            echo " selected";
                                        }
                                        echo ">".$productos[$i]["nombre"]."</option>";
                                    }
                                }
                                ?>
                            </select>
                        </div>

                        <div class="form-group text-left">
                            <label for="relacion2">Curso relacionado 2:</label>
                            <select id="relacion2" name="relacion2">
                                <option value="0">-No hay cursos relacionados-</option>
                                <?php
                                if (isset($productos)) {
                                    for ($i = 0; $i < count($productos); $i++) {
                                        echo "<option value='".$productos[$i]["id"]."'";
                                        if (isset($relacion2) && $productos[$i]["id"] == $relacion2) {
                                            echo " selected";
                                        }
                                        echo ">".$productos[$i]["nombre"]."</option>";
                                    }
                                }
                                ?>
                            </select>
                        </div>

                        <div class="form-group text-left">
                            <label for="relacion3">Curso relacionado 3:</label>
                            <select id="relacion3" name="relacion3">
                                <option value="0">-No hay cursos relacionados-</option>
                                <?php
                                if (isset($productos)) {
                                    for ($i = 0; $i < count($productos); $i++) {
                                        echo "<option value='".$productos[$i]["id"]."'";
                                        if (isset($relacion3) && $productos[$i]["id"] == $relacion3) {
                                            echo " selected";
                                        }
                                        echo ">".$productos[$i]["nombre"]."</option>";
                                    }
                                }
                                ?>
                            </select>
                        </div>

                        <div class="form-group text-center">
                            <!-- Botón Enviar -->
                            <input type="submit" name="enviar" value="Enviar" class="btn btn-success btn-block">

                            <br>

                            <!-- Botones abajo -->
                            <input type="button" name="regresar" value="Regresar" class="btn btn-info" id="regresar" style="margin-right:10px;">

                            <?php if($m=="C"){ ?>
                                <input type="button" name="borrar" value="Borrar" class="btn btn-danger" id="borrar">
                            <?php } ?>
                        </div>

                            <script>
                            document.getElementById("regresar").onclick = function(){
                                window.location.href = "productosABC.php";
                            };

                            <?php if($m=="C"){ ?>
                            document.getElementById("borrar").onclick = function(){
                                if(confirm("¿Seguro que deseas borrar este producto?")){
                                    window.location.href = "productosABC.php?m=B&id=<?php echo $id; ?>";
                                }
                            };
                            <?php } ?>
                            </script>
                    </form>

                        <?php } 
                                if ($m=="S") {
                                    $ren = 0;
                                    for ($i=0; $i < count($productos); $i++) { 
                                        if ($ren==0) {
                                            echo '<div class="row">';
                                        }

                                        echo '<div class="col-sm-4">';
                                        echo '<div class="producto">';
                                        echo '<img src="../img/'.$productos[$i]["imagen"].'" class="img-responsive img-rounded" style="width:60%; margin:0 auto;" alt="'.$productos[$i]["nombre"].'">';
                                        echo '<h4>'.$productos[$i]["nombre"].'</h4>';
                                        echo '<a href="productosABC.php?m=C&id='.$productos[$i]["id"].'" class="btn btn-info btn-lg" style="margin-bottom:15px; padding:12px 25px;">Editar</a>';
                                        echo '</div>';
                                        echo '</div>';

                                        $ren++;
                                        if ($ren==3) {
                                            $ren = 0;
                                            echo '</div>';
                                        }
                                    }
                                }
                        ?>            
                </div>
            </div>
        </div>
    </div>

    
</body>
</html>