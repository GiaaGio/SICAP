<?php
// -------------------------------------------------------------
// DEPURACIÓN
// -------------------------------------------------------------
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$BASE = realpath(__DIR__ . "/../");

// Archivos base necesarios
require_once "$BASE/core/controller/Database.php";
require_once "$BASE/core/controller/Executor.php";
require_once "$BASE/core/controller/Model.php";

// Cargar modelos
foreach (glob("$BASE/core/app/model/*.php") as $m) {
    require_once $m;
}

// -------------------------------------------------------------
// VALIDAR PETICIÓN
// -------------------------------------------------------------
if (!isset($_POST["tipoReporte"])) {
    die("Acceso no válido.");
}

$tipo = $_POST["tipoReporte"];
$logo = "https://capacitacion.mallfers.com/panel/assets/images/logo_c.png";

// -------------------------------------------------------------
// DOMPDF
// -------------------------------------------------------------
require_once __DIR__ . '/../assets/libs/dompdf/autoload.inc.php';

use Dompdf\Dompdf;
use Dompdf\Options;

$options = new Options();
$options->set("isRemoteEnabled", true);

$dompdf = new Dompdf($options);


// -------------------------------------------------------------
// HTML BASE DE CABECERA
// -------------------------------------------------------------

$header = '
<div class="header">
    <table class="header-table" style="width:100%; border-collapse:collapse; border:1px solid #444;">
        <tr>
            <td width="120" style="text-align:center; vertical-align:middle; padding:5px;">
                <img src="' . $logo . '" style="width:85px; display:block; margin:0 auto;">
            </td>
            <td style="padding:8px; font-size:12px; line-height:1.4;">
                <strong>IESTP Andrés Avelino Cáceres Dorregaray</strong><br>
                Área de Formación Continua<br>
                Dirección: KM 8.9 San Agustín de Cajas<br>
                Tel: (064) 421149<br>
                <strong>Generado:</strong> ' . date("d/m/Y H:i") . '
            </td>
        </tr>
    </table>
</div>
';

