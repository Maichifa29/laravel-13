
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Data Pelanggan LaundryKu</title>

    <style>
        @page {
            margin: 30px;
        }

        body {
            font-family: sans-serif;
            font-size: 11px;
            color: #333;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .header h2 {
            margin-bottom: 5px;
            font-size: 20px;
        }

        .header p {
            margin: 3px 0;
        }

        .line {
            border-bottom: 2px solid #333;
            margin-top: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid #333;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #e8e8e8;
            text-align: center;
        }

        .center {
            text-align: center;
        }

        .total {
            margin-top: 15px;
            font-size: 12px;
        }

        .footer {
            margin-top: 30px;
            text-align: right;
            font-size: 10px;
        }
    </style>
</head>

<body>

    <div class="header">
        <h2>LAPORAN DATA PELANGGAN</h2>
        <h3>SISTEM INFORMASI LAUNDRYKU</h3>
        <p>Daftar Data Pelanggan</p>
        <p>Tanggal Cetak: {{ date('d-m-Y H:i') }}</p>
        <div class="line"></div>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="15%">Kode Pelanggan</th>
                <th width="20%">Nama Pelanggan</th>
                <th width="15%">Jenis Kelamin</th>
                <th width="15%">No. Telepon</th>
                <th width="30%">Alamat</th>
            </tr>
        </thead>

        <tbody>
            @forelse($pelanggans as $index => $pelanggan)
                <tr>
                    <td class="center">{{ $index + 1 }}</td>
                    <td>{{ $pelanggan->kode_pelanggan }}</td>
                    <td>{{ $pelanggan->nama_pelanggan }}</td>
                    <td>{{ $pelanggan->jenis_kelamin }}</td>
                    <td>{{ $pelanggan->no_telepon }}</td>
                    <td>{{ $pelanggan->alamat ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="center">
                        Belum ada data pelanggan.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="total">
        <strong>
            Total Pelanggan: {{ $pelanggans->count() }} orang
        </strong>
    </div>

    <div class="footer">
        <p>Dicetak melalui Sistem Informasi LaundryKu</p>
    </div>

</body>
</html>
