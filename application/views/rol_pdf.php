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
    <h1>PERSONAS</h1>
    <table>
      <thead>
      <tr>
          <th>Id</th>
          <th>Nombre</th>
          <th>Fecha</th>
      </tr>
      </thead>

      <tbody>
        <?php foreach($re as $re_it) :?>
          <tr>
              <td><?php echo $re_it['id']; ?></td>
              <td><?php echo $re_it['name']; ?></td>
              <td><?php echo $re_it['fecha']; ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </body>
</html>