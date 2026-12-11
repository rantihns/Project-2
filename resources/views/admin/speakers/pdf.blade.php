<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Produk Speaker BlackSpider</title>
    <style>
        body { font-family: sans-serif; font-size: 11px; color: #222; }
        .header { text-align: center; border-bottom: 2px solid #b91c1c; padding-bottom: 10px; margin-bottom: 16px; }
        .header h1 { margin: 0; font-size: 18px; color: #1e293b; }
        .header p { margin: 3px 0 0; font-size: 11px; color: #555; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #cbd5e1; padding: 7px 8px; text-align: left; }
        th { background-color: #1e293b; color: #ffffff; font-size: 11px; }
        tr:nth-child(even) { background-color: #f8fafc; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .footer { margin-top: 24px; text-align: right; font-size: 10px; color: #475569; }
    </style>
</head>
<body>
    <div class="header">
        <h1>PT MAJA AGUNG ELEKTRINDO</h1>
        <p>Laporan Katalog Resmi Produk Audio & Speaker BlackSpider</p>
        <p>Jalan Industri Raya III Blok AD No.3, Bunder, Kec. Cikupa, Kabupaten Tangerang, Banten 15136</p>
    </div>

    <p><strong>Tanggal Cetak:</strong> {{ date('d/m/Y H:i') }} WIB | <strong>Total Produk:</strong> {{ $speakers->count() }} Unit</p>

    <table>
        <thead>
            <tr>
                <th class="text-center" width="5%">No</th>
                <th width="24%">Nama Produk</th>
                <th width="16%">Kategori</th>
                <th width="20%">Daya (Power)</th>
                <th width="10%">Impedansi</th>
                <th width="12%">Frekuensi</th>
                <th class="text-right" width="13%">Harga (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($speakers as $index => $speaker)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td><strong>{{ $speaker->name }}</strong></td>
                    <td>{{ $speaker->category }}</td>
                    <td>{{ $speaker->power_rating }}</td>
                    <td>{{ $speaker->impedance }}</td>
                    <td>{{ $speaker->frequency_response }}</td>
                    <td class="text-right">{{ number_format($speaker->price, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Tangerang, {{ date('d F Y') }}</p>
        <br><br><br>
        <p><strong>Administrator PT Maja Agung Elektrindo</strong></p>
    </div>
</body>
</html>