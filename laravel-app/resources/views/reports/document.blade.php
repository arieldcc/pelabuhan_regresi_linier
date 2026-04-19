<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>{{ $report['title'] }} {{ $report['year'] }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            color: #172b3a;
            font-size: 12px;
            margin: 20px;
        }

        .toolbar {
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
        }

        .toolbar a,
        .toolbar button {
            border: 1px solid #0f5e91;
            background: #0f5e91;
            color: #fff;
            padding: 10px 16px;
            border-radius: 999px;
            text-decoration: none;
            cursor: pointer;
            font-size: 12px;
        }

        .toolbar a.secondary {
            background: #fff;
            color: #0f5e91;
        }

        .report-header {
            text-align: center;
            margin-bottom: 18px;
        }

        .report-header h1 {
            font-size: 18px;
            margin: 0 0 4px;
        }

        .report-header .subtitle {
            font-size: 12px;
            color: #556371;
            margin-bottom: 4px;
        }

        .report-meta {
            margin-bottom: 14px;
            width: 100%;
            border-collapse: collapse;
        }

        .report-meta td {
            padding: 4px 6px;
            vertical-align: top;
        }

        .report-meta td:first-child,
        .report-meta td:nth-child(3) {
            width: 140px;
            font-weight: bold;
        }

        .report-table {
            width: 100%;
            border-collapse: collapse;
        }

        .report-table th,
        .report-table td {
            border: 1px solid #3e5568;
            padding: 8px 6px;
        }

        .report-table thead th,
        .report-table tfoot td {
            background: #e8eef4;
            font-weight: bold;
        }

        .signature {
            margin-top: 36px;
            width: 100%;
        }

        .signature td {
            width: 50%;
            vertical-align: top;
        }

        .signature-box {
            text-align: center;
            padding-top: 12px;
        }

        @media print {
            .toolbar {
                display: none;
            }

            body {
                margin: 0;
            }
        }
    </style>
</head>
<body>
    @if (($mode ?? 'pdf') === 'print')
        <div class="toolbar">
            <div>Pratinjau dokumen laporan.</div>
            <div style="display: flex; gap: 10px;">
                @if ($backUrl)
                    <a href="{{ $backUrl }}" class="secondary">Kembali</a>
                @endif
                <button type="button" onclick="window.print()">Cetak Sekarang</button>
            </div>
        </div>
    @endif

    <div class="report-header">
        <h1>{{ $report['title'] }}</h1>
        <div class="subtitle">Pelabuhan UPP Tilamuta Kelas III</div>
        <div class="subtitle">{{ $report['subtitle'] }}</div>
    </div>

    <table class="report-meta">
        <tr>
            <td>Tahun Laporan</td>
            <td>: {{ $report['year'] }}</td>
            <td>Tanggal Cetak</td>
            <td>: {{ $report['generated_at']->format('d F Y H:i') }}</td>
        </tr>
        <tr>
            <td>Jenis Laporan</td>
            <td>: {{ $report['title'] }}</td>
            <td>Objek Penelitian</td>
            <td>: Bongkar dan Muat Barang Angkutan Laut Antar Pulau</td>
        </tr>
    </table>

    @if ($report['type'] === 'annual-operations')
        @include('reports.partials.annual-operations-table', ['report' => $report])
    @else
        @include('reports.partials.prediction-table', ['report' => $report])
    @endif

    <table class="signature">
        <tr>
            <td></td>
            <td class="signature-box">
                Tilamuta, {{ $report['generated_at']->format('d F Y') }}<br>
                Mengetahui,<br>
                Pimpinan / Penanggung Jawab
                <div style="height: 70px;"></div>
                __________________________
            </td>
        </tr>
    </table>

    @if (($mode ?? 'pdf') === 'print')
        <script>
            window.addEventListener('load', function () {
                window.print();
            });
        </script>
    @endif
</body>
</html>
