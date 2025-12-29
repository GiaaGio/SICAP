<!-- Agrega estas clases a tu HTML existente -->

<link rel="stylesheet" href="assets/css/reportes.css?v=2">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

<!-- Agrega esta clase al section principal -->
<section class="reportes-section">
    <h2 class="no-print">Reportes</h2>
    <p class="subtitulo no-print">Complete todos los campos para registrar un nuevo usuario del sistema</p>

    <?php
    $tipos = TipoData::vercontenido();
    $cursosTodos = CursoData::vercontenido();

    $reporteRecaudacion = [];
    $reporteInscritos = [];


    $tipoReporteSeleccionado = $_POST["tipoReporte"] ?? "";
    $modalidadSeleccionada   = $_POST["modalidad"] ?? "";
    $estadoSeleccionado      = $_POST["estado"] ?? "";
    $tipoCursoSeleccionado   = $_POST["tipoCurso"] ?? "";
    $cursoSeleccionado       = $_POST["curso_id"] ?? "";

    if (isset($_POST["generar"])) {

        if ($tipoReporteSeleccionado == "recaudacion") {

            $reporteRecaudacion = CursoData::reporteRecaudacion(
                $modalidadSeleccionada,
                $estadoSeleccionado,
                $tipoCursoSeleccionado,
                $cursoSeleccionado
            );
        }

        if ($tipoReporteSeleccionado == "inscritos") {

            if ($cursoSeleccionado != "") {
                $reporteInscritos = InscripcionData::reporteInscritos($cursoSeleccionado);
            }
        }
    }

    if (isset($_POST["exportar_pdf"])) {
        include "reporte_pdf.php";
        exit;
    }

    ?>

    <!-- Agrega esta clase al form -->
    <form method="POST" class="no-print">

        <section class="seleccion-reporte">
            <h3>Seleccione el tipo de reporte</h3>
            <div class="reporte-controls">
                <div class="select-reporte">
                    <select id="tipoReporte" name="tipoReporte">
                        <option value="">Tipo de reporte</option>

                        <option value="recaudacion"
                            <?= $tipoReporteSeleccionado == "recaudacion" ? "selected" : "" ?>>
                            Reporte de recaudación por capacitación
                        </option>

                        <option value="inscritos"
                            <?= $tipoReporteSeleccionado == "inscritos" ? "selected" : "" ?>>
                            Reporte de inscritos por capacitación
                        </option>
                    </select>
                </div>


            </div>
        </section>

        <!-- FILTROS -->
        <div class="filtros no-print">

            <div class="filtro-item" id="filtroModalidad">
                <i class="fa-solid fa-filter"></i>
                <select name="modalidad" class="custom-select">
                    <option value="">Modalidad</option>
                    <option value="presencial" <?= $modalidadSeleccionada == "presencial" ? "selected" : "" ?>>Presencial</option>
                    <option value="virtual" <?= $modalidadSeleccionada == "virtual" ? "selected" : "" ?>>Virtual</option>
                </select>

            </div>

            <div class="filtro-item" id="filtroEstado">
                <i class="fa-solid fa-filter"></i>
                <select name="estado" class="custom-select">
                    <option value="">Estado</option>
                    <option value="vigente" <?= $estadoSeleccionado == "vigente" ? "selected" : "" ?>>Vigente</option>
                    <option value="finalizado" <?= $estadoSeleccionado == "finalizado" ? "selected" : "" ?>>Finalizado</option>
                </select>

            </div>

            <div class="filtro-item" id="filtroTipo">
                <i class="fa-solid fa-filter"></i>
                <select name="tipoCurso" class="custom-select">
                    <option value="">Tipo</option>
                    <?php foreach ($tipos as $t): ?>
                        <option value="<?= $t->id ?>"
                            <?= $tipoCursoSeleccionado == $t->id ? "selected" : "" ?>>
                            <?= $t->nom_tipocurso ?>
                        </option>
                    <?php endforeach; ?>
                </select>

            </div>

            <div class="filtro-item" id="filtroCurso">
                <i class="fa-solid fa-filter"></i>
                <select name="curso_id" class="custom-select">
                    <option value="">Cursos</option>
                    <?php foreach ($cursosTodos as $c): ?>
                        <option value="<?= $c->id ?>"
                            <?= $cursoSeleccionado == $c->id ? "selected" : "" ?>>
                            <?= $c->nom_curso ?>
                        </option>
                    <?php endforeach; ?>
                </select>

            </div>
            <button class="btn-generar" name="generar" value="1">Generar</button>
        </div>

    </form>

    <!-- Tabla - ESTO SÍ se imprimirá -->
    <?php if ($tipoReporteSeleccionado == "recaudacion"): ?>
        <!-- Agrega el encabezado de impresión -->
        <div class="header-left print-only">
            <h2>Reporte de Recaudación por Capacitación</h2>
            <div class="print-info">
                <p><strong>Generado:</strong> <?= date('d/m/Y H:i') ?></p>

                <p><strong>Modalidad:</strong>
                    <?= $modalidadSeleccionada ? ucfirst($modalidadSeleccionada) : 'Todas' ?>
                </p>

                <p><strong>Estado:</strong>
                    <?= $estadoSeleccionado ? ucfirst($estadoSeleccionado) : 'Todos' ?>
                </p>

                <p><strong>Tipo:</strong>
                    <?php
                    if ($tipoCursoSeleccionado) {
                        $tipoObj = TipoData::verid($tipoCursoSeleccionado);
                        echo $tipoObj ? $tipoObj->nom_tipocurso : "Todos";
                    } else {
                        echo "Todos";
                    }
                    ?>
                </p>

                <p><strong>Curso:</strong>
                    <?php
                    if ($cursoSeleccionado) {
                        $cursoObj = CursoData::verid($cursoSeleccionado);
                        echo $cursoObj ? $cursoObj->nom_curso : "Todos";
                    } else {
                        echo "Todos";
                    }
                    ?>
                </p>
            </div>

        </div>

        <div class="tabla-contenedor print-content">
            <table class="tabla-reportes">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Organizador (es)</th>
                        <th>Hora</th>
                        <th>Estado</th>
                        <th>Tipo</th>
                        <th>Modalidad</th>
                        <th>Fecha de inicio</th>
                        <th>Fecha de finalización</th>
                        <th>Costo del curso</th>
                        <th>Total recaudación</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($reporteRecaudacion)): ?>
                        <?php foreach ($reporteRecaudacion as $r): ?>
                            <tr>
                                <td><?= $r['id'] ?></td>
                                <td><?= $r['nom_curso'] ?></td>
                                <td><?= $r['organizador_curso'] ?></td>
                                <td><?= $r['hora_curso'] ?></td>
                                <td><?= $r['estado_curso'] ?></td>
                                <td><?= $r['tipo'] ?></td>
                                <td><?= ucfirst($r['modalidad_curso']) ?></td>
                                <td><?= date("d/m/Y", strtotime($r['fechini_curso'])) ?></td>
                                <td><?= date("d/m/Y", strtotime($r['fechfin_curso'])) ?></td>
                                <td>
                                    <?= $r['costo_curso'] == 0
                                        ? "Gratuito"
                                        : "S/ " . number_format($r['costo_curso'], 2) ?>
                                </td>
                                <td>
                                    <?= $r['costo_curso'] == 0
                                        ? "Gratuito"
                                        : "S/ " . number_format($r['total_recaudacion'], 2) ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="10" style="text-align:center;">No se encontraron resultados</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>

    <?php if ($tipoReporteSeleccionado == "inscritos"): ?>
        <!-- Agrega el encabezado de impresión -->
        <div class="header-left print-only">
            <h2>Reporte de Inscritos por Capacitación</h2>
            <div class="print-info">
                <p><strong>Generado:</strong> <?= date('d/m/Y H:i') ?></p>
                <p><strong>Curso:</strong>
                    <?php
                    $cursoNombre = 'Todos';
                    foreach ($cursosTodos as $c) {
                        if ($c->id == $cursoSeleccionado) {
                            $cursoNombre = $c->nom_curso;
                            break;
                        }
                    }
                    echo $cursoNombre;
                    ?>
                </p>
            </div>
        </div>

        <div class="tabla-contenedor print-content">
            <table class="tabla-reportes">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Apellido Paterno</th>
                        <th>Apellido Materno</th>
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

                <tbody>
                    <?php if (!empty($reporteInscritos)): ?>
                        <?php foreach ($reporteInscritos as $r): ?>
                            <tr>
                                <td><?= $r['id'] ?></td>
                                <td><?= $r['apaterno_ins'] ?></td>
                                <td><?= $r['amaterno_ins'] ?></td>
                                <td><?= $r['noms_ins'] ?></td>
                                <td><?= $r['dni_ins'] ?></td>
                                <td><?= $r['telefono_ins'] ?></td>
                                <td><?= $r['correo_ins'] ?></td>
                                <td><?= $r['institucion_ins'] ?></td>
                                <td><?= $r['lugar_ins'] ?></td>

                                <!-- Pago -->
                                <td>
                                    <?php
                                    $pago = $r['estado_pago'];

                                    if ($pago === 'confirmado') {

                                        // Obtener costo del curso
                                        $cursoId = $cursoSeleccionado;
                                        $cursoInfo = CursoData::verid($cursoId);
                                        $costo = floatval($cursoInfo->costo_curso ?? 0);

                                        echo "S/ " . number_format($costo, 2);
                                    } elseif ($pago === "" || $pago === "porconfirmar") {

                                        // Cuando viene vacío → Sin confirmar
                                        echo "Sin confirmar";
                                    } elseif ($pago === null) {

                                        // Cuando es NULL → Sin registro
                                        echo "Sin registro";
                                    } else {

                                        // Para cualquier otro valor inesperado
                                        echo "Sin registro";
                                    }
                                    ?>
                                </td>


                                <!-- Asistencia -->
                                <td>
                                    <?php
                                    if ($r['asistencia'] == 1) echo "Positivo";
                                    else if ($r['asistencia'] == 0) echo "Negativo";
                                    else echo "No marcado";
                                    ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="11" style="text-align:center;">No hay inscritos</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>

    <div class="acciones-finales no-print">

        <!-- PDF PARA INSCRITOS -->
        <?php if ($tipoReporteSeleccionado == "inscritos" && !empty($reporteInscritos)): ?>
            <form method="POST" action="reportes/reporte-pdf.php" target="_blank" class="no-print">
                <input type="hidden" name="curso_id" value="<?= $cursoSeleccionado ?>">
                <input type="hidden" name="tipoReporte" value="inscritos">

                <button class="btn-pdf">
                    <i class="fa-solid fa-file-pdf"></i> PDF
                </button>
            </form>

            <!-- EXCEL PARA INSCRITOS -->
            <form method="POST" action="reportes/reporte-excel.php" target="_blank" class="no-print">
                <input type="hidden" name="curso_id" value="<?= $cursoSeleccionado ?>">
                <input type="hidden" name="tipoReporte" value="inscritos">

                <button class="btn-excel">
                    <i class="fa-solid fa-file-excel"></i> EXCEL
                </button>
            </form>
        <?php endif; ?>

        <!-- PDF PARA RECAUDACIÓN -->
        <?php if ($tipoReporteSeleccionado == "recaudacion" && !empty($reporteRecaudacion)): ?>
            <form method="POST" action="reportes/reporte-pdf.php" target="_blank" class="no-print">
                <input type="hidden" name="tipoReporte" value="recaudacion">
                <input type="hidden" name="modalidad" value="<?= $modalidadSeleccionada ?>">
                <input type="hidden" name="estado" value="<?= $estadoSeleccionado ?>">
                <input type="hidden" name="tipoCurso" value="<?= $tipoCursoSeleccionado ?>">
                <input type="hidden" name="curso_id" value="<?= $cursoSeleccionado ?>"> <!-- ✔ NECESARIO -->

                <button class="btn-pdf">
                    <i class="fa-solid fa-file-pdf"></i> PDF
                </button>
            </form>

            <!-- EXCEL PARA RECAUDACIÓN -->
            <form method="POST" action="reportes/reporte-excel.php" target="_blank" class="no-print">
                <input type="hidden" name="tipoReporte" value="recaudacion">
                <input type="hidden" name="modalidad" value="<?= $modalidadSeleccionada ?>">
                <input type="hidden" name="estado" value="<?= $estadoSeleccionado ?>">
                <input type="hidden" name="tipoCurso" value="<?= $tipoCursoSeleccionado ?>">
                <input type="hidden" name="curso_id" value="<?= $cursoSeleccionado ?>"> <!-- ✔ NECESARIO -->

                <button class="btn-excel">
                    <i class="fa-solid fa-file-excel"></i> EXCEL
                </button>
            </form>
        <?php endif; ?>


        <!-- MENSAJE CUANDO NO HAY NINGÚN REPORTE SELECCIONADO O NO HAY RESULTADOS -->
        <?php
        $noResultados =
            ($tipoReporteSeleccionado == "recaudacion" && empty($reporteRecaudacion)) ||
            ($tipoReporteSeleccionado == "inscritos" && empty($reporteInscritos));
        ?>

        <?php if (empty($tipoReporteSeleccionado) || $noResultados): ?>
            <div class="no-cursos no-print">
                <img src="assets/images/empty_report.png" alt="Sin capacitaciones">
                <p class="titulo">Reporte no seleccionado</p>
                <p class="subtitulo">Seleccione el tipo de reporte y sus filtros</p>
            </div>
        <?php endif; ?>


    </div>



</section>

<script src="assets/js/reportes.js"></script>