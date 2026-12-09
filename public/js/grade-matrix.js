(() => {
    const form = document.getElementById('grade-matrix');
    if (!form) return;
    if (form.dataset.closed === '1') {
        document.getElementById('save-matrix').disabled = true;
        form.addEventListener('submit', event => event.preventDefault());
        return;
    }
    const button = document.getElementById('save-matrix');
    const status = document.getElementById('matrix-status');
    let saving = false;
    const valid = value => value === '' || (/^\d{1,2}(\.\d{1,2})?$/.test(value) && Number(value) >= 0 && Number(value) <= 20);
    const round = value => Math.floor(value + 0.5 + 1e-9);
    function calculate(row) {
        let weighted = 0, complete = Math.abs(Number(form.dataset.total) - 100) < 0.001, recovery = null, base = 0;
        row.querySelectorAll('.matrix-score').forEach(input => {
            const value = input.value.trim(), ok = valid(value);
            input.classList.toggle('is-invalid', !ok);
            input.setAttribute('aria-invalid', String(!ok));
            if (input.dataset.recovery === '1') {
                if (ok && value !== '') recovery = Number(value);
                return;
            }
            base++;
            if (!ok || value === '') complete = false;
            else weighted += Number(value) * Number(input.dataset.weight) / 100;
        });
        weighted = Math.round((weighted + Number.EPSILON) * 100) / 100;
        const ready = complete && base > 0;
        const final = ready ? Math.max(round(weighted), recovery === null ? 0 : round(recovery)) : null;
        row.querySelector('.matrix-average').textContent = ready ? weighted.toFixed(2) : '—';
        row.querySelector('.matrix-final').textContent = final === null ? '—' : final;
        row.querySelector('.matrix-condition').textContent = row.dataset.dpi === '1' ? 'DPI' : final === null ? 'Pendiente' : final >= Number(form.dataset.passing) ? 'Aprobado' : 'Desaprobado';
        button.disabled = saving || !!form.querySelector('[aria-invalid="true"]');
    }
    form.querySelectorAll('tbody tr').forEach(calculate);
    form.addEventListener('input', event => {
        if (!event.target.matches('.matrix-score')) return;
        calculate(event.target.closest('tr'));
        status.textContent = 'Hay cambios sin guardar.';
    });
    form.addEventListener('keydown', event => {
        if (!event.target.matches('.matrix-score')) return;
        if (['-', '+', 'e', 'E'].includes(event.key)) event.preventDefault();
        if (!['Enter', 'ArrowDown', 'ArrowUp'].includes(event.key)) return;
        event.preventDefault();
        const cell = event.target.closest('td'), row = cell.parentElement;
        const index = Array.from(row.children).indexOf(cell);
        const nextRow = event.key === 'ArrowUp' ? row.previousElementSibling : row.nextElementSibling;
        const next = nextRow?.children[index]?.querySelector('input');
        if (next) { next.focus(); next.select(); }
    });
    form.addEventListener('submit', async event => {
        event.preventDefault();
        if (saving || form.querySelector('[aria-invalid="true"]')) return;
        const payload = new FormData(form);
        const inputs = form.querySelectorAll('.matrix-score');
        inputs.forEach(input => { input.readOnly = true; });
        saving = true; button.disabled = true; status.textContent = 'Guardando calificaciones…';
        try {
            const response = await fetch(form.action, {method: 'POST', body: payload, headers: {'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest'}});
            const result = await response.json();
            if (!response.ok) throw new Error(result.errors ? Object.values(result.errors).flat().join(' ') : result.message || 'No se pudo guardar.');
            status.textContent = result.message;
        } catch (error) {
            status.textContent = error.message || 'No se pudo guardar. Revisa la conexión e intenta nuevamente.';
        } finally {
            inputs.forEach(input => { input.readOnly = false; });
            saving = false; button.disabled = !!form.querySelector('[aria-invalid="true"]');
        }
    });
})();
