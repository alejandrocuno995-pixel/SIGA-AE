<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Acta consolidada de evaluación</title>
    <style>
        @page {
            margin: 32px 36px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: "DejaVu Sans", sans-serif;
            font-size: 9.5px;
            color: #1c1c1c;
            margin: 0;
        }

        .head {
            text-align: center;
            border-bottom: 1px solid #c9c9c9;
            padding-bottom: 10px;
            margin-bottom: 16px;
        }

        .institution {
            font-size: 10px;
            font-weight: bold;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .title {
            font-size: 14px;
            font-weight: bold;
            letter-spacing: 1.4px;
            text-transform: uppercase;
            margin-top: 6px;
        }

        .subtitle {
            font-size: 9px;
            color: #5c5c5c;
            margin-top: 5px;
        }

        .meta {
            font-size: 9.5px;
            line-height: 1.9;
            margin-bottom: 14px;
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
            font-size: 8px;
            font-weight: bold;
            text-align: left;
            padding: 6px 6px;
            line-height: 1.35;
        }

        td {
            border: 1px solid #e6e6e6;
            font-size: 9px;
            padding: 6px 6px;
        }

        .num {
            text-align: right;
        }

        .center {
            text-align: center;
        }

        .summary {
            font-size: 9px;
            margin-top: 14px;
        }

        .signatures {
            width: 100%;
            margin-top: 52px;
        }

        .signatures td {
            border: 0;
            width: 50%;
            text-align: center;
            font-size: 9px;
            padding: 0 30px;
            vertical-align: bottom;
        }

        .signatures .line {
            border-top: 1px solid #9e9e9e;
            padding-top: 5px;
        }

        .footnote {
            font-size: 7.5px;
            color: #6c6c6c;
            margin-top: 26px;
        }
    </style>
</head>
<body>
    <div class="head">
        <div class="institution">{{ config('institution.name') }}</div>
        <div class="title">Acta consolidada de evaluación</div>
        <div class="subtitle">Período académico {{ $offering->period->name }}</div>
    </div>

    <div class="meta">
        <span class="label">Programa:</span> {{ $offering->course->program->name }}<br>
        <span class="label">Unidad didáctica:</span> {{ $offering->course->name }}<br>
        <span class="label">Semestre:</span> {{ $offering->semester }}
        &nbsp;&nbsp;<span class="label">Sección:</span> {{ $offering->section }}
        &nbsp;&nbsp;<span class="label">Turno:</span> {{ $offering->turn }}
        &nbsp;&nbsp;<span class="label">Docente:</span> {{ $offering->teacher->full_name }}
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 11%;">Código</th>
                <th style="width: 24%;">Estudiante</th>
                @foreach ($evaluations as $evaluation)
                    <th class="center" style="width: 9%;">
                        {{ $evaluation->name }}<br>{{ $evaluation->weight }} %
                    </th>
                @endforeach
                <th class="center" style="width: 9%;">Promedio</th>
                <th class="center" style="width: 8%;">Nota final</th>
                <th style="width: 11%;">Condición</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($rows as $row)
                <tr>
                    <td>{{ $row['student']->academic_identifier }}</td>
                    <td>{{ $row['student']->full_name }}</td>
                    @foreach ($evaluations as $evaluation)
                        @php $score = $row['scores']->get($evaluation->id)?->score; @endphp
                        <td class="num">{{ $score === null ? '—' : number_format($score, 2) }}</td>
                    @endforeach
                    <td class="num">{{ $row['average'] === null ? '—' : number_format($row['average'], 2) }}</td>
                    <td class="num">{{ $row['final'] ?? '—' }}</td>
                    <td>{{ $row['condition'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="summary">
        <strong>Resumen:</strong>
        {{ $counts['total'] }} estudiantes ·
        {{ $counts[\App\Services\AcademicService::APROBADO] }} aprobados ·
        {{ $counts[\App\Services\AcademicService::DESAPROBADO] }} {{ $counts[\App\Services\AcademicService::DESAPROBADO] === 1 ? 'desaprobado' : 'desaprobados' }} ·
        {{ $counts[\App\Services\AcademicService::DPI] }} DPI
    </div>

    <table class="signatures">
        <tr>
            <td>
                <div class="line">Docente responsable</div>
            </td>
            <td>
                <div class="line">Coordinación académica</div>
            </td>
        </tr>
    </table>

    <div class="footnote">
        Documento emitido el {{ $issuedAt->format('d/m/Y H:i') }} · Escala de calificación
        {{ config('institution.grading.min') }} a {{ config('institution.grading.max') }} ·
        Acta generada por {{ config('institution.system.name') }}
    </div>
</body>
</html>
