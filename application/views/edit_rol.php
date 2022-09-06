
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
                <div class="row justify-content-center">
                    <div class="col-1">
                        <br>
                        <button type="submit" class="btn btn-success" name="submit">Guardar</button>
                    </div>
                </div>
            </div>
        </div>
    <?= form_close() ?>
<?php endforeach; ?>
<br>