<header class="intro-header" style="background-image: url('<?= base_url()?>plantilla/img/img-caf01.jpg')">
    <div class="container" >
        <div class="row">
            <div class="col-md-4 col-md-offset-4">
                <div class="site-heading">
                    <div class="panel panel-default">
                        <?php echo form_open('Login/ingreso')?>
                            <div class="panel-heading">
                                <h3 class="panel-title" style="color:black">¡Inicia sesión aquí!</h3>
                            </div>
                            <?php if ($this->session->flashdata('error')): ?>
                                <div class="alert alert-danger" role="alert">
                                    <?= $this->session->flashdata('error') ?>
                                </div>
                            <?php endif; ?>
                            <div class="panel-body">
                                <fieldset>
                                    <div class="form-group">
                                        <input class="form-control" placeholder="Nombre" name="usuario" type="text">
                                    </div>
                                    <div class="form-group">
                                        <input class="form-control" placeholder="Contraseña" name="password" type="password">
                                    </div>
                                    <button type="submit" class="button btn-primary btn-block" style="background-color: #742910; border-color: #742910; color: white;">  
                                        Iniciar sesión
                                    </button>
                                </fieldset>
                            </div>
                        <?php form_close()?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>