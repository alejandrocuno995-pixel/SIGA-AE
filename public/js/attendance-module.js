document.addEventListener('DOMContentLoaded', function () {
    var statusSelects = document.querySelectorAll('[data-student-status]');
    var markAllButton = document.querySelector('[data-mark-all]');

    function setStudentStatus(group, value) {
        var statusInput = group.parentElement.querySelector('[data-student-status]');

        if (statusInput) {
            statusInput.value = value;
        }

        group.querySelectorAll('[data-status-option]').forEach(function (button) {
            var selected = button.dataset.statusOption === value;

            button.classList.toggle('is-selected', selected);
            button.classList.remove('attendance-state-P', 'attendance-state-T', 'attendance-state-FI', 'attendance-state-FJ');
            if (selected) {
                button.classList.add('attendance-state-' + value);
            }
            button.setAttribute('aria-pressed', selected ? 'true' : 'false');
        });
    }

    document.querySelectorAll('.attendance-status-options').forEach(function (group) {
        group.addEventListener('click', function (event) {
            var button = event.target.closest('[data-status-option]');
            if (button) {
                setStudentStatus(group, button.dataset.statusOption);
            }
        });
    });

    if (markAllButton) {
        markAllButton.addEventListener('click', function () {
            statusSelects.forEach(function (select) {
                var group = select.parentElement.querySelector('.attendance-status-options');
                if (group) {
                    setStudentStatus(group, 'P');
                }
            });
        });
    }

    document.querySelectorAll('[data-attendance-form]').forEach(function (form) {
        form.addEventListener('reset', function () {
            window.setTimeout(function () {
                var alert = form.querySelector('[data-form-alert]');

                statusSelects.forEach(function (select) {
                    var group = select.parentElement.querySelector('.attendance-status-options');

                    if (group) {
                        setStudentStatus(group, select.value);
                    }
                });

                if (alert) {
                    alert.hidden = true;
                    alert.textContent = '';
                    alert.classList.remove('attendance-alert-error', 'attendance-alert-info');
                }
            }, 0);
        });
    });

    function showAlert(form, message, isError) {
        var alert = form.querySelector('[data-form-alert]');

        if (!alert) {
            return;
        }

        alert.textContent = message;
        alert.hidden = false;
        alert.classList.toggle('attendance-alert-info', !isError);
        alert.classList.toggle('attendance-alert-error', isError);
    }

    document.querySelectorAll('[data-attendance-form]').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            event.preventDefault();

            var missingField = Array.prototype.find.call(
                form.querySelectorAll('[required]'),
                function (field) {
                    return !field.value.trim();
                }
            );
            var missingStatus = Array.prototype.some.call(statusSelects, function (select) {
                return !select.value;
            });

            if (missingField) {
                showAlert(form, 'Completa todos los campos obligatorios, incluido el tema de la sesión.', true);
                missingField.focus();
                return;
            }

            if (missingStatus) {
                showAlert(form, 'Asigna un estado (P, T, FI o FJ) a cada estudiante antes de guardar.', true);
                var firstMissingStatus = Array.prototype.find.call(statusSelects, function (select) {
                    return !select.value;
                });
                firstMissingStatus.parentElement.querySelector('[data-status-option]').focus();
                return;
            }

            showAlert(form, 'Validación completada. El guardado requiere conexión con el servicio de asistencia.', false);
        });
    });

    var fileInput = document.querySelector('[data-justification-file]');
    if (fileInput) {
        fileInput.addEventListener('change', function () {
            var file = fileInput.files && fileInput.files[0];
            var fileName = document.querySelector('[data-file-name]');

            if (fileName) {
                fileName.textContent = file ? file.name : 'Ningún archivo seleccionado';
            }
        });
    }

    document.querySelectorAll('[data-justification-form]').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            event.preventDefault();

            var requiredField = Array.prototype.find.call(
                form.querySelectorAll('[required]'),
                function (field) {
                    return !field.value.trim();
                }
            );
            var file = fileInput && fileInput.files ? fileInput.files[0] : null;

            if (requiredField) {
                showAlert(form, 'Completa estudiante, falta FI, motivo, número de documento y archivo adjunto.', true);
                requiredField.focus();
                return;
            }

            if (!file) {
                showAlert(form, 'Adjunta un archivo en formato PDF, JPG o PNG (máximo 5 MB).', true);
                fileInput.focus();
                return;
            }

            var allowedTypes = ['application/pdf', 'image/jpeg', 'image/png'];
            var allowedExtensions = /\.(pdf|jpe?g|png)$/i;
            if (!allowedExtensions.test(file.name) || (file.type && !allowedTypes.includes(file.type))) {
                showAlert(form, 'Formato no permitido. Adjunta un archivo PDF, JPG o PNG.', true);
                fileInput.focus();
                return;
            }

            if (file.size > 5 * 1024 * 1024) {
                showAlert(form, 'El archivo supera el tamaño máximo permitido de 5 MB.', true);
                fileInput.focus();
                return;
            }

            showAlert(form, 'Validación completada. El guardado requiere conexión con el servicio de asistencia.', false);
        });
    });

    document.querySelectorAll('[data-filter-form]').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            event.preventDefault();

            var requiredField = Array.prototype.find.call(
                form.querySelectorAll('[required]'),
                function (field) {
                    return !field.value.trim();
                }
            );
            var alert = document.querySelector('[data-filter-alert]');

            if (requiredField) {
                if (alert) {
                    alert.textContent = 'Período y Curso son obligatorios para consultar el consolidado.';
                    alert.hidden = false;
                }
                requiredField.focus();
                return;
            }

            if (alert) {
                alert.textContent = 'Filtros validados. La consulta requiere conexión con el servicio de asistencia.';
                alert.hidden = false;
            }
        });
    });
});
