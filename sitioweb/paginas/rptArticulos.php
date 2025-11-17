<?php

$totalProductos = 0;
//######### HACE USO DEL SERVICIO WEB QUE ESTA PUBLICADO DE MANERA LOCAL ########		 
//######### HACE USO DEL SERVICIO WEB QUE ESTA PUBLICADO DE MANERA LOCAL ########		 
$cliente = new SoapClient(null, array(
  'uri' => 'http://localhost/',
  'location' => 'http://3.234.189.156/progweb/1erseg/practica5/servicioweb/servicioweb.php',
));

//SE EJECUTA UN MÉTODO DEL SERVICIO WEB, PASANDO SUS PARAMETROS
$consulta = $cliente->vwRptArticulos();

$totalProductos = 5;	//PARA ESTE EJEMPLO SE DEJÓ FIJO MOSTRAR POR RENGLÓN 3 PRODUCTOS

?>

<html>

<head>
  <meta name="viewport"
    content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
  <link href="../bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .nombre-articulo {
      font-family: 'Poppins', 'Segoe UI', sans-serif;
      font-weight: 600;
      font-size: 1rem;
      color: #000;
      /* azul Bootstrap */
      transition: color 0.3s ease;
      text-decoration: none;
    }

    .nombre-articulo:hover {
      color: #084298;
      text-decoration: none;
      /* tono más oscuro al pasar el mouse */
    }

    .precio-articulo {
      font-family: 'Poppins', 'Segoe UI', sans-serif;
      font-weight: 500;
      font-size: 0.95rem;
      color: #198754;
      /* verde Bootstrap */
      margin-top: 0.25rem;
    }
  </style>

</head>

<body>

  <form name="frmProductos" method="POST">
    <div class="container">
      <table>
        <tr>
          <td colspan="3" style="text-align:left;"><strong>Artículos disponibles:</strong>
            <br><br><br>
          </td>

          <td colspan="3" style="text-align:right;">
            <a href='?op=bienvenida' title='Regresar al inicio'>Regresar a inicio ...</a>
            <br><br><br>
          </td>
        </tr>

        <?php
        $i = 0;

        for ($rr = 0; $rr < count($consulta); $rr++) {

          if ($i == 0)


            echo "<tr>";
          echo "<td style='text-align:center;'>";
          echo "<div class='container my-4' style='width:100%;'>";
          echo "<div class='row row-cols-5 row-cols-sm-5 row-cols-md-5 row-cols-lg-5 g-4'>";
          echo "<div class='col'>";
          echo "<div class='card h-100 text-center'>";
          echo "<a href='?op=rptarticulos'>";
          echo "<img src='./" . $consulta[$rr]['FOTO'] . "' width='70px' height='80px' style='border-radius: 10px;' />";
          echo "<br><span class='nombre-articulo'>" . $consulta[$rr]['NOMBRE'] . "</span><br>";
          echo "<p class='nombre-articulo'>$" . $consulta[$rr]['PRECIO'] . "</p>";
          echo "</a>";
          echo "</td>";
          echo "</div>";
          echo "</div>";
          // echo "</div>";
          // echo "</div>";
          $i++;


          //verifica si cierra el renglón e inicializa $i en cero
          if ($i == $totalProductos) {
            echo "</tr>";
            $i = 0;
          }

        }
        echo "</div>";
        echo "</div>";
        //fin del ciclo for
        ?>

      </table>
    </div>

  </form>
</body>

</html>