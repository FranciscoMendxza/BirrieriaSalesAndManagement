<?php
include "./../../includes/config.php";

$nuevaCategoria = $_POST['nuevaCategoria'];



$peticion = "INSERT INTO categorias (categoria) VALUES ('".$nuevaCategoria."')";
$respuesta = mysqli_query($conexion, $peticion);

header("Location: ../../page/productos.php?success=3");

?>