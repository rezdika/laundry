@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <h1 class="mb-4">Edit Transaksi</h1>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('transaksis.update', $transaksi->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="id_member" class="form-label">Member:</label>
                <select name="id_member" id="id_member" class="form-select" required>
                    <option value="" disabled>Pilih Member</option>
                    @foreach($members as $member)
                        <option value="{{ $member->id }}" {{ $transaksi->id_member == $member->id ? 'selected' : '' }}>
                            {{ $member->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label for="id_outlet" class="form-label">Outlet:</label>
                <select name="id_outlet" id="id_outlet" class="form-select" required>
                    <option value="" disabled>Pilih Outlet</option>
                    @foreach($outlets as $outlet)
                        <option value="{{ $outlet->id }}" {{ $transaksi->id_outlet == $outlet->id ? 'selected' : '' }}>
                            {{ $outlet->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label for="id_paket" class="form-label">Paket:</label>
                <select name="id_paket" id="id_paket" class="form-select" required>
                    <option value="" disabled>Pilih Paket</option>
                    @foreach($pakets as $paket)
                        <option value="{{ $paket->id }}" {{ $transaksi->id_paket == $paket->id ? 'selected' : '' }}>
                            {{ $paket->nama_paket }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label for="qty" class="form-label">Qty:</label>
                <input type="number" name="qty" id="qty" value="{{ old('qty', $transaksi->qty) }}" class="form-control"
                    min="1" required>
            </div>

            <div class="mb-3">
                <label for="keterangan" class="form-label">Keterangan:</label>
                <input type="text" name="keterangan" id="keterangan" value="{{ old('keterangan', $transaksi->keterangan) }}"
                    class="form-control">
            </div>

            <div class="mb-3">
                <label for="biaya_tambahan" class="form-label">Biaya Tambahan:</label>
                <input type="number" name="biaya_tambahan" id="biaya_tambahan" class="form-control"
                    value="{{ old('biaya_tambahan', $transaksi->biaya_tambahan) }}" min="0">
            </div>
            <div class="mb-3">
                <label for="diskon" class="form-label">Diskon (%):</label>
                <input type="number" name="diskon" id="diskon" class="form-control"
                    value="{{ old('diskon', $transaksi->diskon) }}" min="0" max="100" step="0.01">
            </div>
            <div class="mb-3">
                <label for="pajak" class="form-label">Pajak:</label>
                <input type="number" name="pajak" id="pajak" class="form-control"
                    value="{{ old('pajak', $transaksi->pajak) }}" min="0">
            </div>

            <div class="mb-3">
                <label for="status" class="form-label">Status:</label>
                <select name="status" id="status" class="form-select" required>
                    <option value="baru" {{ $transaksi->status == 'baru' ? 'selected' : '' }}>Baru</option>
                    <option value="proses" {{ $transaksi->status == 'proses' ? 'selected' : '' }}>Proses</option>
                    <option value="selesai" {{ $transaksi->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                    <option value="diambil" {{ $transaksi->status == 'diambil' ? 'selected' : '' }}>Diambil</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="dibayar" class="form-label">Pembayaran:</label>
                <select name="dibayar" id="dibayar" class="form-select" required>
                    <option value="belum_dibayar" {{ $transaksi->dibayar == 'belum_dibayar' ? 'selected' : '' }}>Belum Dibayar
                    </option>
                    <option value="dibayar" {{ $transaksi->dibayar == 'dibayar' ? 'selected' : '' }}>Dibayar</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Update</button>
        </form>
    </div>
@endsection