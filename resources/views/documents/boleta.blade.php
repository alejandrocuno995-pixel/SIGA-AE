<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Boleta individual de notas</title>
    <style>
        @page {
            margin: 40px 44px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: "DejaVu Sans", sans-serif;
            font-size: 10px;
            color: #1c1c1c;
            margin: 0;
        }

        .head {
            text-align: center;
            border-bottom: 1px solid #c9c9c9;
            padding-bottom: 12px;
            margin-bottom: 20px;
        }

        .institution {
            font-size: 10px;
            font-weight: bold;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .title {
            font-size: 15px;
            font-weight: bold;
            letter-spacing: 1.4px;
            text-transform: uppercase;
            margin-top: 7px;
        }

        .subtitle {
            font-size: 9px;
            color: #5c5c5c;
            margin-top: 6px;
        }

        .meta {
            font-size: 10px;
            line-height: 2;
            margin-bottom: 18px;
        }

        .meta .label {
            font-weight: bold;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #f1f1f1;
            border: 1px solid #dcdcdc;
            font-size: 8.5px;
            font-weight: bold;
            text-align: left;
            padding: 7px 8px;
        }

        td {
            border: 1px solid #e6e6e6;
            font-size: 9.5px;
            padding: 7px 8px;
        }

        .num {
            text-align: right;
        }

        .center {
            text-align: center;
        }

        .note {
            border: 1px solid #d8d8d8;
            padding: 14px 16px;
            margin-top: 26px;
        }

        .note-title {
            font-size: 10px;
            font-weight: bold;
            margin-bottom: 6px;
        }

        .note-text {
            font-size: 9px;
            line-height: 1.8;
        }

        .footnote {
            font-size: 8.5px;
            color: #5c5c5c;
            margin-top: 22px;
        }

        .signature {
            width: 46%;
            margin: 62px auto 0;
            text-align: center;
            font-size: 9px;
        }

        .signature .line {
            border-top: 1px solid #9e9e9e;
            padding-top: 5px;
        }
    </style>
</head>
<body>
    <div class="head">
        <div class="institution">{{ config('institution.name') }}</div>
        <div class="title">Boleta individual de notas</div>
        <div class="subtitle">Período académico {{ $offering->period->name }}</div>
    </div>

    <div class="meta">
        <span class="label">Estudiante:</span> {{ $student->full_name }}
        &nbsp;&nbsp;<span class="label">Código:</span> {{ $student->academic_identifier }}<br>
        <span class="label">Programa:</span> {{ $offering->course->program->name }}<br>
        <span class="label">Semestre:</span> {{ $offering->semester }}
        &nbsp;&nbsp;<span class="label">Sección:</span> {{ $offering->section }}
        &nbsp;&nbsp;<span class="label">Turno:</span> {{ $offering->turn }}
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 30%;">Unidad didáctica</th>
                @foreach ($evaluations as $evaluation)
                    <th class="center" style="width: 14%;">{{ $evaluation->name }}</th>
                @endforeach
                <th class="center" style="width: 13%;">Nota final</th>
                <th style="width: 15%;">Condición</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{ $offering->course->name }}</td>
                @foreach ($evaluations as $evaluation)
                    @php $score = $scores->get($evaluation->id)?->score; @endphp
                    <td class="num">{{ $score === null ? '—' : number_format($score, 2) }}</td>
                @endforeach
                <td class="num">{{ $summary['final'] ?? '—' }}</td>
                <td>{{ $summary['condition'] }}</td>
            </tr>
        </tbody>
    </table>

    <div class="note">
        <div class="note-title">Asistencia del curso</div>
        <div class="note-text">
            {{ $summary['attendance']['total'] }} sesiones ·
            P: {{ $summary['attendance']['p'] }} ·
            T: {{ $summary['attendance']['t'] }} ·
            FI: {{ $summary['attendance']['fi'] }} ·
            FJ: {{ $summary['attendance']['fj'] }} ·
            Faltas injustificadas: {{ number_format($summary['attendance']['fi_percent'], 2) }} %
        </div>
    </div>

    <div class="footnote">
        Escala de calificación: {{ config('institution.grading.min') }} a {{ config('institution.grading.max') }}
        &nbsp;·&nbsp; Documento emitido el {{ $issuedAt->format('d/m/Y H:i') }}
    </div>

    <div class="signature">
        <div class="line">Coordinación académica</div>
    </div>
</body>
</html>
