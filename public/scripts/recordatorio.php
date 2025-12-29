<?php
require_once '../autoload_public.php';
date_default_timezone_set("America/Lima");

$hoy = date("Y-m-d");

// --------------------------------------------
// 1. CURSOS QUE INICIAN HOY
// --------------------------------------------
$sqlCursos = "SELECT * FROM curso WHERE fechini_curso = ?";
$queryCursos = Executor::doit($sqlCursos, [$hoy]);
$cursosHoy = Model::many($queryCursos[0], new CursoData());

if (empty($cursosHoy)) {
    echo "No hay cursos que inician hoy.";
    exit;
}

foreach ($cursosHoy as $curso) {

    // --------------------------------------------
    // 2. INSCRITOS DEL CURSO
    // --------------------------------------------
    $sqlIns = "SELECT id FROM inscripcion WHERE curso = ?";
    $queryIns = Executor::doit($sqlIns, [$curso->id]);
    $inscritos = Model::many($queryIns[0], new InscripcionData());

    foreach ($inscritos as $inscrito) {
        $i = InscripcionData::verid($inscrito->id);
        if (!$i || empty($i->correo_ins)) continue;

        $correo = trim($i->correo_ins);
        if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) continue;

        // -------------------------
        // CORREO HTML
        // -------------------------
        $asunto = "Recordatorio: Hoy inicia la capacitación {$curso->nom_curso}";

        $mensaje = '
        <!DOCTYPE html>
        <html lang="es">
        <head>
        <meta charset="UTF-8">
        <title>Recordatorio de Capacitación</title>
        <style>
            body {
                font-family: Arial, sans-serif;
                background: #f5f7fa;
                padding: 0;
                margin: 0;
            }
            .container {
                background: #ffffff;
                margin: 20px auto;
                padding: 25px;
                max-width: 600px;
                border-radius: 10px;
                border: 1px solid #e1e1e1;
            }
            .logo {
                text-align: center;
                margin-bottom: 20px;
            }
            .logo img {
                width: 130px;
            }
            h2 {
                text-align: center;
                color: #1d3557;
                font-size: 22px;
            }
            p {
                font-size: 15px;
                line-height: 1.6;
                color: #333;
            }
            .info-box {
                background: #f1f9ff;
                border-left: 4px solid #1d3557;
                padding: 15px;
                margin: 15px 0;
                border-radius: 6px;
            }
            .footer {
                text-align: center;
                margin-top: 25px;
                font-size: 13px;
                color: #777;
            }
        </style>
        </head>
        <body>

        <div class="container">
            <div class="logo">
                <img src="https://capacitacion.mallfers.com/panel/assets/images/logo_c.png" alt="Logo IESTP AACD">
            </div>

            <h2>Recordatorio de Capacitación</h2>

            <p>Hola <strong>'.$i->noms_ins.'</strong>,</p>

            <p>Te recordamos que <strong>HOY</strong> inicia la capacitación:</p>

            <div class="info-box">
                <p><strong>📘 Curso:</strong> '.$curso->nom_curso.'</p>
                <p><strong>🕒 Hora:</strong> '.$curso->hora_curso.'</p>
                <p><strong>📍 Lugar:</strong> '.$curso->lugar_curso.'</p>
            </div>

            <p>Te esperamos y agradecemos tu participación.</p>

            <div class="footer">
                IESTP Andrés Avelino Cáceres — Formación Continua<br>
                Este es un mensaje automático, por favor no responder.
            </div>
        </div>

        </body>
        </html>
        ';

        // Headers
        $headers  = "MIME-Version: 1.0\r\n";
        $headers .= "Content-type: text/html; charset=UTF-8\r\n";
        $headers .= "From: Formación Continua AACD <formacioncontinua@aacd.edu.pe>\r\n";

        @mail($correo, $asunto, $mensaje, $headers);
    }
}

echo "Correos enviados correctamente.";
