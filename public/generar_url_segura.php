<?php
define('SECRET_KEY', 'MI_CLAVE_SECRETA_ALEATORIA_123!');

$dni = $_GET['dni'] ?? '';
if (!preg_match('/^[0-9]{8}$/', $dni)) {
    die("DNI inválido.");
}

$hash = hash_hmac('sha256', $dni, SECRET_KEY);

// Redirige a certificado_detalle.php con hash
header("Location: certificado_detalle.php?dni=$dni&hash=$hash");
exit;
