<!DOCTYPE html>
<html>
<head>
    <title>Kwitansi Pembayaran</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 11pt; margin: 30px; }
        .container {
            border: 2px solid #000;
            padding: 20px;
            position: relative;
        }
        .header {
            text-align: center;
            border-bottom: 3px double #000;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .header h2 { margin: 0; text-transform: uppercase; }
        .nomor { float: right; font-size: 10pt; }
        
        table { width: 100%; margin-top: 10px; }
        td { vertical-align: top; padding: 8px 0; }
        .label { width: 180px; font-weight: bold; }
        .titik { width: 20px; }
        
        .uang-box {
            background-color: #eee;
            padding: 10px;
            font-weight: bold;
            font-size: 14pt;
            display: inline-block;
            margin-top: 10px;
            border: 2px dashed #555;
            font-style: italic;
        }

        .ttd-area {
            margin-top: 40px;
            width: 100%;
            overflow: hidden;
        }
        .ttd-kiri { float: left; width: 40%; text-align: center; font-size: 10pt; }
        .ttd-kanan { float: right; width: 40%; text-align: center; }
    </style>
</head>
<body>

    <div class="container">
        <div class="nomor">No. Bukti: ....................</div>
        <div class="header">
            <h2>KWITANSI PEMBAYARAN</h2>
            <span>TAHUN ANGGARAN {{ date('Y') }}</span>
        </div>

        <table>
            <tr>
                <td class="label">Sudah Terima Dari</td>
                <td class="titik">:</td>
                <td>Bendahara Pengeluaran KPU Provinsi Bengkulu</td>
            </tr>
            <tr>
                <td class="label">Uang Sejumlah</td>
                <td class="titik">:</td>
                <td>
                    <div class="uang-box">
                        Rp {{ number_format($total, 0, ',', '.') }},-
                    </div>
                </td>
            </tr>
            <tr>
                <td class="label">Untuk Pembayaran</td>
                <td class="titik">:</td>
                <td>
                    Biaya Perjalanan Dinas ke <b>{{ $data->tujuan }}</b> <br>
                    Selama <b>{{ $hari }} Hari</b> 
                    ({{ \Carbon\Carbon::parse($data->tanggal_berangkat)->format('d/m/Y') }} s.d {{ \Carbon\Carbon::parse($data->tanggal_kembali)->format('d/m/Y') }}).
                    <br><br>
                    <i>Rincian:</i><br>
                    - Uang Saku: Rp {{ number_format($data->uang_harian, 0, ',', '.') }} x {{ $hari }} hari = Rp {{ number_format($total_harian, 0, ',', '.') }} <br>
                    - Transport: Rp {{ number_format($data->uang_transport, 0, ',', '.') }} <br>
                    - Penginapan: Rp {{ number_format($data->uang_penginapan, 0, ',', '.') }}
                </td>
            </tr>
        </table>

        <div class="ttd-area">
            <div class="ttd-kiri">
                Setuju dibayar,<br>
                Pejabat Pembuat Komitmen
                <br><br><br><br><br>
                <b>(.......................................)</b><br>
                NIP. .................................
            </div>

            <div class="ttd-kanan">
                Bengkulu, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }} <br>
                Yang Menerima,
                <br><br><br><br><br>
                <b>{{ $data->pegawai->nama }}</b><br>
                NIP. {{ $data->pegawai->nip }}
            </div>
        </div>
    </div>

</body>
</html>