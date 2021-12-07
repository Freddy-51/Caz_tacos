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
				<table class="table">
					<thead>
						<tr>
						<th scope="col">Nombre</th>
						<th scope="col">Producto</th>
						<th scope="col">Cantidad</th>
						<th scope="col">Notas</th>
						<th scope="col">Consome</th>
						<th scope="col" class="noPrint">Total</th>
						<th scope="col" class="noPrint">Pagado</th>
						<th scope="col" class="noPrint">Fecha Registro</th>
						<th scope="col" class="noPrint">Acciones</th>
						</tr>
					</thead>
					<tbody>
						<?php 
						$numTacos = 0;
						$numConsomes = 0;
						$numQuesadillas = 0;
						$numVolcanes= 0;
						$precioTaco = 13;
						$precioQuesadilla = 15;
						$precioVolcan = 14;
						$precioConsome = 6;
						$i = 1;
						foreach ($order as $order_item): ?>
							<tr>
							<th scope="row"><?php echo $i.".- ". $order_item['name']; ?></th>
							<td><?php echo $order_item['product']; ?></td>
							<td><?php echo $order_item['number']; ?></td>
							<td><?php echo $order_item['description']; ?></td>
							<td><?php echo $order_item['consome']; ?></td>
							<td class="noPrint"><?php 
									foreach ($prod as $product_item):
										if($order_item['product'] === $product_item['name'])
										{
											$total = $order_item['number'] * $product_item['number'];
										}	
									endforeach;
									echo $total + ($order_item['consome'] == 'si' ? 6 : 0);
								?></td>
							<td class="noPrint"><?php echo $order_item['paid_out']; ?></td>
							<td class="noPrint"><?php echo $order_item['fecha_registro']; ?></td>
							<td class="noPrint">
								<a href="<?php echo site_url('update_order/'.$order_item['id']); ?>" class="btn btn-primary">
									Modificar
								</a>
								<a href="<?php echo site_url('delete_order/'.$order_item['id']); ?>" class="btn btn-danger">
									Eliminar
								</a>
							</td>
							<td></td>
							</tr>
						<?php 
						$numConsomes +=  $order_item['consome'] == 'si' ? 1 : 0;
						$i++;
						endforeach; ?>
					</tbody>
				</table>
			</div>
			<div class="col col-lg-6">
				<table class="table table-bordered table-condensed table-striped">
					<thead>
						<tr>
							<th>Concepto</th>
							<th>Cantidad</th>
							<th>Precio</th>
							<th>Importe</th>
						</tr>
					</thead>
					<tbody>
						<?php 
						foreach ($prod as $product_item): ?>
						<tr>
							<td><?php echo $product_item['name']; ?></td>
							<td class="text-right"><?php $numItem = 0; 
							foreach ($order as $order_item): 
								if($product_item['name'] === $order_item['product']) 
								{$numItem += $order_item['number'];} 
							endforeach; 
							echo $numItem; ?></td>
							<td class="text-right"><?php echo '$'.$product_item['number'] ?></td>
							<td class="text-right"> <?php echo number_format($numItem * $product_item['number']) ?></td>
						</tr>
						<?php endforeach ?>
						<tr>
							<td>Consomes</td>
							<td class="text-right"><?php echo $numConsomes ?></td>
							<td class="text-right"><?php echo '$'.$precioConsome ?></td>
							<td class="text-right"> <?php echo number_format($numConsomes *  $precioConsome) ?></td>
						</tr>
					</tbody>
					<tfoot>
						<tr>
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
							echo $totalG + ($numConsomes *  $precioConsome);
							?></td>
						</tr>
					</tfoot>
				</table>
 				<div class="col col-lg-8">
                <a class="btn btn-primary" href="<?php echo site_url('delete_all'); ?>">
                    Borrar todo
                </a>
            </div>
			</div>
		</div>
	</div>
