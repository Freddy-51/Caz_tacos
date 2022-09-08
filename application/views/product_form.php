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
                   <th></th>
                   <th></th>
               </tr>
           </thead>
           <tbody>
            <?php foreach($productos as $producto) : ?>
                <tr>
                    <td><?php echo $producto['name']; ?></td>
                    <td><?php echo '$'.$producto['number']; ?></td>
                    <td><?php echo $producto['descripcion']; ?></td>
                    <?php if($producto['visible'] === 'si') :?>
                        <td class="noPrint"><a href="<?php echo site_url('productos/update_product/'.$producto['id']); ?>" class="btn btn-primary">Modificar</a>
                        <td class="noPrint"><a href="<?php echo site_url('productos/update_visible/'.$producto['id'].'/no'); ?>" class="btn btn-danger">Deshabilitar</a>
                    <?php  else :?></td>
                        <td class="noPrint"><a href="<?php echo site_url('productos/update_visible/'.$producto['id'].'/si'); ?>" class="btn btn-primary">Habilitar </a>
                    <?php endif; ?>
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