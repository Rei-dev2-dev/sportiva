@extends('layouts.dashboard')

@section('title', 'Manajemen Member & Kasir')
@section('page_title', 'Manajemen Pengguna (Member & Kasir)')

@section('content')
<div class="sp-card border-0 p-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4 pb-3 border-bottom">
        <div>
            <h5 class="fw-bold mb-1">Daftar Akun Pengguna</h5>
            <p class="small text-muted mb-0">Kelola status keanggotaan Member Tetap (VIP) dan akun Kasir SPORTIVA.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.users.create-cashier') }}" class="btn btn-sportiva">
                <i class="bi bi-person-plus-fill me-1"></i>Tambah Akun Kasir
            </a>
        </div>
    </div>

    <!-- Filter Role & Search -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div class="btn-group btn-group-sm">
            <a href="{{ route('admin.users.index', ['role' => 'member']) }}" class="btn {{ $role === 'member' ? 'btn-sportiva' : 'btn-outline-secondary' }}">
                Member (Penyewa)
            </a>
            <a href="{{ route('admin.users.index', ['role' => 'cashier']) }}" class="btn {{ $role === 'cashier' ? 'btn-sportiva' : 'btn-outline-secondary' }}">
                Kasir
            </a>
            <a href="{{ route('admin.users.index', ['role' => 'admin']) }}" class="btn {{ $role === 'admin' ? 'btn-sportiva' : 'btn-outline-secondary' }}">
                Admin
            </a>
        </div>

        <form action="{{ route('admin.users.index') }}" method="GET" class="d-flex gap-2">
            <input type="hidden" name="role" value="{{ $role }}">
            <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari nama / email / HP..." value="{{ $search }}">
            <button type="submit" class="btn btn-dark btn-sm">Cari</button>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead class="table-light">
                <tr>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>WhatsApp / HP</th>
                    <th>Role</th>
                    <th>Status Keanggotaan</th>
                    <th>Terdaftar Sejak</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $u)
                    <tr>
                        <td class="fw-bold text-dark">{{ $u->name }}</td>
                        <td>{{ $u->email }}</td>
                        <td>{{ $u->phone ?? '-' }}</td>
                        <td>
                            <span class="badge {{ $u->isAdmin() ? 'bg-danger' : ($u->isCashier() ? 'bg-primary' : 'bg-secondary') }} text-uppercase">
                                {{ $u->role }}
                            </span>
                        </td>
                        <td>
                            @if ($u->isMember())
                                @if ($u->is_member_tetap)
                                    <span class="badge bg-warning text-dark"><i class="bi bi-star-fill text-danger me-1"></i>Member Tetap VIP</span>
                                @else
                                    <span class="badge bg-light text-muted border">Regular</span>
                                @endif
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>{{ $u->created_at->translatedFormat('d M Y') }}</td>
                        <td>
                            @if ($u->isMember())
                                <form action="{{ route('admin.users.toggle-member-tetap', $u->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm {{ $u->is_member_tetap ? 'btn-outline-secondary' : 'btn-outline-warning' }}" title="Ubah status VIP">
                                        {{ $u->is_member_tetap ? 'Jadikan Regular' : 'Jadikan Member Tetap VIP' }}
                                    </button>
                                </form>
                            @else
                                <span class="text-muted small">Staf Resmi</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">Tidak ada pengguna pada kategori ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $users->links() }}
    </div>
</div>
@endsection
