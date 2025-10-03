@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-primary">📦 Daftar Paket Laundry</h2>
        <a href="{{ route('pakets.create') }}" class="btn btn-success">+ Tambah Paket</a>
    </div>

    <div class="table-responsive shadow-sm rounded">
        <table class="table table-bordered table-hover bg-white align-middle">
            <thead class="table-primary text-center">
                <tr>
                    <th>Outlet</th>
                    <th>Jenis</th>
                    <th>Nama Paket</th>
                    <th>Harga</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pakets as $paket)
                    <tr>
                        <td>{{ $paket->outlet->nama ?? '-' }}</td>
                        <td>{{ ucfirst($paket->jenis) }}</td>
                        <td>{{ $paket->nama_paket }}</td>
                        <td>Rp{{ number_format($paket->harga, 0, ',', '.') }}</td>
                        <td class="text-center">
                            <a href="{{ route('pakets.edit', $paket->id) }}" class="btn btn-sm btn-warning me-1">
                                ✏️ Edit
                            </a>
                            <form action="{{ route('pakets.destroy', $paket->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">
                                    🗑️ Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted">Belum ada paket tersedia.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
