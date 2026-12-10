@extends('teacher.attendance.interfaces.frame', ['interfaceTitle' => 'Consulta consolidada de asistencia'])
@section('title', 'Consulta consolidada de asistencia')
@section('attendance-content')
<section class="attendance-card"><div class="attendance-card-head"><h2>Consolidado por estudiante</h2><span>{{ $summary['sessionCount'] }} sesiones registradas</span></div>
<div class="attendance-table-wrap"><table class="attendance-table"><thead><tr><th>Código</th><th>Estudiante</th><th>P</th><th>T</th><th>FI</th><th>FJ</th><th>% FI</th><th>Situación</th></tr></thead><tbody>
@foreach ($summary['rows'] as $row)
<tr><td>{{ $row['student']->academic_identifier }}</td><td>{{ $row['student']->full_name }}</td>
    @foreach (['p','t','fi','fj'] as $code)<td>{{ $row['attendance'][$code] }}</td>@endforeach
    <td>{{ number_format($row['attendance']['fi_percent'], 2) }}%</td><td>{{ $row['attendance']['situation'] }}</td>
</tr>
@endforeach
</tbody><tfoot><tr><th colspan="2">Totales / Promedio del curso ({{ count($summary['rows']) }} estudiantes)</th>
    @foreach (['p','t','fi','fj'] as $code)<th>{{ collect($summary['rows'])->sum('attendance.'.$code) }}</th>@endforeach
    <th>{{ number_format(collect($summary['rows'])->avg('attendance.fi_percent') ?? 0, 2) }}%</th><th>{{ collect($summary['rows'])->where('attendance.situation', 'DPI')->count() }} DPI</th>
</tr></tfoot></table></div>
<p>Se considera DPI cuando las faltas injustificadas superan el 30 %.</p>
<a class="attendance-button attendance-button-light" href="{{ route('reports.attendance.export', [$offering, 'excel']) }}">Descargar Excel</a>
<a class="attendance-button attendance-button-light" href="{{ route('reports.attendance.export', [$offering, 'csv']) }}">Descargar CSV</a>
</section><p>Referencia de columnas para exportación Excel/CSV: código, estudiante, P, T, FI, FJ, sesiones, porcentaje de FI y situación.</p>
@endsection
