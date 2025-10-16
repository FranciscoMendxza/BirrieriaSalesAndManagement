<section class="container">
    <h3 style="text-align: center" class="mb-3 mt-5">Registro de ventas</h3>
    <section class="row">
        <section class="col-lg-2"></section>
        <section class="col-lg-8 mb-5">
            <section class="card">
                <section class="card-body">
                    <form action="./../components/inserts/insertVentaAux.php" method="post">

                        <!-- CATEGORÍA -->
                        <section class="form-group">
                            <label for="categoria">Categoría</label>

                            <select name="categoria" id="categoria" class="form-control mb-2" required>
                                <option value="">-- Selecciona una opción --</option>
                                <?php
                                    include __DIR__ . "/../../includes/config.php";
                                    $categorias = mysqli_query($conexion, "SELECT * FROM categorias");
                                    while($fila = mysqli_fetch_array($categorias)){
                                ?>
                                <option value="<?php echo $fila['categoria']; ?>"><?php echo $fila['categoria']; ?></option>
                                <?php } ?>
                            </select>
                        </section>

                        <!-- PRODUCTO -->
                        <section class="form-group">
                            <label for="producto">Producto</label>
                            <select name="producto" id="producto" class="form-control mb-2" required>
                                <option value="">-- Selecciona una categoría primero --</option>
                            </select>
                        </section>

                        <!-- PRECIO -->
                        <section class="form-group">
                            <label for="cantidad">Cantidad</label>
                            <input type="number" name="cantidad" id="cantidad" placeholder="Ingresa la cantidad del mismo producto" class="form-control mb-2" required>
                        </section>

                        <!-- BOTÓN -->
                         <section class="form-group text-center" colspan="2">
                            <input type="submit" value="Agregar a la venta" class="btn btn-primary btn-block mt-4 me-auto">
                        </section>

                    </form>
                </section>
            </section>
        </section>
    </section>
</section>

<script>
const productosPorCategoria = {
<?php
    include __DIR__ . "/../../includes/config.php";
    $consulta = "SELECT categoria, nombre FROM productos";
    $resultado = mysqli_query($conexion, $consulta);
    $datos = [];

    while($fila = mysqli_fetch_assoc($resultado)){
        $cat = $fila['categoria'];
        $prod = $fila['nombre'];
        $datos[$cat][] = $prod;
    }

    foreach($datos as $cat => $prods){
        echo "'$cat': ['" . implode("','", $prods) . "'],";
    }
?>
}

const categoriaSelect = document.getElementById('categoria');
const productoSelect = document.getElementById('producto');

categoriaSelect.addEventListener('change', () => {
    const categoria = categoriaSelect.value;
    productoSelect.innerHTML = '<option value="">-- Selecciona un producto --</option>';

    if (productosPorCategoria[categoria]) {
        productosPorCategoria[categoria].forEach(prod => {
            const option = document.createElement('option');
            option.value = prod;
            option.textContent = prod;
            productoSelect.appendChild(option);
        });
    }
});
</script>
