<style>
	@media print{
		.noPrint{
			display: none !important;
		}
	}
	.text-right{
		text-align: right;	
	}	
</style>
 
<div class="container">
	<div class="row justify-content-center">
		<div class="col col-lg-11">
			<h1>Resumen de Pedido</h1>
			<table class="table">
				<thead>
					<tr>
						<th>id</th>
						<th scope="col">Nombre</th>
						<th scope="col">Producto</th>
						<th scope="col">Cantidad</th>
						<th scope="col">Notas</th>
						<th scope="col" class="noPrint">Total</th>
						<th scope="col" class="noPrint">Pagado</th>
						<th scope="col" class="noPrint">Fecha Registro</th>
						<th scope="col" class="noPrint">Acciones</th>
					</tr>
				</thead>
				<tbody class="tabla_body">
					<?php 
					$numConsomes = 0;
					$precioConsome = 0;
					$i = 0;
					foreach ($order as $order_item): ?>
						<tr id="tr_orders" class="tr_orders">
							<td id="<?php echo 'llave_primaria-'.$order_item['id']?>" ><?php echo $order_item['id'];?></td>
							<td class="name"><?php echo $order_item['name']; ?></td>
							<td class="product"><?php echo $order_item['product']; ?></td>
							<td class="number"><?php echo $order_item['number']; ?></td>
							<td class="description"><?php echo $order_item['description']; ?></td>
							
							<td class="noPrint"><?php 
							$total = 0;

							
							foreach ($prod as $product_item):
								if(strtolower($order_item['product']) === strtolower($product_item['name']))
								{
									$total = $order_item['number'] * $product_item['number'];
								}	
							endforeach;

							echo $total + ($order_item['consome'] == 'si' ? 6 : 0);
						?></td>
						<td class="noPrint paid"><?php echo $order_item['paid_out']; ?></td>
						<td class="noPrint"><?php echo $order_item['fecha_registro']; ?></td>
						<td class="noPrint">

							<!-- <a href="<?php echo site_url('update_order/'.$order_item['id']); ?>" class="btn btn-warning">
								Modificar  -->
							<!-- <a href="#" class="btn btn-warning">
								Modificar -->
							<button type="button" class="btn btn-warning cambiarbtn" data-toggle="modal" data-target="#editar">
								Cambiar Orden
							</button> 
								    <!-- Button trigger modal -->
								<!-- <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#editar">
								  Modificar
								</button> -->

							<!-- <button class="btn-warning cambiar">Modificar</button> -->
							</a>
								
							<a href="<?php echo site_url('delete_order/'.$order_item['id']); ?>" class="btn btn-danger">
								Eliminar
							</a>
						</td>
						<td></td>
					</tr>
					 <?php 
					$numConsomes +=  $order_item['consome'] == 'si' ?  : 0;
					$i++;
				endforeach; ?> 
			</tbody>
		</table>
	</div>

<!-- Modal Editar-->
<div class="modal fade" id="editar" tabindex="-1" aria-labelledby="editar" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="editar">Editar orden</h5>
        <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <!-- formulario editar-->

        <form action=" " id="formulario_editar" method="POST">
          <div class="form-group">
          <input type="hidden" name="id" id="update_id">

            <label for="">Nombre</label>
            <input type="text" name="name_update" id="name_update" class="form-control" required required autocomplete="off">
          </div>


          <div class="form-group">
            <label for="">Producto</label>
           <select name="product_update" id="product_update" class="form-control" required>
           	<option disabled value="" selected></option>
           			 <?php foreach ($prod as $product): 
                        if ($product['visible'] === 'si') {?>
                            <option value="<?php echo $product['name']; ?>"><?php echo $product['name']; ?></option> 
                    <?php } endforeach ?>
           </select>
          </div>


          <div class="form-group">
            <label for="">Cantidad</label>
            <input type="number" name="number_update" id="number_update" class="form-control" required>
          </div>


          <div class="form-group">
            <label for="">Notas</label>
            <input type="text" name="description_update" id="description_update" class="form-control" autocomplete="off"required >
          </div>

          <div class="form-group">
            <label for="">Pagado</label>
            <select name="paid_update" id="paid_update"class="form-control" required>
            	<option disabled value="" selected> </option>
            	<option value="si">SI</option>
            	<option value="no">NO</option>
        	</select>
            <!-- <input type="text" name="paid" id="paid"> -->
          </div>
           <div class="modal-footer">
        <button type="Close" class="btn btn-danger" data-dismiss="modal">Cerrar</button>
        <button type="submit" class="btn btn-success">Guardar Orden</button>
      </div>
        </form>
      </div>
    </div>
  </div>
