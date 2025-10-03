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
    <div class="card shadow rounded-3 border-0 p-4" style="max-width: 480px; width: 100%; margin:0 auto;">
        <div class="text-center">
            <h2 class="mb-3 text-primary fw-semibold">
                Selamat datang, <strong>{{ auth()->user()->nama }}</strong>!
            </h2>
            <p class="text-secondary fs-5">
                Gunakan menu di atas untuk mulai mengelola data laundry dengan mudah dan cepat.
            </p>
        </div>
    </div>
</div>
@endsection