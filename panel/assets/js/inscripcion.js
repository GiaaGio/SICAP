document.addEventListener("DOMContentLoaded", () => {

    document.querySelectorAll(".archivoCert").forEach(inputFile => {

        inputFile.addEventListener("change", function () {

            const label = this.closest(".custom-file-upload");
            const labelText = label.querySelector(".uploadText");

            if (this.files.length > 0) {
                const fileName = this.files[0].name;

                labelText.textContent = fileName;
                label.classList.add("uploaded"); // Cambia a amarillo
            } else {
                labelText.textContent = "Subir certificado";
                label.classList.remove("uploaded");
            }
        });

    });

});


document.addEventListener("DOMContentLoaded", () => {

    const input = document.getElementById("searchInput");
    const dropdown = document.getElementById("dropdown");
    const items = dropdown.querySelectorAll(".dropdown-item");
    let cursoSeleccionado = null;

    // Mostrar dropdown al hacer focus
    input.addEventListener("focus", () => {
        dropdown.style.display = "block";
    });

    // Filtrar mientras escribe
    input.addEventListener("keyup", () => {
        const filtro = input.value.toLowerCase();

        items.forEach(item => {
            const texto = item.textContent.toLowerCase();
            item.style.display = texto.includes(filtro) ? "block" : "none";
        });
    });

    // Seleccionar curso
    items.forEach(item => {
        item.addEventListener("click", () => {
            input.value = item.textContent.trim();
            cursoSeleccionado = item.dataset.id;
            dropdown.style.display = "none";
        });
    });

    // Cerrar dropdown al hacer clic fuera
    document.addEventListener("click", function (e) {
        if (!e.target.closest(".select-container")) {
            dropdown.style.display = "none";
        }
    });

    // Buscar: redirigir a ?curso=ID
    document.querySelector(".buscador button").addEventListener("click", () => {

        if (!cursoSeleccionado) {
            showToastAlert("Selecciona un curso primero.");
            return;
        }


        window.location.href = `index.php?view=inscripciones&curso=${cursoSeleccionado}`;

    });

    // Mantener selección si viene desde la URL
    const url = new URL(window.location.href);
    const cursoURL = url.searchParams.get("curso");

    if (cursoURL) {
        cursoSeleccionado = cursoURL;

        const item = [...items].find(i => i.dataset.id === cursoURL);
        if (item) {
            input.value = item.textContent.trim();
        }
    }

});


function showToast(message) {
    const toast = document.getElementById("toast");
    toast.textContent = message;
    toast.classList.add("show");

    setTimeout(() => {
        toast.classList.remove("show");
    }, 2000);
}

function showToastAlert(message) {
    const alertToast = document.getElementById("toastAlert");
    alertToast.textContent = message;
    alertToast.classList.add("show");

    setTimeout(() => alertToast.classList.remove("show"), 2500);
}


document.addEventListener("DOMContentLoaded", () => {

    const inputParticipante = document.querySelector('.buscadores .buscador:nth-of-type(2) input');
    const btnBuscarParticipante = document.querySelector('.buscadores .buscador:nth-of-type(2) button');

    btnBuscarParticipante.addEventListener("click", () => {

        const texto = inputParticipante.value.trim();
        const url = new URL(window.location.href);
        const curso = url.searchParams.get("curso");

        if (!curso) {
            showToastAlert("Selecciona un curso primero.");
            return;
        }

        window.location.href = `index.php?view=inscripciones&curso=${curso}&buscar=${encodeURIComponent(texto)}`;
    });

});


function abrirEliminar(id) {
    document.getElementById("confirmEliminar-" + id).style.display = "flex";
}

function cerrarOutside(e, id) {
    // Si el clic es sobre el overlay (fondo), cerrar
    if (e.target.classList.contains('confirm-overlay')) {
        document.getElementById("confirmEliminar-" + id).style.display = "none";
    }
}

function cerrarCorreoOutside(e) {
    // Si el clic fue directamente en el overlay (fondo)
    if (e.target.id === 'confirmCorreo') {
        document.getElementById('confirmCorreo').style.display = 'none';
        cancelarCorreo(); // opcional: limpia datos
    }
}


document.querySelectorAll('.fa-eye').forEach(btn => {
    btn.addEventListener('click', function () {
        const fileInput = this.parentElement.querySelector("input[type='file']");

        if (!fileInput || !fileInput.files[0]) {
            showToastAlert("Primero sube un archivo PDF.");
            return;
        }

        const fileURL = URL.createObjectURL(fileInput.files[0]);
        window.open(fileURL, "_blank");
    });
});


document.addEventListener("change", function (e) {
    // actualizar texto del label cuando se sube archivo
    if (e.target.matches("input[type='file'][name='certificado']")) {
        const input = e.target;
        const label = input.closest(".custom-file-upload");
        const textSpan = label.querySelector(".uploadText");
        if (input.files && input.files.length > 0) {
            textSpan.textContent = input.files[0].name;
            label.classList.add("uploaded");
        } else {
            textSpan.textContent = "Subir certificado";
            label.classList.remove("uploaded");
        }
    }
});

// ver PDF localmente (temporario) al hacer click en el ojo si hay archivo adjunto
document.addEventListener("click", function (e) {
    if (e.target.matches(".view-file")) {
        const row = e.target.closest("tr");
        const fileInput = row.querySelector("input[type='file'][name='certificado']");
        if (!fileInput || !fileInput.files || !fileInput.files[0]) {
            showToastAlert("Primero sube un archivo PDF.");
            return;
        }
        const url = URL.createObjectURL(fileInput.files[0]);
        window.open(url, "_blank");
    }
});

document.addEventListener("DOMContentLoaded", function () {

    document.querySelectorAll("[id^='pagoCheck-']").forEach(function (checkbox) {

        checkbox.addEventListener("change", function () {
            const id = this.id.split("-")[1];
            const certArea = document.getElementById("certArea-" + id);
            const fileInput = certArea.querySelector("input[type='file']");
            const uploadText = certArea.querySelector(".upload-text");
            const uploadIcon = certArea.querySelector(".upload-icon i");
            const hint = certArea.querySelector(".file-hint");

            // Si el curso NO da certificado → no hacer nada
            if (certArea.classList.contains("curso-no-cert")) return;

            if (this.checked) {
                // ACTIVAR SUBIDA
                certArea.classList.remove("disabled-field");
                fileInput.disabled = false;
                uploadIcon.className = "fas fa-cloud-upload-alt";
                uploadText.textContent = "Subir certificado";
                hint.textContent = "Arrastra o haz clic para subir archivo PDF (máx. 5MB)";
            } else {
                // DESACTIVAR SUBIDA
                certArea.classList.add("disabled-field");
                fileInput.disabled = true;
                uploadIcon.className = "fas fa-circle-exclamation";
                uploadText.textContent = "Pago sin confirmar";
                hint.textContent = "Confirma el pago antes de subir certificado";
            }
        });

    });

});

function abrirGenerar(btn) {
    // Copiar datos al modal
    document.getElementById("g_inscripcion").value = btn.dataset.inscripcion;
    document.getElementById("g_idcurso").value = btn.dataset.cursoId;
    document.getElementById("g_nombre_inscrito").value = btn.dataset.nombre;
    document.getElementById("g_dni_inscrito").value = btn.dataset.dni;
    document.getElementById("g_curso_nombre").value = btn.dataset.curso;
    document.getElementById("g_tipo_curso").value = btn.dataset.tipo;
    document.getElementById("g_curso_modalidad").value = btn.dataset.modalidad;
    document.getElementById("g_curso_creditos").value = btn.dataset.creditos;
    document.getElementById("g_duracion").value = btn.dataset.duracion;
    document.getElementById("g_organizador").value = btn.dataset.organizador;
    document.getElementById("g_fecha_inicio").value = btn.dataset.fechaini;
    document.getElementById("g_fecha_fin").value = btn.dataset.fechafin;
    document.getElementById("g_fecha_emision").value = new Date().toISOString().slice(0, 10);

    document.getElementById("modalGenerarCert").style.display = "flex";

    actualizarPrevisualizacion();
}




function cerrarGenerar() {
    document.getElementById('modalGenerarCert').style.display = 'none';
}

document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('modalGenerarCert');

    if (modal) {
        modal.addEventListener('click', function (event) {
            if (event.target === modal) {
                cerrarGenerar();
            }
        });
    }


});

