<?php
include '../components/header.php';        
include '../components/navbar.php';    
include '../components/forms/formVenta.php';
include '../components/tables/tablaVentaAux.php';

if($_GET['venta'] == 'true'){
    echo '<script src="./../assets/js/alertas/ventaGuardada.js"></script>';
}else if($_GET['venta'] == 'false'){
    
}

include '../components/footer.php';
?>
