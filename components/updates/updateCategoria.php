<?php
include './../../components/header.php';
include './../../components/navbar.php';
?>
  
  
  <section class="container">
        <h3 style="text-align: center" class="mb-2 mt-5">Actualización de categoría</h3>
        <section class="row">
             <section class="col-lg-2"></section>
             <section class="col-lg-8 mb-5">
                <section class="card">
                    <section class="card-body">
                        <form action="./../components/inserts/insertCategoria.php" method="post">

                            <secttion class="form-group">
                                <label for="nuevaCategoria">Nueva categoría (opcional)</label>
                                <input type="text" name="nuevaCategoria" placeholder="Ingresa el nombre de la nueva categoría" class="form-control mb-2">
                            </secttion>

                            <section class="form-group text-center">
                                <input type="submit" value="Guardar nueva categoría" class="btn btn-success btn-block mt-4 me-auto">
                            </section>

                        </form>
                    </section>
                </section>
             </section>