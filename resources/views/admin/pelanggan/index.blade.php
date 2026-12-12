@extends('layouts.admin.app')

@section('title', 'Data Pelanggan')

@section('content')
<div class="app-content-header">
    <div class="container-fluid">
        <!-- Notifikasi Sukses -->
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="row">
            <div class="col-sm-6">
                <h1 class="mb-0 fs-3">Pelanggan</h1>
            </div>
            <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="#">Beranda</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Pelanggan</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>

<div class="app-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card mb-4" style="border-top: 3px solid #14B8A6;">
                    <div class="card-header">
                        <div class="row g-2 align-items-center">
                            <div class="col-12 col-md-4">
                                <h3 class="card-title">Daftar Pelanggan</h3>
                            </div>
                            <div class="col-12 col-md-8">
                                <div class="d-flex flex-wrap justify-content-md-end gap-2">
                                    <div class="input-group input-group-sm w-auto">
                                        <span class="input-group-text">
                                            <i class="bi bi-search" aria-hidden="true"></i>
                                        </span>
                                        <input type="search" id="user-search" class="form-control"
                                            placeholder="Cari pelanggan" aria-label="Cari pelanggan"
                                            style="width: 180px" />
                                    </div>
                                    <a href="/pelanggan/create" class="btn btn-sm text-white shadow-sm" style="background-color: #14B8A6; border-color: #14B8A6;">
                                        <i class="bi bi-person-plus-fill me-1" aria-hidden="true"> </i> Tambah Pelanggan
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle m-0">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Pelanggan</th>
                                        <th>Email</th>
                                        <th>Peran</th>
                                        <th>No. HP</th>
                                        <th>Status</th>
                                        <th class="text-end">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($data_pelanggan as $p)
                                        @php
                                            $role = strtolower($p->user?->role ?? 'pelanggan');
                                            $badgePeranStyle = match ($role) {
                                                'pelanggan'            => 'background-color: #14b8a6; color: #ffffff;',
                                                'karyawan'             => 'background-color: #0ea5e9; color: #ffffff;',
                                                'teknisi'              => 'background-color: #6366f1; color: #ffffff;',
                                                'admin', 'administrator' => 'background-color: #0f766e; color: #ffffff;',
                                                default                => 'background-color: #64748b; color: #ffffff;',
                                            };

                                            $badgeStatusStyle = $p->status === 'Aktif'
                                                ? 'background-color: #10b981; color: #ffffff;'
                                                : 'background-color: #f43f5e; color: #ffffff;';
                                        @endphp
                                        <tr>
                                            <td>{{ $data_pelanggan->firstItem() + $loop->index }}</td>
                                            <td>{{ $p->user->name ?? '-' }}</td>
                                            <td>{{ $p->user->email ?? '-' }}</td>

                                            <!-- Kolom Peran dengan Badge Kotak Sudut Tumpul -->
                                            <td>
                                                <span class="badge rounded-2 px-3 py-1 fw-semibold" style="{{ $badgePeranStyle }}">
                                                    {{ ucfirst($role) }}
                                                </span>
                                            </td>

                                            <td>{{ $p->nomor_hp }}</td>
                                            <td>
                                                <span class="badge rounded-2 px-3 py-1 fw-semibold" style="{{ $badgeStatusStyle }}">
                                                    {{ $p->status }}
                                                </span>
                                            </td>
                                            <td class="text-end">
                                                <a href="/pelanggan/{{ $p->id }}/edit" class="btn btn-outline-secondary btn-sm" title="Edit">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <form action="/pelanggan/{{ $p->id }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data pelanggan ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-outline-danger btn-sm" title="Hapus">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center py-4 text-muted">
                                                Belum ada data pelanggan yang ditambahkan.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="card-footer clearfix">
                        <div class="float-end">
                            {{ $data_pelanggan->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
