<div class="table-responsive">
    <table class="table table-bordered align-middle report-table">
        <thead class="table-light">
            <tr>
                <th style="width: 60px;">No</th>
                <th>Periode</th>
                <th>Jumlah Kapal</th>
                <th>Cuaca</th>
                <th>Prediksi Muat</th>
                <th>Prediksi Bongkar</th>
                <th>Training</th>
                <th>Pembuat</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($report['rows'] as $index => $row)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $row['period_label'] }}</td>
                    <td>{{ number_format($row['vessel_count']) }}</td>
                    <td>{{ $row['weather_label'] }}</td>
                    <td>{{ number_format($row['predicted_loading_total'], 2, ',', '.') }}</td>
                    <td>{{ number_format($row['predicted_unloading_total'], 2, ',', '.') }}</td>
                    <td>{{ $row['training_sample_size'] }} data</td>
                    <td>{{ $row['created_by'] }}</td>
                    <td>{{ $row['notes'] ?: '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center text-secondary py-4">Belum ada hasil prediksi pada tahun ini.</td>
                </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr class="table-light fw-semibold">
                <td colspan="4">Total</td>
                <td>{{ number_format($report['totals']['predicted_loading_total'], 2, ',', '.') }}</td>
                <td>{{ number_format($report['totals']['predicted_unloading_total'], 2, ',', '.') }}</td>
                <td colspan="3">{{ $report['totals']['prediction_count'] }} hasil prediksi</td>
            </tr>
        </tfoot>
    </table>
</div>
