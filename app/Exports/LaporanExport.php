<?php
namespace App\Exports;

use App\Models\Transaksi;
use Maatwebsite\Excel\Concerns\FromCollection;
use Illuminate\Http\Request;

class LaporanExport implements FromCollection
{
    protected $request;

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    public function collection()
    {
        $query = Transaksi::with(['member', 'outlet', 'user']);
        if ($this->request->filled('outlet')) $query->where('id_outlet', $this->request->outlet);
        if ($this->request->filled('status')) $query->where('status', $this->request->status);
        return $query->get();
    }
}