
<br><br><br>
<?php echo validation_errors(); ?>


<?php echo form_open('Productos/save_producto/'.$producto['id']) ?>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-8">
            <label for="name" class="form-label">Nombre del producto</label>
            <input type="text" class="form-control" name="name" id="name" value="<?php echo $producto['name'] ;?>" required>
        </div>
        <div class="col-8">
            <label for="number" class="form-label">Precio</label>
            <input type="number" class="form-control text-right" name="number" id="number" value="<?php echo $producto['number'] ;?>" required>
        </div>
        <div class="col-8">
            <label for="description" class="form-label">Descripción</label>
            <input type="text" class="form-control" name="description" id="description" value="<?php echo $producto['descripcion'] ;?>" required>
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

<br>