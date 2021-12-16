
<br><br><br>
<?php echo validation_errors(); ?>
<?php echo form_open('save') ?>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-6">
                <label for="name" class="form-label">Nombre</label>
                <input type="text" class="form-control" name="name" id="name" required>
            </div>
            <div class="col-2">
                <label for="name" class="form-label">Producto </label>
                <select name="product" class="form-selectec" id="product" required>
                    <option disabled value="" selected></option>
                    <?php foreach($order as $product): 
                        if ($product['visible'] === 'si') {?>
                            <option value="<?php echo $product['name']; ?>"><?php echo $product['name']; ?></option> 
                    <?php } endforeach ?>
                </select>
                <input type="number" class="form-control" name="number" id="number" required>
            </div>   
        </div>
        <div class="row justify-content-center">
            <div class="col-8">
                <label for="description" class="form-label">Notas</label>
                <input type="text" class="form-control" name="description" id="description" required>
            </div>
        </div>
        <div class="row justify-content-center">
            <div class="col-4">
                <label for="consome" class="form-label">Consome</label>
                <select name="consome" class="form-select" id="consome" required>
                    <option disabled value="" selected></option>
                    <option value="si">Si</option>
                    <option value="no">No</option>
                </select>
            </div>
            <div class="col-4">
                <label for="paid" class="form-label">Pagado</label>
                <select name="paid" class="form-select" id="paid" required>
                    <option disabled value="" selected></option>
                    <option value="si">Si</option>
                    <option value="no">No</option>
                </select>
            </div>
        </div>
        <div class="row justify-content-center">
            <div class="col-1">
                <br>
                <button type="submit" class="btn btn-success" name="submit">Guardar</button>
            </div>
        </div>
    </div>
<?= form_close() ?>
<br>