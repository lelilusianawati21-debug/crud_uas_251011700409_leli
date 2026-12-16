<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Kamar Hotel</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #222;
        }
        h2 {
            margin: 0 0 4px 0;
            text-align: center;
        }
        p.sub {
            margin: 0 0 16px 0;
            text-align: center;
            font-size: 10px;
            color: #555;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #444;
            padding: 6px 8px;
            text-align: left;
            vertical-align: top;
        }
        th {
            background-color: #222;
            color: #fff;
            font-weight: bold;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
    </style>
</head>
<body>
    <h2>LAPORAN DATA KAMAR HOTEL</h2>
    <p class="sub">Tanggal Cetak: {{ date('d-m-Y H:i') }}</p>

    <table>
        <thead>
            <tr>
                <th style="width: 30px;">No</th>
                <th>ID Kamar</th>
                <th>Tipe Kamar</th>
                <th>Harga / Malam</th>
                <th>Fasilitas</th>
                <th>Status</th>
                <th>Kapasitas</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($kamars as $index => $kamar)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $kamar->id_kamar }}</td>
                    <td>{{ $kamar->tipe_kamar }}</td>
                    <td class="text-right">Rp {{ number_format($kamar->harga_per_malam, 0, ',', '.') }}</td>
                    <td>{{ $kamar->fasilitas }}</td>
                    <td>{{ $kamar->status }}</td>
                    <td class="text-center">{{ $kamar->kapasitas_orang }} Orang</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">Belum ada data kamar.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>