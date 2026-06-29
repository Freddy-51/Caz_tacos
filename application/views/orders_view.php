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
<br>
<div class="container">
	<div class="row justify-content-center">
		<div class="col col-lg-9">
			<br><br>
			<h2 style="color:black; font-weight:600;">
				<i class="bi bi-receipt"></i>
				Resumen de Pedido
			</h2>
			<table class="table table-striped">
						<thead style="background:#3A6498; color:white;">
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
								

								<div style="display:flex; gap:10px;">
									<button type="button"
										class="btn btn-warning cambiarbtn",
										style="width:130px; height:45px; font-size:15px; box-shadow: 0 3px 7px rgba(0,0,0,.50);" 
										data-toggle="modal" 
										data-target="#editar">
										Cambiar Orden
									</button> 

									<a href="#" 
										class="btn btn-danger", 
										style="width:130px; height: 45px; font-size:15px; box-shadow: 0 3px 7px rgba(0,0,0,.50);"
										onclick="confirmarEliminar('<?php echo site_url('delete_order/'.$order_item['id']); ?>')">
										<i class="bi bi-trash-fill" style="font-size:14px"></i>
										Eliminar
									</a>
								</div>
						</td>
					</tr>
					<?php 
			$numConsomes +=  $order_item['consome'] == 'si' ?  : 0;
			$i++;
			endforeach;
			?>
			

			<tr>
    <td colspan="9" class="text-center">
			<strong>Acciones Generales</strong>

			<div class="d-flex justify-content-center mt-2 mb-2" style="gap:20px;">

					<a href="<?php echo site_url('welcome/descargar_ordenes'); ?>"
						class="btn d-flex justify-content-center align-items-center"
						style="background:#418CAF;
										color:white;
										width:200px;
										height:50px;
										font-size:16px;
										box-shadow:0 3px 7px rgba(0,0,0,.70);">
							<i class="bi bi-file-earmark-pdf-fill" style="margin-right:8px;"></i>
							Descargar órdenes
					</a>

					<a href="#"
						class="btn btn-dark d-flex justify-content-center align-items-center noPrint"
						style="width:160px;
										height:50px;
										font-size:16px;
										box-shadow:0 3px 7px rgba(0,0,0,.50);"
						onclick="confirmarBorrarTodo('<?php echo site_url('delete_all'); ?>')">
							<i class="bi bi-trash3-fill" style="margin-right:8px;"></i>
							Borrar todo
					</a>

			</div>
	</td>
</tr>

			</tbody>
			</table>
	</div>


	<!-- Modal Editar-->
	<div class="modal fade" id="editar" tabindex="-1" aria-labelledby="editar" aria-hidden="true">
		<div class="modal-dialog">
			<div class="modal-content">
				<div class="modal-header" style="background:#2B7A9B; color:white;">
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
								<button 
									type="Close" 
									class="btn btn-danger" 
									data-dismiss="modal"
									style="width:143px; height: 50px; font-size:17px; box-shadow: 0 3px 7px rgba(0,0,0,.50);">
                    <i class="bi bi-box-arrow-right"></i> 
                    Cerrar
								</button>
								
								<button 
									type="submit" 
									class="btn btn-success"
									style="width:270px; height: 50px; font-size:17px; box-shadow: 0 3px 7px rgba(0,0,0,.50);">
                    <i class="bi bi-save-fill" style="font-size: 14px;"></i>
                    Guardar Orden
								</button>
							</div>
						</form>
					</div>
				</div>
			</div>
		</div>
		<br>
		<br>




		<div class="container">
			<div class="row justify-content-center">
				<div class="col col-lg-7">
					<table class="table table-striped">
						<thead style="background:#3A6498; color:white;">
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
									<td class="text-center">
									<button
										type="button"
										class="btn btn-warning btnprecio"
										data-toggle="modal"
										data-target="#precio_nuevo"

										data-id="<?php echo $product_item['id']; ?>"
										data-name="<?php echo $product_item['name']; ?>"
										data-number="<?php echo $product_item['number']; ?>"
										data-description="<?php echo $product_item['descripcion']; ?>"

										style="width:130px; height:45px; font-size:15px; box-shadow:0 3px 7px rgba(0,0,0,.50);">
										Nuevo Precio
								</button>	
									</td>
									

								</tr>
							<?php } endforeach ?>
						</tbody>
						<tfoot>
							<tr>
								<td colspan="1" class="text-center">
									<a href="<?php echo site_url('productos/descargar_menu'); ?>"
										class="btn d-flex justify-content-center align-items-center"
										style= "background:#418CAF; color:white;
										width:200px;
										height:45px;
										font-size:16px;
										box-shadow:0 3px 7px rgba(0,0,0,0.70);">
										<i class="bi bi-file-earmark-pdf-fill"></i>
										Descargar menu
									</a>
								</td>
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
				</div>
			</div>
		</div>

		<!-- Modal cambio de precio  -->
		<div class="modal fade" id="precio_nuevo" tabindex="-1" aria-labelledby="precio_nuevo" aria-hidden="true">
			<div class="modal-dialog">
				<div class="modal-content">
					<div class="modal-header" style="background:#2B7A9B; color:white;">
						<h5 class="modal-title" id="precio_nuevo">Editar Precio</h5>
						<button type="button" class="btn-close" data-dismiss="modal" aria-label="Close"></button>
					</div>
					<div class="modal-body">

						<!-- formulario cambio de precio -->
						<?php $this->view('productos/cambiar_precio'); ?>
					</div>
				</div>
			</div>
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


		$('#formulario_editar').attr("action",'save_update/'+datos[0]);

	});


$('.btnprecio').on('click', function(){

    $('#precio_id').val($(this).data('id'));
    $('#name_precio').val($(this).data('name'));
    $('#number_precio').val($(this).data('number'));
    $('#description_precio').val($(this).data('description'));

    $('#formulario_precio').attr(
        "action",
        "<?php echo site_url('productos/save_price/'); ?>" + $(this).data('id')
    );

});



</script>
<script>
function confirmarBorrarTodo(url){
    Swal.fire({
        title: "¿Estás seguro?",
        text: "Se eliminarán todas las órdenes.",
        icon: "error",
        showCancelButton: true,
        confirmButtonText: "Sí, borrar todo",
        cancelButtonText: "Cancelar"
    }).then((result) => {

        if(result.isConfirmed){

            Swal.fire({
                title: "¡Eliminado!",
                text: "Todas las órdenes fueron eliminadas.",
                icon: "success"
            }).then(() => {
                window.location.href = url;
            });
        }
    });
}
</script>
<script>

function confirmarEliminar(url){
    Swal.fire({
        title: "¿Estás seguro?",
        text: "Se eliminará está orden",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        confirmButtonText: "Sí, eliminar",
        cancelButtonColor: "#d33",
        cancelButtonText: "Cancelar"
    }).then((result) => {

        if(result.isConfirmed){

            Swal.fire({
                title: "¡Eliminado!",
                text: "Se eliminó correctamentela orden",
                icon: "success"
            }).then(() => {

                window.location.href = url;

            });

        }

    });
}
</script>

<?php
$toast = $this->session->flashdata('toast');
$this->session->unset_userdata('toast');

if($toast):
?>
<script>
Swal.mixin({
    toast: true,
    position: "top-end",
    showConfirmButton: false,
    timer: 2000,
    timerProgressBar: true,
    didOpen: (toast) => {
        toast.onmouseenter = Swal.stopTimer;
        toast.onmouseleave = Swal.resumeTimer;
    }
}).fire({
    icon: "success",
    title: "<?php echo $toast; ?>"
});
</script>
<?php endif; ?>
