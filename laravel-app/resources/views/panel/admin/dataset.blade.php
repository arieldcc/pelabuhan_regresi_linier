@extends('layouts.panel')

@php
    $months = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];
@endphp

@section('content')
    @if ($errors->any())
        <div class="alert alert-danger border-0 shadow-sm">
            <div class="fw-semibold mb-1">Periksa input dataset.</div>
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row g-4">
        <div class="col-xl-8">
            <div class="panel-card p-4">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
                    <div>
                        <div class="small text-uppercase text-secondary">Dataset Observasi</div>
                        <h4 class="fw-bold mb-0">Data Aktual Historis Pelabuhan</h4>
                    </div>
                    <span class="badge text-bg-primary rounded-pill px-3 py-2">{{ $datasets->count() }} record</span>
                </div>

                <div class="alert alert-light border rounded-4 small text-secondary mb-4">
                    Seluruh data aktual historis ditempatkan pada bagian ini. Setiap record diklasifikasikan sebagai
                    <strong>data training</strong> atau <strong>data evaluasi</strong> agar pembentukan model dan pengujian akurasi berlangsung secara konsisten.
                </div>

                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th>Periode</th>
                                <th>Jumlah Kapal</th>
                                <th>Cuaca</th>
                                <th>Muat</th>
                                <th>Bongkar</th>
                                <th>Peran Data</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($datasets as $dataset)
                                <tr>
                                    <td>{{ $dataset->periodLabel() }}</td>
                                    <td>{{ number_format($dataset->vessel_count) }}</td>
                                    <td>{{ $dataset->weather_index }}</td>
                                    <td>{{ number_format((float) $dataset->loading_total, 0, ',', '.') }}</td>
                                    <td>{{ number_format((float) $dataset->unloading_total, 0, ',', '.') }}</td>
                                    <td>
                                        <span class="badge {{ $dataset->dataset_role === \App\Models\PortDataset::ROLE_TRAINING ? 'text-bg-success' : 'text-bg-warning' }}">
                                            {{ $dataset->datasetRoleLabel() }}
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <div class="d-inline-flex gap-2">
                                            <a href="{{ route('admin.dataset', ['edit' => $dataset->id]) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                            <form method="POST" action="{{ route('admin.dataset.destroy', $dataset) }}" onsubmit="return confirm('Hapus dataset ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-secondary py-4">Data historis pelabuhan belum tersedia.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-xl-4">
            <div class="panel-card p-4">
                <div class="small text-uppercase text-secondary mb-2">{{ $editingDataset ? 'Perubahan Data' : 'Entri Data' }}</div>
                <h4 class="fw-bold mb-3">{{ $editingDataset ? 'Perbaruan data pelabuhan' : 'Penambahan data pelabuhan' }}</h4>

                <form method="POST" action="{{ $editingDataset ? route('admin.dataset.update', $editingDataset) : route('admin.dataset.store') }}">
                    @csrf
                    @if ($editingDataset)
                        @method('PUT')
                    @endif

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Tahun</label>
                            <input type="number" name="period_year" class="form-control" value="{{ old('period_year', $editingDataset?->period_year ?? 2024) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Bulan</label>
                            <select name="period_month" class="form-select">
                                @foreach ($months as $monthNumber => $monthName)
                                    <option value="{{ $monthNumber }}" @selected((int) old('period_month', $editingDataset?->period_month) === $monthNumber)>{{ $monthName }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Jumlah Kapal</label>
                            <input type="number" name="vessel_count" class="form-control" value="{{ old('vessel_count', $editingDataset?->vessel_count) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Indeks Cuaca</label>
                            <select name="weather_index" class="form-select">
                                @foreach ($weatherOptions as $weatherValue => $weatherLabel)
                                    <option value="{{ $weatherValue }}" @selected((int) old('weather_index', $editingDataset?->weather_index ?? 3) === $weatherValue)>{{ $weatherLabel }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Jumlah Muat</label>
                            <input type="number" step="0.01" name="loading_total" class="form-control" value="{{ old('loading_total', $editingDataset?->loading_total) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Jumlah Bongkar</label>
                            <input type="number" step="0.01" name="unloading_total" class="form-control" value="{{ old('unloading_total', $editingDataset?->unloading_total) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Peran Dataset</label>
                            <select name="dataset_role" class="form-select">
                                @foreach ($datasetRoleOptions as $roleValue => $roleLabel)
                                    <option value="{{ $roleValue }}" @selected(old('dataset_role', $editingDataset?->dataset_role ?? \App\Models\PortDataset::ROLE_TRAINING) === $roleValue)>{{ $roleLabel }}</option>
                                @endforeach
                            </select>
                            <div class="form-text">Klasifikasi data menentukan fungsi record dalam pembentukan model dan evaluasi akurasi.</div>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Catatan</label>
                            <textarea name="notes" rows="3" class="form-control">{{ old('notes', $editingDataset?->notes) }}</textarea>
                        </div>
                    </div>

                    <div class="d-grid gap-2 mt-4">
                        <button type="submit" class="btn btn-primary">{{ $editingDataset ? 'Simpan Perubahan' : 'Tambah Dataset' }}</button>
                        @if ($editingDataset)
                            <a href="{{ route('admin.dataset') }}" class="btn btn-outline-secondary">Batal Edit</a>
                        @endif
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
