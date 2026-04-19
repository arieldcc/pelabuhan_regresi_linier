@extends('layouts.panel')

@section('content')
    <div class="row g-4">
        @foreach ($stats as $stat)
            <div class="col-md-4">
                <div class="panel-card p-4 h-100">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-secondary small text-uppercase">{{ $stat['label'] }}</div>
                            <div class="fs-3 fw-bold mt-2">{{ $stat['value'] }}</div>
                        </div>
                        <div class="fs-1 text-primary opacity-75">
                            <i class="bi bi-{{ $stat['icon'] }}"></i>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="row g-4 mt-1">
        <div class="col-lg-7">
            <div class="panel-card p-4 h-100">
                <div class="small text-uppercase text-secondary mb-2">Gambaran Umum Sistem</div>
                <h4 class="fw-bold mb-3">Struktur panel disusun menurut kebutuhan analisis dan pelaporan</h4>
                <p class="text-secondary mb-4">
                    Pemisahan hak akses dilakukan agar kegiatan pengelolaan data, evaluasi model, dan penyusunan prediksi berada pada ruang kerja administratif,
                    sedangkan pembacaan hasil dipusatkan pada antarmuka pimpinan. Dengan demikian, alur penggunaan sistem menjadi lebih tertib dan mudah ditelusuri.
                </p>
                <div class="row g-3">
                    <div class="col-sm-6"><div class="border rounded-4 p-3 h-100">Halaman publik yang memuat identitas penelitian</div></div>
                    <div class="col-sm-6"><div class="border rounded-4 p-3 h-100">Autentikasi untuk registrasi, masuk, dan pemulihan password</div></div>
                    <div class="col-sm-6"><div class="border rounded-4 p-3 h-100">Navigasi panel dengan informasi profil pengguna</div></div>
                    <div class="col-sm-6"><div class="border rounded-4 p-3 h-100">Hak akses yang dibedakan menurut peran pengguna</div></div>
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="panel-card p-4 h-100">
                <div class="small text-uppercase text-secondary mb-2">Prediksi Terbaru</div>
                @if (!empty($latestPredictions) && $latestPredictions->isNotEmpty())
                    <div class="table-responsive">
                        <table class="table table-sm align-middle">
                            <thead>
                                <tr>
                                    <th>Periode</th>
                                    <th>Muat</th>
                                    <th>Bongkar</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($latestPredictions as $prediction)
                                    <tr>
                                        <td>{{ $prediction->periodLabel() }}</td>
                                        <td>{{ number_format((float) $prediction->predicted_loading_total, 0, ',', '.') }}</td>
                                        <td>{{ number_format((float) $prediction->predicted_unloading_total, 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-secondary">Data hasil prediksi belum tersedia.</div>
                @endif
            </div>
        </div>
    </div>
@endsection
