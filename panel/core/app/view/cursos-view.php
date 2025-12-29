<?php
// Supongamos que esta es la duración actual de la BD
$duracion_completa = $curso_a_editar->duracion_curso ?? "0 días";

// 1. Separar el valor numérico del texto (unidad) usando una expresión regular
// Esto extrae el número inicial y la palabra de la unidad.
preg_match('/^(\d+)\s*(días|horas)?/i', $duracion_completa, $matches);

// Inicializar variables con valores predeterminados seguros
$duracion_cantidad = 0;
$duracion_unidad = 'días'; // Default

if (count($matches) >= 2) {
    // El primer grupo de captura es la cantidad
    $duracion_cantidad = intval($matches[1]);
}

if (count($matches) >= 3) {
    // El segundo grupo de captura es la unidad, si existe
    $unidad_db = strtolower($matches[2]);
    if (in_array($unidad_db, ['días', 'horas'])) {
        $duracion_unidad = $unidad_db;
    }
}
// El valor de $duracion_cantidad y $duracion_unidad ya están listos para usarse en el HTML.
?>
<link rel="stylesheet" href="assets/css/cursos.css?v=2">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
<section class="capacitaciones-section">
    <h1>Capacitaciones</h1>
    <p class="subtitle">Complete todos los campos para registrar una nueva capacitación</p>

    <!-- Botón para abrir modal agregar -->
    <button class="btn agregar" id="btnAbrirModalCrear">+ Nueva Capacitación</button>

    <!-- Buscador -->
    <div class="buscador">
        <form class="search-box" method="GET">
            <input type="hidden" name="view" value="cursos">
            <input type="text" name="buscar" placeholder="Buscar curso..."
                value="<?= isset($_GET['buscar']) ? $_GET['buscar'] : '' ?>">
            <button><i class="fa fa-search"></i></button>
        </form>

        <a href="index.php?view=cursos" class="reset">Restablecer</a>
    </div>

    <?php
    $cursoVer = null;

    if (isset($_GET['ver'])) {
        $idVer = intval($_GET['ver']);
        $cursoVer = CursoData::verid($idVer);
        $cursoVer = CursoData::actualizarEstadoAutomatico($cursoVer);
    }
    ?>

    <?php
    // --- BUSQUEDA ---
    $buscar = isset($_GET['buscar']) ? trim($_GET['buscar']) : "";

    // --- PAGINACION ---
    $pagina = isset($_GET['pagina']) ? intval($_GET['pagina']) : 1;
    $porPagina = 4; // cantidad de cursos por página
    $inicio = ($pagina - 1) * $porPagina;

    $cursos = CursoData::vercontenido();

    // --- CONTAR TOTAL ---
    $totalCursos = CursoData::contarCursos($buscar);
    $totalPaginas = ceil($totalCursos / $porPagina);

    // --- TRAER CURSOS ---
    $cursos = CursoData::buscarConPaginacion($buscar, $inicio, $porPagina);

    foreach ($cursos as $c) {
        CursoData::actualizarEstadoAutomatico($c);
    }


    ?>
    <script>
        const cursosJS = <?= json_encode($cursos) ?>;
    </script>

    <?php if (empty($cursos)): ?>

        <div class="no-cursos">
            <img src="assets/images/empty_cursos.png" alt="Sin capacitaciones">
            <p class="titulo">Sin Capacitaciones Disponibles</p>
            <p class="subtitulo">Registra una nueva capacitación</p>
        </div>

    <?php else: ?>

        <div class="contenedor-cursos">

            <?php foreach ($cursos as $c): ?>

                <div class="card-evento">

                    <!-- IMAGEN -->
                    <div class="card-header">
                        <?php
                        $foto = (!empty($c->foto_curso)) ? trim($c->foto_curso) : "";
                        $foto = (!empty($foto) && $foto !== "\r" && $foto !== "\n" && $foto !== "\\r")
                            ? $foto
                            : 'assets/images/curso_sample.jpg';
                        ?>
                        <img src="<?= $foto ?>" alt="Imagen de curso" class="card-img">

                        <!-- ESTADO -->
                        <?php if ($c->estado_curso === 'vigente'): ?>
                            <span class="badge vigente">VIGENTE</span>
                        <?php else: ?>
                            <span class="badge finalizado">FINALIZADO</span>
                        <?php endif; ?>
                    </div>

                    <!-- CUERPO -->
                    <div class="card-body">
                        <?php
                        $ini = $c->fechini_curso ? date("d/m/Y", strtotime($c->fechini_curso)) : "Sin fecha";
                        $fin = $c->fechfin_curso ? date("d/m/Y", strtotime($c->fechfin_curso)) : "Sin fecha";
                        ?>
                        <p class="card-date"><?= $ini ?> AL <?= $fin ?></p>
                        <h3 class="card-title"><?= htmlspecialchars($c->nom_curso) ?></h3>
                    </div>

                    <!-- FOOTER -->
                    <div class="card-footer">
                        <?php if ($c->modalidad_curso === 'presencial'): ?>
                            <span class="badge presencial">Presencial</span>
                        <?php else: ?>
                            <span class="badge virtual">Virtual</span>
                        <?php endif; ?>

                        <div>
                            <button class="ver btn-ver" data-id="<?= $c->id ?>" title="Ver">
                                <i class="fa-solid fa-eye"></i>
                            </button>

                            <button class="edit" data-id="<?= $c->id ?>" title="Editar">
                                <i class="fa-solid fa-pen"></i>
                            </button>

                            <button class="delete" data-id="<?= $c->id ?>" title="Eliminar">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </div>
                    </div>

                </div>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>


    <!-- MODAL VER CAPACITACIÓN -->
    <div class="modal" id="modalVerCapacitacion">
        <div class="modal-content modal-ver">

            <div class="ver-header">
                <h2>RESUMEN DE CAPACITACIÓN</h2>
                <p class="tipo" id="verTipo">Seminario</p>
                <h3 id="verTitulo">VII Seminario Técnico en Procesos Electrónicos Industriales</h3>
            </div>

            <div class="ver-body">
                <div class="ver-info">
                    <p><i class="fa-solid fa-users"></i> <span id="verOrganizador">Programa de Diseño y Programación Web, Gobierno Regional</span></p>
                    <p><i class="fa-solid fa-location-dot"></i> <span id="verLugar">Auditorio Principal del IESTP “Andrés Avelino Cáceres Dorregaray”</span></p>
                    <p><i class="fa-solid fa-calendar-days"></i> <span id="verFechas">15/09/2025 - 15/09/2025</span></p>
                    <p><i class="fa-solid fa-clock"></i> <span id="verHora">9:00 a.m. - 5:00 p.m.</span></p>

                    <div class="ver-detalles">
                        <div><strong>Duración</strong><br><span id="verDuracion">2 días</span></div>
                        <div><strong>Créditos</strong><br><span id="verCreditos">04</span></div>
                        <div><strong>Modalidad</strong><br><span id="verModalidad">Presencial</span></div>
                        <div><strong>Costo</strong><br><span id="verCosto">Gratuito</span></div>
                        <div><strong>Estado</strong><br><span id="verEstado">Vigente</span></div>
                        <div><strong>Certificación</strong><br><span id="verCertificado">Si</span></div>
                    </div>

                    <div class="ver-descripcion">
                        <h4>Descripción</h4>
                        <p id="verDescripcion">
                            Este seminario está orientado a estudiantes y profesionales interesados en los procesos electrónicos aplicados en la industria moderna.
                        </p>
                    </div>
                </div>

                <div class="ver-img">
                    <img id="verFoto" src="assets/img/capacitacion1.jpg" alt="Foto capacitación">
                </div>
            </div>
        </div>
    </div>


    <!-- MODAL EDITAR CAPACITACIÓN -->
    <div class="modal" id="modalEditarCapacitacion">
        <div class="modal-content modal-capacitacion">
            <h3>Editar Capacitación</h3>

            <form class="form-capacitacion"
                id="formEditarCapacitacion"
                action="index.php?action=curso"
                method="POST"
                enctype="multipart/form-data">

                <div class="form-grid">
                    <div class="form-group">
                        <label for="editar_nombre">Nombre</label>
                        <input id="editar_nombre" name="nom_curso" required>
                    </div>

                    <div class="form-group">
                        <label for="editar_modalidad">Modalidad</label>
                        <select id="editar_modalidad" name="modalidad_curso">
                            <option value="">Seleccionar</option>
                            <option value="presencial">Presencial</option>
                            <option value="virtual">Virtual</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="editar_tipo">Tipo</label>
                        <select id="editar_tipo" name="tipo_curso">
                            <option value="">Seleccionar</option>
                            <?php
                            $tipos = TipoData::vercontenido();
                            foreach ($tipos as $tipo) { ?>
                                <option value="<?= $tipo->id; ?>">
                                    <?= $tipo->nom_tipocurso; ?>
                                </option>
                            <?php } ?>


                        </select>
                    </div>

                    <div class="form-group">
                        <label for="editar_hora">Hora</label>
                        <input id="editar_hora" name="hora_curso" type="text" placeholder="ej. 9:00 a.m. - 5:00 p.m." required>
                    </div>

                    <div class="form-group">
                        <label for="editar_fecha_inicio">Fecha de inicio</label>
                        <input id="editar_fecha_inicio" name="fechini_curso" type="date" required>
                    </div>

                    <div class="form-group">
                        <label for="editar_fecha_fin">Fecha de finalización</label>
                        <input id="editar_fecha_fin" name="fechfin_curso" type="date" required>
                    </div>

                    <div class="form-group">
                        <label for="editar_lugar">Lugar</label>
                        <input id="editar_lugar" name="lugar_curso" type="text" required>
                    </div>

                    <div class="form-group">
                        <label for="editar_organizador">Organizador(es)</label>
                        <input id="editar_organizador" name="organizador_curso" type="text" required>
                    </div>

                    <div class="form-group">
                        <label for="editar_duracion_valor">Duración</label>

                        <div class="input-group">
                            <input id="editar_duracion_valor" type="number" min="0" oninput="actualizarDuracionEdicion()">

                            <select id="editar_duracion_unidad" onchange="actualizarDuracionEdicion()">
                                <option value="días">Días</option>
                                <option value="horas">Horas</option>
                            </select>
                        </div>

                        <input type="hidden" id="editar_duracion" name="duracion_curso">
                    </div>

                    <div class="form-group">
                        <label for="editar_creditos">Créditos (opcional)</label>
                        <input id="editar_creditos" name="creditos_curso" type="number" min="0">
                    </div>

                    <div class="form-group">
                        <label>Certificación</label>
                        <div class="radio-options" role="radiogroup" aria-label="Certificación">
                            <label>
                                <input type="radio" id="cert_si" name="certificacion_curso" value="1"> Sí
                            </label>

                            <label>
                                <input type="radio" id="cert_no" name="certificacion_curso" value="0"> No
                            </label>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="editar_costo">Costo</label>
                        <input id="editar_costo" name="costo_curso" type="number" min="0" placeholder="ej. Gratuito / S/ 50" required>
                    </div>

                    <div class="form-group">
                        <label for="editar_foto">Foto</label>
                        <input id="editar_foto" name="foto_curso" type="file" accept="image/*">
                    </div>

                    <div class="form-group full">
                        <label for="editar_descripcion">Descripción</label>
                        <textarea id="editar_descripcion" name="descripcion_curso"></textarea>
                    </div>
                </div>

                <input type="hidden" name="actions" value="2">
                <input type="hidden" name="id" id="editar_id">

                <button type="submit" class="btn registrar modal-submit">Actualizar</button>
            </form>
        </div>
    </div>


    <!-- PAGINACIÓN (solo si hay cursos) -->
    <?php if (!empty($cursos)): ?>
        <div class="paginacion">

            <?php if ($pagina > 1): ?>
                <a href="index.php?view=cursos&pagina=1&buscar=<?= $buscar ?>">Primera</a>
                <a href="index.php?view=cursos&pagina=<?= $pagina - 1 ?>&buscar=<?= $buscar ?>">Anterior</a>
            <?php else: ?>
                <span class="disabled" style="font-weight: normal;">Primera</span>
                <span class="disabled" style="font-weight: normal;">Anterior</span>
            <?php endif; ?>

            <span>Página <?= $pagina ?> de <?= $totalPaginas ?></span>

            <?php if ($pagina < $totalPaginas): ?>
                <a href="index.php?view=cursos&pagina=<?= $pagina + 1 ?>&buscar=<?= $buscar ?>">Siguiente</a>
                <a href="index.php?view=cursos&pagina=<?= $totalPaginas ?>&buscar=<?= $buscar ?>">Última</a>
            <?php else: ?>
                <span class="disabled" style="font-weight: normal;">Siguiente</span>
                <span class="disabled" style="font-weight: normal;">Última</span>
            <?php endif; ?>

        </div>
    <?php endif; ?>

    
    <!-- Toast de notificación -->
    <div id="toast" class="toast"></div>
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const toast = document.getElementById("toast");

            function showToast(message, type = 'success') {
                toast.textContent = message;

                if (type === 'error') {
                    // Error: fondo rojo y texto blanco
                    toast.style.backgroundColor = '#f44336';
                    toast.style.color = '#ffffff';
                    transition: '';
                } else {
                    // Éxito: usar los estilos CSS predeterminados del .toast
                    toast.style.backgroundColor = '';
                    toast.style.color = '';
                }

                toast.classList.add("show");

                setTimeout(() => {
                    toast.classList.remove("show");
                }, 4000);
            }

            // Crear la URL una sola vez
            let url = new URL(window.location);

            <?php if (isset($_GET['msg'])): ?>
                const msgMap = {
                    'creado': 'Curso creado',
                    'editado': 'Curso actualizado',
                    'eliminado': 'Curso eliminado'
                };
                const msg = msgMap["<?= $_GET['msg'] ?>"] || "Operación completada";
                showToast(msg, 'success');

                url.searchParams.delete('msg');
            <?php endif; ?>

            <?php if (isset($_GET['error'])): ?>
                const errorMap = {
                    'curso_con_inscripciones': 'No puedes eliminar este curso porque tiene inscripciones registradas.',
                    'curso_no_encontrado': 'Curso no encontrado'
                };
                const errMsg = errorMap["<?= $_GET['error'] ?>"] || "No puedes eliminar este curso porque tiene inscripciones registradas.";
                showToast(errMsg, 'error');

                url.searchParams.delete('error');
            <?php endif; ?>

            // Actualizar la URL sin recargar
            window.history.replaceState({}, document.title, url);
        });
    </script>


    <?php if ($cursoVer): ?>
        <script>
            document.addEventListener("DOMContentLoaded", function() {

                document.getElementById("modalVerCapacitacion").style.display = "flex";

                document.getElementById("verTitulo").textContent = "<?= addslashes($cursoVer->nom_curso) ?>";
                document.getElementById("verTipo").textContent = "<?= $cursoVer->tipo_curso ?>";
                document.getElementById("verOrganizador").textContent = "<?= addslashes($cursoVer->organizador_curso) ?>";
                document.getElementById("verLugar").textContent = "<?= addslashes($cursoVer->lugar_curso) ?>";
                document.getElementById("verFechas").textContent = "<?= $cursoVer->fechini_curso ?> - <?= $cursoVer->fechfin_curso ?>";
                document.getElementById("verHora").textContent = "<?= $cursoVer->hora_curso ?>";
                document.getElementById("verDuracion").textContent = "<?= $cursoVer->duracion_curso ?>";
                document.getElementById("verCreditos").textContent = "<?= $cursoVer->creditos_curso ?>";
                document.getElementById("verModalidad").textContent = "<?= $cursoVer->modalidad_curso ?>";
                document.getElementById("verCertificado").textContent = "<?= $cursoVer->certificacion_curso ?>";
                document.getElementById("verCosto").textContent = "<?= $cursoVer->costo_curso ?>";
                document.getElementById("verEstado").textContent = "<?= $cursoVer->estado_curso ?>";
                document.getElementById("verDescripcion").textContent = "<?= addslashes($cursoVer->descripcion_curso) ?>";

                const foto = "<?= $cursoVer->foto_curso ?>";
                document.getElementById("verFoto").src = foto ? foto : "assets/images/curso_sample.jpg";
            });
        </script>
    <?php endif; ?>

