<?php
include "./../../includes/config.php";


$producto = $_POST['producto'];
$cantidad = $_POST['cantidad'];

$peticion = "INSERT INTO ventaAux (producto, cantidad) VALUES ('".$producto."', '".$cantidad."')";
$respuesta = mysqli_query($conexion, $peticion);

header("Location: ../../page/index.php?venta=false");

?>