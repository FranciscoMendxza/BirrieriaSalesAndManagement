<h4 class=" text-center">Lista de categorías</h4>
            <section class="col-lg-2"></section>
            <section class="col-lg-8 mt-2" style="background: rgba(0,0,0,0.1);">
                <?php
                    include __DIR__ . "/../../includes/config.php";

                    $creacion = "CREATE table if not exists categorias (
                    id INT not null PRIMARY KEY AUTO_INCREMENT,
                    categoria varchar(255) NOT NULL
                    )";

                    mysqli_query($conexion, $creacion);

                    $peticion = "SELECT * from categorias ORDER BY categoria ASC";
                    $resultado = mysqli_query($conexion, $peticion);
                    if($resultado && mysqli_num_rows($resultado) > 0) {
                ?>
                <table class="table table-dark table-stripped table-hover table-responsive text-center">
                    <thead>
                        <tr>
                            <!--<th>ID</th>-->
                            <th>Categoría</th>
                            <th colspan="1">Acciones</th>
                        </tr>
                <?php
                        while($fila = mysqli_fetch_array($resultado)){
                ?>
                            <tr>
                                <!--<td><?php echo $fila['id']; ?></td>-->
                                <td><?php echo $fila['categoria']; ?></td>
                                <!--<td><a href="./../components/updates/updateCategoria.php?id=<?php echo $fila['id']; ?>" class="btn btn-warning">Editar</a></td>-->
                                <td><a href="./../components/deletes/deleteCategoria.php?id=<?php echo $fila['id']; ?>" class="btn btn-danger">Eliminar</a></td>
                                            
                                </td>
                            </tr>
                <?php
                        }
                    } else {
                        echo "
                            <section class=' text-center alert alert-warning mt-4'>
                                No hay categorías registradas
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