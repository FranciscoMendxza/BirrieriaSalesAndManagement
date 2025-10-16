<?php
include "./../../includes/config.php";

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $consulta = "DELETE FROM categorias WHERE id = $id";
    mysqli_query($conexion, $consulta);
}

// Redirigir de vuelta a la página de productos
header("Location: ./../../page/productos.php?success=4");
?>