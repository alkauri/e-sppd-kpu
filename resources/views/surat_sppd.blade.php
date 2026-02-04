<!DOCTYPE html>
<html>
<head>
    <title>Surat Perintah Perjalanan Dinas</title>
    <style>
        body { 
            font-family: 'Times New Roman', Times, serif; 
            font-size: 12pt; 
            line-height: 1.5;
            margin: 0; /* Reset margin biar rapi di PDF */
        }
        .kop { 
            text-align: center; 
            margin-bottom: 20px;
        }
        .kop h2 { font-size: 16pt; margin: 0; font-weight: bold; text-transform: uppercase; }
        .kop h3 { font-size: 14pt; margin: 0; font-weight: bold; text-transform: uppercase; }
        .kop span { font-size: 10pt; font-style: italic; }
        
        hr.garis-tebal {
            border: 2px solid black;
            margin-top: 5px;
            margin-bottom: 2px;
        }
        hr.garis-tipis {
            border: 1px solid black;
            margin-top: 0;
            margin-bottom: 20px;
        }

        .judul-surat {
            text-align: center;
            margin-bottom: 30px;
        }
        .judul-surat u { font-weight: bold; font-size: 14pt; }

        .isi-surat {
            margin-left: 30px; 
            margin-right: 30px;
        }

        .tabel-data td { vertical-align: top; padding: 3px 0; }
        
        .tabel-pengikut {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            margin-bottom: 20px;
        }
        .tabel-pengikut th, .tabel-pengikut td {
            border: 1px solid black;
            padding: 5px;
            font-size: 11pt;
        }

        .ttd-container {
            width: 100%;
            margin-top: 50px;
        }
        .ttd-box {
            float: right;
            width: 45%;
            text-align: center;
        }
    </style>
</head>
<body>

    <div class="kop">
        <img src="{{ public_path('logo.png') }}" width="80" style="position: absolute; left: 30px; top: 10px;">
        
        <h2>KOMISI PEMILIHAN UMUM</h2>
        <h3>PROVINSI BENGKULU</h3>
        <span>Jalan Pembangunan No. 1, Padang Harapan, Kota Bengkulu</span>
    </div>
    <hr class="garis-tebal">
    <hr class="garis-tipis">

    <div class="judul-surat">
        <u>SURAT PERINTAH PERJALANAN DINAS</u><br>
        Nomor: {{ $data->nomor_surat }}
    </div>

    <div class="isi-surat">
        <p>Yang bertanda tangan di bawah ini memerintahkan kepada:</p>

        <table class="tabel-data" width="100%">
            <tr>
                <td width="120">Nama</td>
                <td width="20">:</td>
                <td><b>{{ $data->pegawai->nama }}</b></td>
            </tr>
            <tr>
                <td>NIP</td>
                <td>:</td>
                <td>{{ $data->pegawai->nip }}</td>
            </tr>
            <tr>
                <td>Jabatan</td>
                <td>:</td>
                <td>{{ $data->pegawai->jabatan }}</td>
            </tr>
            <tr>
                <td>Pangkat/Gol</td>
                <td>:</td>
                <td>{{ $data->pegawai->golongan ?? '-' }}</td>
            </tr>
        </table>

        <br>

        @if($data->pengikuts->count() > 0)
            <p>Untuk melakukan perjalanan dinas bersama pengikut:</p>
            <table class="tabel-pengikut">
                <thead>
                    <tr style="background-color: #eee;">
                        <th width="30">No</th>
                        <th>Nama</th>
                        <th>NIP</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($data->pengikuts as $index => $ikut)
                    <tr>
                        <td align="center">{{ $index + 1 }}</td>
                        <td>{{ $ikut->pegawai->nama }}</td>
                        <td>{{ $ikut->pegawai->nip }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @endif

        <table class="tabel-data" width="100%">
            <tr>
                <td width="120">Tujuan</td>
                <td width="20">:</td>
                <td>{{ $data->tujuan }}</td>
            </tr>
            <tr>
                <td>Tanggal</td>
                <td>:</td>
                <td>
                    {{ \Carbon\Carbon::parse($data->tanggal_berangkat)->translatedFormat('d F Y') }}
                    s/d
                    {{ \Carbon\Carbon::parse($data->tanggal_kembali)->translatedFormat('d F Y') }}
                </td>
            </tr>
            <tr>
                <td>Keperluan</td>
                <td>:</td>
                <td>{!! $data->maksud !!}</td>
            </tr>
        </table>

        <div class="ttd-container">
            <div class="ttd-box">
                <p>
                    Dikeluarkan di: Bengkulu <br>
                    Pada Tanggal: {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}
                </p>
                <br>
                <b>PEJABAT PEMBUAT KOMITMEN,</b>
                <br><br><br><br><br>
                <u><b>(NAMA PEJABAT)</b></u><br>
                NIP. ..............................
            </div>
        </div>
    </div>

</body>
</html>