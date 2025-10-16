        <section class="container">
            <section class="row">
                <h4 class="mt-2 text-center">Artículos en la venta</h4>
                <section class="col-lg-2"></section>
                <section class="col-lg-8 mt-2 text-center" style="background: rgba(0,0,0,0.1);">
                    <?php
                        include __DIR__ . "/../../includes/config.php";

                        $creacion = "CREATE table if not exists ventaAux (
                            id INT not null PRIMARY KEY AUTO_INCREMENT,
                            producto varchar(255) NOT NULL,
                            cantidad INT NOT NULL
                            )";
                            
                        mysqli_query($conexion, $creacion);

                        $peticion = "select producto, categoria, cantidad, precio from ventaaux inner join productos on ventaaux.producto = productos.nombre;";
                        $resultado = mysqli_query($conexion, $peticion);
                        if($resultado && mysqli_num_rows($resultado) > 0) {
                    ?>
                    <table class="table table-dark table-stripped table-hover table-responsive text-center">
                        <thead>
                            <tr>
                                <!--<th>ID</th>-->
                                <th>Producto</th>
                                <th>Categoría</th>
                                <th>Cantidad</th>
                                <th>Precio unitario</th>
                                <th>Total</th>
                                <!--<th colspan="2">Acciones</th>-->
                            </tr>
                        <?php
                            while($fila = mysqli_fetch_array($resultado)){
                        ?>
                                <tr>
                                    <!--<td><?php echo $fila['id']; ?></td>-->
                                    <td><?php echo $fila['producto']; ?></td>
                                    <td><?php echo $fila['categoria']; ?></td>
                                    <td><?php echo $fila['cantidad']; ?></td>
                                    <td><?php echo $fila['precio']; ?></td>

                                    <?php $total = $fila['precio'] * $fila['cantidad'];?>
                                    <?php 
                                        $totalCuenta = isset($totalCuenta) ? $totalCuenta + $total : $total;
                                    ?>
                                    <td><?php echo $total; ?></td>
                                    </td>
                                </tr>
                            <?php 
                                } 
                            ?>
                                <tr>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td><a href="./../components/inserts/insertVenta.php?total=<?php echo $totalCuenta; ?>" class="btn btn-success">Cerrar venta: $<?php echo $totalCuenta; ?></a></td>
                                </tr>
                            <?php
                            } else {
                                echo "
                                    <section class='alert alert-warning mt-4'>
                                        No hay productos en la venta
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
            </section>
        </section> 
            