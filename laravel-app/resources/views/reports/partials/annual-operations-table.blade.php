<div class="table-responsive">
    <table class="table table-bordered align-middle report-table">
        <thead class="table-light">
            <tr>
                <th style="width: 60px;">No</th>
                <th>Bulan</th>
                <th>Jumlah Kapal</th>
                <th>Cuaca</th>
                <th>Jumlah Muat</th>
                <th>Jumlah Bongkar</th>
                <th>Peran Data</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($report['rows'] as $row)
                <tr>
                    <td>{{ $row['month_number'] }}</td>
                    <td>{{ $row['month_name'] }}</td>
                    <td>{{ number_format($row['vessel_count']) }}</td>
                    <td>{{ $row['weather_label'] }}</td>
                    <td>{{ number_format($row['loading_total'], 2, ',', '.') }}</td>
                    <td>{{ number_format($row['unloading_total'], 2, ',', '.') }}</td>
                    <td>{{ $row['dataset_role'] }}</td>
                    <td>{{ $row['notes'] ?: ($row['available'] ? '-' : 'Belum ada data') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center text-secondary py-4">Tidak ada data tahunan.</td>
                </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr class="table-light fw-semibold">
                <td colspan="2">Total</td>
                <td>{{ number_format($report['totals']['vessel_count']) }}</td>
                <td>{{ $report['totals']['filled_months'] }} bulan terisi</td>
                <td>{{ number_format($report['totals']['loading_total'], 2, ',', '.') }}</td>
                <td>{{ number_format($report['totals']['unloading_total'], 2, ',', '.') }}</td>
                <td colspan="2">Laporan tahunan {{ $report['year'] }}</td>
            </tr>
        </tfoot>
    </table>
</div>
