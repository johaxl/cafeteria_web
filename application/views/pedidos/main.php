<div class="container">
    <div class="row">
        <h2>Pedidos Realizados</h2>
    </div>
    <?php if (!empty($pedidos)): ?>
        <?php $hayPedidosActivos = false; // Variable para controlar si hay pedidos activos ?>
        <div class="list-group">
            <?php foreach ($pedidos as $pedido): ?>
                <?php if ($pedido['estado'] === 'activo'): // Condición para mostrar solo los pedidos activos ?>
                    <?php $hayPedidosActivos = true; // Se encontró un pedido activo ?>
                    <div class="row">
                        <button type="button" style="background-color: #742910; border-color: #742910; color: white; #dedede; font-family: inherit; font-weight: bold; line-height: 1.1; margin-top: 20px;" class="list-group-item list-group-item-action button btn-primary btn-block fa-1x" data-toggle="modal" data-target="#modalPedido<?php echo $pedido['id']; ?>">
                            <?php echo $pedido['nombre_cliente'] . ' ' . $pedido['apellido_cliente']; ?>
                            <br>
                            <?php echo 'Total: $' . $pedido['precio_total']; ?>
                        </button>
                    </div>

                    <!-- Modal -->
                    <?php echo form_open('Pedidos/finalizar') ?>
                    <div class="modal fade" id="modalPedido<?php echo $pedido['id']; ?>" tabindex="-1" role="dialog" aria-labelledby="modalPedidoLabel<?php echo $pedido['id']; ?>" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h4 class="modal-title" id="modalPedidoLabel<?php echo $pedido['id']; ?>">Detalles del Pedido</h4>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <p><strong>Nombre:</strong> <?php echo $pedido['nombre_cliente'] . ' ' . $pedido['apellido_cliente']; ?></p>
                                    <label for="mesa">Número de mesa:</label>
                                    <input type="number" name="mesa" id="mesa" class="form-control" required max="15">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>Producto</th>
                                                <th>Precio</th>
                                                <th>Cantidad</th>
                                                <th>Subtotal</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php 
                                            $productos = explode(', ', $pedido['productos']);
                                            $precios = explode(', ', $pedido['precios']);
                                            $cantidades = explode(', ', $pedido['cantidades']);
                                            $subtotales = explode(', ', $pedido['subtotales']);
                                            for ($i = 0; $i < count($productos); $i++): ?>
                                                <tr>
                                                    <td><?php echo $productos[$i]; ?></td>
                                                    <td><?php echo $precios[$i]; ?></td>
                                                    <td><?php echo $cantidades[$i]; ?></td>
                                                    <td><?php echo $subtotales[$i]; ?></td>
                                                </tr>
                                            <?php endfor; ?>
                                        </tbody>
                                    </table>
                                    <p><strong>Total:</strong> $<?php echo $pedido['precio_total']; ?></p>
                                    <input type="hidden" name="id_pedido" value="<?php echo $pedido['id']; ?>">
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="button btn-secondary" data-dismiss="modal">Cerrar</button>
                                    <button type="submit" class="button btn-success">Finalizar Pedido</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php echo form_close(); ?>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
        <?php if (!$hayPedidosActivos): // Si no se encontró ningún pedido activo ?>
            <p>No hay pedidos activos.</p>
        <?php endif; ?>
    <?php else: ?>
        <p>No hay pedidos realizados.</p>
    <?php endif; ?>
</div>
