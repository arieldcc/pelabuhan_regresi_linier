@extends('layouts.panel')

@section('content')
    <div class="panel-card p-4 p-lg-5">
        <div class="small text-uppercase text-secondary mb-2">Modul Disiapkan</div>
        <h3 class="fw-bold mb-3">{{ $pageTitle }}</h3>
        <p class="text-secondary mb-4">{{ $pageDescription }}</p>

        <div class="row g-3">
            @foreach ($highlights as $highlight)
                <div class="col-md-4">
                    <div class="border rounded-4 p-3 h-100">{{ $highlight }}</div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
