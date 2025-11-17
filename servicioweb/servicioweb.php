<?php
// Mostrar errores en desarrollo
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
ini_set('soap.wsdl_cache_enabled', 0);

require 'clsservicios.php';

// Debe coincidir con el namespace que usarás en el request
$soap = new SoapServer(null, ['uri' => 'http://localhost/']);

// Expone los métodos de la clase
$soap->setClass('clsservicios');

// Atender la petición SOAP
$soap->handle();
