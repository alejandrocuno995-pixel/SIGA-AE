@extends('layouts.app')

@section('content')
<style>
    .matriz td, .matriz th { vertical-align: middle; text-align: center; }
    .nota-input { width: 75px; text-align: center; }
    .nota-input.invalid { border-color: #dc3545; background: #f8d7da; }
    .prom-final.aprobado { color: #198754; font-weight: 700; }
    .prom-final.desaprobado { color: #dc3545; font-weight: 700; }
    .matriz thead th { position: sticky; top: 0; background: #f8f9fa; z-index: 1; }
</style>

<div class="container-fluid">
    <h2>Registro de calificaciones</h2>
    <p class="text-muted">{{ $carga->unidadDidactica->nombre ?? '' }} — Sección {{ $carga->seccion->nombre ?? '' }} / {{ $carga->turno->nombre ?? '' }}</p>

    @if(session('ok')) <div class="alert alert-success">{{ session('ok') }}</div> @endif
    @if($errors->any())
        <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
    @endif

    @if(abs($sumaPesos - 100) > 0.01)
        <div class="alert alert-warning">
            Las ponderaciones suman {{ number_format($sumaPesos, 2) }} %. Deben sumar 100 % para obtener el promedio final.
            <a href="{{ route('criterios.index', $carga->id_carga) }}">Configurar criterios</a>
        </div>
    @endif

    <form id="form-notas" method="POST" action="{{ route('calificaciones.store', $carga->id_carga) }}">
        @csrf
        <div class="table-responsive">
        <table class="table table-bordered table-sm matriz" id="matriz">
            <thead>
                <tr>
                    <th>#</th>
                    <th class="text-start">Estudiante</th>
                    @foreach($criterios as $c)
                        <th title="{{ $c->nombre }}">
                            {{ \Illuminate\Support\Str::limit($c->nombre, 18) }}<br>
                            <small>{{ $c->tipo === 'RECUPERACION' ? 'Recup.' : number_format($c->porcentaje, 0) . '%' }}</small>
                        </th>
                    @endforeach
                    <th>Prom. parcial</th>
                    <th>Prom. final</th>
                </tr>
            </thead>
            <tbody>
            @foreach($matriculas as $i => $m)
                @php($r = $resumen[$m->id_matricula])
                <tr data-matricula="{{ $m->id_matricula }}">
                    <td>{{ $i + 1 }}</td>
                    <td class="text-start">{{ $m->estudiante->apellidos }}, {{ $m->estudiante->nombres }}</td>
                    @foreach($criterios as $c)
                        <td>
                            <input type="number" inputmode="decimal" min="0" max="20" step="0.01"
                                   class="form-control form-control-sm nota-input"
                                   name="notas[{{ $m->id_matricula }}][{{ $c->id_criterio }}]"
                                   data-peso="{{ $c->porcentaje }}"
                                   data-recup="{{ $c->tipo === 'RECUPERACION' ? 1 : 0 }}"
                                   value="{{ $notas[$m->id_matricula][$c->id_criterio] ?? '' }}">
                        </td>
                    @endforeach
                    <td class="prom-parcial">{{ number_format($r['parcial'], 2) }}</td>
                    <td class="prom-final {{ $r['final'] === null ? '' : ($r['aprobado'] ? 'aprobado' : 'desaprobado') }}">{{ $r['final'] ?? '—' }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
        </div>

        <button type="submit" id="btn-guardar" class="btn btn-primary">Guardar calificaciones</button>
        <a href="{{ route('criterios.index', $carga->id_carga) }}" class="btn btn-outline-secondary">Criterios</a>
        <span id="msg-error" class="text-danger ms-2" hidden>Corrija las notas marcadas en rojo (00 a 20).</span>
    </form>
</div>

<script>
(function () {
    const form = document.getElementById('form-notas');
    const btn = document.getElementById('btn-guardar');
    const msg = document.getElementById('msg-error');

    // Redondeo institucional: 0.5 a favor del estudiante
    const redondear = n => Math.floor(n + 0.5 + 1e-9);

    function esValida(v) {
        if (v === '') return true;
        const n = Number(v);
        return Number.isFinite(n) && n >= 0 && n <= 20 && /^\d{1,2}(\.\d{1,2})?$/.test(v);
    }

    function recalcularFila(tr) {
        let parcial = 0, completo = false, hayBase = false, recup = null;
        completo = true;

        tr.querySelectorAll('.nota-input').forEach(inp => {
            const esRecup = inp.dataset.recup === '1';
            const val = inp.value.trim();
            const valida = esValida(val) && val !== '';

            if (esRecup) { if (valida) recup = Number(val); return; }

            hayBase = true;
            if (!valida) { completo = false; return; }
            parcial += Number(val) * Number(inp.dataset.peso) / 100;
        });

        parcial = Math.round(parcial * 100) / 100;
        const tdFinal = tr.querySelector('.prom-final');
        tr.querySelector('.prom-parcial').textContent = parcial.toFixed(2);

        tdFinal.classList.remove('aprobado', 'desaprobado');
        if (hayBase && completo) {
            let fin = redondear(parcial);
            if (recup !== null) fin = Math.max(fin, redondear(recup));
            tdFinal.textContent = fin;
            tdFinal.classList.add(fin >= 11 ? 'aprobado' : 'desaprobado');
        } else {
            tdFinal.textContent = '—';
        }
    }

    function validarTodo() {
        const hayError = !!form.querySelector('.nota-input.invalid');
        btn.disabled = hayError;
        msg.hidden = !hayError;
    }

    // Bloquea teclas que producen negativos o notación científica
    form.addEventListener('keydown', e => {
        if (e.target.classList.contains('nota-input') && ['-', '+', 'e', 'E'].includes(e.key)) e.preventDefault();
    });

    form.addEventListener('input', e => {
        if (!e.target.classList.contains('nota-input')) return;
        e.target.classList.toggle('invalid', !esValida(e.target.value.trim()));
        recalcularFila(e.target.closest('tr'));
        validarTodo();
    });

    // Navegación tipo planilla con Enter / flechas arriba-abajo
    form.addEventListener('keydown', e => {
        if (!e.target.classList.contains('nota-input')) return;
        if (!['Enter', 'ArrowDown', 'ArrowUp'].includes(e.key)) return;
        e.preventDefault();
        const td = e.target.closest('td');
        const idx = [...td.parentNode.children].indexOf(td);
        const tr = e.key === 'ArrowUp' ? td.parentNode.previousElementSibling : td.parentNode.nextElementSibling;
        const next = tr && tr.children[idx] && tr.children[idx].querySelector('input');
        if (next) { next.focus(); next.select(); }
    });

    form.addEventListener('submit', e => {
        if (form.querySelector('.nota-input.invalid')) e.preventDefault();
    });

    document.querySelectorAll('#matriz tbody tr').forEach(recalcularFila);
})();
</script>
@endsection
