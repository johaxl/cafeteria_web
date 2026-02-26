<div class="container">
    <div class="row">
        <div class = 'col-md-12'>
            <h3>Productos</h3>
        </div>
        <!-- el boton hecho sin modal
        <div class = 'col-md-12 text-end' style="text-align: right;">
            <a href="<?php echo site_url('Procutos/agregar'); ?>" class="button btn-outline-success fa-1x"> 
                <i class="fa fa-plus-circle"></i> 
                Agregar producto
            </a>
        </div> -->
        <!-- Button trigger modal -->
        <!-- 
    <div class="row align-items-center">
        <div class="col-md-3">
            <div class="form-group">
                <label for="filterTipo"><h5>Filtrar por tipo:</h5></label>
                <select id="filterTipo" class="form-control" onchange="filtrarPorTipo()">
                    <option value="">Todos</option>
                    <option value="cafe">Café</option>
                    <option value="sandwich">Sandwich</option>
                    <option value="pastel">Pastel</option>
                </select>
            </div>
        </div>
        <div class = 'col-md-3'>
            <button type="button" style = 'margin-top: 20px;' class="button btn-outline-secondary" onclick="limpiarFiltro()"><h5>Limpiar Filtro</h5></button>
        </div>-->
        <div class="col-md-12 text-right">
            <button type="button" class="button btn-outline-success fa-1x" style="font-family: inherit; font-weight: bold; line-height: 1.1; color: inherit; margin-top: 20px;" data-toggle="modal" data-target="#exampleModal">
                <h5><i class="fa fa-plus-circle"></i> Agregar producto</h5>
            </button>
        </div>
    </div>
    <!-- Modal para agregar o editar producto -->
    <?php echo form_open('Productos/agregar') ?>
        <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <center>
                            <h4 class="modal-title" id="exampleModalLabel">Ingresa un nuevo producto al catálogo</h4>
                        </center>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="id" id="id" value="">
                        <label for="nombre"><h4>Nombre:</h4></label>
                        <input type="text" name="nombre" id="nombre" class="form-control" placeholder="Nombre del producto" required>
                        <label for="tipo"><h4>Tipo:</h4></label>
                        <select type="text" name="tipo" id="tipo" class="form-control" required>
                            <option value="" disabled selected></option>
                            <option value="cafe">Café</option>
                            <option value="sandwich">Sandwich</option>
                            <option value="pastel">Pastel</option>
                        </select>
                        <label for="descripcion"><h4>Descripción:</h4></label>
                        <div class="form-group textarea-container">
                            <textarea name="descripcion" id="descripcion" class="form-control" rows="4" placeholder="Escribe la descripción aquí..." maxlength="255" required></textarea>
                            <div id="charCount" class="char-count">0 / 255</div>
                        </div>
                        <label for="precio"><h4>Precio:</h4></label>
                        <input type="number" name="precio" id="precio" class="form-control" placeholder="0.00" step="0.01" min="0.00" max="9999.99" required>
                        <label for="precio"><h4>Disponible:</h4></label>
                        <select type="text" name="disponible" id="disponible" class="form-control" required>
                            <option value="" disabled selected></option>
                            <option value="Si">Si</option>
                            <option value="No">No</option>
                        </select>
                        <label for="imagen"><h4>Enlace de la Imagen:</h4></label>
                        <input type="url" name="imagen" id="imagen" class="form-control" placeholder="https://ejemplo.com/imagen.jpg" required>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="button btn-secondary" data-dismiss="modal">Cerrar</button>
                        <button type="submit" class="button btn-primary" style="background-color: #742910; border-color: #742910; color: white;">Guardar</button>
                    </div>
                </div>
            </div>
        </div>
    <?php form_close() ?>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const descripcion = document.getElementById("descripcion");
            const charCount = document.getElementById("charCount");
            const maxLength = 255;

            descripcion.addEventListener("input", function() {
                const currentLength = descripcion.value.length;
                if (currentLength > maxLength) {
                    descripcion.value = descripcion.value.substring(0, maxLength);
                }
                charCount.textContent = `${descripcion.value.length} / ${maxLength}`;
            });
            const precio = document.getElementById("precio");
            precio.addEventListener("input", function() {
                let value = precio.value;

                // Validar formato
                const regex = /^\d{0,4}(\.\d{0,2})?$/;
                if (!regex.test(value)) {
                    // Remover el último caracter si no es válido
                    precio.value = value.slice(0, -1);
                    return;
                }

                // Limitar a 6 dígitos antes del punto decimal y 2 dígitos después del punto decimal
                const parts = value.split('.');
                if (parts.length > 1) {
                    const integerPart = parts[0];
                    const decimalPart = parts[1];

                    if (integerPart.length > 4) {
                        precio.value = integerPart.slice(0, 4) + (decimalPart ? '.' + decimalPart : '');
                    }
                    if (decimalPart && decimalPart.length > 2) {
                        precio.value = integerPart + '.' + decimalPart.slice(0, 2);
                    }
                }
            });
            // Llenar el modal con datos existentes al hacer clic en editar
            window.llenar_datos = function(id, nombre, tipo, descripcion, precio, imagen, disponible) {
                document.getElementById('id').value = id;
                document.getElementById('nombre').value = nombre;
                document.getElementById('tipo').value = tipo;
                document.getElementById('descripcion').value = descripcion;
                document.getElementById('precio').value = precio;
                document.getElementById('imagen').value = imagen;
                document.getElementById('disponible').value = disponible;

                document.getElementById('exampleModalLabel').innerText = 'Editar producto';
            }

            // Limpiar el modal al cerrarlo
            $('#exampleModal').on('hidden.bs.modal', function () {
                document.getElementById('id').value = '';
                document.getElementById('nombre').value = '';
                document.getElementById('tipo').value = '';
                document.getElementById('descripcion').value = '';
                document.getElementById('precio').value = '';
                document.getElementById('imagen').value = '';
                document.getElementById('disponible').value = '';
                document.getElementById('exampleModalLabel').innerText = 'Ingresa un nuevo producto al catálogo';
            });
            function filtrarPorTipo() {
                const tipo = document.getElementById('filterTipo').value;
                window.location.href = `<?php echo site_url('Productos/index'); ?>/${tipo}`;
            }

            function limpiarFiltro() {
                document.getElementById('filterTipo').value = '';
                window.location.href = `<?php echo site_url('Productos/index'); ?>`;
            }
        });
    </script>
    <table class="table table-bordered" style = 'font-family: inherit; font-size: 0.850em'>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Tipo</th>
                <th>Descripción</th>
                <th>Precio</th>
                <th>Disponible</th>
                <th>Imagen</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody class = 'text-justify'>
        <?php foreach ($productos as $producto): ?>
            <tr>
            <td><?php echo $producto->ID; ?></td>
            <td><?php echo $producto->nombre; ?></td>
            <td><?php echo $producto->Tipo; ?></td>
            <td><?php echo $producto->descripcion; ?></td>
            <td><?php echo $producto->precio; ?></td>
            <td><?php echo $producto->disponible; ?></td>
            <td style="overflow: hidden;">
                <a href="<?php echo $producto->imagen; ?>" target="_blank" style="display: block; max-width: 300px; max-height: 300px; overflow: hidden;">
                    <img src="<?php echo $producto->imagen; ?>" alt="Producto" style="width: 100%; height: auto; max-height: 300px; cursor: pointer;">
                </a>
            </td>

                <td>
                    <center>
                        <img src="<?= base_url() ?>plantilla/img/img-edit.png" alt="Editar" style="width: 44px; height: 44px; cursor: pointer;" onclick="llenar_datos('<?php echo $producto->ID; ?>', '<?php echo $producto->nombre; ?>', '<?php echo $producto->Tipo; ?>', '<?php echo $producto->descripcion; ?>', '<?php echo $producto->precio; ?>', '<?php echo $producto->imagen; ?>', '<?php echo $producto->disponible; ?>')" data-toggle="modal" data-target="#exampleModal">
                        <a href="<?php echo site_url('Productos/eliminar/').$producto->ID; ?>" type = "button">
                            <img src="<?= base_url()?>plantilla/img/img-delete.png" alt="Eliminar" style="width: 44px; height: 44px; cursor: pointer;">
                        </a>
                    </center>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>