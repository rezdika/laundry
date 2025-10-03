<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
  public function admin()
{
    $totalPaket = \App\Models\Paket::count();
    $totalTransaksi = \App\Models\Transaksi::count();
    $totalMember = \App\Models\Member::count();
    $totalOutlet = \App\Models\Outlet::count();

    return view('dashboard.admin', compact('totalPaket', 'totalTransaksi', 'totalMember', 'totalOutlet'));
}

public function kasir()
{
    $totalPaket = \App\Models\Paket::count();
    $totalTransaksi = \App\Models\Transaksi::count();
    $totalMember = \App\Models\Member::count();
    $totalOutlet = \App\Models\Outlet::count();

    return view('dashboard.kasir', compact('totalPaket', 'totalTransaksi', 'totalMember', 'totalOutlet'));
}

public function owner()
{
    $totalPaket = \App\Models\Paket::count();
    $totalTransaksi = \App\Models\Transaksi::count();
    $totalMember = \App\Models\Member::count();
    $totalOutlet = \App\Models\Outlet::count();

    return view('dashboard.owner', compact('totalPaket', 'totalTransaksi', 'totalMember', 'totalOutlet'));
}
}
