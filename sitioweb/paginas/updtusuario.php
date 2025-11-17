<?php
// ===========================================
// UPDTUSUARIO.PHP
// Formulario para actualizar usuario existente
// ===========================================

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
ini_set('soap.wsdl_cache_enabled', 0);

$mensaje = "";
$id = $_GET['ne'] ?? null;
$usuario = [];

try {
  if ($id) {
    $cliente = new SoapClient(null, [
      'uri' => 'http://localhost/',
      'location' => 'http://3.234.189.156/progweb/1erseg/practica5/servicioweb/servicioweb.php',
    ]);
    // Cargar los datos del usuario
    $usuario = $cliente->vwUsuarioXId($id);
    $usuario = json_decode(json_encode($usuario), true); // normaliza stdClass → array
  }
} catch (Throwable $e) {
  $mensaje = "<div class='alert alert-danger text-center'>❌ Error al obtener datos del usuario: " . htmlspecialchars($e->getMessage()) . "</div>";
}

// Procesar actualización al enviar
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nom = $_POST['txtNombre'] ?? '';
  $pat = $_POST['txtPaterno'] ?? '';
  $mat = $_POST['txtMaterno'] ?? '';
  $tel = $_POST['txtTelefono'] ?? '';
  $mail = $_POST['txtCorreo'] ?? '';
  $usu = $_POST['txtUsuario'] ?? '';
  $pwd = $_POST['txtPassword'] ?? '';
  $rol = $_POST['txtRol'] ?? '';

  try {
    $cliente = new SoapClient(null, [
      'uri' => 'http://localhost/',
      'location' => 'http://localhost/progweb/1erseg/practica5/servicioweb/servicioweb.php',
    ]);

    $res = $cliente->sp_UpdUsuario($id, $nom, $pat, $mat, $tel, $mail, $usu, $pwd, $rol);
    $arr = json_decode(json_encode($res), true);
    $ban = $arr[0]['BAN'] ?? '0';

    if ($ban === '1') {
      $mensaje = "<div class='alert alert-success text-center'>✅ Usuario actualizado correctamente.</div>";
    } else {
      $mensaje = "<div class='alert alert-warning text-center'>⚠️ No se pudo actualizar el usuario.</div>";
    }

  } catch (Throwable $e) {
    $mensaje = "<div class='alert alert-danger text-center'>❌ Error SOAP: " . htmlspecialchars($e->getMessage()) . "</div>";
  }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Actualizar Usuario</title>
  <link href="../bootstrap/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4" style="max-width:640px;">
  <div class="card shadow-sm">
    <div class="card-body">
      <h1 class="h4 text-center mb-4">Editar Usuario</h1>
      <?php if ($mensaje) echo $mensaje; ?>

      <form method="POST" autocomplete="off" class="needs-validation" novalidate>
        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label">Nombre</label>
            <input type="text" name="txtNombre" value="<?= htmlspecialchars($usuario['NOMBRE'] ?? '') ?>" class="form-control" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Apellido Paterno</label>
            <input type="text" name="txtPaterno" value="<?= htmlspecialchars($usuario['APELLIDO_PATERNO'] ?? '') ?>" class="form-control" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Apellido Materno</label>
            <input type="text" name="txtMaterno" value="<?= htmlspecialchars($usuario['APELLIDO_MATERNO'] ?? '') ?>" class="form-control">
          </div>
          <div class="col-md-6">
            <label class="form-label">Teléfono</label>
            <input type="text" name="txtTelefono" value="<?= htmlspecialchars($usuario['TELEFONO'] ?? '') ?>" class="form-control">
          </div>
          <div class="col-md-12">
            <label class="form-label">Correo Electrónico</label>
            <input type="email" name="txtCorreo" value="<?= htmlspecialchars($usuario['EMAIL'] ?? '') ?>" class="form-control" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Usuario</label>
            <input type="text" name="txtUsuario" value="<?= htmlspecialchars($usuario['USUARIO'] ?? '') ?>" class="form-control" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Contraseña</label>
            <input type="password" name="txtPassword" value="<?= htmlspecialchars($usuario['PASSWORD'] ?? '') ?>" class="form-control" required>
          </div>
          <div class="col-md-12">
            <label class="form-label">Rol (ID numérico)</label>
            <input type="number" name="txtRol" value="<?= htmlspecialchars($usuario['ROL_CVE_ROL'] ?? '') ?>" class="form-control" required>
          </div>
        </div>

        <div class="d-flex justify-content-center gap-2 mt-4">
          <button type="submit" class="btn btn-primary px-4">Actualizar</button>
          <a href="?op=rptusuarios" class="btn btn-secondary px-4">Cancelar</a>
        </div>
      </form>
    </div>
  </div>
</div>

<script src="../bootstrap/js/bootstrap.bundle.min.js"></script>
<script>
(() => {
  'use strict'
  const forms = document.querySelectorAll('.needs-validation')
  Array.from(forms).forEach(form => {
    form.addEventListener('submit', event => {
      if (!form.checkValidity()) {
        event.preventDefault()
        event.stopPropagation()
      }
      form.classList.add('was-validated')
    }, false)
  })
})()
</script>
</body>
</html>
