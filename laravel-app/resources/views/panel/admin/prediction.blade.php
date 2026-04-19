@extends('layouts.panel')

@php
    $months = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];
@endphp

@section('content')
    @if ($modelError)
        <div class="alert alert-warning border-0 shadow-sm">{{ $modelError }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger border-0 shadow-sm">
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="panel-card p-4 h-100">
                <div class="small text-uppercase text-secondary">Dataset Historis</div>
                <div class="fs-2 fw-bold mt-2">{{ $datasetCount }}</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="panel-card p-4 h-100">
                <div class="small text-uppercase text-secondary">Data Training</div>
                <div class="fs-2 fw-bold mt-2">{{ $trainingDatasets->count() }}</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="panel-card p-4 h-100">
                <div class="small text-uppercase text-secondary">Data Evaluasi</div>
                <div class="fs-2 fw-bold mt-2">{{ $evaluationDatasets->count() }}</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="panel-card p-4 h-100">
                <div class="small text-uppercase text-secondary">Status Model</div>
                <div class="small mt-2 text-secondary">{{ $modelError ? 'Model belum dapat dibentuk secara memadai.' : 'Model telah tersedia untuk evaluasi dan prediksi.' }}</div>
            </div>
        </div>
    </div>

    <div class="panel-card p-4 mb-4">
        <div class="small text-uppercase text-secondary mb-2">Struktur Analisis</div>
        <div class="row g-3">
            <div class="col-lg-3"><div class="border rounded-4 p-3 h-100"><strong>1. Data Aktual</strong><br><span class="text-secondary small">Data historis digunakan sebagai sumber informasi empiris penelitian.</span></div></div>
            <div class="col-lg-3"><div class="border rounded-4 p-3 h-100"><strong>2. Data Training</strong><br><span class="text-secondary small">Model regresi dibentuk berdasarkan data yang dipilih sebagai training.</span></div></div>
            <div class="col-lg-3"><div class="border rounded-4 p-3 h-100"><strong>3. Evaluasi</strong><br><span class="text-secondary small">Akurasi model diukur melalui perbandingan hasil prediksi dan data aktual evaluasi.</span></div></div>
            <div class="col-lg-3"><div class="border rounded-4 p-3 h-100"><strong>4. Prediksi</strong><br><span class="text-secondary small">Model yang telah dievaluasi digunakan untuk menaksir periode mendatang.</span></div></div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-xl-6">
            <div class="panel-card p-4 h-100">
                <div class="small text-uppercase text-secondary mb-2">Model Prediksi Muat</div>
                @if ($loadingModel)
                    <h4 class="fw-bold mb-3">Y(muat) = a + b1X1 + b2X2</h4>
                    <div class="fs-6 mb-2">{{ $loadingModel['equation_text'] }}</div>
                    <div class="small text-secondary">a = {{ $loadingModel['intercept'] }}, b1 = {{ $loadingModel['beta_vessel_count'] }}, b2 = {{ $loadingModel['beta_weather_index'] }}</div>
                    <div class="small mt-3 text-secondary">MAPE pada data training: <strong>{{ $loadingModel['training_mape'] }}%</strong></div>
                    @if ($evaluationReport)
                        <div class="small text-secondary">MAPE evaluasi historis: <strong>{{ $evaluationReport['average_loading_mape'] }}%</strong></div>
                    @endif
                @else
                    <div class="text-secondary">Model muat belum tersedia.</div>
                @endif
            </div>
        </div>
        <div class="col-xl-6">
            <div class="panel-card p-4 h-100">
                <div class="small text-uppercase text-secondary mb-2">Model Prediksi Bongkar</div>
                @if ($unloadingModel)
                    <h4 class="fw-bold mb-3">Y(bongkar) = a + b1X1 + b2X2</h4>
                    <div class="fs-6 mb-2">{{ $unloadingModel['equation_text'] }}</div>
                    <div class="small text-secondary">a = {{ $unloadingModel['intercept'] }}, b1 = {{ $unloadingModel['beta_vessel_count'] }}, b2 = {{ $unloadingModel['beta_weather_index'] }}</div>
                    <div class="small mt-3 text-secondary">MAPE pada data training: <strong>{{ $unloadingModel['training_mape'] }}%</strong></div>
                    @if ($evaluationReport)
                        <div class="small text-secondary">MAPE evaluasi historis: <strong>{{ $evaluationReport['average_unloading_mape'] }}%</strong></div>
                    @endif
                @else
                    <div class="text-secondary">Model bongkar belum tersedia.</div>
                @endif
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-xl-7">
            <div class="panel-card p-4">
                <div class="small text-uppercase text-secondary mb-2">Prediksi Mendatang</div>
                <h4 class="fw-bold mb-3">Periode yang belum memiliki data aktual</h4>
                <div class="alert alert-light border rounded-4 small text-secondary">
                    Bagian ini diperuntukkan bagi periode yang belum memiliki data aktual. Oleh sebab itu, pengukuran kesalahan tidak dilakukan pada tahap ini,
                    melainkan pada data evaluasi historis yang telah tersedia.
                </div>

                <form method="POST" action="{{ route('admin.prediction.store') }}">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Tahun Prediksi</label>
                            <input type="number" name="prediction_year" class="form-control" value="{{ old('prediction_year', now()->year) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Bulan Prediksi</label>
                            <select name="prediction_month" class="form-select">
                                @foreach ($months as $monthNumber => $monthName)
                                    <option value="{{ $monthNumber }}" @selected((int) old('prediction_month', now()->month) === $monthNumber)>{{ $monthName }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Jumlah Kapal (X1)</label>
                            <input type="number" name="vessel_count" class="form-control" value="{{ old('vessel_count') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Indeks Cuaca (X2)</label>
                            <select name="weather_index" class="form-select">
                                @foreach ($weatherOptions as $weatherValue => $weatherLabel)
                                    <option value="{{ $weatherValue }}" @selected((int) old('weather_index', 3) === $weatherValue)>{{ $weatherLabel }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Catatan</label>
                            <textarea name="notes" rows="3" class="form-control">{{ old('notes') }}</textarea>
                        </div>
                    </div>
                    <div class="d-flex justify-content-end mt-4">
                        <button type="submit" class="btn btn-primary" @disabled($modelError)>Simpan hasil prediksi</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-xl-5">
            <div class="panel-card p-4 h-100">
                <div class="small text-uppercase text-secondary mb-2">Komposisi Dataset</div>
                <h4 class="fw-bold mb-3">Training dan Evaluasi Aktif</h4>

                <div class="row g-3">
                    <div class="col-12">
                        <div class="border rounded-4 p-3">
                            <div class="fw-semibold mb-2">Data Training</div>
                            <div class="table-responsive">
                                <table class="table table-sm align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th>Periode</th>
                                            <th>Kapal</th>
                                            <th>Cuaca</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($trainingDatasets as $dataset)
                                            <tr>
                                                <td>{{ $dataset->periodLabel() }}</td>
                                                <td>{{ $dataset->vessel_count }}</td>
                                                <td>{{ $dataset->weather_index }}</td>
                                            </tr>
                                        @empty
                                            <tr><td colspan="3" class="text-center text-secondary">Data training belum tersedia.</td></tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="border rounded-4 p-3">
                            <div class="fw-semibold mb-2">Data Evaluasi</div>
                            <div class="table-responsive">
                                <table class="table table-sm align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th>Periode</th>
                                            <th>Kapal</th>
                                            <th>Cuaca</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($evaluationDatasets as $dataset)
                                            <tr>
                                                <td>{{ $dataset->periodLabel() }}</td>
                                                <td>{{ $dataset->vessel_count }}</td>
                                                <td>{{ $dataset->weather_index }}</td>
                                            </tr>
                                        @empty
                                            <tr><td colspan="3" class="text-center text-secondary">Data evaluasi belum tersedia.</td></tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if ($loadingModel && $unloadingModel)
        <div class="row g-4 mt-1">
            <div class="col-12">
                <div class="panel-card p-4">
                    <div class="small text-uppercase text-secondary mb-2">Detail Perhitungan Regresi</div>
                    <h4 class="fw-bold mb-4">Pembentukan Model Sesuai Langkah Perhitungan</h4>

                    <div class="accordion" id="regressionDetailAccordion">
                        @foreach (['loading' => $loadingModel, 'unloading' => $unloadingModel] as $target => $model)
                            <div class="accordion-item border-0 {{ $loop->last ? '' : 'mb-3' }} rounded-4 overflow-hidden">
                                <h2 class="accordion-header">
                                    <button class="accordion-button {{ $loop->first ? '' : 'collapsed' }}" type="button" data-bs-toggle="collapse" data-bs-target="#detail{{ ucfirst($target) }}">
                                        Detail model {{ $target === 'loading' ? 'muat' : 'bongkar' }}
                                    </button>
                                </h2>
                                <div id="detail{{ ucfirst($target) }}" class="accordion-collapse collapse {{ $loop->first ? 'show' : '' }}" data-bs-parent="#regressionDetailAccordion">
                                    <div class="accordion-body">
                                        <div class="row g-3 mb-4">
                                            <div class="col-lg-3">
                                                <div class="border rounded-4 p-3 h-100">
                                                    <div class="small text-uppercase text-secondary">Langkah 1</div>
                                                    <div class="fw-semibold">Jumlah Data</div>
                                                    <div class="mt-2">n = {{ $model['sums']['n'] }}</div>
                                                </div>
                                            </div>
                                            <div class="col-lg-3">
                                                <div class="border rounded-4 p-3 h-100">
                                                    <div class="small text-uppercase text-secondary">Langkah 2</div>
                                                    <div class="fw-semibold">Rata-rata</div>
                                                    <div class="small mt-2">X1̄ = {{ $model['averages']['avg_x1'] }}</div>
                                                    <div class="small">X2̄ = {{ $model['averages']['avg_x2'] }}</div>
                                                    <div class="small">Ȳ = {{ $model['averages']['avg_y'] }}</div>
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="border rounded-4 p-3 h-100">
                                                    <div class="small text-uppercase text-secondary">Langkah 3</div>
                                                    <div class="fw-semibold mb-2">Persamaan Normal</div>
                                                    @foreach ($model['normal_equations'] as $equation)
                                                        <div class="small">{{ $equation }}</div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>

                                        <div class="table-responsive mb-4">
                                            <table class="table table-sm align-middle">
                                                <thead>
                                                    <tr>
                                                        <th>Periode</th>
                                                        <th>X1</th>
                                                        <th>X2</th>
                                                        <th>Y</th>
                                                        <th>X1²</th>
                                                        <th>X2²</th>
                                                        <th>X1X2</th>
                                                        <th>X1Y</th>
                                                        <th>X2Y</th>
                                                        <th>Ŷ</th>
                                                        <th>APE</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($model['training_rows'] as $row)
                                                        <tr>
                                                            <td>{{ $row['period_label'] }}</td>
                                                            <td>{{ $row['x1'] }}</td>
                                                            <td>{{ $row['x2'] }}</td>
                                                            <td>{{ $row['y'] }}</td>
                                                            <td>{{ $row['x1_square'] }}</td>
                                                            <td>{{ $row['x2_square'] }}</td>
                                                            <td>{{ $row['x1_x2'] }}</td>
                                                            <td>{{ $row['x1_y'] }}</td>
                                                            <td>{{ $row['x2_y'] }}</td>
                                                            <td>{{ $row['predicted'] }}</td>
                                                            <td>{{ $row['absolute_percentage_error'] !== null ? $row['absolute_percentage_error'].'%' : '-' }}</td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                                <tfoot>
                                                    <tr class="table-light fw-semibold">
                                                        <td>Jumlah</td>
                                                        <td>{{ $model['sums']['sum_x1'] }}</td>
                                                        <td>{{ $model['sums']['sum_x2'] }}</td>
                                                        <td>{{ $model['sums']['sum_y'] }}</td>
                                                        <td>{{ $model['sums']['sum_x1_square'] }}</td>
                                                        <td>{{ $model['sums']['sum_x2_square'] }}</td>
                                                        <td>{{ $model['sums']['sum_x1_x2'] }}</td>
                                                        <td>{{ $model['sums']['sum_x1_y'] }}</td>
                                                        <td>{{ $model['sums']['sum_x2_y'] }}</td>
                                                        <td colspan="2">MAPE training {{ $model['training_mape'] }}%</td>
                                                    </tr>
                                                </tfoot>
                                            </table>
                                        </div>

                                        <div class="row g-3">
                                            <div class="col-lg-4">
                                                <div class="border rounded-4 p-3 h-100">
                                                    <div class="small text-uppercase text-secondary">Langkah 4</div>
                                                    <div class="fw-semibold mb-2">Koefisien</div>
                                                    <div class="small">a = {{ $model['intercept'] }}</div>
                                                    <div class="small">b1 = {{ $model['beta_vessel_count'] }}</div>
                                                    <div class="small">b2 = {{ $model['beta_weather_index'] }}</div>
                                                </div>
                                            </div>
                                            <div class="col-lg-4">
                                                <div class="border rounded-4 p-3 h-100">
                                                    <div class="small text-uppercase text-secondary">Langkah 5</div>
                                                    <div class="fw-semibold mb-2">Matriks Normal</div>
                                                    <pre class="mb-0 small">{{ json_encode($model['normal_matrix'], JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE) }}</pre>
                                                </div>
                                            </div>
                                            <div class="col-lg-4">
                                                <div class="border rounded-4 p-3 h-100">
                                                    <div class="small text-uppercase text-secondary">Langkah 6</div>
                                                    <div class="fw-semibold mb-2">Vektor Hasil</div>
                                                    <pre class="mb-0 small">{{ json_encode($model['normal_vector'], JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE) }}</pre>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        @if ($evaluationReport)
            <div class="row g-4 mt-1">
                <div class="col-12">
                    <div class="panel-card p-4">
                        <div class="small text-uppercase text-secondary mb-2">Evaluasi Model</div>
                        <h4 class="fw-bold mb-4">Perhitungan MAPE Berdasarkan Data Evaluasi</h4>

                        <div class="row g-4 mb-4">
                            <div class="col-md-6">
                                <div class="border rounded-4 p-3 h-100">
                                    <div class="small text-uppercase text-secondary">MAPE Muat</div>
                                    <div class="fs-3 fw-bold mt-2">{{ $evaluationReport['average_loading_mape'] }}%</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="border rounded-4 p-3 h-100">
                                    <div class="small text-uppercase text-secondary">MAPE Bongkar</div>
                                    <div class="fs-3 fw-bold mt-2">{{ $evaluationReport['average_unloading_mape'] }}%</div>
                                </div>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table align-middle">
                                <thead>
                                    <tr>
                                        <th>Periode</th>
                                        <th>X1</th>
                                        <th>X2</th>
                                        <th>Aktual Muat</th>
                                        <th>Prediksi Muat</th>
                                        <th>MAPE Muat</th>
                                        <th>Aktual Bongkar</th>
                                        <th>Prediksi Bongkar</th>
                                        <th>MAPE Bongkar</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($evaluationReport['rows'] as $row)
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
                                                        <strong>MAPE Muat:</strong>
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
                                                        <strong>MAPE Bongkar:</strong>
                                                        {{ $row['unloading_detail']['mape_text'] }}
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    @endif
@endsection
