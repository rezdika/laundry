@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold text-primary">🧾 Daftar Transaksi</h2>
            <a href="{{ route('transaksis.create') }}" class="btn btn-success">+ Tambah Transaksi</a>
        </div>

        <div class="table-responsive shadow-sm rounded">
            <table class="table table-bordered table-hover bg-white align-middle">
                <thead class="table-primary text-center">
                    <thead class="table-primary text-center">
                        <tr>
                            <th>Kode Invoice</th>
                            <th>Member</th>
                            <th>Outlet</th>
                            <th>Status</th>
                            <th>Pembayaran</th>
                            <th>Biaya Tambahan</th>
                            <th>Diskon (%)</th>
                            <th>Pajak</th>
                            <th>Qty</th> <!-- Tambahkan ini -->
                            <th>Total Bayar</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                <tbody>
                    @forelse ($transaksis as $transaksi)
                        <tr>
                            <td>{{ $transaksi->kode_invoice }}</td>
                            <td>{{ $transaksi->member->nama ?? '-' }}</td>
                            <td>{{ $transaksi->outlet->nama ?? '-' }}</td>
                            <td>
                                <span
                                    class="badge bg-{{ $transaksi->status == 'selesai' ? 'success' : ($transaksi->status == 'proses' ? 'warning' : 'secondary') }}">
                                    {{ ucfirst($transaksi->status) }}
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-{{ $transaksi->dibayar == 'dibayar' ? 'success' : 'danger' }}">
                                    {{ ucfirst($transaksi->dibayar) }}
                                </span>
                            </td>
                            <td>Rp{{ number_format($transaksi->biaya_tambahan, 0, ',', '.') }}</td>
                            <td>{{ $transaksi->diskon }}%</td>
                            <td>Rp{{ number_format($transaksi->pajak, 0, ',', '.') }}</td>
                            <td>
                                {{-- Tampilkan semua qty dari detailTransaksis --}}
                                @foreach($transaksi->detailTransaksis as $detail)
                                    {{ $detail->qty }}<br>
                                @endforeach
                            </td>

                            <td>
                                @php
                                    $subtotal = 0;
                                    foreach ($transaksi->detailTransaksis as $detail) {
                                        $subtotal += $detail->paket->harga * $detail->qty;
                                    }
                                    $diskon = $subtotal * ($transaksi->diskon / 100);
                                    $total_bayar = $subtotal + $transaksi->biaya_tambahan + $transaksi->pajak - $diskon;
                                @endphp
                                Rp{{ number_format($total_bayar, 0, ',', '.') }}
                            </td>
                            <td class="text-center">
                                <a href="{{ route('transaksis.edit', $transaksi->id) }}" class="btn btn-sm btn-warning me-1">
                                    ✏️ Edit
                                </a>
                                <form action="{{ route('transaksis.destroy', $transaksi->id) }}" method="POST" class="d-inline"
                                    onsubmit="return confirm('Yakin hapus transaksi ini?')">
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
                            <td colspan="6" class="text-center text-muted">Belum ada transaksi tercatat.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection