/**
 * SIGA-AE · Interacciones ligeras (sin dependencias)
 */
document.addEventListener('DOMContentLoaded', function () {
    // Cierra los menús desplegables al hacer clic fuera de ellos.
    document.addEventListener('click', function (event) {
        document.querySelectorAll('details.dd[open]').forEach(function (dd) {
            if (!dd.contains(event.target)) {
                dd.open = false;
            }
        });
    });

    // Muestra los roles seleccionados en el botón del desplegable.
    document.querySelectorAll('details.dd[data-summary]').forEach(function (dd) {
        var output = dd.querySelector('[data-dd-value]');

        if (!output) {
            return;
        }

        var emptyText = output.getAttribute('data-empty') || 'Seleccionar';

        var refresh = function () {
            var labels = Array.prototype.slice
                .call(dd.querySelectorAll('input[type="checkbox"]:checked'))
                .map(function (input) {
                    return input.getAttribute('data-label') || input.value;
                });

            output.textContent = labels.length ? labels.join(', ') : emptyText;
        };

        dd.addEventListener('change', refresh);
        refresh();
    });

    // Confirmación para acciones destructivas.
    document.querySelectorAll('[data-confirm]').forEach(function (element) {
        element.addEventListener('click', function (event) {
            if (!window.confirm(element.getAttribute('data-confirm'))) {
                event.preventDefault();
            }
        });
    });
});
