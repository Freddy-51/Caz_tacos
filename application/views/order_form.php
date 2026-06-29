
<br><br>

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
            <div class="col-8">
                <label for="name" class="form-label">Producto </label>
                <select name="product" class="form-select" id="product" required>
                    <option disabled value= "" selected></option>
                    <?php foreach ($prod as $product): 
                        if ($product['visible'] === 'si') {?>
                            <option value="<?php echo $product['name']; ?>"><?php echo $product['name']; ?></option> 
                    <?php } endforeach ?>
                </select>
            </div>
            <div class="col-4">
                <label for="cantidad" class="form-label">Cantidad</label>
                <input type="number" class="form-control" name="number" id="number" required>
            </div>   
        </div>
        <div class="row justify-content-center">
            <div class="col-12">
                <label for="description" class="form-label">Notas</label>
                <input type="text" class="form-control" name="description" id="description" autocomplete="off" required>
            </div>
        </div>

            <div class="row justify-content-center">
                <div class="col-10">
                <label for="paid" class="form-label">Pagado</label>
                <select name="paid" class="form-select" id="paid" required>
                    <option disabled value="" selected></option>
                    <option value="si">Si</option>
                    <option value="no">No</option>
                </select>
            </div>
        </div>
        <br><br>
        <div class="row justify-content-center">
            <div class="col-auto d-flex">
                <button
                    type="submit"
                    class="btn btn-primary"
                    style="width:120px; height:50px; font-size:19px; box-shadow: 0 3px 7px rgba(0,0,0,.50);"
                    name="submit"
                    id="pedir"
                    onclick="return validarPedido();">
                    <i class="bi bi-cart-check-fill" style="font-size: 14px;"></i>
                    Pedido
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
    <br><br>
<script>
function validarPedido(){

    const formulario = document.querySelector("form");

    if(!formulario.checkValidity()){
        return true;
    }
    let precio = document.getElementById('number').value;
    if(precio <= 0){
        Swal.fire({
            position: "top-end",
            icon: "warning",
            title: "La cantidad debe ser mayor a 0",
            width: "550px",
            showConfirmButton: false,
            timer: 1100
        });
    return false;
    }
}

</script>


<!-- Alerta para actualizar ordenes exitosamente -->
<?php
$mensaje = $this->session->flashdata('toast');
$icono   = $this->session->flashdata('toast_icon');

$this->session->unset_userdata('toast');
$this->session->unset_userdata('toast_icon');

if($mensaje):
?>
<script>
Swal.mixin({
    toast: true,
    position: "top-end",
    showConfirmButton: false,
    timer: 800,
    timerProgressBar: true,
    didOpen: (toast) => {
        toast.onmouseenter = Swal.stopTimer;
        toast.onmouseleave = Swal.resumeTimer;
    }
}).fire({
    icon: "<?php echo $icono; ?>",
    title: "<?php echo $mensaje; ?>"
});
</script>
<?php endif; ?>




<?= form_close() ?>

<br>
