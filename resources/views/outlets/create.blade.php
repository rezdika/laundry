@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h2 class="mb-4 fw-bold text-primary">🏢 Tambah Outlet</h2>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('outlets.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Nama Outlet</label>
                    <input type="text" name="nama" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Alamat</label>
                    <textarea name="alamat" class="form-control" rows="3" required></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Telepon</label>
                    <input type="text" name="tlp" class="form-control" required>
                </div>

                <button type="submit" class="btn btn-success">
                    💾 Simpan
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
