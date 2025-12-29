document.addEventListener("DOMContentLoaded", () => {
  const togglePassword = document.getElementById("togglePassword");
  const passwordInput = document.getElementById("password");
  const icon = togglePassword.querySelector("i"); // Accedemos al <i>

  if (togglePassword && passwordInput && icon) {
    togglePassword.addEventListener("click", () => {
      const isPassword = passwordInput.type === "password";
      passwordInput.type = isPassword ? "text" : "password";

      // Cambiar icono de ojo
      icon.classList.toggle("fa-eye");
      icon.classList.toggle("fa-eye-slash");
    });
  }
});

// Mostrar popup si hay error
document.addEventListener("DOMContentLoaded", () => {
  const params = new URLSearchParams(window.location.search);
  if (params.has("error")) {
    const popup = document.querySelector(".popup-error");
    popup.classList.add("show");

    // Quitar el parámetro ?error de la URL
    window.history.replaceState({}, document.title, window.location.pathname);

    // Ocultar popup después de unos segundos
    setTimeout(() => {
      popup.classList.remove("show");
    }, 1500);
  }
});

