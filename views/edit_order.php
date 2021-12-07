
<br><br><br>
<?php echo validation_errors(); ?> 

<?php foreach ($order as $order_item): ?>
    <?php echo form_open('save_update/'.$order_item['id']) ?>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-6">
                <label for="name" class="form-label">Nombre</label>
                <input type="text" class="form-control" name="name" id="name" value="<?php echo $order_item['name']; ?>" required> 
            </div>
            <div class="col-2">
                <label for="number" class="form-label">Producto</label>
                <select name="product" class="form-selectec" id="product" required>
                    <option disabled value="" selected></option>
                    <?php foreach($prod as $product_item): ?>
                        <option value="<?php echo $product_item['name']; ?>"><?php echo $product_item['name']; ?></option>   
                    <?php endforeach ?>
                </select>
                <input type="number" class="form-control" name="number" id="number" value="<?php echo $order_item['number']; ?>" required>
            </div>   
        </div>
        <div class="row justify-content-center">
            <div class="col-8">
                <label for="description" class="form-label">Notas</label>
                <input type="text" class="form-control" name="description" id="description" value="<?php echo $order_item['description']; ?>" required>
            </div>
        </div>
        <div class="row justify-content-center">
            <div class="col-4">
                <label for="consome" class="form-label">Consome</label>
                <input type="text" class="form-control" name="consome" id="consome" value="<?php echo $order_item['consome']; ?>" required>
            </div>
            <div class="col-4">
                <label for="paid" class="form-label">Pagado</label>
                <input type="text" class="form-control" name="paid" id="paid" value="<?php echo $order_item['paid_out']; ?>" required>
            </div>
        </div>
        <div class="row justify-content-center">
            <div class="col-2">
                <br>
                <button type="submit" class="btn btn-success" name="submit">Guardar</button>
            </div>
        </div>
    </div>
<?= form_close() ?>
<?php endforeach; ?>
<br>