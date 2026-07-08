<!DOCTYPE html>
<html>
<head>
    <title>Laporan Laba Rugi</title>
    <style>
        body { font-family: sans-serif; font-size: 14px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { padding: 8px; border: 1px solid #ddd; text-align: left; }
        th { background-color: #f2f2f2; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .total-row { font-weight: bold; background-color: #f9f9f9; }
        .profit { color: #10b981; }
        .loss { color: #ef4444; }
    </style>
</head>
<body>
    <h2 class="text-center">Laporan Laba Rugi</h2>
    <p class="text-center">Tanggal Cetak: {{ date('d M Y') }}</p>

    <h3>Pendapatan</h3>
    <table>
        <thead>
            <tr>
                <th>Kode</th>
                <th>Nama Akun</th>
                <th class="text-right">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($accounts->where('type', 'revenue') as $acc)
            <tr>
                <td>{{ $acc->code }}</td>
                <td>{{ $acc->name }}</td>
                <td class="text-right">Rp {{ number_format($acc->balance, 0, ',', '.') }}</td>
            </tr>
            @endforeach
            <tr class="total-row">
                <td colspan="2" class="text-right">Total Pendapatan</td>
                <td class="text-right">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <h3>Pengeluaran (Beban)</h3>
    <table>
        <thead>
            <tr>
                <th>Kode</th>
                <th>Nama Akun</th>
                <th class="text-right">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($accounts->where('type', 'expense') as $acc)
            <tr>
                <td>{{ $acc->code }}</td>
                <td>{{ $acc->name }}</td>
                <td class="text-right">Rp {{ number_format($acc->balance, 0, ',', '.') }}</td>
            </tr>
            @endforeach
            <tr class="total-row">
                <td colspan="2" class="text-right">Total Pengeluaran</td>
                <td class="text-right">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <h3>Ringkasan</h3>
    <table>
        <tr class="total-row">
            <td>Laba Bersih (Net Profit)</td>
            <td class="text-right {{ $labaBeresih >= 0 ? 'profit' : 'loss' }}">
                Rp {{ number_format($labaBeresih, 0, ',', '.') }}
            </td>
        </tr>
    </table>
</body>
</html>
