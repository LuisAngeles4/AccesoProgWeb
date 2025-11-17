<?php
// -----------------------------------------
// Acceso – Consumir Servicio Web (SOAP)
// -----------------------------------------

// 1) Inicia la sesión SIEMPRE antes de cualquier salida
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

// 2) Mostrar errores en desarrollo
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
ini_set('soap.wsdl_cache_enabled', 0);

// 3) Utilidades para leer valores sin importar el formato del SOAP
/**
 * Devuelve el valor de $key dentro de un array que puede venir:
 *  - Asociativo: [ "CVE" => "123", "NOM" => "..." ]
 *  - Indexado:   [ 0 => ["CVE"=>"123"], 1 => ["NOM"=>"..."], ... ]
 * Si no existe, devuelve $default.
 */
function get_val($arr, $key, $default = '')
{
  if (!is_array($arr))
    return $default;

  // Caso asociativo directo
  if (array_key_exists($key, $arr)) {
    return $arr[$key];
  }

  // Caso indexado: busca en los subarreglos
  foreach ($arr as $item) {
    if (is_array($item) && array_key_exists($key, $item)) {
      return $item[$key];
    }
  }

  return $default;
}

$usuario = "";
$contrasena = "";
$mensaje = "";

if (!empty($_POST['txtUsuario']) && !empty($_POST['txtContrasena'])) {

  $usuario = htmlspecialchars($_POST['txtUsuario']);
  $contrasena = htmlspecialchars($_POST['txtContrasena']);

  try {
    // 4) Cliente SOAP SIN WSDL
    $client = new SoapClient(null, [
      'uri' => 'http://localhost/',
      'location' => 'http://3.234.189.156/progweb/1erseg/practica5/servicioweb/servicioweb.php',
      'exceptions' => true,
      'trace' => 1,
    ]);

    // 5) Llamada al método
    $res = $client->sp_Acceso($usuario, $contrasena);

    // 6) Normaliza respuesta a arreglo PHP
    //    (esto convierte stdClass/objetos SOAP a arrays asociativos)
    $datos = json_decode(json_encode($res), true);
    if (!is_array($datos)) {
      $datos = [];
    }

    // 7) Lee los campos con la utilidad robusta
    $ban = (string) get_val($datos, 'BAN', '0');
    $cve = get_val($datos, 'CVE', '');
    $nom = get_val($datos, 'NOM', '');
    $usu = get_val($datos, 'USU', '');
    $rol = get_val($datos, 'ROL', '');

    if ($ban === '1') {
      // 8) Guardar variables de sesión (sin condicionar a isset)
      $_SESSION['cveUsuario'] = $cve;
      $_SESSION['nomUsuario'] = $nom;
      $_SESSION['usuUsuario'] = $usu;
      $_SESSION['rolNombre'] = $rol;

      // 9) Redirección con saludo
      echo "<script>alert('Bienvenido " . addslashes($_SESSION['nomUsuario']) . "');</script>";
      echo "<script>document.location.href='inicio.php';</script>";
      exit;
    } else {
      // 10) Acceso denegado: limpiar sesión
      //     (session_start ya está arriba; aquí solo limpiamos)
      $_SESSION = [];
      if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(
          session_name(),
          '',
          time() - 42000,
          $params['path'],
          $params['domain'],
          $params['secure'],
          $params['httponly']
        );
      }
      session_destroy();

      echo "<script>alert('Acceso Denegado');</script>";
      echo "<script>document.location.href='inicio.php?op=acceso';</script>";
      exit;
    }

  } catch (Throwable $e) {
    $mensaje = "<div class='alert alert-warning text-center mb-3'>
                  Error SOAP: " . htmlspecialchars($e->getMessage()) . "
                </div>";
  }
}
?>
<!doctype html>
<html lang="es">

<head>
  <meta charset="utf-8" />
  <title>Acceso – Consumir Servicio Web</title>
  <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <meta name="viewport" content="width=device-width, initial-scale=1">
</head>

<body class="bg-light">

  <div class="container py-4" style="max-width: 540px;">
    <!-- Mensajes / resultados -->
    <?php if (!empty($mensaje))
      echo $mensaje; ?>

    <form id="frmAcceso" method="POST" autocomplete="off" class="needs-validation" novalidate>
      <div class="card shadow-sm border-0">
        <div class="card-body">
          <h1 class="h4 text-center mb-4">Consumir Servicio Web</h1>

          <div class="mb-3">
            <label class="form-label">Usuario</label>
            <input type="text" name="txtUsuario" class="form-control" placeholder="Nombre de usuario" required>
            <div class="invalid-feedback">Ingresa tu usuario.</div>
          </div>

          <div class="mb-4">
            <label class="form-label">Contraseña</label>
            <input type="password" name="txtContrasena" class="form-control" placeholder="Contraseña" required>
            <div class="invalid-feedback">Ingresa tu contraseña.</div>
          </div>

          <div class="d-flex gap-2 justify-content-center">
            <button type="submit" class="btn btn-primary px-4">Aceptar</button>
            <button type="reset" class="btn btn-secondary px-4">Cancelar</button>
          </div>
        </div>
      </div>
    </form>
  </div>

  <script>
    // Validación Bootstrap (opcional)
    (() => {
      'use strict';
      const forms = document.querySelectorAll('.needs-validation');
      Array.from(forms).forEach(form => {
        form.addEventListener('submit', event => {
          if (!form.checkValidity()) {
            event.preventDefault();
            event.stopPropagation();
          }
          form.classList.add('was-validated');
        }, false);
      });
    })();
  </script>
</body>

</html>