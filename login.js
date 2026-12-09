document.addEventListener("DOMContentLoaded", () => {
    const formLogin = document.getElementById("formLogin");
    const dialogoTerminos = document.getElementById("dialogoTerminos");
    const btnRechazar = document.getElementById("btnRechazarTerminos");
    const btnAceptar = document.getElementById("btnAceptarTerminos");
    const campoAceptacion = document.getElementById("terminosAceptados");

    if (!formLogin || !dialogoTerminos || !campoAceptacion) return;

    const aceptacionAlternativa = formLogin.querySelector("[name='terminos_fallback']");

    const salirSinAceptar = () => {
        window.close();
        if (!window.closed) {
            window.location.replace("about:blank");
        }
    };

    formLogin.addEventListener("submit", (evento) => {
        const aceptoTerminos = aceptacionAlternativa
            ? aceptacionAlternativa.checked
            : campoAceptacion.value === "1";

        if (aceptoTerminos) return;

        evento.preventDefault();
        if (!dialogoTerminos.open) {
            if (typeof dialogoTerminos.showModal === "function") {
                dialogoTerminos.showModal();
            } else {
                dialogoTerminos.setAttribute("open", "");
            }
        }
    });

    if (btnAceptar) {
        btnAceptar.addEventListener("click", () => {
            campoAceptacion.value = "1";
            if (aceptacionAlternativa) aceptacionAlternativa.checked = true;
            if (typeof dialogoTerminos.close === "function") {
                dialogoTerminos.close();
            } else {
                dialogoTerminos.removeAttribute("open");
            }
            if (typeof formLogin.requestSubmit === "function") {
                formLogin.requestSubmit();
            } else {
                formLogin.submit();
            }
        });
    }

    if (btnRechazar) {
        btnRechazar.addEventListener("click", () => {
            salirSinAceptar();
        });
    }

    dialogoTerminos.addEventListener("cancel", (evento) => {
        evento.preventDefault();
        salirSinAceptar();
    });

    if (dialogoTerminos.hasAttribute("open") && typeof dialogoTerminos.showModal === "function") {
        dialogoTerminos.removeAttribute("open");
        dialogoTerminos.showModal();
    }
});
