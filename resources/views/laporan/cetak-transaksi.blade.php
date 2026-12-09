
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Transaksi LaundryKu</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #222;
            margin: 20px;
        }

        .kop {
            text-align: center;
            border-bottom: 3px double #222;
            padding-bottom: 12px;
            margin-bottom: 20px;
        }

        .kop h2 {
            margin: 0 0 6px;
            font-size: 24px;
            letter-spacing: 2px;
        }

        .kop p {
            margin: 3px 0;
        }

        .judul {
            text-align: center;
            margin: 20px 0;
        }

        .judul h3 {
            margin-bottom: 5px;
            font-size: 18px;
        }

        .ringkasan {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
            gap: 15px;
        }

        .ringkasan div {
            border: 1px solid #aaa;
            padding: 10px;
            flex: 1;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #555;
            padding: 7px;
            text-align: left;
        }

        th {
            background: #e9ecef;
            text-align: center;
        }

        .center {
            text-align: center;
        }

        .right {
            text-align: right;
        }

        .total {
            font-weight: bold;
            background: #f1f1f1;
        }

        .ttd {
            width: 260px;
            margin-left: auto;
            margin-top: 35px;
            text-align: center;
        }

        .ttd .nama {
            margin-top: 65px;
            font-weight: bold;
            text-decoration: underline;
        }

        .aksi {
            margin-bottom: 20px;
            text-align: right;
        }

        button {
            padding: 10px 20px;
            border: none;
            background: #0d6efd;
            color: white;
            border-radius: 5px;
            cursor: pointer;
        }

        @page {
            size: A4 landscape;
            margin: 12mm;
        }

        @media print {
            body {
                margin: 0;
            }

            .aksi {
                display: none;
            }

            thead {
                display: table-header-group;
            }

            tr {
                page-break-inside: avoid;
            }
        }
    </style>
</head>

<body>

    <div class="aksi">
        <button onclick="window.print()">
            Cetak Laporan
        </button>

        <button onclick="window.close()"
                style="background:#6c757d">
            Tutup
        </button>
    </div>

    {{-- Kop Laporan --}}
    <div class="kop">
        <h2>LAUNDRYKU</h2>
        <p><strong>SISTEM INFORMASI PELAYANAN LAUNDRY</strong></p>
        <p>Laporan Data Transaksi Laundry</p>
    </div>

    {{-- Judul --}}
    <div class="judul">
        <h3>LAPORAN TRANSAKSI</h3>

        <p>
            Periode:
            {{ request('tanggal_awal')
                ? \Carbon\Carbon::parse(request('tanggal_awal'))->format('d-m-Y')
                : 'Semua tanggal' }}

            sampai

            {{ request('tanggal_akhir')
                ? \Carbon\Carbon::parse(request('tanggal_akhir'))->format('d-m-Y')
                : 'Semua tanggal' }}
        </p>

        <p>
            Status:
            {{ request('status_transaksi') ?: 'Semua Status' }}
        </p>
    </div>

    {{-- Ringkasan --}}
    <div class="ringkasan">
        <div>
            Jumlah Transaksi:
            <strong>{{ number_format($jumlahTransaksi, 0, ',', '.') }}</strong>
        </div>

        <div>
            Total Nilai Transaksi:
            <strong>
                Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
            </strong>
        </div>
    </div>

    {{-- Tabel --}}
    <table>
        <thead>
            <tr>
                <th width="35">No</th>
                <th>Kode Transaksi</th>
                <th>Tanggal</th>
                <th>Pelanggan</th>
                <th>Layanan</th>
                <th>Berat (Kg)</th>
                <th>Harga</th>
                <th>Total Harga</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>
            @forelse($transaksis as $transaksi)
                <tr>
                    <td class="center">{{ $loop->iteration }}</td>

                    <td>{{ $transaksi->kode_transaksi }}</td>

                    <td class="center">
                        {{ $transaksi->created_at?->format('d-m-Y') }}
                    </td>

                    <td>
                        {{ $transaksi->pelanggan->nama_pelanggan ?? '-' }}
                    </td>

                    <td>
                        {{ $transaksi->layanan->nama_layanan ?? '-' }}
                    </td>

                    <td class="right">
                        {{ number_format((float) $transaksi->berat, 2, ',', '.') }}
                    </td>

                    <td class="right">
                        Rp {{ number_format((float) $transaksi->harga, 0, ',', '.') }}
                    </td>

                    <td class="right">
                        Rp {{ number_format((float) $transaksi->total_harga, 0, ',', '.') }}
                    </td>

                    <td class="center">
                        {{ $transaksi->status_transaksi }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="center">
                        Tidak ada data transaksi.
                    </td>
                </tr>
            @endforelse
        </tbody>

        <tfoot>
            <tr class="total">
                <td colspan="7" class="right">
                    TOTAL KESELURUHAN
                </td>

                <td class="right">
                    Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
                </td>

                <td class="center">
                    {{ $jumlahTransaksi }} Transaksi
                </td>
            </tr>
        </tfoot>
    </table>

    {{-- Tanda Tangan --}}
    <div class="ttd">
        <p>
            Dicetak tanggal
            {{ now()->format('d-m-Y') }}
        </p>

        <p>Penanggung Jawab,</p>

        <div class="nama">
            ( Maichifa Ayuning Tyas, S.Kom. )
        </div>
    </div>

</body>
</html>
