@extends('layouts.app')

@section('title', 'Mi boleta')

@section('content')
    <div class="page-head no-print">
        <div>
            <h1 class="page-title">Mi boleta</h1>
            <p class="page-lead">Documento oficial de notas del período {{ $period?->name }}.</p>
        </div>

        <div class="page-actions">
            <a href="{{ route('reports.boleta.pdf', $rows->first()['enrollment']) }}" class="btn btn-primary">
                Descargar PDF
            </a>
        </div>
    </div>

    <div class="doc-shell">
        <div class="doc">
            <div class="doc-head">
                <div class="doc-institution">{{ config('institution.name') }}</div>
                <div class="doc-title">Boleta individual de notas</div>
                <div class="doc-subtitle">Período académico {{ $period?->name }}</div>
            </div>

            <div class="doc-meta">
                <strong>Estudiante:</strong> {{ $student->full_name }}
                &nbsp;&nbsp;<strong>Código:</strong> {{ $student->username }}<br>
                <strong>Programa:</strong> {{ $rows->first()['enrollment']->offering->course->program->name ?? config('institution.program') }}<br>
                <strong>Semestre:</strong> {{ $rows->first()['enrollment']->offering->semester }}
                &nbsp;&nbsp;<strong>Sección:</strong> {{ $rows->first()['enrollment']->offering->section }}
                &nbsp;&nbsp;<strong>Turno:</strong> {{ $rows->first()['enrollment']->offering->turn }}
            </div>

            <table class="doc-table">
                <thead>
                    <tr>
                        <th>Unidad didáctica</th>
                        @foreach ($rows->first()['enrollment']->offering->evaluations as $evaluation)
                            <th class="num">{{ $evaluation->name }}</th>
                        @endforeach
                        <th class="num">Nota final</th>
                        <th>Condición</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($rows as $row)
                        @php $scores = $row['enrollment']->grades->keyBy('evaluation_id'); @endphp
                        <tr>
                            <td>{{ $row['enrollment']->offering->course->name }}</td>
                            @foreach ($row['enrollment']->offering->evaluations as $evaluation)
                                @php $score = $scores->get($evaluation->id)?->score; @endphp
                                <td class="num">{{ $score === null ? '—' : number_format($score, 2) }}</td>
                            @endforeach
                            <td class="num">{{ $row['summary']['final'] ?? '—' }}</td>
                            <td>{{ $row['summary']['condition'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            @foreach ($rows as $row)
                <div class="doc-note">
                    <div class="doc-note-title">Asistencia del curso</div>
                    <div class="doc-note-text">
                        {{ $row['summary']['attendance']['total'] }} sesiones ·
                        P: {{ $row['summary']['attendance']['p'] }} ·
                        T: {{ $row['summary']['attendance']['t'] }} ·
                        FI: {{ $row['summary']['attendance']['fi'] }} ·
                        FJ: {{ $row['summary']['attendance']['fj'] }} ·
                        Faltas injustificadas: {{ number_format($row['summary']['attendance']['fi_percent'], 2) }} %
                    </div>
                </div>
            @endforeach

            <p class="doc-footnote">
                Escala de calificación: {{ config('institution.grading.min') }} a {{ config('institution.grading.max') }}
            </p>

            <div class="doc-signatures">
                <div class="doc-signature">
                    <div class="line"></div>
                    Coordinación académica
                </div>
            </div>
        </div>
    </div>
@endsection
