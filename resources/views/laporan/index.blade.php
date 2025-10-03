@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-primary">📊 Laporan Transaksi</h2>
        <a href="{{ route('laporan.export.pdf', request()->all()) }}" target="_blank" class="btn btn-danger">
            🧾 Export PDF
        </a>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Outlet</label>
                    <select name="outlet" class="form-select">
                        <option value="">Semua</option>
                        @foreach($outlets as $outlet)
                            <option value="{{ $outlet->id }}" {{ request('outlet') == $outlet->id ? 'selected' : '' }}>
                                {{ $outlet->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Status</label>
                    <select name="status" class="form-select">
                        <option value="">Semua</option>
                        <option value="baru" {{ request('status') == 'baru' ? 'selected' : '' }}>Baru</option>
                        <option value="proses" {{ request('status') == 'proses' ? 'selected' : '' }}>Proses</option>
                        <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                        <option value="diambil" {{ request('status') == 'diambil' ? 'selected' : '' }}>Diambil</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Cari (Invoice/Member)</label>
                    <input type="text" name="search" class="form-control" placeholder="Cari invoice/member..." value="{{ request('search') }}">
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">
                        🔍 Filter
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="table-responsive shadow-sm">
        <table class="table table-bordered table-hover align-middle bg-white">
            <thead class="table-primary text-center">
                <tr>
                    <th>Kode Invoice</th>
                    <th>Member</th>
                    <th>Outlet</th>
                    <th>Status</th>
                    <th>Dibayar</th>
                    <th>Keuntungan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transaksis as $transaksi)
                <tr>
                    <td>{{ $transaksi->kode_invoice }}</td>
                    <td>{{ $transaksi->member->nama ?? '-' }}</td>
                    <td>{{ $transaksi->outlet->nama ?? '-' }}</td>
                    <td>
                        <span class="badge bg-{{ match($transaksi->status) {
                            'baru' => 'secondary',
                            'proses' => 'warning',
                            'selesai' => 'info',
                            'diambil' => 'success',
                            default => 'light'
                        } }}">
                            {{ ucfirst($transaksi->status) }}
                        </span>
                    </td>
                    <td>
                        <span class="badge bg-{{ $transaksi->dibayar == 'dibayar' ? 'success' : 'danger' }}">
                            {{ ucfirst($transaksi->dibayar) }}
                        </span>
                    </td>
                    <td>
                        @php
                            $total = 0;
                            foreach ($transaksi->detailTransaksis as $detail) {
                                $total += $detail->paket->harga * $detail->qty;
                            }
                            $diskon = $total * ($transaksi->diskon / 100);
                            $keuntungan = $total - $diskon + $transaksi->biaya_tambahan - $transaksi->pajak;
                        @endphp
                        Rp{{ number_format($keuntungan, 0, ',', '.') }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted">Tidak ada data transaksi ditemukan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection