<?php
include "./../../includes/config.php";

$consulta = "delete from venta";
mysqli_query($conexion, $consulta);



header("Location: ./../../page/ventas.php?drop=true");
?>