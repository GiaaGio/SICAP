// JavaScript para activar el menú hamburguesa
document.getElementById("menu-toggle").addEventListener("click", function() {
    var navLinks = document.getElementById("nav-links");
    
    // Alternar la clase 'active' para mostrar/ocultar el menú
    navLinks.classList.toggle("active");
});


// ------------ PARPADEO DEL TÍTULO ------------
document.addEventListener("visibilitychange", () => {
    const tituloOriginal = document.title;
    if (document.hidden) {
        let mostrarOriginal = false;
        window._blink = setInterval(() => {
            document.title = mostrarOriginal ? tituloOriginal : "⚠️ ¡Vuelve pronto!";
            mostrarOriginal = !mostrarOriginal;
        }, 1500);
    } else {
        clearInterval(window._blink);
        document.title = tituloOriginal;
    }
});

// ------------ MODAL POLÍTICAS ------------
document.addEventListener("DOMContentLoaded", () => {
    const openBtn = document.getElementById('open-privacy-policy');
    const closeBtn = document.getElementById('close-privacy-policy');
    const modal = document.getElementById('privacy-modal');

    if (openBtn) openBtn.onclick = (e) => { e.preventDefault(); modal.classList.add("is-visible"); };
    if (closeBtn) closeBtn.onclick = () => modal.classList.remove("is-visible");

    window.onclick = (e) => { if (e.target === modal) modal.classList.remove("is-visible"); };
    document.onkeydown = (e) => { if (e.key === "Escape") modal.classList.remove("is-visible"); };
});


// ------------ MODAL ÉXITO ------------
document.addEventListener("DOMContentLoaded", () => {
    const successModal = document.getElementById("success-modal");

    const url = new URL(window.location.href);

    if (url.searchParams.get("inscrito") === "1") {

        successModal.classList.add("is-visible");

        // Limpia la URL para evitar que vuelva a aparecer el modal
        url.searchParams.delete("inscrito");
        window.history.replaceState({}, "", url);
    }
    btnContinuar.onclick = () => successModal.classList.remove("is-visible");

    window.onclick = (e) => {
        if (e.target === successModal) successModal.classList.remove("is-visible");
    };
});

document.addEventListener("DOMContentLoaded", () => {
    const form = document.getElementById("inscripcionForm");
    const msgContainer = document.getElementById("msgAdvertencia");

    form.addEventListener("submit", function (e) {
        e.preventDefault(); // Evita el envío hasta validar

        let camposValidos = true;
        let checkboxesMarcados = true;

        // Validar campos requeridos
        const requiredFields = form.querySelectorAll("input[required], input[type=email][required]");
        requiredFields.forEach(field => {
            if (!field.value.trim()) {
                camposValidos = false;
            }
        });

        // Validar checkboxes
        const chkAutorizo = document.getElementById("chk_autorizo");
        const chkPoliticas = document.getElementById("chk_politicas");
        if (!chkAutorizo.checked || !chkPoliticas.checked) {
            checkboxesMarcados = false;
        }

        // Generar mensaje según lo que falte
        if (!camposValidos && !checkboxesMarcados) {
            msgContainer.innerHTML = "Por favor complete todos los campos requeridos y marque ambas casillas.";
            msgContainer.style.display = "flex";
        } else if (!camposValidos) {
            msgContainer.innerHTML = "Por favor complete todos los campos requeridos.";
            msgContainer.style.display = "flex";
        } else if (!checkboxesMarcados) {
            msgContainer.innerHTML = "Por favor marque ambas casillas para continuar.";
            msgContainer.style.display = "flex";
        } else {
            msgContainer.style.display = "none";
            form.dispatchEvent(new Event("validado"));
        }

    });
});

document.addEventListener("DOMContentLoaded", function () {
    const modal = document.getElementById("pdfModal");
    const iframe = document.getElementById("pdfFrame");
    const closeBtn = document.querySelector(".pdf-close");

    // Abrir modal al hacer click en cualquier botón "Ver PDF"
    document.querySelectorAll(".view-button").forEach(btn => {
        btn.addEventListener("click", function () {
            const file = btn.getAttribute("data-file");
            // Cambiar la URL según tu estructura (si PDFs están en download seguro)
            iframe.src = "view.php?file=" + encodeURIComponent(file);
            modal.style.display = "block";
        });
    });

    // Cerrar modal
    closeBtn.addEventListener("click", function () {
        modal.style.display = "none";
        iframe.src = ""; // limpiar iframe
    });

    // Cerrar modal al hacer click fuera del contenido
    window.addEventListener("click", function (e) {
        if (e.target == modal) {
            modal.style.display = "none";
            iframe.src = "";
        }
    });
});

document.addEventListener('DOMContentLoaded', function() {
    const filterHeader = document.getElementById('filter-header');
    const categoryList = document.getElementById('category-list');
    
    // Solo aplica el acordeón si estamos en una pantalla pequeña (opcional)
    // Usaremos las IDs para simplicidad.

    if (filterHeader && categoryList) {
        filterHeader.addEventListener('click', function() {
            // 1. Alternar la clase 'active' en el encabezado
            filterHeader.classList.toggle('active');
            
            // 2. Alternar la visibilidad de la lista de categorías
            categoryList.classList.toggle('active');
        });
    }
});