// -------------------------------------------------------------
// 1) RECAUDACIÓN
// -------------------------------------------------------------
if ($tipo === "recaudacion") {

    $modalidad         = $_POST["modalidad"] ?? "";
    $estado            = $_POST["estado"] ?? "";
    $tipoCurso         = $_POST["tipoCurso"] ?? "";
    $cursoSeleccionado = $_POST["curso_id"] ?? "";

    // Llamada con curso incluido
    $reporte = CursoData::reporteRecaudacion(
        $modalidad,
        $estado,
        $tipoCurso,
        $cursoSeleccionado
    );

    if (empty($reporte)) {
        die("No hay resultados para el reporte de recaudación.");
    }

    // Determinar nombre del curso filtrado
    $nombreCurso = "Todos";
    if (!empty($cursoSeleccionado)) {
        $cursoInfo = CursoData::verid($cursoSeleccionado);
        if ($cursoInfo) {
            $nombreCurso = $cursoInfo->nom_curso;
        }
    }

    $html = '
    <html><head>
    <meta charset="utf-8">
    <style>
    body { font-family: DejaVu Sans, Arial; font-size:12px; margin:20px; }
    table { width:100%; border-collapse:collapse; font-size:10px; }
    th, td { border:1px solid #444; padding:6px; }
    th { background:#1b1b3a; color:white; text-align:center; }
    tbody tr:nth-child(even) { background:#f2f2f2; }
    .filtros { margin:12px 0; font-size:12px; }
    .filtros strong { color:#1b1b3a; }
    </style>
    </head><body>

    ' . $header . '

    <div class="title-box"
        style="margin-top:12px; padding:8px 0;
        border-top:2px solid #1b1b3a; border-bottom:2px solid #1b1b3a;
        text-align:center;">
        <h1 style="margin:0; font-size:18px;">Reporte de Recaudación por Capacitación</h1>
    </div>

    <div class="filtros">
        <p><strong>Modalidad:</strong> ' . ($modalidad ? ucfirst($modalidad) : "Todas") . '</p>
        <p><strong>Estado:</strong> ' . ($estado ? ucfirst($estado) : "Todos") . '</p>
        <p><strong>Tipo:</strong> ' . ($tipoCurso ? TipoData::verid($tipoCurso)->nom_tipocurso : "Todos") . '</p>
        <p><strong>Curso:</strong> ' . $nombreCurso . '</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Organizador</th>
                <th>Hora</th>
                <th>Estado</th>
                <th>Tipo</th>
                <th>Modalidad</th>
                <th>Inicio</th>
                <th>Fin</th>
                <th>Costo</th>
                <th>Total Recaudado</th>
            </tr>
        </thead>
        <tbody>';

    foreach ($reporte as $r) {

        $costoCurso = floatval($r['costo_curso']);
        $costoMostrar = $costoCurso == 0 ? "Gratuito" : "S/ " . number_format($costoCurso, 2);

        $totalMostrar = $costoCurso == 0
            ? "Gratuito"
            : "S/ " . number_format($r['total_recaudacion'], 2);

        $html .= "
            <tr>
                <td>{$r['id']}</td>
                <td>{$r['nom_curso']}</td>
                <td>{$r['organizador_curso']}</td>
                <td>{$r['hora_curso']}</td>
                <td>{$r['estado_curso']}</td>
                <td>{$r['tipo']}</td>
                <td>" . ucfirst($r['modalidad_curso']) . "</td>
                <td>" . date("d/m/Y", strtotime($r['fechini_curso'])) . "</td>
                <td>" . date("d/m/Y", strtotime($r['fechfin_curso'])) . "</td>
                <td>{$costoMostrar}</td>
                <td>{$totalMostrar}</td>
            </tr>";
    }

    $html .= '</tbody></table></body></html>';

    $dompdf->loadHtml($html);
    $dompdf->setPaper("A4", "landscape");
    $dompdf->render();
    $dompdf->stream("reporte_recaudacion.pdf", ["Attachment" => false]);
    exit;
}


// -------------------------------------------------------------
// 2) INSCRITOS
// -------------------------------------------------------------
if ($tipo === "inscritos") {

    $curso_id = intval($_POST["curso_id"]);

    if ($curso_id <= 0) die("Curso inválido.");

    $curso = CursoData::verid($curso_id);

    $res = InscripcionData::reporteInscritos($curso_id);
    $inscritos = $res instanceof PDOStatement ? $res->fetchAll(PDO::FETCH_ASSOC) : [];

    if (empty($inscritos)) die("No se encontraron inscritos.");

    $html = '
    <html><head>
    <meta charset="utf-8">
    <style>
    body { font-family: DejaVu Sans, Arial; font-size:12px; margin:20px; }
    table { width:100%; border-collapse:collapse; font-size:10px; }
    th, td { border:1px solid #444; padding:6px; }
    th { background:#1b1b3a; color:white; text-align:center; }
    tbody tr:nth-child(even) { background:#f2f2f2; }
    </style>
    </head><body>
    ' . $header . '

    <div class="title-box" style="margin-top:12px; padding:8px 0; border-top:2px solid #1b1b3a; border-bottom:2px solid #1b1b3a; text-align:center;">
        <h1 style="margin:0; font-size:18px;">Reporte de Inscritos - ' . htmlspecialchars($curso->nom_curso) . '</h1>
    </div>

    <table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Apellido P.</th>
            <th>Apellido M.</th>
            <th>Nombres</th>
            <th>DNI</th>
            <th>Teléfono</th>
            <th>Correo</th>
            <th>Institución</th>
            <th>Lugar</th>
            <th>Pago</th>
            <th>Asistencia</th>
        </tr>
    </thead>
    <tbody>';

    foreach ($inscritos as $r) {
        // Asistencia
        $asis = $r["asistencia"] == 1 ? "Positivo" : ($r["asistencia"] == 0 ? "Negativo" : "No marcado");

        // PAGO
        $pagoRaw = $r['estado_pago']; // VALOR REAL DE LA BD

        if ($pagoRaw === 'confirmado') {

            $cursoInfo = CursoData::verid($curso_id);
            $costo = floatval($cursoInfo->costo_curso ?? 0);
            $pagoDisplay = $costo == 0 ? "Gratuito" : "S/ " . number_format($costo, 2);
        } elseif ($pagoRaw === "" || $pagoRaw === "porconfirmar") {

            $pagoDisplay = "Sin confirmar";
        } elseif (is_null($pagoRaw)) {

            $pagoDisplay = "Sin registro";
        } else {

            $pagoDisplay = "Sin registro";
        }

        $id    = htmlspecialchars((string)$r['id']);
        $ap    = htmlspecialchars((string)$r['apaterno_ins']);
        $am    = htmlspecialchars((string)$r['amaterno_ins']);
        $noms  = htmlspecialchars((string)$r['noms_ins']);
        $dni   = htmlspecialchars((string)$r['dni_ins']);
        $tel   = htmlspecialchars((string)$r['telefono_ins']);
        $corr  = htmlspecialchars((string)$r['correo_ins']);
        $inst  = htmlspecialchars((string)$r['institucion_ins']);
        $lug   = htmlspecialchars((string)$r['lugar_ins']);
        $pagoEsc = htmlspecialchars((string)$pagoDisplay);
        $asisEsc = htmlspecialchars((string)$asis);


        $html .= "
        <tr>
            <td>{$id}</td>
            <td>{$ap}</td>
            <td>{$am}</td>
            <td>{$noms}</td>
            <td>{$dni}</td>
            <td>{$tel}</td>
            <td>{$corr}</td>
            <td>{$inst}</td>
            <td>{$lug}</td>
            <td>{$pagoEsc}</td>
            <td>{$asisEsc}</td>
        </tr>";
    }


    $html .= '</tbody></table></body></html>';

    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'landscape');
    $dompdf->render();
    $dompdf->stream("reporte_inscritos.pdf", ["Attachment" => false]);
    exit;
}
