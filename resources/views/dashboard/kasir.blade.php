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
    <div class="card shadow-sm border-0">
        <div class="card-body">
            <h3 class="mb-3">Selamat datang, <strong>{{ auth()->user()->nama }}</strong></h3>
            <p class="text-muted">Silakan pilih menu di atas untuk mengelola data laundry.</p>
        </div>
    </div>
</div>
@endsection