
<br><br><br>
<?php echo validation_errors(); ?>

<?php foreach ($re as $re_it): ?>
    <?php echo form_open('save_rol/'.$re_it['id']) ?>
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-8">
                    <label for="name" class="form-label">Nombre de la persona</label>
                    <input type="text" class="form-control" name="name" id="name" value="<?php echo $re_it['name'] ;?>" required>
                </div>
                <div class="col-8">
                    <label for="date" class="form-label">Fecha</label>
                    <input type="text" class="form-control" name="fecha" id="fecha" value="<?php echo $re_it['fecha'] ;?>" readonly>
                </div>
                <br><br><br><br><br>
                <div class="row justify-content-center">
                    <div class="col-md-4 mb-2">
                        <button
                            type="submit" 
                            class="btn btn-success btn-block" 
                            style="height: 50px; box-shadow: 0 3px 7px rgba(0,0,0,.50);">
                            <i class="bi bi-save-fill"></i>
                            Guardar
                        </button>
                    </div>
                    <div class="col-md-3 mb-2">
                        <button type="button"
                            class="btn btn-danger btn-block"
                            style="height:50px;"
                            onclick="history.back();">
                            <i class="bi bi-box-arrow-right"></i>
                            Cerrar
                        </button>
                    </div>
                </div>
            </div>
        </div>
    <?= form_close() ?>
<?php endforeach; ?>
<br>