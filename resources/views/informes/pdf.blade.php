<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <style>
        @page { margin: 26px 28px 42px; }
        body { font-family: DejaVu Sans, sans-serif; color: #172033; font-size: 9px; }
        .brand { color: #172554; font-size: 11px; font-weight: bold; letter-spacing: 1.5px; }
        h1 { margin: 8px 0 12px; color: #172554; font-size: 19px; }
        .meta { width: 100%; margin-bottom: 14px; border-collapse: collapse; }
        .meta td { padding: 4px 7px; border: 1px solid #dbe2ea; }
        .meta td:first-child { width: 18%; color: #475569; font-weight: bold; background: #f1f5f9; }
        h2 { margin: 12px 0 5px; padding: 6px 8px; color: #172554; background: #e8eef8; font-size: 11px; page-break-after: avoid; }
        table.data { width: 100%; margin-bottom: 8px; border-collapse: collapse; table-layout: fixed; }
        .data thead { display: table-header-group; }
        .data th { padding: 6px 5px; border: 1px solid #cbd5e1; color: #fff; background: #172554; text-align: left; }
        .data td { padding: 5px; border: 1px solid #dbe2ea; overflow-wrap: break-word; }
        .data tr { page-break-inside: avoid; }
        .note { margin: 12px 0; padding: 8px; border: 1px solid #f3d48b; background: #fffbeb; color: #713f12; font-weight: bold; }
        .empty { color: #64748b; font-style: italic; }
        .footer { position: fixed; bottom: -27px; left: 0; right: 0; padding-top: 6px; border-top: 1px solid #cbd5e1; color: #64748b; text-align: right; font-size: 8px; }
        .page:after { content: counter(page); }
    </style>
</head>
<body>
    <div class="brand">BARSTOCK</div>
    <h1>{{ $title }}</h1>
    <table class="meta"><tbody>
        @foreach ($metadata as [$label, $value])<tr><td>{{ $label }}</td><td>{{ $value }}</td></tr>@endforeach
    </tbody></table>
    @if ($note)<div class="note">{{ $note }}</div>@endif
    @forelse ($groups as $distribuidor => $rows)
        <h2>{{ $distribuidor }}</h2>
        <table class="data">
            <thead><tr>@foreach ($headers as $header)<th>{{ $header }}</th>@endforeach</tr></thead>
            <tbody>@foreach ($rows as $row)<tr>@foreach ($row as $value)<td>{{ $value }}</td>@endforeach</tr>@endforeach</tbody>
        </table>
    @empty
        <p class="empty">No hay datos para incluir en este informe.</p>
    @endforelse
    <div class="footer">BarStock · Informe generado el {{ now()->format('d/m/Y H:i') }} · Página <span class="page"></span></div>
</body>
</html>