</div>
<br>
<br>
	<div class="col col-lg-4">
		<table class="table table-bordered table-condensed table-striped">
			<thead>
				<tr>
					<th>Id</th>
					<th>Concepto</th>
					<th>Cantidad</th>
					<th>Precio</th>
					<th>Importe</th>
					<th class="noPrint">Acciones</th>
				</tr>
			</thead>
			<tbody>
				<?php 
				foreach ($prod as $product_item): if ($product_item['visible'] === 'si') {?>
					<tr>
						<td><?php echo $product_item['id']; ?></td>
						<td><?php echo $product_item['name']; ?></td>
						<td class="text-right"><?php $numItem = 0; 
						foreach ($order as $order_item): 
							if($product_item['name'] === $order_item['product']){
								$numItem += $order_item['number'];
								} 
						endforeach; 
						echo $numItem; ?></td>
						<td class="text-right"><?php echo '$'.$product_item['number']; ?></td>
						<td class="text-right"><?php echo number_format($numItem * $product_item['number']); ?>
						<td>
						<button type="button" class="btn btn-warning btnprecio" data-toggle="modal" data-target="#precio_nuevo">
								Nuevo Precio
						</button> 	
						</td>

						
					</tr>
				<?php } endforeach ?>

					
			</tbody>
			<tfoot>
				<tr>
					<td></td>
					<td></td>
					<td></td>
					<td><b>Total:</b></td>
					<td class="text-right"><?php $totalG = 0;
					foreach ($order as $order_item):
						foreach ($prod as $product_item):
							if($product_item['name'] === $order_item['product'])
							{
								$totalG += ($product_item['number']*$order_item['number']);
							}
						endforeach;	
					endforeach;
					echo $totalG 
				?></td>
			</tr>
		</tfoot>
	</table>
				<!-- Modal cambio de precio  -->
		<div class="modal fade" id="precio_nuevo" tabindex="-1" aria-labelledby="precio_nuevo" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="precio_nuevo">Editar Precio</h5>
        <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close"></button>
      </div>
    <div class="modal-body">

        		<!-- formulario cambio de precio -->

        <form action=" " id="formulario_precio" method="POST">
          <div class="form-group">
          <input type="hidden" name="id" id="precio_id">

            <label for="">Nombre del Producto</label>
            <input readonly type="text" name="name_precio" id="name_precio" class="form-control">
          </div>

        <div class="form-group">
            <label for="">Precio</label>
            <input type="number" name="number_precio" id="number_precio" class="form-control" required autocomplete="off">
        </div>

        <div class="form-group">
        	<label for="">Descripcion</label>
        	<input type="text" name="description_precio" id="description_precio" class="form-control" autocomplete="off">
        </div>

        <div class="modal-footer">
        	<button type="Close" class="btn btn-danger" data-dismiss="modal">Cerrar</button>
        	<button type="submit" class="btn btn-success">Guardar Modificacion</button>
      	</div>
        </form>
      </div>
    </div>
  </div>
</div>
	<div class="col col-lg-8">
		<a class="btn btn-danger noPrint" href="<?php echo site_url('delete_all'); ?>">
			Borrar todo
		</a>
	</div>
</div>
</div>
</div>

<script>

$('.cambiarbtn').on('click', function(){

	$tr=$(this).closest('tr');
	var datos=$tr.children("td").map(function(){
		return $(this).text();

	});

	$('#update_id').val(datos[0]);
	$('#name_update').val(datos[1]);
	$('#product_update').val(datos[2]);
	$('#number_update').val(datos[3])
	$('#description_update').val(datos[4]);
	$('#consome_update').val(datos[5]);
	$('#paid_update').val(datos[6]);

	
	$('#formulario_editar').attr("action",'Welcome/save_update/'+datos[0]);

});


	$('.btnprecio').on('click', function(){
		$tr=$(this).closest('tr');
		var datos=$tr.children("td").map(function(){
			return $(this).text();

		});

		$('#precio_id').val(datos[0])
		$('#name_precio').val(datos[1]);
		$('#number_precio').val(datos[3]);

	$('#formulario_precio').attr("action",'Welcome/save_product/'+datos[0]);

	});



</script>
