
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Menu Kopi</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            color: #35251e;
            font-size: 11px;
        }

        .header {
            text-align: center;
            border-bottom: 3px solid #35251e;
            padding-bottom: 15px;
            margin-bottom: 25px;
        }

        .header h1 {
            font-size: 22px;
            margin-bottom: 5px;
        }

        .header p {
            margin: 4px 0;
            color: #777;
        }

        .report-title {
            text-align: center;
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background-color: #35251e;
            color: white;
            padding: 10px 7px;
            text-align: center;
        }

        td {
            border: 1px solid #ddd;
            padding: 9px 7px;
        }

        tr:nth-child(even) {
            background-color: #f8f3eb;
        }

        .center {
            text-align: center;
        }

        .footer {
            margin-top: 25px;
            text-align: right;
            font-size: 10px;
            color: #777;
        }

        .total {
            margin-top: 15px;
            font-weight: bold;
        }
    </style>
</head>

<body>

    <div class="header">
        <h1>OFF THE CLOCK COFFEE</h1>
        <p>Tempat Menikmati Kopi dan Waktu Istirahatmu</p>
        <p>Laporan Data Menu Kopi</p>
    </div>

    <div class="report-title">
        LAPORAN DAFTAR MENU
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No.</th>
                <th width="23%">Nama Menu</th>
                <th width="13%">Kategori</th>
                <th width="15%">Harga</th>
                <th width="12%">Ukuran</th>
                <th width="12%">Status</th>
                <th width="20%">Deskripsi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($menus as $menu)
                <tr>
                    <td class="center">{{ $loop->iteration }}</td>
                    <td>{{ $menu->nama_menu }}</td>
                    <td class="center">{{ $menu->kategori }}</td>
                    <td>Rp {{ number_format($menu->harga, 0, ',', '.') }}</td>
                    <td class="center">{{ $menu->ukuran }}</td>
                    <td class="center">{{ $menu->status }}</td>
                    <td>{{ $menu->deskripsi }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="center">
                        Belum ada data menu.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="total">
        Total Menu: {{ $menus->count() }} Data
    </div>

    <div class="footer">
        Dicetak pada: {{ date('d-m-Y H:i') }}<br>
        Off the Clock Coffee
    </div>

</body>
</html>