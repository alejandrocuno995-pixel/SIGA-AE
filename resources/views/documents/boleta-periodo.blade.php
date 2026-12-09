<!doctype html><html lang="es"><head><meta charset="utf-8"><title>Boleta de notas</title>
<style>
@page { margin: 32px; } body { font-family: "DejaVu Sans", sans-serif; font-size: 10px; color: #222; }
h1 { font-size: 15px; } h2 { font-size: 13px; } h3 { font-size: 11px; margin-top: 18px; }
table { width: 100%; border-collapse: collapse; margin: 10px 0; } th, td { padding: 6px; border: 1px solid #ccc; text-align: left; } th { background: #eee; }
thead { display: table-header-group; } tr { page-break-inside: avoid; } p { line-height: 1.5; }
</style></head><body><h1>{{ config('institution.name') }}</h1>
@include('partials.period-report-card')
<p>Emitido: {{ $issuedAt->format('d/m/Y H:i') }}</p>
</body></html>
