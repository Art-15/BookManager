document.addEventListener('DOMContentLoaded', function () {
    'use strict';

    /* ---------------------------------------------------------
     * Cierra el menú lateral al navegar en dispositivos móviles
     * ------------------------------------------------------- */
    var sidebar = document.getElementById('sidebarMenu');

    if (sidebar) {
        sidebar.querySelectorAll('a.nav-link').forEach(function (link) {
            link.addEventListener('click', function () {
                if (window.innerWidth < 992 && window.bootstrap) {
                    var instancia = bootstrap.Offcanvas.getInstance(sidebar);

                    if (instancia) {
                        instancia.hide();
                    }
                }
            });
        });
    }

    /* ---------------------------------------------------------
     * Autocierre de mensajes flash
     * ------------------------------------------------------- */
    document.querySelectorAll('.alert-auto').forEach(function (alerta) {
        window.setTimeout(function () {
            if (window.bootstrap) {
                bootstrap.Alert.getOrCreateInstance(alerta).close();
            }
        }, 6500);
    });

    /* ---------------------------------------------------------
     * Convierte a mayúsculas los campos marcados
     * ------------------------------------------------------- */
    document.querySelectorAll('[data-uppercase]').forEach(function (input) {
        input.addEventListener('input', function () {
            var inicio = input.selectionStart;
            input.value = input.value.toUpperCase();

            if (inicio !== null) {
                input.setSelectionRange(inicio, inicio);
            }
        });
    });

    /* ---------------------------------------------------------
     * Confirmación opcional en formularios
     * ------------------------------------------------------- */
    document.querySelectorAll('form[data-confirm]').forEach(function (form) {
        form.addEventListener('submit', function (evento) {
            if (!window.confirm(form.dataset.confirm)) {
                evento.preventDefault();
            }
        });
    });

    /* ---------------------------------------------------------
     * Foco automático en el primer campo con error
     * ------------------------------------------------------- */
    var primerError = document.querySelector('.is-invalid');

    if (primerError) {
        primerError.focus({ preventScroll: true });
        primerError.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
});
