<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
ini_set('soap.wsdl_cache_enabled', 0);

$id = $_GET['ne'] ?? null;
$mensaje = "";

if ($id) {
  try {
    $cliente = new SoapClient(null, [
      'uri' => 'http://localhost/',
      'location' => 'http://3.234.189.156/progweb/1erseg/practica5/servicioweb/servicioweb.php',
    ]);

    $res = $cliente->sp_DelUsuario($id);
    $arr = json_decode(json_encode($res), true);
    $ban = $arr[0]['BAN'] ?? '0';

    if ($ban === '1') {
      $mensaje = "<div class='alert alert-success text-center mt-3'>✅ Usuario eliminado correctamente.</div>";
    } else {
      $mensaje = "<div class='alert alert-warning text-center mt-3'>⚠️ No se pudo eliminar el usuario.</div>";
    }

  } catch (Throwable $e) {
    $mensaje = "<div class='alert alert-danger text-center mt-3'>❌ Error SOAP: " . htmlspecialchars($e->getMessage()) . "</div>";
  }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Eliminar Usuario</title>
  <link href="../bootstrap/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5 text-center">
  <div class="card shadow-sm mx-auto" style="max-width:500px;">
    <div class="card-body">
      <h1 class="h5 mb-3">Eliminar Usuario</h1>
      <?= $mensaje ?>
      <a href="?op=rptusuarios" class="btn btn-primary mt-3">Regresar</a>
    </div>
  </div>
</div>
</body>
</html>
