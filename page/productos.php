<?php
include '../components/header.php';        
include '../components/navbar.php';    


if($_GET['success'] == 1){
    echo '<script src="./../assets/js/alertas/guardarProducto.js"></script>';
}else if($_GET['success'] == 2){
    echo '<script src="./../assets/js/alertas/borrarProducto.js"></script>';
}else if($_GET['success'] == 3){
    echo '<script src="./../assets/js/alertas/guardarCategoria.js"></script>';
}else if($_GET['success'] == 4){
    echo '<script src="./../assets/js/alertas/borrarCategoria.js"></script>';
}
else if($_GET['success'] == 0){
    
}

include '../components/forms/formCategoria.php';
include '../components/tables/tablaCategorias.php';

include '../components/forms/formProductos.php';
include '../components/tables/tablaProductos.php';

include '../components/footer.php';
?>
