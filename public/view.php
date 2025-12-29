<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!isset($_GET['file'])) die("Archivo no especificado.");

$file = basename($_GET['file']);
$ruta = __DIR__ . "/../panel/uploads/certificados/" . $file;

if (!file_exists($ruta)) die("Archivo no encontrado.");

// Permitir que se cargue en iframe
header("X-Frame-Options: SAMEORIGIN");

// PDF headers
header("Content-Type: application/pdf");
header("Content-Disposition: inline; filename=\"$file\"");
header("Accept-Ranges: bytes");
header("Content-Length: " . filesize($ruta));

readfile($ruta);
exit;
