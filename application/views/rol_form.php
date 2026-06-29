
<br><br><br>
<?php echo validation_errors(); ?>
<?php echo form_open('rol') ?>
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col col-lg-8" >
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="d-flex align-items-center">
                        <label class="me-2 mb-0"><strong>Mostrar</strong></label>
                        <select class="form-select"
                                style="width:80px;"
                                onchange="window.location='<?php echo site_url('welcome/cambiar_mostrar_rol'); ?>/'+this.value;">
                            <option value="3" <?php echo ($mostrar==3)?'selected':''; ?>>3</option>
                            <option value="5" <?php echo ($mostrar==5)?'selected':''; ?>>5</option>
                            <option value="10" <?php echo ($mostrar==10)?'selected':''; ?>>10</option>
                            <option value="20" <?php echo ($mostrar==20)?'selected':''; ?>>20</option>
                        </select>
                    </div>
                    <div class="text-center mt-2 mb-3">
                    Mostrando <strong><?php echo $inicio; ?></strong>
                    -
                    <strong><?php echo $fin; ?></strong>
                    de
                    <strong><?php echo $total; ?></strong> registros
                </div>

                    <a href="<?php echo site_url('productos/descargar_catalogo'); ?>"
                    class="btn d-flex justify-content-center align-items-center"
                    style="background:#418CAF;
                            color:white;
                            width:200px;
                            height:50px;
                            font-size:16px;
                            box-shadow:0 3px 7px rgba(0,0,0,.70);">
                        <i class="bi bi-file-earmark-pdf-fill me-2"></i>
                        Descargar catálogo
                    </a>
                </div>
            
				<table class="table table-condensed table-striped " >
                    <thead style="background:#3A6498; color:white; height: 55px; text-align:center; font-size:20px;">
                       
						<tr>
							<th style="height:55px; vertical-align:middle; text-align:center;">Persona</th>
							<th style="height:55px; vertical-align:middle; text-align:center;">Fecha</th>
                            <th style="height:55px; vertical-align:middle; text-align:center;">Modificar</th>
                            <th style="height:55px; vertical-align:middle; text-align:center;">Eliminar</th>
						</tr>
					</thead>
                    <tbody>
                        <?php foreach($re as $re_it) :?>
                            <tr>
                                    <td><?php echo $re_it['name']; ?></td>
                                    <td><?php echo $re_it['fecha']; ?></td>
                                    <td class="noPrint text-center"><a href="<?php echo site_url('update_rol/'.$re_it['id']); ?>"
                                        class="btn btn-primary"
                                        style="width:120px; height:40px; font-size:17px; box-shadow: 0 3px 7px rgba(0,0,0,.50);">
                                        <i class="bi bi-pencil-square" style="font-size:14px"></i>
                                            Modificar
                                        </a>
                                    </td>

                                    <td class="noPrint text-center">
                                        <a href="#"
                                        class="btn btn-danger"
                                        style="width:120px; height:40px; font-size:17px; box-shadow: 0 3px 7px rgba(0,0,0,.50);"
                                        onclick="confirmarEliminar('<?php echo site_url('delete_rol/'.$re_it['id']); ?>')">
                                        <i class="bi bi-trash-fill" style="font-size:14px"></i>
                                    Eliminar</a>
                                    </td>
                            </tr>
                            <?php endforeach ?>
                        
                    </tbody>
                    
                </table>
                <br>
            </div>
            <div class="text-center mt-2">
                <?php echo $links; ?>
            </div>
            <br><br><br>

            <div class="col-5">
                <label for="name" class="form-label">Nombre de la persona</label>
                <input type="text" class="form-control" name="name" id="name" required>
            </div>          
            <div class="row justify-content-center">
                <div class="col-1">
                    <br>
                    <button 
                        type="submit" 
                        class="btn btn-success" 
                        name="submit"
                        style="width:120px; height: 50px; font-size:17px; box-shadow: 0 3px 7px rgba(0,0,0,.50);">
                        <i class="bi bi-save-fill" style="font-size: 14px;"></i>
                        Guardar
                    </button>
                </div>
        </div>
    </div>
    <br>

            
<?= form_close() ?>
<br>

<script>
function confirmarEliminar(url){
    Swal.fire({
        title: "¿Estás seguro?",
        text: "Se eliminará esta persona.",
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
                text: "Se eliminó correctamente.",
                icon: "success"
            }).then(() => {

                window.location.href = url;

            });

        }

    });
}
</script>



<!-- Alerta para agregar un rol -->
<?php
$toast = $this->session->flashdata('toast');
$this->session->unset_userdata('toast');
$icon = $this->session->flashdata('toast_icon');

if($toast):
?>
<script>
Swal.mixin({
    toast: true,
    position: "top-end",
    showConfirmButton: false,
    timer: 850,
    timerProgressBar: true,
    didOpen: (toast) => {
        toast.onmouseenter = Swal.stopTimer;
        toast.onmouseleave = Swal.resumeTimer;
    }
}).fire({
    icon: "<?php echo $icon; ?>",
    title: "<?php echo $toast; ?>"
});
</script>
<?php endif; ?>