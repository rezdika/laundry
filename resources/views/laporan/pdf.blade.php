<!DOCTYPE html>
<html>
<head>
    <title>Laporan Transaksi</title>
    <style>
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #000; padding: 4px; }
    </style>
</head>
<body>
    <h2>Laporan Transaksi</h2>
    <table>
        <tr>
            <th>Kode Invoice</th>
            <th>Member</th>
            <th>Outlet</th>
            <th>Status</th>
            <th>Dibayar</th>
        </tr>
        @foreach($transaksis as $transaksi)
        <tr>
            <td>{{ $transaksi->kode_invoice }}</td>
            <td>{{ $transaksi->member->nama ?? '-' }}</td>
            <td>{{ $transaksi->outlet->nama ?? '-' }}</td>
            <td>{{ $transaksi->status }}</td>
            <td>{{ $transaksi->dibayar }}</td>
        </tr>
        @endforeach
    </table>
</body>
</html>