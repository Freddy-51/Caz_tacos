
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
            <input type="number" class="form-control text-left" name="number" id="number" value="<?php echo $producto['number'] ;?>" required>
        </div>
        <div class="col-8">
            <label for="description" class="form-label">Descripción</label>
            <input type="text" class="form-control" name="description" id="description" value="<?php echo $producto['descripcion'] ;?>" required>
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

<br>