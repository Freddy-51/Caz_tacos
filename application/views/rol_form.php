
<br><br><br>
<?php echo validation_errors(); ?>
<?php echo form_open('rol') ?>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col col-lg-5">
				<table class="table table-bordered table-condensed table-striped">
                    <thead>
						<tr>
							<th>Persona</th>
							<th>Fecha</th>
              <th>Acciones</th>
						</tr>
					</thead>
                    <tbody>
                        <?php foreach($re as $re_it) :?>
                            <tr>
                                    <td><?php echo $re_it['name']; ?></td>
                                    <td><?php echo $re_it['fecha']; ?></td>
                                    <td class="noPrint"><a href="<?php echo site_url('update_rol/'.$re_it['id']); ?>" class="btn btn-primary">Modificar</a>
                                    <td class="noPrint"><a href="<?php echo site_url('delete_rol/'.$re_it['id']); ?>" class="btn btn-danger">Eliminar</a>

                            </tr>
                            <?php endforeach ?> 

                    </tbody>
                </table>
            </div>

            <div class="col-8">
                <label for="name" class="form-label">Nombre de la persona</label>
                <input type="text" class="form-control" name="name" id="name" required>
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
