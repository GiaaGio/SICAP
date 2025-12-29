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

$logoURL = $src['logoURL'] ?? '';

$mostrarFecha = isset($src['mostrar_fecha']) ? (int)$src['mostrar_fecha'] : 1;
$mostrarCreditos = isset($src['mostrar_creditos']) ? (int)$src['mostrar_creditos'] : 1;
$mostrarModalidad = isset($src['mostrar_modalidad']) ? (int)$src['mostrar_modalidad'] : 1;
$mostrarDuracion = isset($src['mostrar_duracion']) ? (int)$src['mostrar_duracion'] : 1;
$mostrarOrganizador = isset($src['mostrar_organizador']) ? (int)$src['mostrar_organizador'] : 1;

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Certificado Profesional</title>
    <style>
        /* Estilos generales */
        body {
            font-family: 'Times New Roman', Times, serif;
            /* Fuente más clásica y formal */
            background: #f0f0f0;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        /* Contenedor del certificado (A4 horizontal aproximado) */
        .cert {
            width: 280mm;
            height: 185mm;
            margin: 30px auto;
            padding: 40px 60px;
            background: #ffffff;
            border: 5px solid #a87d32;
            outline: 2px solid #333333;
            outline-offset: -15px;
            box-shadow: 0 0 30px rgba(0, 0, 0, 0.2);
            position: relative;
            box-sizing: border-box;
            padding-top: 5px;
        }

        /* Logo Institucional */
        .cert .logo1 {
            width: 70px;
            height: 70px;
            position: absolute;
            top: 20px;
            left: 60px;
        }

        /* Logo Coorganizador */
        .cert .logo2 {
            width: 70px;
            /* Ajustar tamaño según lo necesario */
            height: 70px;
            position: absolute;
            top: 20px;
            right: 60px;
            /* Colocar a la derecha */
        }

        /* Título principal */
        .cert h1 {
            font-size: 50px;
            letter-spacing: 5px;
            margin-bottom: 20px;
            color: #a87d32;
            /* Tono dorado/formal */
            text-align: center;
            text-transform: uppercase;
            border-bottom: 2px solid #a87d32;
            padding-bottom: 5px;
        }

        /* Texto de introducción */
        .cert p.introduction {
            text-align: center;
            font-size: 20px;
            margin: 25px 0 10px 0;
            color: #333333;
            line-height: 1.5;
            font-style: italic;
        }

        .cert p.introduction_1 {
            text-align: center;
            font-size: 20px;
            margin: 25px 0 10px 0;
            color: #333333;
            line-height: 1.5;
            font-style: italic;
            margin-top: 0%;
        }

        .cert p.introduction_2 {
            text-align: center;
            font-size: 20px;
            margin: 25px 0 10px 0;
            color: #333333;
            line-height: 1.5;
            font-style: italic;
            margin-top: 5px;
        }

        /* Nombre del participante */
        .cert h2 {
            text-align: center;
            font-size: 38px;
            margin: 10px 0 30px 0;
            color: #222222;
            font-weight: bold;
            border-bottom: 3px double #222222;
            /* Subrayado doble formal */
            display: inline-block;
            padding: 0 40px;
            line-height: 1.2;
            margin-bottom: 5px;
        }

        /* Contenedor de datos (para centrar h2) */
        .nombre-container {
            text-align: center;
        }


        /* Fila de información adicional */
        .info-row {
            display: flex;
            justify-content: space-around;
            margin-top: 20px;
            font-size: 19px;
            color: #444;
        }

        .info-row div {
            text-align: center;
            padding: 5px 15px;
            border-right: 1px solid #ddd;
        }

        .info-row div:last-child {
            border-right: none;
        }

        .info-row strong {
            color: #333;
            font-weight: bold;
        }

        /* Fecha de emisión */
        .cert p.date-emission {
            margin-top: 40px;
            text-align: right;
            /* Alinear a la derecha es común en documentos formales */
            font-size: 17px;
            color: #555;
            padding-right: 20px;
        }

        /* Firmas */
        .firmas {
            display: flex;
            justify-content: space-around;
            margin-top: 60px;
        }

        .firmas .firma {
            width: 30%;
            text-align: center;
            padding-top: 5px;
            font-size: 16px;
            color: #222;
        }

        .firmas .firma-line {
            border-top: 2px solid #333;
            margin-bottom: 5px;
        }

        .firmas .title {
            font-weight: bold;
            color: #444;
            font-size: 15px;
        }
    </style>
</head>

<body>
    <div class="cert">
        <img src="../../assets/images/logo_c.png" class="logo1" alt="Logo Institucional">


        <?php if ($plantilla == 3 && $logoURL): ?>
            <img src="<?= $logoURL ?>" class="logo2" alt="Logo Coorganizador">
        <?php endif; ?>

        <h1>CERTIFICADO</h1>

        <p class="introduction">El Instituto de Educación Superior Tecnológico Público "Andrés Avelino Cáceres Dorregaray" otorga el presente documento a:</p>
        <?php if ($mostrarOrganizador === 1): ?>
            <p class="introduction_1">
                <?= htmlspecialchars($organizador) ?>
            </p>
        <?php endif; ?>

        <div class="nombre-container">
            <h2><?= htmlspecialchars($nombre) ?></h2>
        </div>

        <p class="introduction">Por haber completado satisfactoriamente el programa de:</p>
        <p style="text-align: center; font-size: 24px; color: #a87d32; font-weight: bold; margin: 10px 0;">
            "<?= htmlspecialchars($curso) ?>"
        </p>

        <?php if ($mostrarFecha === 1): ?>
            <p class="introduction_2">
                desde <?= htmlspecialchars($fechaini) ?> al <?= htmlspecialchars($fechafin) ?>
            </p>
        <?php endif; ?>

        <div class="info-row">
            <div>
                <strong>DNI / ID:</strong><br><?= htmlspecialchars($dni) ?>
            </div>
            <div>
                <strong>TIPO DE PROGRAMA:</strong><br><?= htmlspecialchars($tipo) ?>
            </div>
            <?php if ($mostrarModalidad === 1): ?>
                <div>
                    <strong>MODALIDAD:</strong><br>
                    <?= htmlspecialchars($modalidad) ?>
                </div>
            <?php endif; ?>

            <?php if ($mostrarCreditos === 1): ?>
                <div>
                    <strong>EQUIVALENCIA:</strong><br>
                    <?= htmlspecialchars($creditos) ?> créditos
                </div>
            <?php endif; ?>
            <?php if ($mostrarDuracion === 1): ?>
                <div>
                    <strong>DURACIÓN:</strong><br>
                    <?= htmlspecialchars($duracion) ?>
                </div>
            <?php endif; ?>


        </div>

        <p class="date-emission">
            San Agustín de Cajas - Huancayo: <?= date('d/m/Y', strtotime($fecha)) ?>
        </p>

        <div class="firmas">
            <div class="firma">
                <div class="firma-line"></div>
                <div class="title">[Nombre del Director Académico]</div>
                Director Académico
            </div>

            <div class="firma">
                <div class="firma-line"></div>
                <div class="title">[Nombre del Representante Legal]</div>
                Representante Legal
            </div>
        </div>
    </div>
</body>

</html>