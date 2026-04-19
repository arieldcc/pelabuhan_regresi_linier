@extends('layouts.public', ['title' => 'Home | Sistem Prediksi Pelabuhan'])

@section('content')
    <section class="hero-panel p-4 p-lg-5 mb-4 mb-lg-5">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <span class="hero-badge mb-4"><i class="bi bi-geo-alt-fill"></i>Studi Kasus Pelabuhan UPP Tilamuta Kelas III</span>
                <h1 class="display-5 fw-bold mb-3">Prediksi jumlah bongkar dan muat barang angkutan laut antar pulau</h1>
                <p class="lead text-white-50 mb-4">
                    Sistem ini dikembangkan untuk mendukung penelitian mengenai prediksi jumlah bongkar dan muat barang angkutan laut antar pulau.
                    Oleh karena itu, antarmuka publik menempatkan objek penelitian, pendekatan analitis, dan keluaran laporan sebagai unsur utama yang saling berkaitan.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ route('register') }}" class="btn btn-light btn-lg px-4">Registrasi</a>
                    <a href="{{ route('login') }}" class="btn btn-outline-light btn-lg px-4">Masuk</a>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="section-panel p-4 bg-white text-dark">
                    <div class="small text-uppercase text-secondary mb-2">Informasi Objek Penelitian</div>
                    <h4 class="fw-bold mb-3">Pelabuhan sebagai simpul logistik regional</h4>
                    <p class="text-soft mb-4">
                        Pelabuhan UPP Tilamuta Kelas III menempati posisi penting dalam pergerakan barang antar pulau di kawasan Teluk Tomini.
                        Dengan demikian, variasi jumlah kapal, kondisi cuaca, serta volume bongkar dan muat perlu dianalisis melalui sistem yang terstruktur dan terukur.
                    </p>
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="mini-chip w-100 justify-content-center"><i class="bi bi-ship"></i>Jumlah Kapal</div>
                        </div>
                        <div class="col-6">
                            <div class="mini-chip w-100 justify-content-center"><i class="bi bi-cloud-sun"></i>Cuaca</div>
                        </div>
                        <div class="col-6">
                            <div class="mini-chip w-100 justify-content-center"><i class="bi bi-box-seam"></i>Bongkar</div>
                        </div>
                        <div class="col-6">
                            <div class="mini-chip w-100 justify-content-center"><i class="bi bi-box-arrow-in-up"></i>Muat</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="row g-4 mb-4 mb-lg-5">
        <div class="col-lg-4">
            <div class="section-panel p-4 h-100">
                <span class="feature-icon mb-3"><i class="bi bi-database-fill"></i></span>
                <h5 class="fw-bold">Pengumpulan Dataset</h5>
                <p class="text-soft mb-0">Pengelolaan data aktual disusun untuk merepresentasikan sumber informasi penelitian secara sistematis dan terdokumentasi.</p>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="section-panel p-4 h-100">
                <span class="feature-icon mb-3"><i class="bi bi-graph-up-arrow"></i></span>
                <h5 class="fw-bold">Prediksi Kuantitatif</h5>
                <p class="text-soft mb-0">Model regresi linier berganda digunakan untuk menaksir perubahan bongkar dan muat berdasarkan variabel yang diamati.</p>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="section-panel p-4 h-100">
                <span class="feature-icon mb-3"><i class="bi bi-journal-check"></i></span>
                <h5 class="fw-bold">Laporan Pimpinan</h5>
                <p class="text-soft mb-0">Keluaran sistem dirumuskan dalam bentuk laporan yang mendukung pembacaan informasi operasional secara ringkas dan akurat.</p>
            </div>
        </div>
    </section>

    <section class="section-panel p-4 p-lg-5">
        <div class="row g-4 align-items-center">
            <div class="col-lg-6">
                <div class="small text-uppercase text-secondary mb-2">Ruang Lingkup Sistem</div>
                <h3 class="fw-bold mb-3">Struktur utama sistem penelitian</h3>
                <p class="text-soft">
                    Struktur sistem disusun untuk menghubungkan halaman publik, autentikasi berbasis peran, pengelolaan data penelitian,
                    proses prediksi, serta penyusunan laporan. Dengan susunan tersebut, hubungan antarbagian sistem dapat dipahami secara runtut.
                </p>
            </div>
            <div class="col-lg-6">
                <div class="row g-3">
                    <div class="col-sm-6"><div class="border rounded-4 p-3 h-100">Halaman publik yang menampilkan identitas penelitian</div></div>
                    <div class="col-sm-6"><div class="border rounded-4 p-3 h-100">Autentikasi pengguna berdasarkan peran</div></div>
                    <div class="col-sm-6"><div class="border rounded-4 p-3 h-100">Pemulihan kata sandi melalui verifikasi aritmetika sederhana</div></div>
                    <div class="col-sm-6"><div class="border rounded-4 p-3 h-100">Panel administratif dan panel laporan pimpinan</div></div>
                </div>
            </div>
        </div>
    </section>
@endsection
