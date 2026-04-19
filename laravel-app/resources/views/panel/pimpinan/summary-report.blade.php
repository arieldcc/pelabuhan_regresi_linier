@extends('layouts.panel')

@section('content')
    <div class="panel-card p-4 mb-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <div class="small text-uppercase text-secondary">Laporan Tahunan</div>
                <h4 class="fw-bold mb-1">Proses Bongkar dan Muat</h4>
                <div class="text-secondary small">Laporan tahunan disajikan dalam format tabel terstruktur agar mudah dibaca dan terdokumentasi dengan baik.</div>
            </div>

            <form method="GET" action="{{ route('pimpinan.summary-report') }}" class="d-flex gap-2 align-items-center">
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

    <div class="panel-card p-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
            <div>
                <div class="small text-uppercase text-secondary">Dokumen</div>
                <h4 class="fw-bold mb-0">{{ $annualReport['title'] }}</h4>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('pimpinan.summary-report.print', ['year' => $selectedYear]) }}" target="_blank" class="btn btn-outline-primary">
                    <i class="bi bi-printer me-2"></i>Cetak
                </a>
                <a href="{{ route('pimpinan.summary-report.pdf', ['year' => $selectedYear]) }}" class="btn btn-primary">
                    <i class="bi bi-file-earmark-pdf me-2"></i>Export PDF
                </a>
            </div>
        </div>

        @include('reports.partials.annual-operations-table', ['report' => $annualReport])
    </div>
@endsection
