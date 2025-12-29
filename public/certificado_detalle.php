<?php
define('SECRET_KEY', 'MI_CLAVE_SECRETA_ALEATORIA_123!');

$dni = $_GET['dni'] ?? '';
$hash = $_GET['hash'] ?? '';

if (hash_hmac('sha256', $dni, SECRET_KEY) !== $hash) {
    header("Location: certificados.php?error=1");
}

require_once __DIR__ . "/action/resultados-certificados.php";

$nombre_completo = "";
if (!empty($results)) {
    $nombre_completo = $results[0]['noms_ins'] . " " .
        $results[0]['apaterno_ins'] . " " .
        $results[0]['amaterno_ins'];
}

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- SEO BÁSICO -->
    <title>Certificados | IESTP Andrés Avelino Cáceres Dorregaray</title>
    <meta name="description" content="Inscríbete en cursos, seminarios y capacitaciones del IESTP Andrés Avelino Cáceres Dorregaray. Certificaciones para estudiantes, docentes y público en general.">
    <meta name="keywords" content="capacitaciones, cursos, seminarios, certificados, IESTP AACD, instituto, educación técnica, formación profesional">
    <meta name="author" content="IESTP Andrés Avelino Cáceres Dorregaray">

    <!-- SEO TÉCNICO -->
    <meta name="robots" content="index, follow">
    <meta name="language" content="es">
    <meta name="distribution" content="global">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <!-- ICONO -->
    <link rel="icon" href="assets/images/logo.ico">

    <!-- FUENTES -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto+Mono:wght@100..700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" href="assets/css/home.css">
</head>


<body>
    <?php require_once "partials/header.php"; ?>
    <?php require_once "partials/banner.php"; ?>

    <section class="results-section">
        <div class="container">
            <header class="recognition-header">
                <h1 class="user-name">
                    <?= $nombre_completo !== "" ? $nombre_completo : "No se encontraron datos" ?>
                </h1>

                <?php if (!empty($results)) : ?>
                    <p class="recognition-text">Reconocimiento a la formación y esfuerzo demostrado</p>
                <?php else: ?>
                    <p class="recognition-text">No se encontraron certificados para este DNI.</p>
                <?php endif; ?>
            </header>


            <div class="certificates-list">

                <?php if (!empty($results)) : ?>
                    <?php foreach ($results as $row): ?>

                        <div class="certificate-item">
                            <div class="info-content">
                                <h2 class="course-title"><?= $row['nom_curso'] ?></h2>

                                <p class="course-dates">
                                    <?= date("d/m/Y", strtotime($row['fechini_curso'])) ?>
                                    AL
                                    <?= date("d/m/Y", strtotime($row['fechfin_curso'])) ?>
                                </p>
                            </div>

                            <div class="actions">

                                <!-- Botón Ver PDF que abre modal -->
                                <button class="view-button"
                                    data-file="<?= htmlspecialchars($row['certificado_archivo']) ?>">
                                    <img src="assets/images/icon-eye.png" alt="Ver" class="icon">
                                </button>

                                <!-- Botón Descargar PDF -->
                                <a class="download-button"
                                    href="download.php?file=<?= urlencode($row['certificado_archivo']) ?>">
                                    Descargar
                                    <img src="assets/images/icon-download.png" alt="Descargar" class="icon">
                                </a>

                            </div>
                        </div>

                    <?php endforeach; ?>

                <?php else: ?>
                   <p style="color: black;">No se encontraron certificados.</p>
                <?php endif; ?>

            </div>

        </div>
    </section>
    <!-- JS -->
    <script src="assets/js/home.js"></script>
    <!-- Modal PDF -->
    <div id="pdfModal" class="pdf-modal">
        <div class="pdf-modal-content">
            <span class="pdf-close">&times;</span>
            <iframe id="pdfFrame" src="" frameborder="0"></iframe>
        </div>
    </div>

</body>

<?php require_once "partials/footer.php"; ?>


</html>