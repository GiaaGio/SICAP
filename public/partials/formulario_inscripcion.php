<section class="inscription-form-section" id="formulario">
    <h2 class="form-title">Formulario de <span class="highlight-text">Inscripción</span></h2>

    <div class="form-instructions">
        <strong>TU INFORMACIÓN</strong>
        <p>Complete todos los campos para inscribirse</p>
    </div>

    <form id="inscripcionForm"
        class="inscription-form"
        method="POST"
        action="../action/inscripcion-action.php?public=1">


        <!-- campo oculto con id del curso -->
        <input type="hidden" name="curso" value="<?= intval($curso->id) ?>">
        <div class="form-row three-columns">
            <div class="input-col">
                <label>Nombres</label>
                <input type="text" name="nombres" placeholder="Ej. Juan Gabriel" required pattern="[A-Za-zÁÉÍÓÚáéíóúÑñ ]+">
            </div>
            <div class="input-col">
                <label>Apellido Paterno</label>
                <input type="text" name="apaterno" placeholder="Ej. Flores" required pattern="[A-Za-zÁÉÍÓÚáéíóúÑñ ]+">
            </div>
            <div class="input-col">
                <label>Apellido Materno</label>
                <input type="text" name="amaterno" placeholder="Ej. Alva" required pattern="[A-Za-zÁÉÍÓÚáéíóúÑñ ]+">
            </div>
        </div>

        <div class="form-row three-columns">
            <div class="input-col">
                <label>DNI</label>
                <input type="text" name="dni" placeholder="Ej. 74906565" maxlength="8" required pattern="\d{8}">
            </div>
            <div class="input-col">
                <label>Teléfono</label>
                <input type="text" name="telefono"
                    placeholder="Ej. 994685025"
                    maxlength="9" required
                    pattern="9\d{8}">
            </div>
            <div class="input-col">
                <label>Correo</label>
                <input type="email" name="correo" placeholder="Ej. jgflores@gmail.com" required>
            </div>
        </div>

        <div class="form-row two-columns">
            <div class="input-col">
                <label>Institución de procedencia <span class="optional">(opcional)</span></label>
                <input type="text" name="institucion" placeholder="Ej. Instituto Confucio">
            </div>
            <div class="input-col">
                <label>Lugar de procedencia <span class="optional">(opcional)</span></label>
                <input type="text" name="lugar" placeholder="Ej. Lima">
            </div>
        </div>

        <div class="form-check">
            <label>
                <input type="checkbox" id="chk_autorizo">
                Autorizo que mis datos personales sean utilizados por el IESTP "Andrés Avelino Cáceres Dorregaray" para fines académicos, administrativos y de gestión interna, asegurando su manejo responsable y confidencial.
            </label>
        </div>

        <div class="form-check">
            <label class="politicas_edit">
                <input type="checkbox" id="chk_politicas">
                He leído y acepto las&nbsp;<a href="#" id="open-privacy-policy">políticas de privacidad</a>.
            </label>
        </div>


        <input type="hidden" name="actions" value="1">
        <button type="submit" class="submit-form-button" id="btnInscribir">INSCRIBIRSE</button>
        <!-- Contenedor de mensaje de advertencia -->
        <p id="msgAdvertencia" class="msg-advertencia" style="display:none;"></p>
        <p class="form-note">Recuerda presentar tu voucher de pago el día de la capacitación para obtener tu certificado</p>
    </form>
</section>
</div>

<div id="privacy-modal" class="modal-backdrop">
    <div class="modal-content">
        <div class="modal-header">
            <h2 class="modal-title">Políticas de Privacidad</h2>
            <button id="close-privacy-policy" class="close-button">&times;</button>
        </div>

        <div class="modal-body">
            <textarea class="policies-textarea" readonly>
En el sitio web del Área de Formación Continua del IESTP “Andrés Avelino Cáceres Dorregaray”, nos comprometemos a proteger la privacidad de los usuarios y a garantizar el uso responsable de la información personal que se recopila a través de nuestros formularios de inscripción a capacitaciones.

1. Datos personales recopilados
Durante el proceso de inscripción, se solicitan los siguientes datos personales: nombres, apellidos, DNI, teléfono, correo electrónico, institución de procedencia y lugar de procedencia.
Estos datos son proporcionados voluntariamente por el participante al momento de completar el formulario.

2. Finalidad del uso de los datos
La información recopilada es utilizada exclusivamente para:
- Registrar la participación en las actividades de capacitación.
- Gestionar la emisión de certificados o constancias.
- Mantener comunicación con los participantes en relación con la capacitación a la que se inscribieron.
- Realizar fines administrativos o académicos vinculados a la gestión de las capacitaciones.

3. Conservación de la información
Los datos personales se conservarán únicamente durante el periodo necesario para cumplir con las finalidades antes mencionadas y serán eliminados de manera segura una vez concluido dicho propósito.

4. Protección y confidencialidad
Toda la información proporcionada es tratada de forma confidencial y se encuentra protegida contra accesos, usos o divulgaciones no autorizadas.
El acceso a los datos personales está restringido únicamente al personal autorizado del Área de Formación Continua.

5. Derechos del titular de los datos
El participante puede ejercer sus derechos de acceso, rectificación o eliminación de sus datos personales enviando una solicitud al correo institucional: formacioncontinua@aacd.edu.pe

6. Actualizaciones de esta política
Nos reservamos el derecho de modificar o actualizar esta política en cualquier momento, en función de cambios normativos o mejoras en nuestros procesos de gestión.
La versión más reciente estará siempre disponible en esta misma sección del sitio web.
            </textarea>
        </div>
    </div>
</div>

<!-- MODAL DE REGISTRO EXITOSO -->
<div id="success-modal" class="modal-backdrop">
    <div class="modal-content success-modal">

        <div class="success-icon">
            ✓
        </div>

        <h2 class="success-title">REGISTRO EXITOSO</h2>
        <p class="success-text">Gracias por confiar en nosotros para tu preparación</p>
        <p class="success-sub">Te enviaremos un recordatorio el día de la capacitación al correo que proporcionaste</p>

        <button id="btnContinuar" class="success-btn">Continuar</button>
    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const form = document.getElementById('inscripcionForm');
        const msg = document.getElementById('msgAdvertencia');

        form.addEventListener('validado', function(e) {
            e.preventDefault(); // Evita el envío normal del formulario

            const formData = new FormData(form);

            // limpiar mensaje
            msg.style.display = "none";
            msg.textContent = "";

            fetch(form.action, {
                    method: "POST",
                    body: formData
                })
                .then(response => response.json())
                .then(data => {

                    if (data.status === "error") {
                        msg.style.display = "block";
                        msg.textContent = data.message;
                        return;
                    }

                    if (data.status === "ok") {
                        window.location.href = data.redirect;
                    }

                })
                .catch(error => {
                    msg.style.display = "block";
                    msg.textContent = "Error inesperado. Intente nuevamente.";
                });
        });
    });
</script>