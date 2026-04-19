@extends('layouts.panel')

@section('content')
    @if ($modelError)
        <div class="alert alert-warning border-0 shadow-sm">{{ $modelError }}</div>
    @endif

    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="panel-card p-4 h-100">
                <div class="small text-uppercase text-secondary">Data Evaluasi</div>
                <div class="fs-2 fw-bold mt-2">{{ $evaluationReport['row_count'] ?? 0 }}</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="panel-card p-4 h-100">
                <div class="small text-uppercase text-secondary">MAPE Muat</div>
                <div class="fs-2 fw-bold mt-2">{{ $evaluationReport['average_loading_mape'] ?? '-' }}{{ isset($evaluationReport['average_loading_mape']) ? '%' : '' }}</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="panel-card p-4 h-100">
                <div class="small text-uppercase text-secondary">MAPE Bongkar</div>
                <div class="fs-2 fw-bold mt-2">{{ $evaluationReport['average_unloading_mape'] ?? '-' }}{{ isset($evaluationReport['average_unloading_mape']) ? '%' : '' }}</div>
            </div>
        </div>
    </div>

    <div class="panel-card p-4 mb-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
            <div>
                <div class="small text-uppercase text-secondary">Evaluasi Model</div>
                <h4 class="fw-bold mb-0">Uji Model dengan Data Historis Evaluasi</h4>
            </div>
            <div class="text-secondary small">Bagian ini memperlihatkan besarnya galat model pada data historis yang tidak digunakan dalam pembentukan model.</div>
        </div>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Periode</th>
                        <th>Kapal</th>
                        <th>Cuaca</th>
                        <th>Aktual Muat</th>
                        <th>Prediksi Muat</th>
                        <th>MAPE Muat</th>
                        <th>Aktual Bongkar</th>
                        <th>Prediksi Bongkar</th>
                        <th>MAPE Bongkar</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse (($evaluationReport['rows'] ?? []) as $row)
                        <tr>
                            <td>{{ $row['period_label'] }}</td>
                            <td>{{ $row['vessel_count'] }}</td>
                            <td>{{ $row['weather_index'] }}</td>
                            <td>{{ number_format((float) $row['actual_loading_total'], 2, ',', '.') }}</td>
                            <td>{{ number_format((float) $row['loading_detail']['predicted'], 2, ',', '.') }}</td>
                            <td>{{ $row['loading_detail']['mape'] }}%</td>
                            <td>{{ number_format((float) $row['actual_unloading_total'], 2, ',', '.') }}</td>
                            <td>{{ number_format((float) $row['unloading_detail']['predicted'], 2, ',', '.') }}</td>
                            <td>{{ $row['unloading_detail']['mape'] }}%</td>
                        </tr>
                        <tr class="table-light">
                            <td colspan="9">
                                <div class="row g-3 small">
                                    <div class="col-lg-6">
                                        <strong>Substitusi Muat:</strong>
                                        {{ $row['loading_detail']['substitution_text'] }}
                                        = {{ $row['loading_detail']['component_intercept'] }}
                                        + {{ $row['loading_detail']['component_x1'] }}
                                        + {{ $row['loading_detail']['component_x2'] }}
                                        = <span class="fw-semibold">{{ $row['loading_detail']['predicted'] }}</span>
                                    </div>
                                    <div class="col-lg-6">
                                        <strong>Rumus MAPE Muat:</strong>
                                        {{ $row['loading_detail']['mape_text'] }}
                                    </div>
                                    <div class="col-lg-6">
                                        <strong>Substitusi Bongkar:</strong>
                                        {{ $row['unloading_detail']['substitution_text'] }}
                                        = {{ $row['unloading_detail']['component_intercept'] }}
                                        + {{ $row['unloading_detail']['component_x1'] }}
                                        + {{ $row['unloading_detail']['component_x2'] }}
                                        = <span class="fw-semibold">{{ $row['unloading_detail']['predicted'] }}</span>
                                    </div>
                                    <div class="col-lg-6">
                                        <strong>Rumus MAPE Bongkar:</strong>
                                        {{ $row['unloading_detail']['mape_text'] }}
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-secondary py-4">Data evaluasi untuk perhitungan MAPE belum tersedia.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="panel-card p-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
            <div>
                <div class="small text-uppercase text-secondary">Hasil Prediksi Tersimpan</div>
                <h4 class="fw-bold mb-0">Prediksi untuk Periode Mendatang</h4>
            </div>
            <div class="text-secondary small">Hasil prediksi pada bagian ini belum memiliki data aktual, sehingga nilai MAPE tidak ditampilkan.</div>
        </div>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Periode</th>
                        <th>Kapal</th>
                        <th>Cuaca</th>
                        <th>Prediksi Muat</th>
                        <th>Prediksi Bongkar</th>
                        <th>Training</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($forecasts as $forecast)
                        <tr>
                            <td>{{ $forecast->periodLabel() }}</td>
                            <td>{{ $forecast->vessel_count }}</td>
                            <td>{{ $forecast->weather_index }}</td>
                            <td>{{ number_format((float) $forecast->predicted_loading_total, 2, ',', '.') }}</td>
                            <td>{{ number_format((float) $forecast->predicted_unloading_total, 2, ',', '.') }}</td>
                            <td>{{ $forecast->training_sample_size }} data</td>
                        </tr>
                        <tr class="table-light">
                            <td colspan="6">
                                <div class="row g-3 small">
                                    <div class="col-lg-6">
                                        <strong>Model Muat:</strong>
                                        {{ data_get($forecast->loading_model, 'equation_text') }}
                                    </div>
                                    <div class="col-lg-6">
                                        <strong>Model Bongkar:</strong>
                                        {{ data_get($forecast->unloading_model, 'equation_text') }}
                                    </div>
                                    <div class="col-lg-6">
                                        <strong>Substitusi Muat:</strong>
                                        {{ data_get($forecast->loading_model, 'prediction_detail.substitution_text') }}
                                        = {{ data_get($forecast->loading_model, 'prediction_detail.component_intercept') }}
                                        + {{ data_get($forecast->loading_model, 'prediction_detail.component_x1') }}
                                        + {{ data_get($forecast->loading_model, 'prediction_detail.component_x2') }}
                                        = <span class="fw-semibold">{{ data_get($forecast->loading_model, 'prediction_detail.predicted') }}</span>
                                    </div>
                                    <div class="col-lg-6">
                                        <strong>Substitusi Bongkar:</strong>
                                        {{ data_get($forecast->unloading_model, 'prediction_detail.substitution_text') }}
                                        = {{ data_get($forecast->unloading_model, 'prediction_detail.component_intercept') }}
                                        + {{ data_get($forecast->unloading_model, 'prediction_detail.component_x1') }}
                                        + {{ data_get($forecast->unloading_model, 'prediction_detail.component_x2') }}
                                        = <span class="fw-semibold">{{ data_get($forecast->unloading_model, 'prediction_detail.predicted') }}</span>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-secondary py-4">Hasil prediksi untuk periode mendatang belum tersedia.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
