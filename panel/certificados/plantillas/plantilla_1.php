<?php


$src = $_POST + $_GET;

$plantilla = $src['plantilla'] ?? 1;
$nombre = $src['nombre'] ?? 'NOMBRE DEL PARTICIPANTE';
$dni = $src['dni'] ?? '00000000';
$curso = $src['curso'] ?? 'Nombre del Curso/Taller/Seminario';
$tipo = $src['tipo'] ?? 'Curso Especializado';
$modalidad = $src['modalidad'] ?? 'Presencial/Online';
$creditos = $src['creditos'] ?? '150 horas / 6 créditos';
$duracion = $src['duracion'] ?? '120 horas';
$organizador = $src['organizador'] ?? 'DPW';
$fecha = $src['fecha'] ?? date('Y-m-d');
$fechaini = $src['fechaini'] ?? date('Y-m-d');
$fechafin = $src['fechafin'] ?? date('Y-m-d');


?>

<?php
if (!empty($qrCodePath) && file_exists($qrCodePath)) {
    $qrCodeBase64 = 'data:image/png;base64,' . base64_encode(file_get_contents($qrCodePath));
} else {
    $qrCodeBase64 = '';
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <style>
        /* Configuración de página crítica para Dompdf */
        @page { size: a4 landscape; margin: 0; }
        body {
            font-family: 'Times New Roman', Times, serif;
            margin: 0;
            padding: 0;
            background-color: #ffffff;
        }

        /* Contenedor principal ajustado para evitar desbordes */
        .cert {
            width: 260mm; /* Un poco menos de 297mm para margen interno */
            height: 155mm; 
            margin: 15mm auto;
            padding: 20px 40px;
            background: #ffffff;
            border: 4px solid #a87d32;
            outline: 1px solid #333333;
            position: relative;
            box-sizing: border-box;
        }

        /* Logo posicionado de forma absoluta */
        .logo1 {
            position: absolute;
            top: 25px;
            left: 50px;
            width: 75px;
            height: auto;
        }

        /* QR posicionado de forma absoluta */
        .qr-code {
            position: absolute;
            top: 25px;
            right: 50px;
            width: 80px;
            height: 80px;
        }

        /* Tipografía y Textos */
        h1 {
            font-size: 44pt;
            letter-spacing: 4px;
            margin: 10px 0 5px 0;
            color: #a87d32;
            text-align: center;
            text-transform: uppercase;
            border-bottom: 2px solid #a87d32;
            display: block;
            width: 70%;
            margin-left: 15%;
        }

        .introduction {
            text-align: center;
            font-size: 14pt;
            margin: 15px 0 5px 0;
            color: #333333;
            font-style: italic;
        }

        .organizador {
            text-align: center;
            font-size: 13pt;
            font-weight: bold;
            margin: 0;
            color: #1a2a44;
        }

        .nombre-container {
            text-align: center;
            margin: 10px 0;
        }

        h2 {
            font-size: 32pt;
            color: #000;
            font-weight: bold;
            border-bottom: 2px double #222;
            display: inline-block;
            padding: 0 30px;
            margin: 5px 0;
        }

        .curso-text {
            text-align: center; 
            font-size: 20pt; 
            color: #a87d32; 
            font-weight: bold; 
            margin: 10px 0;
        }

        /* Tabla de Información (Sustituye a Flexbox) */
        .info-table {
            width: 100%;
            margin-top: 20px;
            border-collapse: collapse;
        }
        .info-table td {
            text-align: center;
            font-size: 10pt;
            color: #444;
            border-right: 1px solid #ddd;
            padding: 5px;
            width: 20%;
        }
        .info-table td:last-child { border-right: none; }
        .info-table strong { color: #000; display: block; font-size: 9pt; }

        /* Firmas (Sustituye a Flexbox) */
        .firmas-table {
            width: 100%;
            margin-top: 35px;
        }
        .firma-space {
            text-align: center;
            margin-top: 70px;
            width: 40%;
        }
        .firma-line {
            border-top: 1.5px solid #333;
            margin: 0 40px 5px 40px;
        }
        .firma-title {
            font-size: 10pt;
            font-weight: bold;
            color: #444;
        }

        .date-emission {
            margin-top: 20px;
            text-align: right;
            font-size: 11pt;
            color: #555;
            font-style: italic;
        }
    </style>
</head>

<body>
    <div class="cert">
        <img src="https://capacitacion.mallfers.com/assets/images/aacd.png" class="logo1" alt="Logo Institucional">

        <?php if (!empty($qrCodeBase64)): ?>
            <img src="<?= $qrCodeBase64 ?>" class="qr-code">
        <?php endif; ?>

        <h1>CERTIFICADO</h1>

        <p class="introduction">El Instituto de Educación Superior Tecnológico Público "Andrés Avelino Cáceres Dorregaray"</p>
        <p class="organizador"><?= htmlspecialchars($organizador) ?></p>
        <p class="introduction" style="margin-top: 5px;">Otorga el presente documento a:</p>

        <div class="nombre-container">
            <h2><?= htmlspecialchars($nombre) ?></h2>
        </div>

        <p class="introduction">Por haber completado satisfactoriamente el programa de:</p>
        <div class="curso-text">"<?= htmlspecialchars($curso) ?>"</div>
        
        <p class="introduction" style="margin: 0;">
            En calidad de <strong>ASISTENTE</strong> 
            <br>
            <span style="font-size: 11pt;">desde <?= htmlspecialchars($fechaini) ?> al <?= htmlspecialchars($fechafin) ?></span>
        </p>

        <table class="info-table">
            <tr>
                <td><strong>DNI / ID</strong><?= htmlspecialchars($dni) ?></td>
                <td><strong>TIPO</strong><?= htmlspecialchars($tipo) ?></td>
                <td><strong>MODALIDAD</strong><?= htmlspecialchars($modalidad) ?></td>
                <td><strong>EQUIVALENCIA</strong><?= htmlspecialchars($creditos) ?> créditos</td>
                <td><strong>DURACIÓN</strong><?= htmlspecialchars($duracion) ?></td>
            </tr>
        </table>

        <table class="firmas-table">
            <tr>
                <td class="firma-space">
                    <div class="firma-line"></div>
                    <div class="firma-title">DIRECCIÓN GENERAL</div>
                </td>
                <td width="20%"></td> <td class="firma-space">
                    <div class="firma-line"></div>
                    <div class="firma-title">SECRETARÍA ACADÉMICA</div>
                </td>
            </tr>
        </table>

        <p class="date-emission">
            Huancayo, <?= date('d/m/Y', strtotime($fecha)) ?>
        </p>
    </div>
</body>
</html>