function actualizarPrevisualizacion() {
    const iframe = document.getElementById("iframeCertificado");
    const plantilla = document.getElementById("g_plantilla").value;

    // Copiar datos visibles a los hidden para el POST/GET
    document.getElementById("g_nombre").value = document.getElementById("g_nombre_inscrito").value;
    document.getElementById("g_dni").value = document.getElementById("g_dni_inscrito").value;
    document.getElementById("g_tipo").value = document.getElementById("g_tipo_curso").value;
    document.getElementById("g_modalidad").value = document.getElementById("g_curso_modalidad").value;
    document.getElementById("g_creditos").value = document.getElementById("g_curso_creditos").value;
    document.getElementById("g_duracion_hidden").value = document.getElementById("g_duracion").value;
    document.getElementById("g_organizador_hidden").value = document.getElementById("g_organizador").value;
    document.getElementById("g_curso_hidden").value = document.getElementById("g_curso_nombre").value;
    document.getElementById("g_fechaini").value = document.getElementById("g_fecha_inicio").value;
    document.getElementById("g_fechafin").value = document.getElementById("g_fecha_fin").value;
    document.getElementById("g_fecha").value = document.getElementById("g_fecha_emision").value;
    document.getElementById("g_plantilla_hidden").value = plantilla;

    // Generar query string para previsualización en iframe
    const params = new URLSearchParams();
    Array.from(document.querySelectorAll("#formGenerarCert input, #formGenerarCert select")).forEach(el => {
        if (el.name && el.value) params.append(el.name, el.value);
    });

    iframe.src = "certificados/certificado.php?" + params.toString();
}


// Ejecutar la función al cargar la página para asegurar el estado inicial
window.onload = actualizarPrevisualizacion;

function generarYGuardarCertificado() {
    const form = document.getElementById("formGenerarCert");
    const formData = new FormData(form);

    fetch('certificados/generar_certificado.php', {
        method: 'POST',
        body: formData
    })
        .then(res => res.json())
        .then(data => {
            if (data.ok) {
                showToast('Certificado generado y guardado correctamente');
            } else {
                showToastAlert(data.error || 'No se pudo generar el certificado');
            }
        })
        .catch(err => {
            console.error(err);
            showToastAlert('Ocurrió un error inesperado');
        });
}


function confirmarGenerarCert() {
    // Ocultar modal de confirmación
    document.getElementById("confirmGenerarCert").style.display = "none";

    // Ejecutar la función que hace el POST vía fetch
    generarYGuardarCertificado();
}


function cerrarConfirmacionGenerar() {
    document.getElementById("confirmGenerarCert").style.display = "none";
}

function generarYGuardarCertificado() {
    // Copiar valores visibles a los hidden
    document.getElementById("g_nombre").value = document.getElementById("g_nombre_inscrito").value;
    document.getElementById("g_dni").value = document.getElementById("g_dni_inscrito").value;
    document.getElementById("g_tipo").value = document.getElementById("g_tipo_curso").value;
    document.getElementById("g_modalidad").value = document.getElementById("g_curso_modalidad").value;
    document.getElementById("g_creditos").value = document.getElementById("g_curso_creditos").value;
    document.getElementById("g_fechaini").value = document.getElementById("g_fecha_inicio").value;
    document.getElementById("g_fechafin").value = document.getElementById("g_fecha_fin").value;
    document.getElementById("g_fecha").value = document.getElementById("g_fecha_emision").value;
    document.getElementById("g_duracion_hidden").value = document.getElementById("g_duracion").value;
    document.getElementById("g_organizador_hidden").value = document.getElementById("g_organizador").value;
    document.getElementById("g_curso_hidden").value = document.getElementById("g_curso_nombre").value;


    // Validar que exista la inscripción
    const inscripcionId = document.getElementById("g_inscripcion").value;
    if (!inscripcionId) {
        alert("No se encontró la inscripción para generar el certificado.");
        return;
    }

    // Confirmación visual (opcional)
    document.getElementById("confirmGenerarCert").style.display = "flex";
}

// Cuando el usuario confirme en el modal de confirmación
function confirmarGenerarCert() {
    const form = document.getElementById("formGenerarCert");
    form.action = "certificados/generar_certificado.php";
    form.method = "POST";
    form.submit();
}







