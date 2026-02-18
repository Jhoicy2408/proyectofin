<?php
/*************
FUNCIONES
**************/


function despliegaCarrito($carrito, $conn){
	//Variables de trabajo
	$subtotal = 0;
	$descuento = 0;
	$envio = 0;
	$total = 0;
	//Leer los datos del carrito
	$sql = "SELECT c.idUsuario as usuario, ";
	$sql .= "c.idProducto as producto, ";
	$sql .= "c.cantidad as cantidad, ";
	$sql .= "c.precio as precio, ";
	$sql .= "c.envio as envio, ";
	$sql .= "c.descuento as descuento, ";
	$sql .= "p.imagen as imagen, ";
	$sql .= "p.descripcion as descripcion, ";
	$sql .= "p.nombre as nombre ";
	$sql .= "FROM carrito as c, productos as p ";
	$sql .= "WHERE num='".$carrito."' AND ";
	$sql .= "c.idProducto=p.id";
	//Leemos el query
	$r = mysqli_query($conn, $sql);
	while ($data=mysqli_fetch_assoc($r)) {
		$tot = $data['cantidad']*$data['precio'];
		$subtotal += $tot;
		$descuento += $data['descuento'];
			if ($envio == 0) {
		$envio = $data['envio'];
	   }



	}
	$total = $subtotal + $envio - $descuento;
	return number_format($total,2);
}


function actualizaProducto($carrito, $producto, $cantidad, $conn){
	$sql = "UPDATE carrito ";
	$sql .= "SET cantidad=".$cantidad." ";
	$sql .= "WHERE num='".$carrito."' AND idProducto=".$producto;
	if(!mysqli_query($conn, $sql)) print "Error al modificar un registro";

}

function llaveCarrito($len) { 
    return substr(str_shuffle("0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ"), 0, $len); 
}

