<br><br><br>
<?php echo validation_errors(); ?>
<?php echo form_open('productos/save_producto') ?>
<div class="container">
    <div class="row justify-content-center">
        <div class="col col-lg-5">
            <table class="table table-bordered table-condensed table-striped">
                <thead>
                  <tr>
                     <th>Producto</th>
                     <th>Precio</th>
                     <th>Descripcion</th>
                 </tr>
             </thead>
             <tbody>
                <?php foreach($order as $order_item) : ?>
                    <tr>
                        <?php if($order_item['visible'] === 'si') {?>
                            <td><?php echo $order_item['name']; ?></td>
                            <td><?php echo '$'.$order_item['number']; ?></td>
                            <td><?php echo $order_item['descripcion']; ?></td>
                            <td class="noPrint"><a href="<?php echo site_url('update_product/'.$order_item['id']); ?>" class="btn btn-primary">Modificar</a>
                                <td class="noPrint"><a href="<?php echo site_url('update_visible/'.$order_item['id']); ?>" class="btn btn-danger">Deshabilitar</a>
                                    <?php } else {?></td>
                                    <td><?php echo $order_item['name']; ?></td>
                                    <td>NO DISPONIBLE</td>
                                    <td>NO DISPONIBLE</td>
                                    <td class="noPrint"><a href="<?php echo site_url('update_product/'.$order_item['id']); ?>" class="btn btn-primary">Habilitar </a>
                                    <?php } ?>
                                </tr>
                            <?php endforeach ?> 
                        </tbody>
                    </table>
                </div>
                <div class="col-8">
                    <label for="name" class="form-label">Nombre del Producto</label>
                    <input type="text" class="form-control" name="name" id="name" required>
                </div>
                <div class="col-8">
                    <label for="number" class="form-label">Precio</label>
                    <input type="number" class="form-control" name="number" id="number" required>
                </div>
                <div class="col-8">
                    <label for="description" class="form-label">Descripcion</label>
                    <input type="text" class="form-control" name="description" id="description" required>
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