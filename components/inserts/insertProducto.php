<?php
include "./../../includes/config.php";

$nombre = $_POST['nombre'];
$precio = $_POST['precio'];
$categoria = $_POST['categoria'];



$peticion = "INSERT INTO productos (nombre, precio, categoria) VALUES ('".$nombre."', '".$precio."', '".$categoria."')";
$respuesta = mysqli_query($conexion, $peticion);

header("Location: ../../page/productos.php?success=1");

?>