</section>


<!-- MODAL CONFIRMACIÓN ELIMINAR -->
<div class="confirm-overlay" id="modalConfirmarEliminar">
    <div class="confirm-box">
        <h3>Eliminar Capacitación</h3>
        <p>¿Desea eliminar este registro?</p>

        <form id="formEliminar" action="index.php?action=curso" method="POST">
            <input type="hidden" name="actions" value="3">
            <input type="hidden" name="id_curso" id="delete_id">
            <div class="confirm-actions">
                <button type="submit" class="btn confirmar">Aceptar</button>
                <button type="button" class="btn cancelar" id="btnCancelarEliminar">Cancelar</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL CREAR CAPACITACIÓN -->
<div class="modal" id="modalCrearCapacitacion">
    <div class="modal-content modal-capacitacion">
        <h3>Nueva Capacitación</h3>

        <form class="form-capacitacion" id="formCapacitacion" enctype="multipart/form-data"
            action="index.php?action=curso" method="POST">

            <div class="form-grid">

                <div class="form-group">
                    <label for="nom_curso">Nombre</label>
                    <input id="nom_curso" name="nom_curso" type="text" placeholder="ej. VII Seminario Técnico en Procesos Electrónicos Industriales" required>
                </div>

                <div class="form-group">
                    <label for="modalidad_curso">Modalidad</label>
                    <select id="modalidad_curso" name="modalidad_curso" required>
                        <option value="">Seleccionar</option>
                        <option value="presencial">Presencial</option>
                        <option value="virtual">Virtual</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="tipo_curso">Tipo</label>
                    <select id="tipo_curso" name="tipo_curso" required>
                        <option value="">Seleccionar</option>
                        <?php foreach ($tipos as $pr): ?>
                            <option value="<?= $pr->id; ?>"><?= $pr->nom_tipocurso; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="hora_curso">Hora</label>
                    <input id="hora_curso" name="hora_curso" type="text" placeholder="ej. 9:00 a.m. - 5:00 p.m. y  9:00 a.m. - 5:00 p.m.">
                </div>

                <div class="form-group">
                    <label for="fechini_curso">Fecha inicio</label>
                    <input id="fechini_curso" name="fechini_curso" type="date" required>
                </div>

                <div class="form-group">
                    <label for="fechfin_curso">Fecha fin</label>
                    <input id="fechfin_curso" name="fechfin_curso" type="date" required>
                </div>

                <div class="form-group">
                    <label for="lugar_curso">Lugar</label>
                    <input id="lugar_curso" name="lugar_curso" type="text" placeholder="ej. Auditorio del IESTP “AACD” / www.googlelinkmeet.com" required>
                </div>

                <div class="form-group">
                    <label for="organizador_curso">Organizador(es)</label>
                    <input id="organizador_curso" name="organizador_curso" type="text" placeholder="ej. Programa de Diseño y Programación Web, Gobierno Regional" required>
                </div>

                <div class="form-group">
                    <label for="duracion_valor">Duración</label>

                    <div class="input-group">
                        <input
                            id="duracion_valor"
                            name="duracion_valor"
                            type="number"
                            min="0"
                            placeholder="Cantidad"
                            required
                            oninput="actualizarDuracion()">

                        <select
                            id="duracion_unidad"
                            name="duracion_unidad_selector"
                            required
                            onchange="actualizarDuracion()">
                            <option value="días">Días</option>
                            <option value="horas">Horas</option>
                        </select>
                    </div>

                    <input type="hidden" id="duracion_curso" name="duracion_curso" value="">
                </div>

                <div class="form-group">
                    <label for="creditos_curso">Créditos</label>
                    <input id="creditos_curso" name="creditos_curso" type="number" min="0" placeholder="ej. 4" required>
                </div>

                <div class="form-group">
                    <label>Certificación</label>
                    <div class="radio-options" role="radiogroup" aria-label="Certificación">
                        <label><input type="radio" name="certificacion_curso" value="1"> Sí</label>
                        <label><input type="radio" name="certificacion_curso" value="0" checked> No</label>
                    </div>
                </div>

                <div class="form-group">
                    <label for="costo_curso">Costo</label>
                    <input id="costo_curso" name="costo_curso" type="number" min="0" placeholder="ej. 0.00" required>
                </div>

                <div class="form-group">
                    <label for="foto_curso">Foto</label>
                    <input id="foto_curso" name="foto_curso" type="file" accept="image/*">
                </div>

                <div class="form-group full">
                    <label for="descripcion_curso">Descripción</label>
                    <textarea id="descripcion_curso" name="descripcion_curso"></textarea>
                </div>

            </div>

            <input type="hidden" name="actions" value="1">

            <button type="submit" class="btn registrar modal-submit">Registrar</button>
        </form>


    </div>
</div>


<script src="assets/js/cursos.js"></script>