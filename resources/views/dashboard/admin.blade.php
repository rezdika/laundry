@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="card shadow-sm border-0 text-center">
                <div class="card-body">
                    <div class="fs-2 text-primary"><i class="fa fa-box"></i></div>
                    <div class="fw-bold fs-4">{{ $totalPaket }}</div>
                    <div class="text-muted">Total Paket</div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card shadow-sm border-0 text-center">
                <div class="card-body">
                    <div class="fs-2 text-success"><i class="fa fa-receipt"></i></div>
                    <div class="fw-bold fs-4">{{ $totalTransaksi }}</div>
                    <div class="text-muted">Total Transaksi</div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card shadow-sm border-0 text-center">
                <div class="card-body">
                    <div class="fs-2 text-info"><i class="fa fa-users"></i></div>
                    <div class="fw-bold fs-4">{{ $totalMember }}</div>
                    <div class="text-muted">Total Member</div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card shadow-sm border-0 text-center">
                <div class="card-body">
                    <div class="fs-2 text-warning"><i class="fa fa-store"></i></div>
                    <div class="fw-bold fs-4">{{ $totalOutlet }}</div>
                    <div class="text-muted">Total Outlet</div>
                </div>
            </div>
        </div>
    </div>
    <div class="card shadow rounded-5 border-0 p-4" style="max-width: 600px; width: 100%; margin:0 auto;">
        <div class="text-center mb-4">
            <div class="mb-3">
                <img src="https://cdn-icons-png.flaticon.com/512/1250/1250689.png" alt="Laundry Icon" width="80" class="mb-3">
            </div>
            <h1 class="fw-bold text-primary mb-2">Halo, <span class="text-dark">{{ auth()->user()->nama }}</span>!</h1>
            <p class="text-secondary fs-5">
                Selamat datang di aplikasi manajemen laundry terbaik. Yuk, mulai atur dan kelola bisnis laundry-mu dengan mudah dan cepat!
            </p>
        </div>
        <hr>
        <div>
            <h5 class="fw-semibold mb-3 text-info">Apa yang bisa kamu lakukan hari ini?</h5>
            <ul class="list-group list-group-flush mb-3">
                <li class="list-group-item border-0 ps-0">
                    <i class="fa fa-users text-primary me-2"></i> Kelola data member laundry
                </li>
                <li class="list-group-item border-0 ps-0">
                    <i class="fa fa-store text-primary me-2"></i> Atur outlet dan lokasi
                </li>
                <li class="list-group-item border-0 ps-0">
                    <i class="fa fa-box text-primary me-2"></i> Tambah paket laundry yang kamu tawarkan
                </li>
                <li class="list-group-item border-0 ps-0">
                    <i class="fa fa-receipt text-primary me-2"></i> Monitor transaksi dan laporan keuangan
                </li>
            </ul>
            <div class="alert alert-warning d-flex align-items-center" role="alert">
                <i class="fa fa-lightbulb me-2"></i>
                <div>
                    Gunakan fitur <strong>pencarian</strong> dan <strong>filter</strong> di setiap halaman untuk menemukan data dengan cepat.
                </div>
            </div>
        </div>
    </div>
</div>
@endsection