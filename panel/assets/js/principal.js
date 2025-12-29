// MENU TOGGLE
const toggleBtn = document.getElementById('toggle-btn');
const sidebar = document.getElementById('sidebar');

toggleBtn.addEventListener('click', () => {
    sidebar.classList.toggle('collapsed');
});


// dropdown header user
const headerMenuBtn = document.getElementById('headerMenuBtn');
const userDropdown = document.getElementById('userDropdown');

if (headerMenuBtn && userDropdown) {
    headerMenuBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        userDropdown.classList.toggle('show');
    });

    // cerrar al click fuera
    window.addEventListener('click', (e) => {
        if (!userDropdown.contains(e.target) && !headerMenuBtn.contains(e.target)) {
            userDropdown.classList.remove('show');
        }
    });
}


// Obtener la ruta actual (sin dominio, ni parámetros)
const currentPath = window.location.pathname.split("/").pop();

// Obtener todos los elementos con la clase 'menu-item'
const menuItems = document.querySelectorAll(".menu .menu-item");

menuItems.forEach(item => {
    // Obtener el href del <a> y compararlo con la ruta actual
    const itemPath = item.getAttribute("href");

    if (itemPath === currentPath || (itemPath === "index" && currentPath === "")) {
        item.classList.add("active");
    } else {
        item.classList.remove("active");
    }
});

// ===== TOAST DE BIENVENIDA =====
const toast = document.getElementById("toastBienvenida");

if (toast) {
    setTimeout(() => {
        toast.classList.add("show");
    }, 400); // Delay para animación suave

    setTimeout(() => {
        toast.classList.remove("show");
    }, 3500); // 3 segundos visible
}

// ==== LOGOUT MODAL ====
const logoutButtons = document.querySelectorAll("#logoutSidebar, #logoutLink");
const modal = document.getElementById("logoutModal");
const btnConfirm = document.getElementById("confirmLogout");
const btnCancel = document.getElementById("cancelLogout");

// Abrir modal al hacer clic en cerrar sesión
logoutButtons.forEach(btn => {
    btn.addEventListener("click", function (e) {
        e.preventDefault();
        modal.style.display = "flex";
    });
});

// Confirmar cierre de sesión
btnConfirm.addEventListener("click", () => {
    window.location.href = "salir.php";
});

// Cancelar
btnCancel.addEventListener("click", () => {
    modal.style.display = "none";
});
