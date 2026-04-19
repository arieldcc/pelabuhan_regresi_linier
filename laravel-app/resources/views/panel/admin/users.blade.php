@extends('layouts.panel', ['pageDescription' => 'Daftar pengguna yang memiliki akses ke dalam sistem sesuai pembagian peran administratif dan pimpinan.'])

@section('content')
    <div class="panel-card p-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
            <div>
                <div class="small text-uppercase text-secondary">Daftar Akun</div>
                <h4 class="fw-bold mb-0">Pengguna Sistem</h4>
            </div>
            <span class="badge text-bg-primary rounded-pill px-3 py-2">{{ $users->count() }} akun terdaftar</span>
        </div>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Profil</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Dibuat</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    @if ($user->photo_path)
                                        <img src="{{ \Illuminate\Support\Facades\Storage::url($user->photo_path) }}" alt="{{ $user->name }}" class="avatar">
                                    @else
                                        <span class="avatar-fallback">{{ $user->initials() }}</span>
                                    @endif
                                    <div>
                                        <div class="fw-semibold">{{ $user->name }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $user->username }}</td>
                            <td>{{ $user->email }}</td>
                            <td><span class="badge {{ $user->role === 'admin' ? 'text-bg-primary' : 'text-bg-success' }}">{{ ucfirst($user->role) }}</span></td>
                            <td>{{ $user->created_at->format('d M Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-secondary py-4">Data pengguna belum tersedia.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
