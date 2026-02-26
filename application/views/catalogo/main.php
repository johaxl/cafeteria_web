<div class = "container">
    <div class="row">
        <br>
        <h2 style="font-family: 'Pacifico', cursive; font-size: 3.5rem;">Cafés</h2>
        <hr>
        <?php 
            $hayProductos = false; // Variable para controlar si hay productos de tipo 'cafe'

            foreach ($productos as $producto) {
                if ($producto->Tipo == 'cafe' && $producto->disponible == 'Si') {
                    $hayProductos = true; // Hay al menos un producto de tipo 'cafe'
                    ?>
                    <div class="col-md-3">
                        <center>
                            <h3 style="font-family: 'Pacifico', cursive; font-size: 2.5rem;"><?php echo $producto->nombre; ?></h3>
                            <div class="img-rounded">
                                <img src="<?php echo $producto->imagen; ?>" data-toggle="popover" data-trigger="hover" title="<?php echo $producto->descripcion; ?>" data-content="<?php echo $producto->descripcion; ?>" class="img-tamaño" alt="Free HTML5 Bootstrap Template by FreeHTML5.co">
                            </div>
                            <br>
                            <?php echo form_open('welcome/compra'); ?>
                                <input type="hidden" name="id" value="<?php echo $producto->ID; ?>">
                                <input type="hidden" name="nombre" value="<?php echo $producto->nombre; ?>">
                                <input type="hidden" name="precio" value="<?php echo $producto->precio; ?>">
                                <input type="hidden" name="descripcion" value="<?php echo $producto->descripcion; ?>">
                                <input type="hidden" name="imagen" value="<?php echo $producto->imagen; ?>">
                                <input type="hidden" name="tipo" value="<?php echo $producto->Tipo; ?>">
                                <input name="btncafexp" style="background-color: #742910; border-color: #742910; color: white;" class="button btn-lg btn-block" type="submit" value="$<?php echo $producto->precio; ?>">
                            <?php echo form_close(); ?>
                        </center>
                    </div>
                    <?php
                }
            }

            // Fuera del bucle, mostrar el mensaje si no se encontraron productos de tipo 'cafe'
            if (!$hayProductos) {
                echo '<center>No hay productos disponibles</center>';
            }
        ?>
    </div>
    <hr>
    <div class = "row">
        <br>
        <h2 style="font-family: 'Pacifico', cursive; font-size: 3.5rem;">Sandwiches</h2>
        <hr>
        <?php 
            $hayProductos = false; // Variable para controlar si hay productos de tipo 'sandwich'

            foreach ($productos as $producto) {
                if ($producto->Tipo == 'sandwich' && $producto->disponible == 'Si') {
                    $hayProductos = true; // Hay al menos un producto de tipo 'sandwich'
                    ?>
                    <div class="col-md-3">
                        <center>
                            <h3 style="font-family: 'Pacifico', cursive; font-size: 2.5rem;"><?php echo $producto->nombre; ?></h3>
                            <div class="img-rounded">
                                <img src="<?php echo $producto->imagen; ?>" data-toggle="popover" data-trigger="hover" title="<?php echo $producto->descripcion; ?>" data-content="<?php echo $producto->descripcion; ?>" class="img-tamaño" alt="Free HTML5 Bootstrap Template by FreeHTML5.co">
                            </div>
                            <br>
                            <?php echo form_open('welcome/compra'); ?>
                                <input type="hidden" name="id" value="<?php echo $producto->ID; ?>">
                                <input type="hidden" name="nombre" value="<?php echo $producto->nombre; ?>">
                                <input type="hidden" name="precio" value="<?php echo $producto->precio; ?>">
                                <input type="hidden" name="descripcion" value="<?php echo $producto->descripcion; ?>">
                                <input type="hidden" name="imagen" value="<?php echo $producto->imagen; ?>">
                                <input type="hidden" name="tipo" value="<?php echo $producto->Tipo; ?>">
                                <input name="btncafexp" style="background-color: #742910; border-color: #742910; color: white;" class="button btn-lg btn-block" type="submit" value="$<?php echo $producto->precio; ?>">
                            <?php echo form_close(); ?>
                        </center>
                    </div>
                    <?php
                }
            }

            // Fuera del bucle, mostrar el mensaje si no se encontraron productos de tipo 'sandwich'
            if (!$hayProductos) {
                echo '<center>No hay productos disponibles</center>';
            }
        ?>
    </div>
    <hr>
    <div class = "row">
        <br>
        <h2 style="font-family: 'Pacifico', cursive; font-size: 3.5rem;">Pasteles</h2>
        <hr>
        <?php 
            $hayProductos = false; // Variable para controlar si hay productos de tipo 'pastel'

            foreach ($productos as $producto) {
                if ($producto->Tipo == 'pastel' && $producto->disponible == 'Si') {
                    $hayProductos = true; // Hay al menos un producto de tipo 'pastel'
                    ?>
                    <div class="col-md-3">
                        <center>
                            <h3 style="font-family: 'Pacifico', cursive; font-size: 2.5rem;"><?php echo $producto->nombre; ?></h3>
                            <div class="img-rounded">
                                <img src="<?php echo $producto->imagen; ?>" data-toggle="popover" data-trigger="hover" title="<?php echo $producto->descripcion; ?>" data-content="<?php echo $producto->descripcion; ?>" class="img-tamaño" alt="Free HTML5 Bootstrap Template by FreeHTML5.co">
                            </div>
                            <br>
                            <?php echo form_open('welcome/compra'); ?>
                                <input type="hidden" name="id" value="<?php echo $producto->ID; ?>">
                                <input type="hidden" name="nombre" value="<?php echo $producto->nombre; ?>">
                                <input type="hidden" name="precio" value="<?php echo $producto->precio; ?>">
                                <input type="hidden" name="descripcion" value="<?php echo $producto->descripcion; ?>">
                                <input type="hidden" name="imagen" value="<?php echo $producto->imagen; ?>">
                                <input type="hidden" name="tipo" value="<?php echo $producto->Tipo; ?>">
                                <input name="btncafexp" style="background-color: #742910; border-color: #742910; color: white;" class="button btn-lg btn-block" type="submit" value="$<?php echo $producto->precio; ?>">
                            <?php echo form_close(); ?>
                        </center>
                    </div>
                    <?php
                }
            }

            // Fuera del bucle, mostrar el mensaje si no se encontraron productos de tipo 'pastel'
            if (!$hayProductos) {
                echo '<center>No hay productos disponibles</center>';
            }
        ?>
    </div>
    <hr>
    <script>
        $(function () {
            $('[data-toggle="popover"]').popover()
        })
    </script>
</div>