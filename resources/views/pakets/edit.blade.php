@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h1 class="mb-4">Edit Paket</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('pakets.update', $paket->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="id_outlet" class="form-label">Outlet:</label>
            <select name="id_outlet" id="id_outlet" class="form-select" required>
                <option value="" disabled>Pilih Outlet</option>
                @foreach($outlets as $outlet)
                    <option value="{{ $outlet->id }}" {{ $paket->id_outlet == $outlet->id ? 'selected' : '' }}>
                        {{ $outlet->nama }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="jenis" class="form-label">Jenis:</label>
            <select name="jenis" id="jenis" class="form-select" required>
                <option value="kiloan" {{ $paket->jenis == 'kiloan' ? 'selected' : '' }}>Kiloan</option>
                <option value="selimut" {{ $paket->jenis == 'selimut' ? 'selected' : '' }}>Selimut</option>
                <option value="bed_cover" {{ $paket->jenis == 'bed_cover' ? 'selected' : '' }}>Bed Cover</option>
                <option value="kaos" {{ $paket->jenis == 'kaos' ? 'selected' : '' }}>Kaos</option>
                <option value="lain" {{ $paket->jenis == 'lain' ? 'selected' : '' }}>Lain</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="nama_paket" class="form-label">Nama Paket:</label>
            <input type="text" id="nama_paket" name="nama_paket" value="{{ old('nama_paket', $paket->nama_paket) }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="harga" class="form-label">Harga:</label>
            <input type="number" id="harga" name="harga" value="{{ old('harga', $paket->harga) }}" class="form-control" required min="0" step="1000">
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
    </form>
</div>
@endsection
