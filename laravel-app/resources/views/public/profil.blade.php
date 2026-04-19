@extends('layouts.public', ['title' => 'Profil | Sistem Prediksi Pelabuhan'])

@section('content')
    <section class="section-panel p-4 p-lg-5">
        <div class="row g-4">
            <div class="col-lg-7">
                <div class="small text-uppercase text-secondary mb-2">Profil Penelitian</div>
                <h2 class="fw-bold mb-3">Prediksi jumlah bongkar dan muat barang di Pelabuhan UPP Tilamuta Kelas III</h2>
                <p class="text-soft">
                    Sistem ini dikembangkan sebagai implementasi proposal penelitian mengenai prediksi jumlah bongkar dan muat barang angkutan laut antar pulau
                    dengan menggunakan metode regresi linier berganda. Dalam kerangka tersebut, aplikasi berfungsi sebagai media untuk mengelola data aktual,
                    menyusun model prediksi, dan menampilkan keluaran penelitian dalam bentuk yang terdokumentasi.
                </p>
                <p class="text-soft mb-0">
                    Selanjutnya, struktur sistem dibedakan menurut kebutuhan pengguna. Admin memperoleh akses terhadap pengelolaan data dan proses analisis,
                    sedangkan pimpinan memperoleh akses terhadap laporan yang telah diringkas untuk mendukung pembacaan hasil penelitian.
                </p>
            </div>
            <div class="col-lg-5">
                <div class="border rounded-4 p-4 h-100 bg-light-subtle">
                    <h5 class="fw-bold mb-3">Komponen Sesuai Proposal</h5>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item bg-transparent px-0">Jenis penelitian: terapan, kuantitatif, konfirmatori</li>
                        <li class="list-group-item bg-transparent px-0">Objek: aktivitas bongkar muat Pelabuhan UPP Tilamuta</li>
                        <li class="list-group-item bg-transparent px-0">Metode: regresi linier berganda</li>
                        <li class="list-group-item bg-transparent px-0">Tools sistem: PHP, MySQL, pengujian white box dan black box</li>
                        <li class="list-group-item bg-transparent px-0">Target keluaran: hasil prediksi dan laporan</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
@endsection
