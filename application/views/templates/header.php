<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="http://ajax.googleapis.com/ajax/libs/jquery/1.7.1/jquery.min.js" type="text/javascript"></script>
    <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-wEmeIV1mKuiNpC+IOBjI7aAzPcEZeedi5yW5f2yOq55WWLwNGmvvx4Um1vskeMj0" crossorigin="anonymous"> -->
    <link rel="icon" href="<?=base_url()?>/187499.svg" type="image/icon">

        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
        
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js" integrity="sha384-9/reFTGAW83EW2RDu2S0VKaIzap3H66lZH81PoYlFhbGU+6BZp6G7niu735Sk7lN" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js" integrity="sha384-+sLIOodYLS7CIrQpBjl+C7nPvqq+FbNUBDunl/OZv93DB7Ln/533i8e/mZXLi/P+" crossorigin="anonymous"></script>

    <title>Solicitud de tacos</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
.table{
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.7);
    border-radius: 5px;
    overflow: hidden;
}

.table tbody tr{
    transition: background-color .2s ease;
}

.table tbody tr:hover{
    background-color:#D6E8FF;
}
html, body{
    height:100%;
    margin:0;
}

body{
    min-height:100vh;
    display:flex;
    flex-direction:column;
}

.contenido{
    flex:1;
}
thead th{
    vertical-align: middle;
}
</style>

</head>
<body>
    <?php
$controlador = $this->router->fetch_class();
$metodo = $this->router->fetch_method();
?>
<<nav class="navbar navbar-dark fixed-top" style="background:#232F72; padding:0; z-index:1030;">
    <div class="container-fluid">
        <a href="<?php echo base_url(); ?>"
           class="navbar-brand mb-0 h1"
           style="<?php echo ($controlador=='welcome' && $metodo=='index') ? 'background:#418CAF;' : ''; ?>
                  flex:1;
                  text-align:center;
                  padding:17px 0;
                  margin:0;">
            Solicitud de tacos
        </a>

        <a href="<?php echo base_url('index.php/welcome/tacos'); ?>"
           class="navbar-brand mb-0 h2"
           style="<?php echo ($controlador=='welcome' && $metodo=='tacos') ? 'background:#418CAF;' : ''; ?>
                  flex:1;
                  text-align:center;
                  padding:17px 0;
                  margin:0;">
            Ordenes
        </a>

        <a href="<?php echo site_url('productos'); ?>"
           class="navbar-brand mb-0 h3"
           style="<?php echo ($controlador=='productos') ? 'background:#418CAF;' : ''; ?>
                  flex:1;
                  text-align:center;
                  padding:17px 0;
                  margin:0;">
            Productos
        </a>

        <a href="<?php echo site_url('welcome/rol'); ?>"
           class="navbar-brand mb-0 h3"
           style="<?php echo ($controlador=='welcome' && $metodo=='rol') ? 'background:#418CAF;' : ''; ?>
                  flex:1;
                  text-align:center;
                  padding:17px 0;
                  margin:0;">
            Rol
        </a>

    </div>
</nav>
<div class="contenido">