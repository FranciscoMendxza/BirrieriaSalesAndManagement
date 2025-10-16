<?php
include "./../../includes/config.php";

if (isset($_GET['total'])) {
    $totalVenta = $_GET['total'];
} else {
    $totalVenta = 0;
}

date_default_timezone_set('America/Mexico_City'); // ✅ Ajusta la zona horaria correcta
$fecha = date("d-m-Y H:i:s");

$creacion = "CREATE table if not exists venta (
                    id_venta INT not null PRIMARY KEY AUTO_INCREMENT,
                    totalVenta varchar(255) NOT NULL,
                    fecha varchar(255) NOT NULL
                    )";

                mysqli_query($conexion, $creacion);

$peticion = "INSERT INTO venta (totalVenta, fecha) VALUES ('$totalVenta', '$fecha')";
$respuesta = mysqli_query($conexion, $peticion);

if ($respuesta) {
    // Limpia tabla temporal
    $peticion2 = "DELETE FROM ventaaux";
    mysqli_query($conexion, $peticion2);
}

header("Location: ../../page/index.php?venta=true");
exit;
?>
