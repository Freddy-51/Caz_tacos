
<br><br><br>
<?php echo validation_errors(); ?>

<?php foreach ($order as $order_item): ?>
    <?php echo form_open('save_product/'.$order_item['id']) ?>
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-8">
                    <label for="name" class="form-label">Nombre del Producto</label>
                    <input type="text" class="form-control" name="name" id="name" value="<?php echo $order_item['name'] ;?>" required>
                </div>
                <div class="col-8">
                    <label for="number" class="form-label">Precio</label>
                    <input type="number" class="form-control" name="number" id="number" value="<?php echo $order_item['number'] ;?>" required>
                </div>
                <div class="col-8">
                    <label for="description" class="form-label">Descripcion</label>
                    <input type="text" class="form-control" name="description" id="description" value="<?php echo $order_item['descripcion'] ;?>" required>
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