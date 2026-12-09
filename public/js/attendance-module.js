document.addEventListener('DOMContentLoaded', function () {
    function setStatus(group, value) {
        const input = group.parentElement.querySelector('[data-student-status]');
        if (input) input.value = value;
        group.querySelectorAll('[data-status-option]').forEach(button => {
            const selected = button.dataset.statusOption === value;
            button.classList.toggle('is-selected', selected);
            ['P','T','FI','FJ'].forEach(code => button.classList.toggle('attendance-state-' + code, selected && code === value));
            button.setAttribute('aria-pressed', String(selected));
        });
    }
    document.querySelectorAll('.attendance-status-options').forEach(group => group.addEventListener('click', event => {
        const button = event.target.closest('[data-status-option]');
        if (button) setStatus(group, button.dataset.statusOption);
    }));
    document.querySelectorAll('[data-mark-all]').forEach(button => button.addEventListener('click', () => {
        button.form.querySelectorAll('.attendance-status-options').forEach(group => setStatus(group, 'P'));
    }));
    document.querySelectorAll('[data-justification-form]').forEach(form => form.addEventListener('submit', event => {
        const file = form.querySelector('[data-justification-file]')?.files[0];
        if (file && (!/\.(pdf|jpe?g|png)$/i.test(file.name) || file.size > 5 * 1024 * 1024)) {
            event.preventDefault();
            const alert = form.querySelector('[data-form-alert]');
            alert.hidden = false; alert.textContent = 'Adjunta un PDF, JPG o PNG de hasta 5 MB.';
        }
    }));
});
