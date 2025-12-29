<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/usuarios.css?v=2">

<section class="usuarios-section">
    <h1>Usuarios</h1>
    <p class="subtitle">Gestione los usuarios del sistema</p>

    <!-- Botón para abrir modal agregar -->
    <button class="btn agregar" id="btnAbrirModalCrear">+ Nuevo Usuario</button>

    <!-- Buscador -->
    <div class="buscador">
        <form method="GET" action="index.php" class="search-box" style="display:flex; gap:8px;">
            <input type="hidden" name="view" value="usuario">

            <input
                type="text"
                name="q"
                placeholder="Buscar usuario"
                value="<?= isset($_GET['q']) ? htmlspecialchars($_GET['q']) : '' ?>">

            <button type="submit"><i class="fa fa-search"></i></button>
        </form>

        <a href="index.php?view=usuario" class="reset">Restablecer</a>
    </div>


    <!-- Tabla de usuarios (solo ejemplo visual) -->
    <div class="tabla-container">
        <table class="tabla-usuarios">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Foto</th>
                    <th>Usuario</th>
                    <th>Nombre Completo</th>
                    <th>Rol</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $q = isset($_GET["q"]) ? $_GET["q"] : "";
                $page = isset($_GET["page"]) ? intval($_GET["page"]) : 1;

                $result = UsuarioData::vercontenido($q, $page, 6);

                $usuarios = $result["data"];
                $total = $result["total"];
                $per_page = $result["per_page"];

                foreach ($usuarios as $user) { ?>
                    <tr>
                        <td><?= $user->id; ?></td>

                        <!-- FOTO DEL EMPLEADO O IMAGEN POR DEFECTO -->
                        <td>
                            <?php
                            $foto = trim($user->empleado_foto ?? '');

                            $fotoValida = (!empty($foto) && $foto !== "\r" && $foto !== "\n" && $foto !== "\\r")
                                ? $foto
                                : 'assets/images/user_sample.png';

                            ?>
                            <img src="<?= $fotoValida; ?>" class="user-avatar-tabla" alt="Usuario">
                        </td>


                        <!-- USUARIO (login) -->
                        <td><?= htmlspecialchars($user->usuario); ?></td>

                        <!-- NOMBRE COMPLETO → viene de empleado -->
                        <td><?= htmlspecialchars($user->emp_nombre ?: 'Sin asignar'); ?></td>

                        <!-- ROL -->
                        <td><?= ($user->nivel == 1) ? 'Administrador' : 'Colaborador'; ?></td>

                        <!-- ESTADO -->
                        <td>
                            <span class="badge <?= $user->estado ? 'activo' : 'inactivo'; ?>">
                                <?= $user->estado ? 'Activo' : 'Inactivo'; ?>
                            </span>
                        </td>

                        <!-- ACCIONES -->
                        <td class="acciones">
                            <button class="edit"
                                data-id="<?= $user->id; ?>"
                                data-usuario="<?= htmlspecialchars($user->usuario); ?>"
                                data-nivel="<?= $user->nivel; ?>"
                                data-estado="<?= $user->estado ? '1' : '0'; ?>">
                                <i class="fa-solid fa-pen"></i>
                            </button>

                            <button class="delete" data-id="<?= $user->id; ?>">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                    <!-- MODAL EDITAR USUARIO -->
                    <div class="modal" id="modalEditar-<?= $user->id; ?>">
                        <div class="modal-content">
                            <h3>Editar Usuario</h3>

                            <form id="formEditarUsuario-<?= $user->id; ?>" action="index.php?action=registro" method="POST">
                                <input type="hidden" name="id_usuario" value="<?= $user->id; ?>">

                                <label>Usuario</label>
                                <input type="text" name="usuario" value="<?= htmlspecialchars($user->usuario); ?>" required>

                                <label>Contraseña</label>
                                <div class="password-container">
                                    <input type="password" name="password" placeholder="Dejar en blanco si no desea cambiar">
                                    <i class="fa-solid fa-eye toggle-password"></i>
                                </div>

                                <!-- Mostrar info del empleado solo en lectura (si existe) -->
                                <?php if (!empty($user->emp_nombre)): ?>
                                    <label>Empleado asociado</label>
                                    <input type="text" value="<?= htmlspecialchars($user->emp_nombre); ?>" disabled>
                                <?php endif; ?>

                                <label>Rol</label>
                                <select name="nivel" required>
                                    <option value="1" <?= ($user->nivel == 1) ? 'selected' : ''; ?>>Administrador</option>
                                    <option value="2" <?= ($user->nivel == 2) ? 'selected' : ''; ?>>Colaborador</option>
                                </select>

                                <label>Estado</label>
                                <select name="estado">
                                    <option value="1" <?= ($user->estado == 1) ? 'selected' : ''; ?>>Activo</option>
                                    <option value="0" <?= ($user->estado == 0) ? 'selected' : ''; ?>>Inactivo</option>
                                </select>

                                <input type="hidden" name="actions" value="2">
                                <div style="display:flex; gap:.75rem; margin-top:10px;">
                                    <button type="submit" class="btn modal-submit">Actualizar</button>

                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- CONFIRMACIÓN ELIMINAR -->
                    <div class="confirm-overlay" id="confirmEliminar-<?= $user->id; ?>">
                        <div class="confirm-box">
                            <form action="index.php?action=registro" method="POST">
                                <h3>Eliminar Usuario</h3>
                                <p>¿Desea eliminar el registro?</p>
                                <input type="hidden" name="id_usuario" value="<?= $user->id; ?>">
                                <div class="confirm-actions">
                                    <input type="hidden" name="actions" value="3">
                                    <button type="submit" class="btn confirmar">Aceptar</button>
                                    <button type="button" class="btn cancelar" onclick="document.getElementById('confirmEliminar-<?= $user->id; ?>').style.display='none'">Cancelar</button>
                                </div>
                            </form>
                        </div>
                    </div>

                <?php } ?>
            </tbody>
        </table>
        <?php
        $total_pages = ceil($total / $per_page);
        $current_page = $page;
        $q = isset($_GET["q"]) ? $_GET["q"] : "";
        ?>

        <div class="paginacion">

            <!-- Primera -->
            <?php if ($current_page > 1): ?>
                <a href="index.php?view=usuario&page=1&q=<?= urlencode($q) ?>">Primera</a>
            <?php else: ?>
                <span class="disabled" style="font-weight: normal;">Primera</span>
            <?php endif; ?>

            <!-- Anterior -->
            <?php if ($current_page > 1): ?>
                <a href="index.php?view=usuario&page=<?= $current_page - 1 ?>&q=<?= urlencode($q) ?>">Anterior</a>
            <?php else: ?>
                <span class="disabled" style="font-weight: normal;">Anterior</span>
            <?php endif; ?>

            <!-- Página actual -->
            <span>Página <?= $current_page ?> de <?= $total_pages ?></span>

            <!-- Siguiente -->
            <?php if ($current_page < $total_pages): ?>
                <a href="index.php?view=usuario&page=<?= $current_page + 1 ?>&q=<?= urlencode($q) ?>">Siguiente</a>
            <?php else: ?>
                <span class="disabled" style="font-weight: normal;">Siguiente</span>
            <?php endif; ?>

            <!-- Última -->
            <?php if ($current_page < $total_pages): ?>
                <a href="index.php?view=usuario&page=<?= $total_pages ?>&q=<?= urlencode($q) ?>">Última</a>
            <?php else: ?>
                <span class="disabled" style="font-weight: normal;">Última</span>
            <?php endif; ?>

        </div>


    </div>

    <!-- Toast de notificación -->
    <div id="toast" class="toast"></div>
    <script>
        <?php if (isset($_GET['msg'])): ?>
            const msg = "<?= $_GET['msg'] === 'creado' ? 'Usuario creado' : ($_GET['msg'] === 'editado' ? 'Usuario actualizado' : 'Usuario eliminado'); ?>";
            window.addEventListener("DOMContentLoaded", () => {
                showToast(msg);
                // 🔹 Limpia el parámetro 'msg' de la URL sin recargar la página
                const url = new URL(window.location);
                url.searchParams.delete('msg');
                window.history.replaceState({}, document.title, url);
            });
        <?php endif; ?>
    </script>
