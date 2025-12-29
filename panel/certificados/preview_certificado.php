<?php
require_once __DIR__ . '/../assets/libs/tcpdf/tcpdf.php';

// Recibir datos (por GET)
$plantilla = $_GET['plantilla'] ?? 'iestp';
$nombre    = $_GET['nombre'] ?? '';
$dni       = $_GET['dni'] ?? '';
$curso     = $_GET['curso'] ?? '';
$tipo      = $_GET['tipo'] ?? '';
$modalidad = $_GET['modalidad'] ?? '';
$creditos  = $_GET['creditos'] ?? '';
$fechaini  = $_GET['fechaini'] ?? '';
$fechafin  = $_GET['fechafin'] ?? '';
$emision   = $_GET['emision'] ?? date('Y-m-d');

// Crear PDF
$pdf = new TCPDF('L', 'mm', 'A4', true, 'UTF-8', false);
$pdf->SetCreator('Sistema AACD');
$pdf->SetAuthor('IESTP AACD');
$pdf->SetMargins(15, 15, 15);
$pdf->AddPage();

// Cargar plantilla
switch ($plantilla) {
    case 'iestp':
        require __DIR__ . '/plantillas/plantilla_1.php';
        break;

    case 'iestp_coorganizador':
        require __DIR__ . '/plantillas/plantilla_2.php';
        break;

    case 'editable':
        require __DIR__ . '/plantillas/plantilla_3.php';
        break;
}

$pdf->Output('preview.pdf', 'I'); // Mostrar en navegador
exit;
