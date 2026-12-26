<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $title }}</title>
    <style>
        @page {
            margin: 18mm 14mm;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #1e293b;
            margin: 0;
            padding: 0;
        }

        .header {
            border-bottom: 2px solid #0f172a;
            padding-bottom: 10px;
            margin-bottom: 14px;
        }

        .header-table {
            width: 100%;
            border-collapse: collapse;
        }

        .header-table td {
            border: none;
            padding: 0;
            vertical-align: bottom;
        }

        .title {
            font-size: 16px;
            font-weight: bold;
            color: #0f172a;
            margin: 0 0 4px 0;
        }

        .subtitle {
            font-size: 10px;
            color: #475569;
            margin: 0;
        }

        .meta {
            text-align: right;
            font-size: 9px;
            color: #64748b;
        }

        table.data-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: auto;
        }

        table.data-table thead {
            display: table-header-group;
        }

        table.data-table tr {
            page-break-inside: avoid;
        }

        table.data-table th {
            background-color: #1e293b;
            color: #ffffff;
            font-weight: bold;
            text-align: left;
            padding: 7px 8px;
            border: 1px solid #1e293b;
            font-size: 9px;
            text-transform: uppercase;
        }

        table.data-table td {
            padding: 6px 8px;
            border: 1px solid #cbd5e1;
            vertical-align: top;
            word-wrap: break-word;
        }

        table.data-table tbody tr:nth-child(even) {
            background-color: #f8fafc;
        }

        .text-right {
            text-align: right !important;
        }

        .empty-row {
            text-align: center;
            color: #64748b;
            padding: 18px 8px;
            font-style: italic;
        }

        .footer {
            margin-top: 12px;
            font-size: 9px;
            color: #64748b;
            text-align: right;
        }
    </style>
</head>
<body>
    <div class="header">
        <table class="header-table">
            <tr>
                <td>
                    <div class="title">{{ $title }}</div>
                    @if(!empty($subtitle))
                        <div class="subtitle">{{ $subtitle }}</div>
                    @endif
                </td>
                <td class="meta">
                    Dicetak pada: {{ $generatedAt }}<br>
                    Total Data: {{ count($rows) }}
                </td>
            </tr>
        </table>
    </div>

    <table class="data-table">
        <thead>
            <tr>
                @foreach($headings as $index => $heading)
                    <th class="{{ in_array($index, $rightAlignColumns ?? [], true) ? 'text-right' : '' }}">
                        {{ $heading }}
                    </th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @forelse($rows as $row)
                <tr>
                    @foreach($row as $index => $cell)
                        <td class="{{ in_array($index, $rightAlignColumns ?? [], true) ? 'text-right' : '' }}">
                            {{ $cell }}
                        </td>
                    @endforeach
                </tr>
            @empty
                <tr>
                    <td colspan="{{ count($headings) }}" class="empty-row">
                        Belum ada data untuk diekspor.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Poliklinik App &mdash; Dokumen diekspor secara otomatis
    </div>
</body>
</html>
