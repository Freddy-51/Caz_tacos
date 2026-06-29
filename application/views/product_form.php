<br><br>
<?php echo validation_errors(); ?>
<?php echo form_open('productos/save_producto') ?>
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col col-lg-7" >
            
            <div class="d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center">
                    <label class="me-2 mb-0"><strong>Mostrar</strong></label>
                    <select class="form-select"
                            style="width:80px;"
                            onchange="window.location='<?php echo site_url('productos/cambiar_mostrar'); ?>/'+this.value;">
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
            
            <table class="table  table-condensed table-striped">
                <thead style="background:#3A6498; color:white;">
                  <tr>
                   <th>Producto</th>
                   <th>Precio</th>
                   <th>Descripcion</th>
                  <th class="text-center">
                    <i class="bi bi-toggle-on"></i> Estado
                </th>

                <th class="text-center">
                    <i class="bi bi-gear-fill"></i> Acciones
                </th>
               </tr>
           </thead>
           <tbody>
            <pre>
                </pre>
            <?php foreach($productos as $producto) : ?>
                <tr>
                    <td><?php echo $producto['name']; ?></td>
                    <td><?php echo '$'.$producto['number']; ?></td>
                    <td><?php echo $producto['descripcion']; ?></td>
                    <?php if($producto['visible'] === 'si') :?>

                        <td class="noPrint text-center"><a href="<?php echo site_url('productos/update_visible/'.$producto['id'].'/no'); ?>" 
                            class="btn btn-warning"
                            style="width:120px; height: 40px; font-size:17px; box-shadow: 0 3px 7px rgba(0,0,0,.50);">
                            Deshabilitar</a>
                        </td>

                        <td class="noPrint text-center"><a href="<?php echo site_url('productos/update_product/'.$producto['id']); ?>" 
                            class="btn btn-primary"
                            style="width:120px; height: 40px; font-size:17px; box-shadow: 0 3px 7px rgba(0,0,0,.50);">
                            <i class="bi bi-pencil-square" style="font-size:14px"></i>
                         Modificar</a>
                            
                        </td>

                    <?php  else :?></td>
                        <td class="noPrint text-center">
                            <a href="<?php echo site_url('productos/update_visible/'.$producto['id'].'/si'); ?>"
                            class="btn btn-success"
                            style="width:120px; height:40px; font-size:17px; box-shadow: 0 3px 7px rgba(0,0,0,.50);">
                            Habilitar
                            </a>
                        </td>

                        <td class="noPrint text-center">
                            <a href="#" 
                                class="btn btn-danger"
                                style="width:120px; height: 40px; font-size:17px; box-shadow: 0 3px 7px rgba(0,0,0,.50);" 
                                onclick="confirmarEliminar('<?php echo site_url('productos/delete_product/'.$producto['id']); ?>')">
                                <i class="bi bi-trash-fill" style="font-size:14px"></i>
                                Eliminar 
                            </a>
                        </td>
                        
                        <?php endif; ?>  
                           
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
    <br><br>
    <div class="col-8">
        <label for="name" class="form-label">Nombre del Producto</label>
        <input type="text" class="form-control" name="name" id="name" required>
    </div>
    <div class="col-8">
        <label for="number" class="form-label">Precio</label>
        <input 
            type="number" 
            class="form-control"
            name="number" 
            id="number" 
            required>
    </div>
    <div class="col-8">
        <label for="description" class="form-label">Descripcion</label>
        <input type="text" class="form-control" name="description" id="description" required>
    </div> 
    <br><br><br><br>    
     <div class="row justify-content-center">
         <div class="col-auto d-flex">
            <button 
                type="submit" 
                class="btn btn-success" 
                style="width:120px; height: 50px; font-size:17px; box-shadow: 0 3px 7px rgba(0,0,0,.50);"
                name="submit"
                onclick="return validarPrecio();">
                <i class="bi bi-save-fill" style="font-size: 14px;"></i>
                Guardar
            </button>
            <button
                    type="reset"
                    class="btn btn-secondary ms-2"
                    style="width:110px; height:50px; font-size:17px; box-shadow: 0 3px 7px rgba(0,0,0,.50);"
                    name="reset"
                    id="limpiar">
                    <i class="bi bi-eraser-fill" style="font-size:14px"></i>
                    Limpiar
            </button>
        </div>
    </div>
</div>
<br>


<script>
    function validarPrecio(){
        const formulario = document.querySelector("form");

        if(!formulario.checkValidity()){
            return true;
        }

        let precio = document.getElementById('number').value;
        if(precio <= 0){
            Swal.fire({
            position: "top-end",
            icon: "warning",
            title: "El precio debe de ser mayor a 0",
            showConfirmButton: false,
            timer: 700
            });
        return false;
        }
    return true;            
    }
</script>

<script>
    document.getElementById("number").addEventListener("keydown", function(e){
        if(["e","E","+","-"].includes(e.key)){
            e.preventDefault();
        }
    });
</script>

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
        cancelButtonText: "Cancelar",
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


<!-- Alerta para habilitar o deshabilitar algun producto -->
<?php
$toast = $this->session->flashdata('toast_visible');
$this->session->unset_userdata('toast_visible');
$icon = $this->session->flashdata('toast_icon');

if($toast):
?>
<script>
Swal.mixin({
    toast: true,
    position: "top-end",
    showConfirmButton: false,
    timer: 750,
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




<!-- Alerta para mostra cuando se registro un producto exitosamente -->
<?php
$toast = $this->session->flashdata('toast_producto');
$this->session->unset_userdata('toast_producto');

if($toast):
?>
<script>
Swal.mixin({
    toast: true,
    position: "top-end",
    showConfirmButton: false,
    timer: 700,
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



<!-- Alerta para personas ya existentes -->
<?php
$mensaje = $this->session->flashdata('toast_producto_existente');
$icono   = $this->session->flashdata('toast_icon');

$this->session->unset_userdata('toast_producto_existente');
$this->session->unset_userdata('toast_icon');

if($mensaje):
?>
<script>
Swal.fire({
    position: "top-end",
    icon: "<?php echo $icono; ?>",
    title: "<?php echo $mensaje; ?>",
    showConfirmButton: false,
    timer: 700
});
</script>
<?php endif; ?>








<?= form_close() ?>
        <br>


