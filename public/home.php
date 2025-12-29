<?php
require_once "autoload_public.php";
require_once "security.php"; // <-- agregar esto


$destacado = CursoData::cursoDestacado();
$cursosDestacados = CursoData::cursosDestacados();
?>


<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!--SEO BÁSICO -->
    <title>Capacítate Aquí | IESTP Andrés Avelino Cáceres Dorregaray</title>
    <meta name="description" content="Inscríbete en cursos, seminarios y capacitaciones del IESTP Andrés Avelino Cáceres Dorregaray. Certificaciones para estudiantes, docentes y público en general.">
    <meta name="keywords" content="capacitaciones, cursos, seminarios, certificados, IESTP AACD, instituto, educación técnica, formación profesional">
    <meta name="author" content="IESTP Andrés Avelino Cáceres Dorregaray">

    <!--SEO TÉCNICO -->
    <meta name="robots" content="index, follow">
    <meta name="language" content="es">
    <meta name="distribution" content="global">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <!--ICONO -->
    <link rel="icon" href="assets/images/logo.ico">

    <!--FUENTES -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto+Mono:wght@100..700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!--CSS -->
    <link rel="stylesheet" href="assets/css/home.css">
</head>


<body>
    <?php require_once "partials/header.php"; ?>

    <section class="hero">
        <!-- VIDEO DE FONDO -->
        <video autoplay muted loop playsinline class="video-bg">
            <source src="assets/video/video.mp4" type="video/mp4">
        </video>

        <div class="overlay"></div>

        <div class="hero-content">
            <p class="pretitle animate-fade">QUIERO CAPACITARME</p>

            <h1 class="title animate-slide">
                <span class="gold">Capacítate</span> y Crece <br> con Nosotros
            </h1>

            <p class="subtitle animate-up">
                Abierto a estudiantes, docentes y público en general. Navega,
                elige la capacitación que más se adapte a ti y asegura tu lugar hoy mismo.
            </p>

            <div class="buttons">
                <a href="cursos.php" class="btn btn-gold animate-stagger">VER CURSOS DISPONIBLES ➜</a>
                <a href="https://institutocajas.edu.pe" class="btn btn-white animate-stagger">INFORMES ➜</a>
            </div>
        </div>

        <!-- TARJETAS -->
        <div class="cards-container">

            <div class="card-wrapper">
                <div class="card">
                    <div class="card-header">
                        <img src="assets/images/icon-primero.png" alt="primero">
                        <h3>01</h3>
                    </div>
                    <p class="card-title">Explora nuestros cursos</p>
                    <p class="card-text">Revisa la lista de capacitaciones vigentes.</p>
                </div>
            </div>

            <div class="card-wrapper">
                <div class="card">
                    <div class="card-header">
                        <img src="assets/images/icon-segundo.png" alt="segundo">
                        <h3>02</h3>
                    </div>
                    <p class="card-title">Regístrate e inscríbete</p>
                    <p class="card-text">Completa tu información y asegura tu participación.</p>
                </div>
            </div>

            <div class="card-wrapper">
                <div class="card">
                    <div class="card-header">
                        <img src="assets/images/icon-tercero.png" alt="tercero">
                        <h3>03</h3>
                    </div>
                    <p class="card-title">Capacítate y certifícate</p>
                    <p class="card-text">Asiste a tu capacitación y adquiere nuevos conocimientos.</p>
                </div>
            </div>

        </div>
    </section>

    <?php if ($destacado): ?>

        <section class="destacado-section">
            <div class="destacado-card">

                <!-- FOTO DEL CURSO -->
                <?php
                $foto = trim($destacado->foto_curso ?? "");

                // Validar foto corrupta o vacía
                if (
                    empty($foto) ||
                    $foto === "\r" ||
                    $foto === "\n" ||
                    $foto === "\\r"
                ) {
                    $fotoFinal = "assets/images/imagen.jpg"; // fallback
                } else {
                    // Asegurar que cargue desde /panel/uploads/cursos/...
                    $fotoFinal = "/panel/" . ltrim($foto, "/");
                }
                ?>
                <div class="destacado-img">
                    <img src="<?= $fotoFinal ?>" alt="Curso destacado">
                </div>

                <div class="destacado-content">

                    <!-- BADGE: DESTACADO / FINALIZADO -->
                    <span class="badge-destacado">
                        <?= ($destacado->estado_curso === "finalizado" ? "FINALIZADO" : "DESTACADO") ?>
                    </span>

                    <!-- Título -->
                    <h2 class="title-section">
                        <?= htmlspecialchars($destacado->nom_curso) ?>
                    </h2>

                    <!-- Fechas -->
                    <p class="fecha-section">
                        <?= date("d/m/Y", strtotime($destacado->fechini_curso)) ?>
                        AL
                        <?= date("d/m/Y", strtotime($destacado->fechfin_curso)) ?>
                    </p>

                    <!-- Descripción -->
                    <p class="descripcion-section">
                        <?php
                        $desc = trim($destacado->descripcion_curso ?? "");
                        echo $desc === "" ? "--" : nl2br(htmlspecialchars($desc));
                        ?>
                    </p>


                    <!-- Organizador -->
                    <div class="organiza-section">
                        <img src="assets/images/icon-organizador.png" alt="organizador">
                        <div>
                            <b>ORGANIZA:</b><br>
                            <?= htmlspecialchars($destacado->organizador_curso) ?>
                        </div>
                    </div>

                    <div class="acciones-section">
                        <?php
                        $fechaFin = strtotime($destacado->fechfin_curso);
                        $hoy = strtotime(date("Y-m-d"));
                        $vigente = $fechaFin >= $hoy && $destacado->estado_curso === "vigente";
                        ?>

                        <?php if ($vigente): ?>
                            <a href="<?= generarUrlCurso($destacado->id) ?>" class="btn btn-gold animate-stagger">
                                VER MÁS ➞
                            </a>

                        <?php else: ?>
                            <a href="cursos.php" class="btn btn-gold animate-stagger">
                                VER MÁS CURSOS ➞
                            </a>
                        <?php endif; ?>


                        <div class="info-section">
                            <img src="assets/images/icon-phone-white.png" alt="phone">
                            <div class="tel"><span>INFORMES </span><br>064-421149</div>
                        </div>
                    </div>

                </div>

            </div>
        </section>

    <?php else: ?>

        <!-- FALLBACK CUANDO NO HAY CURSOS -->
        <div class="no-cursos">
            <img src="assets/images/empty_cursos.png" alt="Sin capacitaciones">
            <p class="titulo">Sin Capacitaciones Disponibles</p>
            <p class="subtitulo">Esperamos pronto tener capacitaciones para ofrecerte</p>
        </div>

    <?php endif; ?>




    <section class="section-window">
        <div class="window-content">
            <div class="icon-container">
                <img src="assets/images/icon-class.png" alt="Icono de Formación">
            </div>
            <div class="text-container">
                <h2>Formamos <span class="gold">Profesionales Competentes</span> para los Retos del Mañana.</h2>
            </div>
            <a href="https://institutocajas.edu.pe" class="btn btn-white animate-stagger">INFORMES ➜</a>
        </div>
    </section>

    <section class="cursos-destacados">

        <p class="section-subtitle">NUESTROS CURSOS</p>
        <h2 class="section-title">Capacítate, con Nuestros</h2>
        <h2 class="section-title gold">Cursos Destacados</h2>
        <p class="section-description">
            Elige entre las capacitaciones más populares y comienza a aprender hoy mismo
        </p>



        <?php if (empty($cursosDestacados)): ?>

            <div class="no-cursos">
                <img src="assets/images/empty_cursos.png" alt="Sin capacitaciones">
                <p class="titulo">Sin Capacitaciones Disponibles</p>
                <p class="subtitulo">Esperamos pronto tener capacitaciones para ofrecerte</p>
            </div>

        <?php else: ?>
            <div class="cursos-grid">
                <?php foreach ($cursosDestacados as $curso): ?>
                    <div class="curso-card">
                        <?php
                        // === CALCULAR COSTO DE CADA CURSO ===
                        $rawCosto = trim($curso->costo_curso ?? "");

                        if ($rawCosto === "" || !is_numeric($rawCosto)) {
                            $costo_card = 0.00;
                        } else {
                            $costo_card = floatval($rawCosto);
                        }

                        $costo_display = ($costo_card == 0.00)
                            ? "GRATUITO"
                            : "S/ " . number_format($costo_card, 2);
                        ?>
                        <span class="curso-badge precio">
                            <?= $costo_display ?>
                        </span>

                        <img src="<?= $curso->foto_curso ? '/panel/' . $curso->foto_curso : 'assets/images/imagen.jpg' ?>"
                            class="curso-img" alt="curso">

                        <div class="curso-content">
                            <p class="curso-fecha">
                                <?= date("d/m/Y", strtotime($curso->fechini_curso)) ?>
                                AL
                                <?= date("d/m/Y", strtotime($curso->fechfin_curso)) ?>
                            </p>

                            <h3 class="curso-titulo"><?= htmlspecialchars($curso->nom_curso) ?></h3>

                            <p class="curso-texto">
                                <?php
                                $desc = trim($curso->descripcion_curso ?? "");

                                if ($desc === "" || $desc === null) {
                                    echo "--";
                                } else {
                                    echo substr(htmlspecialchars($desc), 0, 100) . "…";
                                }
                                ?>
                            </p>


                            <div class="curso-etiquetas">
                                <span class="etiqueta"><?= strtoupper($curso->modalidad_curso) ?></span>
                                <span class="etiqueta"><?= strtoupper($curso->estado_curso) ?></span>

                                <a href="<?= generarUrlCurso($curso->id) ?>" class="curso-detalles">
                                    Ver detalles →
                                </a>

                            </div>
                        </div>

                    </div>
                <?php endforeach; ?>

            <?php endif; ?>

            </div>
    </section>

    <!-- JS -->
    <script src="assets/js/home.js"></script>

</body>

<?php require_once "partials/footer.php"; ?>


</html>