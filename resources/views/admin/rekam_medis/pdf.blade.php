<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Data Rekam Medis Pasien</title>
    <style>
        body {
            font-family: DejaVu Sans, Arial, sans-serif;
            color: #1e293b;
            font-size: 10.5px;
            margin: 0;
        }
        .header {
            border-bottom: 2.5px solid #0f766e;
            padding-bottom: 10px;
            margin-bottom: 14px;
        }
        .header-table {
            width: 100%;
            border-collapse: collapse;
        }
        .header-table td {
            vertical-align: top;
        }
        .badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 4px;
            background: #e6f4f1;
            color: #115e59;
            font-size: 8.5px;
            font-weight: bold;
            letter-spacing: 0.4px;
        }
        .title {
            font-size: 17px;
            font-weight: bold;
            margin: 6px 0 3px;
            color: #0f172a;
        }
        .subtitle {
            color: #475569;
            margin: 2px 0;
            font-size: 10px;
        }
        .meta {
            text-align: right;
            font-size: 9.5px;
            color: #475569;
            line-height: 1.5;
        }
        table.data {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
        }
        table.data th,
        table.data td {
            border: 1px solid #cbd5e1;
            padding: 6px 8px;
            text-align: left;
            vertical-align: middle;
        }
        table.data th {
            background: #0f766e;
            color: #ffffff;
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }
        table.data tbody tr:nth-child(even) {
            background: #f8fafc;
        }
        .thumb {
            width: 34px;
            height: 34px;
            border-radius: 4px;
            border: 1px solid #cbd5e1;
            object-fit: cover;
        }
        .text-center {
            text-align: center !important;
        }
        .nowrap {
            white-space: nowrap;
        }
        .footer {
            margin-top: 14px;
            padding-top: 8px;
            border-top: 1px solid #e2e8f0;
            font-size: 9px;
            color: #64748b;
        }
    </style>
</head>
<body>
    <div class="header">
        <table class="header-table">
            <tr>
                <td>
                    <span class="badge">MEDIKA HOSPITAL</span>
                    <div class="title">Laporan Data Rekam Medis Pasien</div>
                    <div class="subtitle">UAS Rekayasa Web · Program Studi Sistem Informasi S-1 · Universitas Pamulang</div>
                </td>
                <td class="meta">
                    <strong>Tanggal Cetak:</strong> {{ $generatedAt->format('d M Y, H:i') }} WIB<br>
                    <strong>Total Data:</strong> {{ $rekamMedis->count() }} Pasien<br>
                    <strong>Penyusun:</strong> Abdul Rafi Hidayatullah (251011701123)
                </td>
            </tr>
        </table>
    </div>

    <table class="data">
        <thead>
            <tr>
                <th class="text-center" style="width: 26px;">No</th>
                <th style="width: 72px;">ID Pasien</th>
                <th class="text-center" style="width: 48px;">Gambar</th>
                <th style="width: 120px;">Nama Pasien</th>
                <th>Diagnosa</th>
                <th style="width: 130px;">Dokter</th>
                <th style="width: 82px;">Tgl Kunjungan</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($rekamMedis as $index => $item)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="nowrap"><strong>{{ $item->id_pasien }}</strong></td>
                    <td class="text-center">
                        @if ($item->gambar_data_uri)
                            <img src="{{ $item->gambar_data_uri }}" alt="{{ $item->nama_pasien }}" class="thumb">
                        @else
                            -
                        @endif
                    </td>
                    <td>{{ $item->nama_pasien }}</td>
                    <td>{{ $item->diagnosa }}</td>
                    <td>{{ $item->dokter }}</td>
                    <td class="nowrap text-center">{{ $item->tanggal_kunjungan->format('d-m-Y') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">Belum ada data rekam medis tersimpan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dicetak dari Sistem Informasi Data Rekam Medis Pasien (Medika Hospital) · Database: db_uas_251011701123
    </div>
</body>
</html>
