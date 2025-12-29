<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$plantilla = $_GET['plantilla'] ?? '1';

$nombre     = $_GET['nombre'] ?? '';
$dni        = $_GET['dni'] ?? '';
$curso      = $_GET['curso'] ?? '';
$tipo       = $_GET['tipo'] ?? '';
$modalidad  = $_GET['modalidad'] ?? '';
$creditos   = $_GET['creditos'] ?? '';
$duracion  = $_GET['duracion'] ?? '';
$organizador  = $_GET['organizador'] ?? '';
$fecha      = $_GET['fecha'] ?? '';
$fechafin      = $_GET['fechafin'] ?? '';
$fechaini     = $_GET['fechaini'] ?? '';
?>
<!DOCTYPE html>
<html>
<body>

<?php if ($plantilla == '1'): ?>
    <?php include __DIR__ . '/plantillas/plantilla_1.php'; ?>

<?php elseif ($plantilla == '2'): ?>
    <?php include __DIR__ . '/plantillas/plantilla_2.php'; ?>

<?php elseif ($plantilla == '3'): ?>
    <?php include __DIR__ . '/plantillas/plantilla_3.php'; ?>
<?php endif; ?>

</body>
</html>
