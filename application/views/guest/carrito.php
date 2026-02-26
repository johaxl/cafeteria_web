<div class="container">
    <div class="row">
        <h2 style="font-family: 'Pacifico', cursive; font-size: 3.5rem;">Información del cliente</h2>
        <br>
        <label for="clientName">Nombre:</label>
        <input type="text" id="clientName" class="form-control" placeholder="Su primer nombre" required oninput="checkForm()">
        <br>
        <label for="clientSurname">Apellido:</label>
        <input type="text" id="clientSurname" class="form-control" placeholder="Su primer apellido" required oninput="checkForm()">
        <hr>
        <h2 style="font-family: 'Pacifico', cursive; font-size: 3.5rem;">Carrito de Compras</h2>
        <div class="text-right">
            <button type="button" id="buyButton" class="button btn-outline-success fa-1x" style="background-color:green; font-family: inherit; font-weight: bold; line-height: 1.1; color: white; margin-top: 20px;" data-toggle="modal" data-target="#exampleModal" onclick="fillModal()" disabled>
                <h5>Comprar</h5>
            </button>
        </div>
        <?php if (!empty($carrito)): ?>
            <table class="table table-striped" id="cartTable">
                <thead>
                    <tr>
                        <th>Producto</th>
                        <th>Precio</th>
                        <th>Cantidad</th>
                        <th>Subtotal</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody id="cartBody">
                    <?php foreach ($carrito as $producto): ?>
                        <tr>
                            <td><?php echo $producto['nombre']; ?></td>
                            <td class="price">$<?php echo $producto['precio']; ?></td>
                            <td>
                                <?php echo form_open('welcome/actualizar_cantidad'); ?>
                                    <input type="number" name="cantidad" value="<?php echo round($producto['cantidad']); ?>" min="1" step="1" onchange="this.form.submit(); updateCart(this); checkForm();">
                                    <input type="hidden" name="id" value="<?php echo $producto['id']; ?>">
                                <?php echo form_close(); ?>
                            </td>
                            <td class="subtotal">$<?php echo number_format($producto['precio'] * round($producto['cantidad']), 2 ,'.', ''); ?></td>
                            <td>
                                <a href="<?php echo site_url('welcome/eliminar_producto/' . $producto['id']); ?>" class="button btn-danger">Eliminar</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <center>No hay productos en el carrito</center>
            <br>
        <?php endif; ?>
    </div>
    <!-- Modal para comprar -->
    <?php echo form_open('Pedidos/guardar_pedido') ?>
        <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <center>
                            <h4 class="modal-title" id="exampleModalLabel">Realice su compra</h4>
                        </center>
                    </div>
                    <div class="modal-body">
                        <!-- Hidden fields to store values for submission -->
                        <input type="hidden" name="nombre" id="modalHiddenName" required readonly>
                        <input type="hidden" name="apellido" id="modalHiddenSurname" required readonly>
                        <input type="hidden" name="precio" id="modalHiddenTotal" required readonly>

                        <input type="hidden" name="id" id="id" value="">
                        <label for="modalName"><h4>Nombre:</h4></label>
                        <input type="text" name="nombre" id="modalName" class="form-control" required readonly>
                        <label for="modalSurname"><h4>Apellido:</h4></label>
                        <input type="text" name="apellido" id="modalSurname" class="form-control" required readonly>

                        <h4>Productos:</h4>
                        <table class="table table-striped" id="modalCartTable">
                            <thead>
                                <tr>
                                    <th>Producto</th>
                                    <th>Precio</th>
                                    <th>Cantidad</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody id="modalCartBody">
                                <!-- Aquí se llenarán los productos del carrito -->
                            </tbody>
                        </table>
                        <label for="modalTotal"><h4>Precio total:</h4></label>
                        <input type="number" name="precio" id="modalTotal" class="form-control" required readonly>
                    </div>
                    <!-- Productos -->
                    <div id="productos-container"></div>
                    <div class="modal-footer">
                        <button type="button" class="button btn-secondary" style="background-color: #d9534f; color: white;" data-dismiss="modal">Cancelar</button>
                        <button type="submit" class="button btn-primary" style="background-color: green; color: white;">Comprar</button>
                    </div>
                </div>
            </div>
        </div>
    <?php form_close() ?>
    <script>
        function checkForm() {
            // Obtener la información del cliente
            var clientName = document.getElementById('clientName').value.trim();
            var clientSurname = document.getElementById('clientSurname').value.trim();

            // Verificar si el carrito tiene productos
            var cartTable = document.getElementById('cartTable');
            var hasProducts = cartTable && cartTable.getElementsByTagName('tbody')[0].getElementsByTagName('tr').length > 0;

            // Habilitar o deshabilitar el botón de comprar
            var buyButton = document.getElementById('buyButton');
            if (clientName && clientSurname && hasProducts) {
                buyButton.disabled = false;
            } else {
                buyButton.disabled = true;
            }
        }

        function fillModal() {
            // Obtener la información del cliente
            var clientName = document.getElementById('clientName').value;
            var clientSurname = document.getElementById('clientSurname').value;

            // Calcular el total del carrito
            var subtotals = document.querySelectorAll('#cartBody .subtotal');
            var total = 0;
            subtotals.forEach(function(subtotal) {
                total += parseFloat(subtotal.textContent.replace('$', ''));
            });

            // Rellenar los campos del modal (visibles)
            document.getElementById('modalName').value = clientName;
            document.getElementById('modalSurname').value = clientSurname;
            document.getElementById('modalTotal').value = total.toFixed(2);

            // Rellenar los campos ocultos (para envío)
            document.getElementById('modalHiddenName').value = clientName;
            document.getElementById('modalHiddenSurname').value = clientSurname;
            document.getElementById('modalHiddenTotal').value = total.toFixed(2);

            // Llenar la tabla de productos en el modal
            var cartRows = document.querySelectorAll('#cartBody tr');
            var modalCartBody = document.getElementById('modalCartBody');
            modalCartBody.innerHTML = ''; // Limpiar tabla del modal

            cartRows.forEach(function(row) {
                var productName = row.children[0].textContent;
                var productPrice = row.children[1].textContent;
                var productQuantity = row.children[2].querySelector('input').value;
                var productSubtotal = row.children[3].textContent;

                var modalRow = document.createElement('tr');
                modalRow.innerHTML = `
                    <td>${productName}</td>
                    <td>${productPrice}</td>
                    <td>${productQuantity}</td>
                    <td>${productSubtotal}</td>
                `;
                modalCartBody.appendChild(modalRow);
            });

            var productosContainer = document.getElementById('productos-container');
            productosContainer.innerHTML = ''; // Limpiar contenedor de productos

            cartRows.forEach(function(row, index) {
                var productName = row.children[0].textContent;
                var productPrice = row.children[1].textContent.replace('$', '');
                var productQuantity = row.children[2].querySelector('input').value;
                var productSubtotal = row.children[3].textContent.replace('$', '');

                productosContainer.innerHTML += `
                    <input type="hidden" name="productos[${index}][nombre]" value="${productName}">
                    <input type="hidden" name="productos[${index}][precio]" value="${productPrice}">
                    <input type="hidden" name="productos[${index}][cantidad]" value="${productQuantity}">
                    <input type="hidden" name="productos[${index}][subtotal]" value="${productSubtotal}">
                `;
            });
        }

        function updateCart(inputElement) {
            // Actualizar el subtotal en la tabla del carrito
            var row = inputElement.closest('tr');
            var price = parseFloat(row.querySelector('.price').textContent.replace('$', ''));
            var quantity = parseInt(inputElement.value);
            var subtotal = price * quantity;
            row.querySelector('.subtotal').textContent = '$' + subtotal.toFixed(2);

            // Actualizar el total del carrito en el modal
            fillModal();
        }

        // Agregar event listeners para los inputs
        document.getElementById('clientName').addEventListener('input', checkForm);
        document.getElementById('clientSurname').addEventListener('input', checkForm);

        // Llamar a checkForm al cargar la página para deshabilitar el botón si es necesario
        window.onload = checkForm;

    </script>
</div>
