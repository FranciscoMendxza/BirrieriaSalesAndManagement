<script src="./../assets/js/acciones/convertirTabla.js"></script>
<?php
include '../components/header.php';        
include '../components/navbar.php';    


if($_GET['drop'] == 'true'){
    echo '<script src="./../assets/js/alertas/ventaBorrada.js"></script>';
}else if($_GET['drop'] == 'false'){

}

include '../components/tables/tablaVentas.php';
include '../components/footer.php';
?>
