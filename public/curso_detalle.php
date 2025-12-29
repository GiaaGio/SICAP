<?php
require_once "autoload_public.php";
require_once "security.php";  // Incluir el archivo de seguridad

// 1. Capturar los parámetros de la URL
$idCurso = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$hash = isset($_GET['hash']) ? $_GET['hash'] : "";

// 2. Verificar que el hash es válido
$hashGenerado = hash_hmac('sha256', $idCurso, SECRET_KEY);

if ($hash !== $hashGenerado) {
    header("Location: cursos.php");
    exit();  // Asegurarse de que el script se detenga después de la redirección
}

if (isset($_GET['success']) && $_GET['success'] == 1) {
    echo "<script>window.onload = function(){ document.getElementById('success-modal').classList.add('is-visible'); }</script>";
}

// 1. Validar ID
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
    header("Location: cursos.php");
    exit;
}

// 2. Obtener curso
$curso = CursoData::verid($id);

// 3. Validar existencia
if (!$curso) {
    header("Location: cursos.php?msg=notfound");
    exit;
}

// 4. Actualizar estado automáticamente
$curso = CursoData::actualizarEstadoAutomatico($curso);

// 5. Procesar foto
$foto = trim($curso->foto_curso ?? "");

if (
    empty($foto) ||
    $foto === "\r" ||
    $foto === "\n" ||
    $foto === "\\r"
) {
    $fotoFinal = "assets/images/imagen.jpg";
} else {
    $fotoFinal = "/panel/" . ltrim($foto, "/");
}

// 6. Datos auxiliares
$tipo = strtoupper($curso->nombre_tipo ?? "CURSO");
$estado = strtoupper($curso->estado_curso);
$modalidad = strtoupper($curso->modalidad_curso);
$cert = $curso->certificacion_curso ? "SÍ" : "NO";
$costo_db = floatval($curso->costo_curso ?? 0);
$costo_es_gratuito = ($costo_db == 0.00);

// Determinar el TEXTO final a mostrar:
if ($costo_es_gratuito) {
    $costo = "GRATUITO";
} else {
    $costo = "S/ " . number_format($costo_db, 2);
}

if (isset($_GET['success']) && $_GET['success'] == 1): ?>
    <script>
        window.addEventListener("DOMContentLoaded", () => {
            document.getElementById("success-modal").classList.add("is-visible");
        });
    </script>
<?php endif;

?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= htmlspecialchars($curso->nom_curso) ?> | IESTP Andrés Avelino Cáceres Dorregaray</title>

    <meta name="description" content="<?= htmlspecialchars($curso->descripcion_curso) ?>">
    <meta name="keywords" content="capacitaciones, cursos, IESTP AACD, educación técnica">
    <meta name="robots" content="index, follow">

    <link rel="icon" href="assets/images/logo.ico">
    <link rel="stylesheet" href="assets/css/home.css">
</head>

<body>
    <?php require_once "partials/header.php"; ?>

    <div class="main-content-wrapper">

        <!-- =================== CABECERA DEL CURSO =================== -->
        <section class="course-details-section">
            <div class="course-header">
                <h1>
                    <?= htmlspecialchars($curso->nom_curso) ?>
                </h1>

                <div class="course-meta-data">
                    <span class="meta-item">
                        <img src="assets/images/icon-calendar-gray.png" alt="Fecha">
                        Fecha de Inicio: <?= date("d/m/Y", strtotime($curso->fechini_curso)) ?>
                    </span>

                    <span class="meta-item">
                        <img src="assets/images/icon-calendar-gray.png" alt="Fecha">
                        Fecha de Finalización: <?= date("d/m/Y", strtotime($curso->fechfin_curso)) ?>
                    </span>

                    <span class="meta-item">
                        <img src="assets/images/icon-clock.png" alt="Horario">
                        <?= htmlspecialchars($curso->hora_curso) ?>
                    </span>
                </div>
            </div>

            <!-- =================== CUERPO DEL CURSO =================== -->
            <div class="course-body-layout">

                <!-- ======= IMAGEN Y TIPO ======= -->
                <div class="course-media">
                    <span class="badge-type"><?= htmlspecialchars($tipo) ?></span>

                    <img src="<?= $fotoFinal ?>" alt="Imagen del curso" class="course-main-image">
                </div>

                <!-- ======= INFORMACIÓN ======= -->
                <div class="course-info">

                    <p class="course-description-text">
                        <?php
                        $desc = trim($curso->descripcion_curso ?? "");
                        echo $desc === "" ? "--" : nl2br(htmlspecialchars($desc));
                        ?>
                    </p>


                    <!-- Organizador -->
                    <div class="info-item-box">
                        <img src="assets/images/icon-organizador.png" alt="organizador">
                        <div class="info-content">
                            <strong>ORGANIZA:</strong>
                            <p><?= htmlspecialchars($curso->organizador_curso) ?></p>
                        </div>
                    </div>

                    <!-- Lugar -->
                    <div class="info-item-box">
                        <img src="assets/images/icon-lugar.png" alt="Lugar">
                        <div class="info-content">
                            <strong>LUGAR:</strong>
                            <p><?= htmlspecialchars($curso->lugar_curso) ?></p>
                        </div>
                    </div>

                    <!-- Atributos -->
                    <div class="course-attributes">
                        <?php if (!empty($curso->duracion_curso)): ?>
                            <span class="attribute-tag duration">DURACIÓN: <?= $curso->duracion_curso ?></span>
                        <?php endif; ?>

                        <?php if (!empty($curso->creditos_curso)): ?>
                            <span class="attribute-tag credits">CRÉDITOS: <?= $curso->creditos_curso ?></span>
                        <?php endif; ?>
                    </div>

                    <!-- Etiquetas de estado -->
                    <div class="course-status-tags">
                        <span class="status-tag <?= $costo_es_gratuito ? 'tag-gratuito' : 'tag-pago' ?>">
                            <?= $costo ?>
                        </span>

                        <?php if ($curso->certificacion_curso): ?>
                            <span class="status-tag tag-certificacion">CERTIFICACIÓN</span>
                        <?php endif; ?>

                        <span class="status-tag tag-presencial-small"><?= $modalidad ?></span>
                        <span class="status-tag tag-vigente-small"><?= $estado ?></span>
                    </div>

                    <!-- Participación -->
                    <div class="participation-callout">
                        <h3>¿Cómo participar?</h3>

                        <?php if ($curso->estado_curso === 'vigente'): ?>
                            <p>Los interesados deben completar el formulario.</p>
                            <a href="#formulario" class="inscription-button">INSCRIBIRSE AQUÍ</a>
                        <?php else: ?>
                            <p>La capacitación ha finalizado. Puedes ver otros cursos disponibles.</p>
                            <a href="cursos.php" class="inscription-button">VER OTROS CURSOS</a>
                        <?php endif; ?>
                    </div>


                </div>
            </div>
        </section>

        <!-- =================== FORMULARIO =================== -->
        <?php if ($curso->estado_curso === 'vigente'): ?>
            <?php require "partials/formulario_inscripcion.php"; ?>
        <?php endif; ?>

    </div>

    <?php require_once "partials/footer.php"; ?>
    <script src="assets/js/home.js"></script>
</body>

</html>