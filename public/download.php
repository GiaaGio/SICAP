<?php
// download.php
if (!isset($_GET['file'])) {
    die("Archivo no especificado.");
}

$file = basename($_GET['file']); // evita rutas maliciosas

// Ruta absoluta al PDF fuera del public
$ruta = __DIR__ . "/../panel/uploads/certificados/" . $file;

if (!file_exists($ruta)) {
    die("Archivo no encontrado.");
}

// Forzar descarga
header("Content-Type: application/pdf");
header("Content-Disposition: attachment; filename=\"$file\"");
header("Content-Length: " . filesize($ruta));

readfile($ruta);
exit;
