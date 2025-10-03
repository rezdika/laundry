@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-primary">🏢 Daftar Outlet</h2>
        <a href="{{ route('outlets.create') }}" class="btn btn-success">+ Tambah Outlet</a>
    </div>

    <div class="table-responsive shadow-sm rounded">
        <table class="table table-bordered table-hover bg-white align-middle">
            <thead class="table-primary text-center">
                <tr>
                    <th>Nama</th>
                    <th>Alamat</th>
                    <th>Telepon</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($outlets as $outlet)
                    <tr>
                        <td>{{ $outlet->nama }}</td>
                        <td>{{ $outlet->alamat }}</td>
                        <td>{{ $outlet->tlp }}</td>
                        <td class="text-center">
                            <a href="{{ route('outlets.edit', $outlet->id) }}" class="btn btn-sm btn-warning me-1">
                                ✏️ Edit
                            </a>
                            <form action="{{ route('outlets.destroy', $outlet->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus?')">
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
                        <td colspan="4" class="text-center text-muted">Belum ada outlet terdaftar.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
