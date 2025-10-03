<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;
use App\Models\Outlet;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaksi::with(['member', 'outlet', 'user']);

        // Filter outlet (opsional)
        if ($request->filled('outlet')) {
            $query->where('id_outlet', $request->outlet);
        }

        // Filter status (opsional)
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter search (invoice/member)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('kode_invoice', 'like', "%$search%")
                    ->orWhereHas('member', function ($q2) use ($search) {
                        $q2->where('nama', 'like', "%$search%");
                    });
            });
        }

        $transaksis = $query->get();
        $outlets = Outlet::all();

        return view('laporan.index', compact('transaksis', 'outlets'));
    }

    public function exportPdf(Request $request)
    {
        $query = Transaksi::with(['member', 'outlet', 'user']);
        if ($request->filled('outlet'))
            $query->where('id_outlet', $request->outlet);
        if ($request->filled('status'))
            $query->where('status', $request->status);
        $transaksis = $query->get();

        $pdf = Pdf::loadView('laporan.pdf', compact('transaksis'));
        return $pdf->download('laporan-transaksi.pdf');
    }
}
