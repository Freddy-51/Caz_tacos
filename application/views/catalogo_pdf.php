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
        <h1>CATÁLOGO DE PRODUCTOS</h1>
        <table>
            <thead>
            <tr>
                <th>Producto</th>
                <th>Precio</th>
                <th>Estado</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach($productos as $producto): ?>
            <tr>
                <td><?php echo $producto['name']; ?></td>
                <td>
                    $<?php echo number_format($producto['number'],2); ?>
                </td>
                <td>
                    <?php echo ucfirst($producto['visible']); ?>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </body>
</html>