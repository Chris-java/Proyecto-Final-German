document.addEventListener("DOMContentLoaded", () => {
    const secciones = Array.from(document.querySelectorAll(".guia-responsable"));

    if (secciones.length === 0) return;

    const mostrarApartado = () => {
        const idApartado = window.location.hash.slice(1);
        const apartado = idApartado ? document.getElementById(idApartado) : null;

        secciones.forEach((seccion) => {
            seccion.classList.remove("guia-oculto");
            seccion.querySelectorAll(".guia-card").forEach((tarjeta) => {
                tarjeta.classList.remove("guia-oculto");
            });
        });

        if (!apartado) return;

        const seccionSeleccionada = apartado.matches(".guia-responsable")
            ? apartado
            : apartado.closest(".guia-responsable");

        if (!seccionSeleccionada) return;

        secciones.forEach((seccion) => {
            if (seccion !== seccionSeleccionada) {
                seccion.classList.add("guia-oculto");
            }
        });

        if (apartado.matches(".guia-card")) {
            seccionSeleccionada.querySelectorAll(".guia-card").forEach((tarjeta) => {
                if (tarjeta !== apartado) {
                    tarjeta.classList.add("guia-oculto");
                }
            });
        }

        window.requestAnimationFrame(() => {
            apartado.scrollIntoView({ block: "start" });
        });
    };

    mostrarApartado();
    window.addEventListener("hashchange", mostrarApartado);
});