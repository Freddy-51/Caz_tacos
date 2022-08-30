
<br><br><br>
<?php echo validation_errors(); ?>
<?php echo form_open(('save') ,array("id"=> 'guardar_orden')); ?>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12">
                <label for="name" class="form-label">Nombre</label>
                <input type="text" class="form-control" name="name" id="name" required autocomplete="off">
            </div>
        </div>
        <div class="row">
            <div class="col-10">
                <label for="name" class="form-label">Producto </label>
                <select name="product" class="form-select" id="product" required>
                    <option disabled value= "" selected></option>
                    <?php foreach ($prod as $product): 
                        if ($product['visible'] === 'si') {?>
                            <option value="<?php echo $product['name']; ?>"><?php echo $product['name']; ?></option> 
                    <?php } endforeach ?>
                </select>
            </div>
            <div class="col-2">
                <label for="cantidad" class="form-label">Cantidad</label>
                <input type="number" class="form-control" name="number" id="number" required>
            </div>   
        </div>
        <div class="row justify-content-center">
            <div class="col-12">
                <label for="description" class="form-label">Notas</label>
                <input type="text" class="form-control" name="description" id="description" required>
            </div>
        </div>
        <div class="row justify-content-center">
            <div class="col-6">
                <label for="consome" class="form-label">Consome</label>
                <select name="consome" class="form-select" id="consome" required>
                    <option disabled value="" selected></option>
                    <option value="si">Si</option>
                    <option value="no">No</option>
                </select>
            </div>
            <div class="col-6">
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
                <button type="submit" class="btn btn-success" name="submit" id="pedir">Pedido</button>
            </div>
        </div>
    </div>


<?= form_close() ?>

<br>
