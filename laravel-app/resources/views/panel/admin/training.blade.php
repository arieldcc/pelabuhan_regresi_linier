@extends('layouts.panel')

@section('content')
    @error('dataset_roles')
        <div class="alert alert-danger border-0 shadow-sm">{{ $message }}</div>
    @enderror

    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="panel-card p-4 h-100">
                <div class="small text-uppercase text-secondary">Total Dataset</div>
                <div class="fs-2 fw-bold mt-2">{{ $datasets->count() }}</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="panel-card p-4 h-100">
                <div class="small text-uppercase text-secondary">Data Training</div>
                <div class="fs-2 fw-bold mt-2">{{ $trainingCount }}</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="panel-card p-4 h-100">
                <div class="small text-uppercase text-secondary">Data Evaluasi</div>
                <div class="fs-2 fw-bold mt-2">{{ $evaluationCount }}</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="panel-card p-4 h-100">
                <div class="small text-uppercase text-secondary">Aturan Minimum</div>
                <div class="small mt-2 text-secondary">Pembentukan model memerlukan sedikitnya tiga data training dan satu data evaluasi.</div>
            </div>
        </div>
    </div>

    <div class="panel-card p-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
            <div>
                <div class="small text-uppercase text-secondary">Pembagian Data Model</div>
                <h4 class="fw-bold mb-0">Klasifikasi Fungsi Setiap Dataset</h4>
            </div>
            <div class="text-secondary small">Data training digunakan untuk membentuk model, sedangkan data evaluasi digunakan untuk mengukur MAPE.</div>
        </div>

        <form method="POST" action="{{ route('admin.training.update') }}">
            @csrf
            @method('PUT')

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
                                <td style="min-width: 220px;">
                                    <select name="dataset_roles[{{ $dataset->id }}]" class="form-select">
                                        @foreach ($datasetRoleOptions as $roleValue => $roleLabel)
                                            <option value="{{ $roleValue }}" @selected(old("dataset_roles.{$dataset->id}", $dataset->dataset_role) === $roleValue)>{{ $roleLabel }}</option>
                                        @endforeach
                                    </select>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-secondary py-4">Data historis belum tersedia.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-end mt-3">
                <button type="submit" class="btn btn-primary">Simpan Pembagian Data</button>
            </div>
        </form>
    </div>
@endsection
