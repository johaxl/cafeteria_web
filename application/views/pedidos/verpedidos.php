<div class="container">
    <div class="row">
        <h2>Historial de Transacciones</h2>
    </div>

    <!-- Formulario de búsqueda por fechas -->
    <div class="row">
        <form method="GET" action="">
            <div class="form-row align-items-center">
                <div class="col-auto">
                    <br>
                    <h3>Fecha inicio:</h3>
                    <label class="sr-only" for="fechaInicio">Fecha Inicio</label>
                    <br>
                    <input type="date" class="form-control mb-2" id="fechaInicio" name="fechaInicio" placeholder="Fecha Inicio">
                </div>
                <div class="col-auto">
                    <br>
                    <h3>Fecha fin:</h3>
                    <label class="sr-only" for="fechaFin">Fecha Fin:</label>
                    <br>
                    <input type="date" class="form-control mb-2" id="fechaFin" name="fechaFin" placeholder="Fecha Fin">
                </div>
                <div class="col-auto">
                    <br>
                    <button type="submit" class="button btn-primary mb-2" style="background-color: #742910; border-color: #742910; color: white;">Buscar</button>
                </div>
            </div>
        </form>
    </div>

    <?php
    // Procesar la búsqueda por fechas
    $fechaInicio = $_GET['fechaInicio'] ?? null;
    $fechaFin = $_GET['fechaFin'] ?? null;

    // Inicializar las transacciones para mostrar
    $transaccionesMostrar = $transacciones;

    // Filtrar transacciones por fechas si se proporcionan fechas válidas
    if ($fechaInicio && $fechaFin) {
        $transaccionesMostrar = array_filter($transacciones, function($transaccion) use ($fechaInicio, $fechaFin) {
            $fechaTransaccion = $transaccion['fecha'];
            return ($fechaTransaccion >= $fechaInicio && $fechaTransaccion <= $fechaFin);
        });
    }
    ?>

    <?php if (!empty($transaccionesMostrar)): ?>
        <div class="list-group">
            <?php foreach ($transaccionesMostrar as $transaccion): ?>
                <div class="row">
                    <button type="button" class="list-group-item list-group-item-action button btn-primary btn-block fa-1x" style="background-color: #742910; border-color: #742910; color: white; font-family: inherit; font-weight: bold; line-height: 1.1; margin-top: 20px;" data-toggle="modal" data-target="#modalTransaccion<?php echo $transaccion['id']; ?>">
                        ID Pedido: <?php echo $transaccion['id_pedido']; ?><br>
                        ID Detalle: <?php echo $transaccion['id_detalle']; ?><br>
                        Fecha: <?php echo $transaccion['fecha']; ?>
                    </button>
                </div>

                <!-- Modal -->
                <div class="modal fade" id="modalTransaccion<?php echo $transaccion['id']; ?>" tabindex="-1" role="dialog" aria-labelledby="modalTransaccionLabel<?php echo $transaccion['id']; ?>" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h4 class="modal-title" id="modalTransaccionLabel<?php echo $transaccion['id']; ?>">Detalles de la Transacción</h4>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <p><strong>Nombre:</strong> <?php echo $transaccion['detalles_pedido']['nombre_cliente'] . ' ' . $transaccion['detalles_pedido']['apellido_cliente']; ?></p>
                                <p><strong>Número de Mesa:</strong> <?php echo $transaccion['detalles_pedido']['mesa']; ?></p>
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
                                        $productos = explode(', ', $transaccion['detalles_pedido']['productos']);
                                        $precios = explode(', ', $transaccion['detalles_pedido']['precios']);
                                        $cantidades = explode(', ', $transaccion['detalles_pedido']['cantidades']);
                                        $subtotales = explode(', ', $transaccion['detalles_pedido']['subtotales']);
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
                                <p><strong>Total:</strong> $<?php echo $transaccion['detalles_pedido']['precio_total']; ?></p>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p>No hay transacciones registradas para las fechas seleccionadas.</p>
    <?php endif; ?>
</div>
