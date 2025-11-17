<?php
// Prueba directa de la clase sin SOAP


ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once "clsservicios.php";

$obj = new clsservicios();
$datos = $obj->vwRptUsuarios();

echo "<h2>Prueba de vwRptUsuarios()</h2>";
echo "<pre>";
print_r($datos);
echo "</pre>";


require_once "clsservicios.php";

// Instancia la clase
$obj = new clsservicios();

// Llama directamente al método
$datos = $obj->vwRptUsuarios();

// Muestra el resultado
echo "<h2>Prueba de vwRptUsuarios()</h2>";
echo "<pre>";
print_r($datos);
echo "</pre>";

// Si no muestra nada:
if (empty($datos)) {
    echo "<p style='color:red'>⚠️ No se devolvieron datos. Revisa la vista o la conexión.</p>";
} else {
    echo "<p style='color:green'>✅ Se devolvieron " . count($datos) . " registros correctamente.</p>";
}
?>