function agregaProducto($carrito, $id, $precio, $descuento, $envio, $conn){
	//Verificamos que no exista el producto en el carrito
	$sql = "SELECT * FROM carrito WHERE num='".$carrito."' AND idProducto=".$id;
	$r = mysqli_query($conn, $sql);
	if(mysqli_num_rows($r)==0){
		$sql = "INSERT INTO carrito ";
		$sql .= "SET num='".$carrito."', ";
		$sql .= "estado='0', "; //carrito abierto
		$sql .= "idProducto=".$id.", ";
		$sql .= "precio=".$precio.", ";
		$sql .= "descuento=".$descuento.", ";
		$sql .= "envio=".$envio.", ";
		$sql .= "cantidad=1";
		if (!mysqli_query($conn, $sql)) {
			print "Error al insertar el producto";
		}
	}
}
function despliegaCarritoCompleto($carrito, $verifica, $conn){

    $subtotal = 0;
    $descuento = 0;
    $envio = 0;
    $total = 0;
	$tipoProducto = null;

    $sql = "SELECT c.idUsuario as usuario, ";
	$sql .= "c.idProducto as producto, ";
	$sql .= "c.cantidad as cantidad, ";
	$sql .= "c.precio as precio, ";
	$sql .= "c.envio as envio, ";
	$sql .= "c.descuento as descuento, ";
	$sql .= "p.imagen as imagen, ";
	$sql .= "p.descripcion as descripcion, ";
	$sql .= "p.nombre as nombre, ";
	$sql .= "p.tipo as tipo ";
	$sql .= "FROM carrito as c, productos as p ";
	$sql .= "WHERE num='".$carrito."' AND ";
	$sql .= "c.idProducto=p.id";

    $r = mysqli_query($conn, $sql);

    print '<form action="carrito.php" method="post">';

    print '<h3 class="text-center fw-bold" style="margin-bottom:30px; color:#394e62;">
            🛒 Resumen de tu compra
           </h3>';

    print '<div class="table-responsive">';
    print '<table class="table align-middle" 
                  style="background:#ffffff; border-radius:12px; overflow:hidden;">';

    print '<thead style="background:#394e62; color:white;">
            <tr class="text-center">
                <th style="padding:14px;">Producto</th>
                <th style="padding:14px;">Descripción</th>
                <th style="padding:14px;">Cantidad</th>
                <th style="padding:14px;">Precio</th>
                <th style="padding:14px;">Subtotal</th>
                <th style="padding:14px;">Acción</th>
            </tr>
           </thead>';

    print '<tbody>';

    $i = 0;
    while($data = mysqli_fetch_assoc($r)){
		
		if ($tipoProducto === null) {
			$tipoProducto = $data['tipo'];
		}

        $tot = $data['cantidad'] * $data['precio'];

        print '<tr style="border-bottom:1px solid #f0f0f0;">';

        print '<td class="text-center">
                <img src="img/'.$data['imagen'].'" 
                     style="width:90px; border-radius:12px; box-shadow:0 4px 10px rgba(0,0,0,0.08);">
               </td>';

        print '<td>
                <strong style="font-size:15px;">'.$data['nombre'].'</strong><br>
                <small style="color:#6c757d; text-align: justify; display:block;">
					'.$data['descripcion'].'
				</small>
               </td>';

        print '<td class="text-center">
                <input type="number" 
                       name="c'.$i.'" 
                       value="'.$data['cantidad'].'" 
                       min="1" 
                       max="99"
                       class="form-control text-center"
                       style="max-width:85px; margin:auto; border-radius:8px;">
                <input type="hidden" name="i'.$i.'" value="'.$data['producto'].'">
               </td>';

        print '<td class="text-end" style="color:#0d6efd; font-weight:500;">
                S/.'.number_format($data['precio'],2).'
               </td>';

        print '<td class="text-end fw-bold" style="color:#394e62; font-size:15px;">
                S/.'.number_format($tot,2).'
               </td>';

        print '<td class="text-center">
                <a href="carrito.php?m=b&id='.$data['producto'].'" 
                   class="btn btn-danger btn-sm"
                   style="border-radius:8px;">
                   Eliminar
                </a>
               </td>';

        print '</tr>';

        $subtotal += $tot;
        $descuento += $data['descuento'];
		if ($envio == 0) {
		    $envio = $data['envio'];
		}

        $i++;
    }

    print '</tbody>';
    print '</table>';
    print '</div>';

    $total = $subtotal + $envio - $descuento;

    print '<input type="hidden" name="carrito" value="'.$carrito.'">';
    print '<input type="hidden" name="num" value="'.$i.'">';

    // ===== TARJETA DE TOTALES ESTILO TIENDA =====
    print '<div class="row" style="margin-top:35px;">
            <div class="col-sm-6 col-sm-offset-6">
                <div style="
                    background:#ffffff;
                    padding:25px;
                    border-radius:14px;
                    box-shadow:0 8px 20px rgba(0,0,0,0.08);
                ">
                    <p class="text-end" style="font-size:15px;">
                        Subtotal: <strong>S/.'.number_format($subtotal,2).'</strong>
                    </p>

                    <p class="text-end" style="color:#dc3545; font-size:14px;">
                        Descuento: - S/.'.number_format($descuento,2).'
                    </p>

                    <p class="text-end" style="font-size:15px;">
                        Envío: S/.'.number_format($envio,2).'
                    </p>

                    <hr style="margin:15px 0;">

                    <h4 class="text-end" style="color:#394e62; font-weight:bold;">
                        Total: S/.'.number_format($total,2).'
                    </h4>
                </div>
            </div>
          </div>';

    // ===== BOTONES MÁS MODERNOS =====
	$destino = "envases.php";

	if ($tipoProducto == "0") {
		$destino = "envases.php";
	} elseif ($tipoProducto == "1") {
		$destino = "complementos.php";
	}

    print '<div class="row text-center" style="margin-top:30px;">
            <div class="col-sm-4">
                <a href="'.$destino.'"
                   class="btn btn-light btn-block"
                   style="border-radius:10px; font-weight:600;">
                   ← Seguir comprando
                </a>
            </div>

            <div class="col-sm-4">
                <input type="submit" 
                       class="btn btn-warning btn-block"
                       style="border-radius:10px; font-weight:600;"
                       value="Actualizar carrito">
            </div>';

    if($verifica){
        print '<div class="col-sm-4">
                <a href="graciaspagar.php" 
                   class="btn btn-success btn-block"
                   style="border-radius:10px; font-weight:600;">
                   Finalizar compra
                </a>
               </div>';
    } else {
        print '<div class="col-sm-4">
                <a href="procesarpago.php" 
                   class="btn btn-success btn-block"
                   style="border-radius:10px; font-weight:600;">
                   Finalizar compra
                </a>
               </div>';
    }

    print '</div>';
    print '</form>';
}

