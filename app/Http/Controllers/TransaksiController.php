<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $transaksis = \App\Models\Transaksi::with(['member', 'outlet', 'user'])->get();
        return view('transaksis.index', compact('transaksis'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $members = \App\Models\Member::all();
        $outlets = \App\Models\Outlet::all();
        $pakets = \App\Models\Paket::all();
        return view('transaksis.create', compact('members', 'outlets', 'pakets'));
    }

    /**
     * Store a newly created resource in storage.
     */
    // ...existing code...
    public function store(Request $request)
    {
        $request->validate([
            'id_member' => 'required|exists:members,id',
            'id_outlet' => 'required|exists:outlets,id',
            'id_paket' => 'required|exists:pakets,id',
            'qty' => 'required|integer|min:1',
            'biaya_tambahan' => 'nullable|integer|min:0',
            'diskon' => 'nullable|numeric|min:0|max:100',
            'pajak' => 'nullable|integer|min:0',
        ]);

        $kode_invoice = 'INV-' . time();

        $transaksi = \App\Models\Transaksi::create([
            'id_member' => $request->id_member,
            'id_outlet' => $request->id_outlet,
            'id_user' => auth()->user()->id,
            'kode_invoice' => $kode_invoice,
            'tgl' => now(),
            'batas_waktu' => now()->addDays(3),
            'status' => 'baru',
            'dibayar' => 'belum_dibayar',
            'biaya_tambahan' => $request->biaya_tambahan ?? 0,
            'diskon' => $request->diskon ?? 0,
            'pajak' => $request->pajak ?? 0,
        ]);

        \App\Models\DetailTransaksi::create([
            'id_transaksi' => $transaksi->id,
            'id_paket' => $request->id_paket,
            'qty' => $request->qty,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->route('transaksis.index')->with('success', 'Transaksi berhasil ditambahkan!');
    }
    // ...existing code...

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $transaksi = \App\Models\Transaksi::findOrFail($id);
        $members = \App\Models\Member::all();
        $outlets = \App\Models\Outlet::all();
        $pakets = \App\Models\Paket::all();
        return view('transaksis.edit', compact('transaksi', 'members', 'outlets', 'pakets'));
    }

    /**
     * Update the specified resource in storage.
     */
    // ...existing code...
    public function update(Request $request, string $id)
    {
        $request->validate([
            'id_member' => 'required|exists:members,id',
            'id_outlet' => 'required|exists:outlets,id',
            'id_paket' => 'required|exists:pakets,id',
            'qty' => 'required|integer|min:1',
            'status' => 'required|in:baru,proses,selesai,diambil',
            'dibayar' => 'required|in:belum_dibayar,dibayar',
            'biaya_tambahan' => 'nullable|integer|min:0',
            'diskon' => 'nullable|numeric|min:0|max:100',
            'pajak' => 'nullable|integer|min:0',
        ]);

        $transaksi = \App\Models\Transaksi::findOrFail($id);
        $transaksi->update([
            'id_member' => $request->id_member,
            'id_outlet' => $request->id_outlet,
            'status' => $request->status,
            'dibayar' => $request->dibayar,
            'biaya_tambahan' => $request->biaya_tambahan ?? 0,
            'diskon' => $request->diskon ?? 0,
            'pajak' => $request->pajak ?? 0,
        ]);

        $detail = $transaksi->details()->first();
        if ($detail) {
            $detail->update([
                'id_paket' => $request->id_paket,
                'qty' => $request->qty,
                'keterangan' => $request->keterangan,
            ]);
        }

        return redirect()->route('transaksis.index')->with('success', 'Transaksi berhasil diupdate!');
    }
    // ...existing code...
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $transaksi = \App\Models\Transaksi::findOrFail($id);
        $transaksi->delete();
        return redirect()->route('transaksis.index')->with('success', 'Transaksi berhasil dihapus!');
    }
}
