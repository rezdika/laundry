@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <h1 class="mb-4">Tambah Transaksi</h1>
        <form action="{{ route('transaksis.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="id_member" class="form-label">Member:</label>
                <select name="id_member" id="id_member" class="form-select" required>
                    <option value="" selected disabled>Pilih Member</option>
                    @foreach($members as $member)
                        <option value="{{ $member->id }}">{{ $member->nama }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label for="id_outlet" class="form-label">Outlet:</label>
                <select name="id_outlet" id="id_outlet" class="form-select" required>
                    <option value="" selected disabled>Pilih Outlet</option>
                    @foreach($outlets as $outlet)
                        <option value="{{ $outlet->id }}">{{ $outlet->nama }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label for="id_paket" class="form-label">Paket:</label>
                <select name="id_paket" id="id_paket" class="form-select" required>
                    <option value="" selected disabled>Pilih Paket</option>
                    {{-- Paket akan diisi otomatis via JS --}}
                </select>
            </div>

            <div class="mb-3">
                <label for="qty" class="form-label">Qty:</label>
                <input type="number" name="qty" id="qty" class="form-control" required min="1">
            </div>

            <div class="mb-3">
                <label for="biaya_tambahan" class="form-label">Biaya Tambahan:</label>
                <input type="number" name="biaya_tambahan" id="biaya_tambahan" class="form-control" value="0" min="0">
            </div>
            <div class="mb-3">
                <label for="diskon" class="form-label">Diskon (%):</label>
                <input type="number" name="diskon" id="diskon" class="form-control" value="0" min="0" max="100" step="0.01">
            </div>
            <div class="mb-3">
                <label for="pajak" class="form-label">Pajak:</label>
                <input type="number" name="pajak" id="pajak" class="form-control" value="0" min="0">
            </div>

            <button type="submit" class="btn btn-primary">Simpan</button>
        </form>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const outletSelect = document.getElementById('id_outlet');
        const paketSelect = document.getElementById('id_paket');

        outletSelect.addEventListener('change', function() {
            const outletId = this.value;
            paketSelect.innerHTML = '<option value="">Loading...</option>';
            fetch(`/paket-by-outlet/${outletId}`)
                .then(res => res.json())
                .then(data => {
                    let options = '<option value="" disabled selected>Pilih Paket</option>';
                    data.forEach(paket => {
                        options += `<option value="${paket.id}">${paket.nama_paket} (Rp${paket.harga})</option>`;
                    });
                    paketSelect.innerHTML = options;
                });
        });
    });
    </script>
@endsection