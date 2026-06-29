<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <style>
            body{
                font-family: DejaVu Sans, sans-serif;
            }
            h1{
                text-align:center;
                color:#3A6498;
            }
            table{
                width:100%;
                border-collapse:collapse;
            }
            th{
                background:#5B8DEF;
                color:white;
                padding:10px;
                border:1px solid #ccc;
            }
            td{
                padding:8px;
                border:1px solid #ccc;
            }
            tr:nth-child(even){
                background:#F5F9FF;
            }
        </style>
    </head>

    <body>
        <h1>CATÁLOGO DE ORDENES</h1>
        <table>
            <thead>
            <tr>
                <th>Id</th>
                <th>Nombre</th>
                <th>producto</th>
                <th>Cantidad</th>
                <th>Notas</th>
                <th>Total</th>
                <th>Pagado</th>
                <th>Fecha de Registro</th>
            </tr>
            </thead>
            <tbody>
            <!-- Aqui van todos los datos de las ordenes activas -->
             <?php  foreach($ordenes as $orden):?>
              <tr>
                <td><?php echo $orden['id'] ?></td>
                <td><?php echo $orden['name'] ?></td>
                <td><?php echo $orden['product'] ?></td>
                <td><?php echo $orden['number'] ?></td>
                <td><?php echo $orden['description'] ?></td>
                <td><?php
                $total = 0;
                foreach ($productos as $producto):
                    if (strtolower($orden['product']) === strtolower($producto['name'])){
                        $total = $orden['number'] * $producto['number'];
                    }
                endforeach;
                echo $total + ($orden['consome'] == 'si' ? 6 : 0);?></td>
                <td><?php echo $orden['paid_out'] ?></td>
                <td><?php echo $orden['fecha_registro'] ?></td>
              </tr>
              <?php endforeach; ?>
            </tbody>
        </table>
    </body>
</html>