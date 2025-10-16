<h4 class="mt-2 text-center">Lista de productos</h4>
            <section class="col-lg-2"></section>
             <section class="col-lg-8 mt-2" style="background: rgba(0,0,0,0.1);">
                <?php
                    include __DIR__ . "/../../includes/config.php";

                    $creacion = "CREATE table if not exists productos (
                    id INT not null PRIMARY KEY AUTO_INCREMENT,
                    nombre varchar(255) NOT NULL,
                    precio int NOT NULL,
                    categoria varchar(255) NOT NULL
                    )";

                    mysqli_query($conexion, $creacion);

                    $peticion = "SELECT * from productos ORDER BY categoria ASC";
                    $resultado = mysqli_query($conexion, $peticion);
                    if($resultado && mysqli_num_rows($resultado) > 0) {
                ?>
                <table class="table table-dark table-stripped table-hover table-responsive text-center">
                    <thead>
                        <tr>
                            <!--<th>ID</th>-->
                            <th>Nombre</th>
                            <th>Categoría</th>
                            <th>Precio</th>
                            <th colspan="1">Acciones</th>
                        </tr>
                <?php
                        while($fila = mysqli_fetch_array($resultado)){
                ?>
                        <tr>
                            <!--<td><?php echo $fila['id']; ?></td>-->
                            <td><?php echo $fila['nombre']; ?></td>
                            <td><?php echo $fila['categoria']; ?></td>
                            <td><?php echo $fila['precio']; ?></td>
                            <!--<td><a href="editarProducto.php?id=<?php echo $fila['id']; ?>" class="btn btn-warning">Editar</a></td>-->

                            <td><a href="./../components/deletes/deleteProducto.php?id=<?php echo $fila['id']; ?>" class="btn btn-danger">Eliminar</a></td>
                                        
                            </td>
                        </tr><?php
                        }
                    } else {
                        echo "
                            <section class=' text-center alert alert-warning mt-4'>
                                No hay productos registrados
                            </section>
                        ";
                    }
                ?> 
                    </thead>
                    <tbody id="tcuerpo"></tbody>
                </table>
             </section>
        </section>
    </section>