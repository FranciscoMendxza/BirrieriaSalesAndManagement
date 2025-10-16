    <section class="container">
        <h3 style="text-align: center" class="mb-3 mt-5">Registro de productos</h3>
        <section class="row">
             <section class="col-lg-2"></section>
             <section class="col-lg-8 mb-5">
                <section class="card">
                    <section class="card-body">
                        <form action="./../components/inserts/insertProducto.php" method="post">
                            <section class="form-group">
                                <label for="nombre">Nombre</label>
                                <input type="text" name="nombre" id="nombre" placeholder="Ingresa el nombre del producto" class="form-control mb-2" required>
                            </section>

                            <section class="form-group">
                                <label for="listaCategorias">Categoría</label>
                                <select name="categoria" id="listaCategorias" class="form-control mb-2" required>
                                    <option value="">-- Selecciona una opción --</option>
                                    <?php
                                        include __DIR__ . "/../../includes/config.php";
                                        $peticion = "SELECT * FROM categorias";
                                        $resultado = mysqli_query($conexion, $peticion);
                                        while($fila = mysqli_fetch_array($resultado)){
                                    ?>
                                    <option value="<?php echo $fila['categoria']; ?>"><?php echo $fila['categoria']; ?></option>

                                    <?php 
                                        }
                                    ?>
                                </select>
                            </section>

                            <secttion class="form-group">
                                <label for="precio">Precio</label>
                                <input type="number" name="precio" id="precio" placeholder="Ingresa el precio del producto" class="form-control mb-2" required>
                            </secttion>

                            <section class="form-group text-center">
                                <input type="submit" value="Guardar nuevo producto" class="btn btn-success btn-block mt-4 me-auto">
                            </section>

                        </form>
                    </section>
                </section>
             </section>

             