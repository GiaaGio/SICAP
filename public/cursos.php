<?php
require_once "security.php";
require_once "autoload_public.php";

// 1. Capturar filtros
$buscar = isset($_GET['buscar']) ? trim($_GET['buscar']) : "";
$tipo = isset($_GET['tipo']) ? $_GET['tipo'] : [];
if (!is_array($tipo)) $tipo = [];
$estado = isset($_GET['estado']) ? trim($_GET['estado']) : "";

// 2. Listar tipos de curso
$tipos = TipoData::vercontenido();

// 3. Buscar cursos dinámicamente
$cursos = CursoData::buscarPublico($buscar, $tipo, $estado);

?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- SEO BÁSICO -->
    <title>Capacitaciones | IESTP Andrés Avelino Cáceres Dorregaray</title>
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

    <div class="page-container">
        <form class="search-bar-container" method="GET" action="cursos.php">

            <input type="text" name="buscar"
                value="<?= htmlspecialchars($buscar) ?>"
                placeholder="Buscar cursos..."
                class="search-input">

            <button class="search-button-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="8"></circle>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                </svg>
            </button>

            <a href="cursos.php" class="search-button">Reestablecer</a>
        </form>

        <div class="content-wrapper">
            <!-- ========== SIDEBAR CATEGORÍAS ========== -->
            <div class="sidebar-filters">
                <div class="filter-header" id="filter-header">
                    <h4>CATEGORÍAS</h4>
                    <span class="toggle-icon">+</span>
                </div>
                <form class="category-list" id="category-list" action="cursos.php" method="GET">

                    <?php foreach ($tipos as $t): ?>
                        <label>
                            <input type="checkbox"
                                name="tipo[]"
                                value="<?= $t->id ?>"
                                <?= (isset($tipo) && is_array($tipo) && in_array($t->id, $tipo)) ? "checked" : "" ?>
                                onchange="this.form.submit()">
                            <?= htmlspecialchars($t->nom_tipocurso) ?>
                        </label>
                    <?php endforeach; ?>

                    <a href="cursos.php" class="reset-button">Limpiar filtros</a>

                </form>

            </div>

            <!-- ========== GRID DE CURSOS ========== -->


            <?php if (empty($cursos)): ?>

                <div class="no-cursos">
                    <img src="assets/images/empty_cursos.png" alt="Sin cursos">
                    <p class="titulo">No se encontraron cursos</p>
                    <p class="subtitulo">Prueba con otra búsqueda o filtro</p>
                </div>

            <?php else: ?>
                <div class="cursos-grid">
                    <?php foreach ($cursos as $c): ?>

                        <?php
                        // Foto
                        $foto = trim($c->foto_curso ?? "");
                        $foto = (!empty($foto)) ? "/panel/" . ltrim($foto, "/") : "assets/images/imagen.jpg";

                        // Precio
                        $precio = ($c->costo_curso == null || $c->costo_curso == 0)
                            ? "GRATUITO"
                            : "S/ " . number_format($c->costo_curso, 2);

                        ?>

                        <div class="curso-card">

                            <span class="curso-badge precio"><?= $precio ?></span>

                            <img src="<?= $foto ?>" class="curso-img">

                            <div class="curso-content">

                                <p class="curso-fecha">
                                    <?= date("d/m/Y", strtotime($c->fechini_curso)) ?>
                                    AL
                                    <?= date("d/m/Y", strtotime($c->fechfin_curso)) ?>
                                </p>

                                <h3 class="curso-titulo">
                                    <?= htmlspecialchars($c->nom_curso) ?>
                                </h3>

                                <p class="curso-texto">
                                    <?php
                                    $desc = trim($c->descripcion_curso ?? "");
                                    echo $desc === ""
                                        ? "--"
                                        : substr(strip_tags($desc), 0, 120) . "...";
                                    ?>
                                </p>


                                <div class="curso-etiquetas">
                                    <span class="etiqueta"><?= strtoupper($c->modalidad_curso) ?></span>
                                    <span class="etiqueta"><?= strtoupper($c->estado_curso) ?></span>

                                    <a href="<?= generarUrlCurso($c->id) ?>" class="curso-detalles">Ver detalles →</a>
                                </div>

                            </div>
                        </div>

                    <?php endforeach; ?>

                <?php endif; ?>

                </div>
        </div>
    </div>
    <!-- JS -->
    <script src="assets/js/home.js"></script>

</body>

<?php require_once "partials/footer.php"; ?>


</html>