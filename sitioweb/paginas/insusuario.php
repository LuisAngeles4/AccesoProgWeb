<?php
// ===========================================
// INSUSUARIO.PHP
// Formulario para registrar un nuevo usuario
// ===========================================

// 1. Mostrar errores (solo desarrollo)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
ini_set('soap.wsdl_cache_enabled', 0);

// 2. Inicializar mensaje
$mensaje = "";

// 3. Si se envió el formulario...
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  // Recoger datos del formulario
  $nom = $_POST['txtNombre'] ?? '';
  $pat = $_POST['txtPaterno'] ?? '';
  $mat = $_POST['txtMaterno'] ?? '';
  $tel = $_POST['txtTelefono'] ?? '';
  $mail = $_POST['txtCorreo'] ?? '';
  $usu = $_POST['txtUsuario'] ?? '';
  $pwd = $_POST['txtPassword'] ?? '';
  $rol = $_POST['txtRol'] ?? '';

  try {
    // 4. Crear cliente SOAP
    $cliente = new SoapClient(null, [
      'uri' => 'http://localhost/',
      'location' => 'http://3.234.189.156/progweb/1erseg/practica5/servicioweb/servicioweb.php',
      'exceptions' => true,
      'trace' => 1,
    ]);

    // 5. Llamar al método del servicio web
    $datos = $cliente->sp_InsUsuario($nom, $pat, $mat, $tel, $mail, $usu, $pwd, $rol);

    // 6. Convertir a arreglo legible
    $res = json_decode(json_encode($datos), true);
    $ban = $res[0]['BAN'] ?? '0';

    // 7. Evaluar resultado
    switch ($ban) {
      case '0':
        $mensaje = "<div class='alert alert-success text-center'>✅ Usuario registrado correctamente.</div>";
        break;
      case '1':
        $mensaje = "<div class='alert alert-warning text-center'>⚠️ Ya existe un usuario con ese nombre completo.</div>";
        break;
      case '2':
        $mensaje = "<div class='alert alert-warning text-center'>⚠️ El nombre de usuario ya existe.</div>";
        break;
      case '3':
        $mensaje = "<div class='alert alert-danger text-center'>❌ El rol especificado no existe.</div>";
        break;
      default:
        $mensaje = "<div class='alert alert-danger text-center'>❌ Error inesperado al registrar usuario.</div>";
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
  <title>Registrar Usuario</title>
  <link href="../bootstrap/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-4" style="max-width: 640px;">
  <div class="card shadow-sm">
    <div class="card-body">
      <h1 class="h4 text-center mb-4">Registrar Nuevo Usuario</h1>

      <?php if (!empty($mensaje)) echo $mensaje; ?>

      <form method="POST" autocomplete="off" class="needs-validation" novalidate>
        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label">Nombre</label>
            <input type="text" name="txtNombre" class="form-control" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Apellido Paterno</label>
            <input type="text" name="txtPaterno" class="form-control" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Apellido Materno</label>
            <input type="text" name="txtMaterno" class="form-control">
          </div>
          <div class="col-md-6">
            <label class="form-label">Teléfono</label>
            <input type="text" name="txtTelefono" class="form-control">
          </div>
          <div class="col-md-12">
            <label class="form-label">Correo Electrónico</label>
            <input type="email" name="txtCorreo" class="form-control" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Usuario</label>
            <input type="text" name="txtUsuario" class="form-control" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Contraseña</label>
            <input type="password" name="txtPassword" class="form-control" required>
          </div>
          <div class="col-md-12">
            <label class="form-label">Rol (ID numérico)</label>
            <input type="number" name="txtRol" class="form-control" required placeholder="Ejemplo: 1 para ADMINISTRADOR">
          </div>
        </div>

        <div class="d-flex justify-content-center gap-2 mt-4">
          <button type="submit" class="btn btn-primary px-4">Registrar</button>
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