</section>

<!-- MODAL CREAR USUARIO -->
<div class="modal" id="modalCrear">
    <div class="modal-content">
        <h3>Nuevo Usuario</h3>

        <!-- Buscador dinámico de empleados -->
        <div class="form-group" style="position: relative;">
            <label>Buscar empleado</label>
            <input type="text" id="buscarEmpleado" placeholder="Ingrese nombre del empleado">
            <ul id="resultadoBusqueda"
                style="list-style:none; margin:0; padding:0; position:absolute; width:100%; background:#fff; border:1px solid #ccc; border-radius:8px; max-height:150px; overflow-y:auto; display:none; z-index:999;">
            </ul>
        </div>
        <form id="formCrearUsuario" action="index.php?action=registro" method="POST">

            <label>Foto</label>
            <div class="foto-preview">
                <img src="assets/images/user_sample.png" class="preview-img" id="fotoPreviewCrear">
            </div>

            <label>Nombre Completo</label>
            <input type="text" name="nombre" id="nombreCompletoUsuario" required disabled>
            <input type="hidden" name="estuempleado" id="idEmpleadoSeleccionado">

            <label>Usuario</label>
            <input type="text" name="usuario" id="nombreUsuario" placeholder="ej. Gianella" required>

            <label>Contraseña</label>
            <div class="password-container">
                <input type="password" name="password" placeholder="Ingrese contraseña" required>
                <i class="fa-solid fa-eye toggle-password"></i>
            </div>

            <label>Rol</label>
            <select name="nivel" required>
                <option value="1">Administrador</option>
                <option value="2">Colaborador</option>
            </select>

            <label>Estado</label>
            <select name="estado">
                <option value="1">Activo</option>
                <option value="0">Inactivo</option>
            </select>

            <input type="hidden" name="actions" value="1">
            <button type="submit" class="btn modal-submit">Registrar</button>
        </form>
    </div>
</div>






<script src="assets/js/usuarios.js"></script>