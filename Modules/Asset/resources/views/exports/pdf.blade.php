<!DOCTYPE html>
<html>
<head>
    <title>Laporan Aset</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f4f4f4; }
        h2 { text-align: center; }
    </style>
</head>
<body>
    <h2>Laporan Data Aset & Depresiasi</h2>
    <p>Tanggal Cetak: {{ \Carbon\Carbon::now()->format('d M Y H:i') }}</p>
    <table>
        <thead>
            <tr>
                <th>Kode Aset</th>
                <th>Nama</th>
                <th>Kategori</th>
                <th>Kondisi</th>
                <th>Harga Beli</th>
                <th>Nilai Buku Saat Ini</th>
                <th>Penyusutan/Bulan</th>
                <th>Penanggung Jawab</th>
            </tr>
        </thead>
        <tbody>
            @foreach($assets as $asset)
            <tr>
                <td>{{ $asset->asset_code }}</td>
                <td>{{ $asset->name }}</td>
                <td>{{ $asset->category }}</td>
                <td>{{ $asset->condition }}</td>
                <td>Rp {{ number_format($asset->purchase_price, 0, ',', '.') }}</td>
                <td>Rp {{ number_format($asset->current_value, 0, ',', '.') }}</td>
                <td>Rp {{ number_format($asset->monthly_depreciation, 0, ',', '.') }}</td>
                <td>{{ $asset->assigned_to ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
