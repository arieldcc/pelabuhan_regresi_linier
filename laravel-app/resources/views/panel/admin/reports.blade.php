@extends('layouts.panel')

@section('content')
    <div class="panel-card p-4 mb-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <div class="small text-uppercase text-secondary">Pusat Laporan</div>
                <h4 class="fw-bold mb-1">Laporan Tahunan dan Hasil Prediksi</h4>
                <div class="text-secondary small">Laporan disusun menurut tahun pengamatan agar struktur data, ringkasan kuantitatif, dan dokumentasi hasil tetap konsisten.</div>
            </div>

            <form method="GET" action="{{ route('admin.reports') }}" class="d-flex gap-2 align-items-center">
                <label class="form-label mb-0 fw-semibold">Tahun</label>
                <select name="year" class="form-select" style="min-width: 140px;">
                    @foreach ($availableYears as $year)
                        <option value="{{ $year }}" @selected((int) $selectedYear === (int) $year)>{{ $year }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-primary">Tampilkan</button>
            </form>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="panel-card p-4 h-100">
                <div class="small text-uppercase text-secondary">Bulan Terisi</div>
                <div class="fs-2 fw-bold mt-2">{{ $annualReport['totals']['filled_months'] }}</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="panel-card p-4 h-100">
                <div class="small text-uppercase text-secondary">Total Muat Tahunan</div>
                <div class="fs-2 fw-bold mt-2">{{ number_format($annualReport['totals']['loading_total'], 0, ',', '.') }}</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="panel-card p-4 h-100">
                <div class="small text-uppercase text-secondary">Total Bongkar Tahunan</div>
                <div class="fs-2 fw-bold mt-2">{{ number_format($annualReport['totals']['unloading_total'], 0, ',', '.') }}</div>
            </div>
        </div>
    </div>

    <div class="panel-card p-4 mb-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
            <div>
                <div class="small text-uppercase text-secondary">Laporan 1</div>
                <h4 class="fw-bold mb-0">Laporan Tahunan Proses Bongkar/Muat</h4>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.reports.print', ['type' => 'annual-operations', 'year' => $selectedYear]) }}" target="_blank" class="btn btn-outline-primary">
                    <i class="bi bi-printer me-2"></i>Cetak
                </a>
                <a href="{{ route('admin.reports.pdf', ['type' => 'annual-operations', 'year' => $selectedYear]) }}" class="btn btn-primary">
                    <i class="bi bi-file-earmark-pdf me-2"></i>Export PDF
                </a>
            </div>
        </div>

        @include('reports.partials.annual-operations-table', ['report' => $annualReport])
    </div>

    <div class="panel-card p-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
            <div>
                <div class="small text-uppercase text-secondary">Laporan 2</div>
                <h4 class="fw-bold mb-0">Laporan Hasil Prediksi</h4>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.reports.print', ['type' => 'prediction-results', 'year' => $selectedYear]) }}" target="_blank" class="btn btn-outline-primary">
                    <i class="bi bi-printer me-2"></i>Cetak
                </a>
                <a href="{{ route('admin.reports.pdf', ['type' => 'prediction-results', 'year' => $selectedYear]) }}" class="btn btn-primary">
                    <i class="bi bi-file-earmark-pdf me-2"></i>Export PDF
                </a>
            </div>
        </div>

        @include('reports.partials.prediction-table', ['report' => $predictionReport])
    </div>
@endsection
