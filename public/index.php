<?php
$debug = true;

if ($debug) {
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
} else {
    error_reporting(0);
}

// ✔ Cargar autoload
require_once __DIR__ . '/autoload_public.php';

// --------------------------------------
// ✔ SISTEMA DE RUTEO DEL SITIO PÚBLICO
// --------------------------------------

$pagina = $_GET["p"] ?? "home";

// páginas válidas del sitio
$paginas_validas = [
    "home",
    "cursos",
    "curso_detalle",
    "certificados",
    "certificado_detalle"
];

// Si la página NO existe → cargar página 404
if (!in_array($pagina, $paginas_validas)) {
    include __DIR__ . "/404.php";  // ← FALTA ESTA BARRA
    exit;
}

// ✔ Cargar la página solicitada dinámicamente
include __DIR__ . "/{$pagina}.php";
exit;
?>
