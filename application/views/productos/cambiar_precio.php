<form action="" id="formulario_precio" method="POST">
	<div class="form-group">
		<input type="hidden" name="id" id="precio_id">

		<label for="">Nombre del Producto</label>
		<input readonly type="text" name="name" id="name_precio" class="form-control">
	</div>

	<div class="form-group">
		<label for="">Precio</label>
		<input type="number" name="number" id="number_precio" class="form-control" required autocomplete="off">
	</div>

	<div class="form-group">
		<label for="">Descripcion</label>
		<input type="text" name="description" id="description_precio" class="form-control" autocomplete="off">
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
										Guardar Modificación
								</button>
	</div>
</form>