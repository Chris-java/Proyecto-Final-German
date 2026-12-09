document.addEventListener("DOMContentLoaded", () => {
    const btnMenu = document.getElementById("btnMenu");
    const navPrincipal = document.getElementById("navPrincipal");

    if (btnMenu && navPrincipal) {
        btnMenu.addEventListener("click", () => {
            const abierto = navPrincipal.classList.toggle("abierto");
            btnMenu.setAttribute("aria-expanded", abierto ? "true" : "false");
        });
    }

    const paginaActual = window.location.pathname.split("/").pop() || "dashboard.php";
    document.querySelectorAll(".nav-links a").forEach((enlace) => {
        if (enlace.getAttribute("href") === paginaActual) {
            enlace.classList.add("activo");
        }
    });

    const rolUsuario = document.body.dataset.rol || "invitado";
    if (rolUsuario !== "admin") {
        document.querySelectorAll("[data-solo-admin]").forEach((el) => el.remove());
    }

    const alertaDiv = document.getElementById("alertaDinamica");
    window.mostrarAlerta = (mensaje, tipo = "error") => {
        if (!alertaDiv) return;
        alertaDiv.textContent = mensaje;
        alertaDiv.className = `alerta ${tipo}`;
        alertaDiv.scrollIntoView({ behavior: "smooth", block: "nearest" });
    };

    const formEncuesta = document.getElementById("formEncuesta");
    if (formEncuesta) {
        formEncuesta.addEventListener("submit", (e) => {
            const selectEdad = formEncuesta.querySelector("[name='rango_edad']");
            const inputsHoras = formEncuesta.querySelectorAll("input[type='number']");
            let sumaHoras = 0;
            let hayError = false;

            selectEdad.classList.remove("invalido");
            if (!selectEdad.value) {
                selectEdad.classList.add("invalido");
                mostrarAlerta("Por favor selecciona tu rango de edad antes de enviar.", "error");
                e.preventDefault();
                return;
            }

            inputsHoras.forEach((input) => {
                input.classList.remove("invalido");
                const val = parseFloat(input.value);
                if (isNaN(val) || val < 0 || val > 24) {
                    input.classList.add("invalido");
                    hayError = true;
                } else {
                    sumaHoras += val;
                }
            });

            if (hayError) {
                mostrarAlerta("Verifica que todas las horas estén entre 0 y 24.", "error");
                e.preventDefault();
                return;
            }

            if (sumaHoras <= 0) {
                mostrarAlerta("Debes registrar más de 0 horas en al menos una aplicación.", "advertencia");
                e.preventDefault();
                return;
            }

            if (sumaHoras > 24) {
                mostrarAlerta(`La suma total (${sumaHoras} hrs) no puede superar las 24 horas diarias.`, "error");
                e.preventDefault();
            }
        });
    }

    const modal = document.getElementById("modalConfirmacion");
    const modalMensaje = document.getElementById("modalMensaje");
    const btnCancelar = document.getElementById("btnModalCancelar");
    const btnConfirmar = document.getElementById("btnModalConfirmar");
    let formularioPendiente = null;

    document.querySelectorAll(".form-eliminar-app").forEach((form) => {
        form.addEventListener("submit", (e) => {
            e.preventDefault();
            formularioPendiente = form;
            const nombreApp = form.dataset.nombreApp || "esta aplicación";
            if (modalMensaje) {
                modalMensaje.textContent = `¿Seguro que deseas eliminar "${nombreApp}"? Esta acción no se puede deshacer.`;
            }
            if (modal) modal.classList.remove("oculto");
        });
    });

    if (btnCancelar && modal) {
        btnCancelar.addEventListener("click", () => {
            modal.classList.add("oculto");
            formularioPendiente = null;
        });
    }

    if (btnConfirmar && modal) {
        btnConfirmar.addEventListener("click", () => {
            modal.classList.add("oculto");
            if (formularioPendiente) formularioPendiente.submit();
        });
    }
});