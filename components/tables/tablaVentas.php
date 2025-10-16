<section class="container mt-5" style="justify-content: center;">
    <section class="row">
        <h4 class=" text-center">Ventas registradas</h4>
        <section class="col-lg-2"></section>
        <section class="col-lg-8 mt-2" style="background: rgba(0,0,0,0.1);">
            <?php
                include __DIR__ . "/../../includes/config.php";

                $creacion = "CREATE table if not exists venta (
                    id_venta INT not null PRIMARY KEY AUTO_INCREMENT,
                    totalVenta varchar(255) NOT NULL,
                    fecha varchar(255) NOT NULL
                    )";

                mysqli_query($conexion, $creacion);
                
                $peticion = "SELECT * from venta ORDER BY fecha DESC";
                $resultado = mysqli_query($conexion, $peticion);
                if($resultado && mysqli_num_rows($resultado) > 0) {
            ?>
            <table id="tabla-venta" class="table table-dark table-stripped table-hover table-responsive text-center">
                <thead>
                    <tr>
                        <th>ID venta</th>
                        <th>Total de la Venta</th>
                        <th>Fecha</th>
                    </tr>
            <?php
                    while($fila = mysqli_fetch_array($resultado)){
            ?>
                        <tr>
                            <td><?php echo $fila['id_venta']; ?></td>
                            <td>$ <?php echo $fila['totalVenta']; ?></td>
                            <td><?php echo $fila['fecha']; ?></td>
                            </td>
                        </tr>

                        
                <?php
                    $totalDia = isset($totalDia) ? $totalDia + $fila['totalVenta'] : $fila['totalVenta'];
                    }
                ?>
                        <tr>
                            <td><a id="exportar-venta" class="btn btn-success">Exportar venta</a></td>
                            <td>Total del día: $<?php echo $totalDia; ?></td>
                            <td><a href="./../components/deletes/deleteVentas.php" class="btn btn-danger">Limpiar ventas</a></td>
                        </tr>
                <?php
                    
                } else {
                    echo "
                        <section class=' text-center alert alert-warning mt-4'>
                            No hay ventas registradas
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