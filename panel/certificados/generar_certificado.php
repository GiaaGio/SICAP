<?php
require_once(__DIR__ . '/../core/controller/Database.php');
require_once __DIR__ . '/../assets/libs/endroid/vendor/autoload.php';
require_once __DIR__ . '/../assets/libs/dompdf/vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;
use Endroid\QrCode\Builder\Builder;


$database = Database::getInstance();
$pdo = $database->getConnection();

function debug_post($msg = '')
{
    $logFile = __DIR__ . '/debug_post.log';
    $data = [
        'msg' => $msg,
        'time' => date('Y-m-d H:i:s'),
        'POST' => $_POST,
        'FILES' => $_FILES
    ];
    file_put_contents($logFile, print_r($data, true) . "\n-----------------\n", FILE_APPEND);
}

debug_post("Iniciando generación de certificado");

if (($_POST['action'] ?? '') === 'generar_certificado') {

    $src = $_POST;
    $plantilla  = $src['plantilla'] ?? 1;
    $nombre     = $src['nombre'] ?? 'NOMBRE DEL PARTICIPANTE';
    $dni        = $src['dni'] ?? '00000000';
    $curso      = $src['curso'] ?? 'Nombre del Curso/Taller/Seminario';
    $tipo       = $src['tipo'] ?? 'Curso Especializado';
    $modalidad  = $src['modalidad'] ?? 'Presencial/Online';
    $creditos   = $src['creditos'] ?? '150 horas / 6 créditos';
    $fecha      = $src['fecha'] ?? date('Y-m-d');
    $fechaini   = $src['fechaini'] ?? date('Y-m-d');
    $fechafin   = $src['fechafin'] ?? date('Y-m-d');
    $duracion   = $src['duracion'] ?? '120 horas';
    $organizador = $src['organizador'] ?? 'DPW';
    $inscripcionId = $src['inscripcion'] ?? 0;
    $cursoId = $src['cursoId'] ?? 0;

    // Logo
    $logoBase64 = '';
    if (!empty($_FILES['logo']['name'])) {
        $dir = __DIR__ . '/../uploads/logos/';
        if (!is_dir($dir)) mkdir($dir, 0755, true);
        $ext = strtolower(pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION));
        $logoPath = $dir . 'logo_' . time() . '.' . $ext;
        move_uploaded_file($_FILES['logo']['tmp_name'], $logoPath);
        $logoBase64 = 'data:image/' . $ext . ';base64,' . base64_encode(file_get_contents($logoPath));
    }

    $qrData = "https://capacitacion.mallfers.com/certificados/.php?id=" . $inscripcionId;

    try {
        $result = Builder::create()
            ->data($qrData)
            ->size(150)
            ->margin(10)
            ->build();

        $qrCodeBase64 = $result->getDataUri();
        debug_post("QR generado correctamente como base64");
    } catch (Exception $e) {
        debug_post("Excepción al generar QR: " . $e->getMessage());
        $qrCodeBase64 = '';
    }



    // Generar HTML de la plantilla
    ob_start();

    // Antes de incluir la plantilla
    $logoBase64 = $logoBase64 ?? '';
    $qrCodePath = $qrCodePath ?? ''; // <-- forzamos que exista, aunque esté vacío
    $nombre = $nombre ?? 'NOMBRE DEL PARTICIPANTE';
    $dni = $dni ?? '00000000';
    $curso = $curso ?? 'Nombre del Curso/Taller/Seminario';
    $tipo = $tipo ?? 'Curso Especializado';
    $modalidad = $modalidad ?? 'Presencial/Online';
    $creditos = $creditos ?? '150 horas / 6 créditos';
    $duracion = $duracion ?? '120 horas';
    $organizador = $organizador ?? 'DPW';
    $fecha = $fecha ?? date('Y-m-d');
    $fechaini = $fechaini ?? date('Y-m-d');
    $fechafin = $fechafin ?? date('Y-m-d');

    if ($plantilla == 1) {
        $plantillaVariables = [
            'qrCodePath' => $qrCodePath,
            'logoBase64' => $logoBase64,
            'nombre' => $nombre,
            'dni' => $dni,
            'curso' => $curso,
            'tipo' => $tipo,
            'modalidad' => $modalidad,
            'creditos' => $creditos,
            'duracion' => $duracion,
            'organizador' => $organizador,
            'fecha' => $fecha,
            'fechaini' => $fechaini,
            'fechafin' => $fechafin,
        ];

        extract($plantillaVariables);

        include 'plantillas/plantilla_1.php';
    } elseif ($plantilla == 2) {
        include 'plantillas/plantilla_2.php';
    } else {
        include 'plantillas/plantilla_3.php';
    }

    $html = ob_get_clean();

    if (empty($html)) {
        echo json_encode(['ok' => false, 'error' => 'HTML de la plantilla vacío']);
        exit;
    }

    // Configurar Dompdf
    $options = new Options();
    $options->set('isHtml5ParserEnabled', true);
    $options->set('isRemoteEnabled', true); // permite imágenes externas
    $dompdf = new Dompdf($options);
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'landscape');
    $dompdf->render();

    // Guardar PDF en servidor
    $pdfOutput = $dompdf->output();
    $certDir = __DIR__ . '/../uploads/certificados/';
    if (!is_dir($certDir)) mkdir($certDir, 0755, true);
    $nombreArchivo = 'certificado_' . $dni . '_' . time() . '.pdf';
    $rutaPDF = $certDir . $nombreArchivo;
    file_put_contents($rutaPDF, $pdfOutput);

    // Guardar en BD
    $stmt = $pdo->prepare("SELECT asistencia_cap FROM inscripcion WHERE id = :id LIMIT 1");
    $stmt->execute([':id' => $inscripcionId]);
    $insRow = $stmt->fetch(PDO::FETCH_ASSOC);
    $asistenciaCapId = $insRow['asistencia_cap'] ?? null;

    if ($asistenciaCapId) {
        $stmt = $pdo->prepare("UPDATE asistencia_cap SET certificado_archivo = :archivo WHERE id = :id");
        $stmt->execute([':archivo' => $nombreArchivo, ':id' => intval($asistenciaCapId)]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO asistencia_cap (certificado_archivo) VALUES (:archivo)");
        $stmt->execute([':archivo' => $nombreArchivo]);
        $asistenciaCapId = intval($pdo->lastInsertId());
        $stmt = $pdo->prepare("UPDATE inscripcion SET asistencia_cap = :asid WHERE id = :id");
        $stmt->execute([':asid' => $asistenciaCapId, ':id' => $inscripcionId]);
    }

    try {
        // Determinar qué valor usar para el curso en la URL
        $cursoParam = $cursoId ?? $curso ?? '';

        if ($error) {
            // Redirigir con error
            $redirect = "index.php?view=inscripciones&error=error";
            if (!empty($cursoParam)) $redirect .= "&curso=" . urlencode($cursoParam);
            header("Location: $redirect");
            exit;
        } else {
            $redirect = "../index.php?view=inscripciones&msg=success";
            if (!empty($cursoParam)) $redirect .= "&curso=" . urlencode($cursoParam);
            header("Location: $redirect");
            exit;
        }
    } catch (Exception $e) {
        error_log("Error en redirección: " . $e->getMessage());
        $redirect = "index.php?view=inscripciones&error=redireccion_error";
        if (!empty($cursoParam)) $redirect .= "&curso=" . urlencode($cursoParam);
        header("Location: $redirect");
        exit;
    }
}