function despliegaCarritoConsulta($carrito, $conn){

	$subtotal = 0;
	$descuento = 0;
	$envio = 0;
	$total = 0;
	$can = 0;

	$sql = "SELECT c.idUsuario as usuario, ";
	$sql .= "c.idProducto as producto, ";
	$sql .= "c.cantidad as cantidad, ";
	$sql .= "c.precio as precio, ";
	$sql .= "c.envio as envio, ";
	$sql .= "c.descuento as descuento, ";
	$sql .= "p.imagen as imagen, ";
	$sql .= "p.descripcion as descripcion, ";
	$sql .= "p.nombre as nombre ";
	$sql .= "FROM carrito as c, productos as p ";
	$sql .= "WHERE num='".$carrito."' AND ";
	$sql .= "c.idProducto=p.id";

	$r = mysqli_query($conn, $sql);

	print '<div class="table-responsive">';
	print '<div class="shadow-lg rounded-4 overflow-hidden">';
	print '<table class="table align-middle mb-0" width="100%">';

	// HEADER PREMIUM
	print '<thead style="background: linear-gradient(90deg,#394e62,#2c3e50); color:white;">';
	print '<tr class="text-center">';
	print '<th class="text-center py-3 fs-6 fw-semibold">Producto</th>';
	print '<th class="text-center py-3 fs-6 fw-semibold">Nombre</th>';
	print '<th class="text-center py-3 fs-6 fw-semibold">Cantidad</th>';
	print '<th class="text-center py-3 fs-6 fw-semibold">Precio</th>';
	print '<th class="text-center py-3 fs-6 fw-semibold">Descuento</th>';
	print '<th class="text-center py-3 fs-6 fw-semibold">Envío</th>';
	print '<th class="text-center py-3 fs-6 fw-semibold">Subtotal</th>';


	print '</tr>';
	print '</thead>';

	print '<tbody style="background-color:white;">';

	while ($data=mysqli_fetch_assoc($r)) {

		$nom =$data['nombre'];
		$num = $data['producto'];
		$tot = $data['cantidad'] * $data['precio'];

		print '<tr class="text-center border-bottom">';

		// Imagen más elegante
		print '<td>';
		print '<img src="../img/'.$data['imagen'].'" 
				width="90" 
				class="rounded-3 shadow-sm border p-1 bg-white" 
				alt="'.$nom.'">';
		print '</td>';

		// Nombre más limpio
		print '<td>';
		print '<div class="fw-semibold" style="color:#394e62;">'.$data['nombre'].'</div>';
		print '</td>';

		print '<td><span class="badge bg-secondary px-3 py-2">'.$data['cantidad'].'</span></td>';

		print '<td>S/.'.number_format($data['precio'],2).'</td>';

		print '<td class="text-danger fw-semibold">
				S/.'.number_format($data['descuento'],2).'
			   </td>';

		print '<td>S/.'.number_format($data['envio'],2).'</td>';

		print '<td class="fw-bold" style="color:#2c3e50; font-size:15px;">
				S/.'.number_format($tot,2).'
			   </td>';

		print '</tr>';

		$subtotal += $tot;
		$descuento += $data["descuento"];

		if ($envio == 0) {
			$envio = $data['envio'];
		}

		$can += $data['cantidad'];
	}

	$total = $subtotal - $descuento + $envio;

	// FILA TOTAL ESTILO PREMIUM
	print '<tr style="background-color:#f4f6f9;" class="text-center fw-semibold">';
	print '<td></td>';
	print '<td class="text-end pe-4" style="color:#394e62;">Totales:</td>';
	print '<td><span class="badge bg-dark px-3 py-2">'.$can.'</span></td>';
	print '<td>S/.'.number_format($subtotal,2).'</td>';
	print '<td class="text-danger">S/. '.number_format($descuento,2).'</td>';
	print '<td>S/.'.number_format($envio,2).'</td>';

	print '<td style="
			background: linear-gradient(90deg,#394e62,#2c3e50);
			color:white;
			font-size:19px;
			letter-spacing:1px;
		  ">
		  S/.'.number_format($total,2).'
		  </td>';

	print '</tr>';

	print '</tbody>';
	print '</table>';
	print '</div>';
	print '</div>';
}


?>