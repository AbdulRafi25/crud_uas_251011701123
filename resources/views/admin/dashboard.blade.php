@extends('layouts.admin')

@section('title', 'Dashboard')
@section('body_class', 'admin-dashboard-gray')
@section('heading', 'Dashboard')
@section('description', 'Selamat datang, ' . Auth::user()->name . '. Kelola data rekam medis pasien dari panel ini.')

@section('content')
    <!-- Ringkasan Angka (gaya strip berbingkai dengan garis aksen atas) -->
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="mr-panel mr-accent-black p-3 h-100">
                <div class="small text-white-50 text-uppercase fw-semibold">Total Rekam Medis</div>
                <div class="fs-3 fw-bold font-mono-code text-white mt-1">{{ number_format($stats['total']) }}</div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="mr-panel mr-accent-green p-3 h-100">
                <div class="small text-white-50 text-uppercase fw-semibold">Kunjungan Hari Ini</div>
                <div class="fs-3 fw-bold font-mono-code mt-1" style="color: #4ade80;">{{ number_format($stats['hari_ini']) }}</div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="mr-panel mr-accent-purple p-3 h-100">
                <div class="small text-white-50 text-uppercase fw-semibold">Kunjungan Bulan Ini</div>
                <div class="fs-3 fw-bold font-mono-code mt-1" style="color: #c4b5fd;">{{ number_format($stats['bulan_ini']) }}</div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="mr-panel mr-accent-black p-3 h-100">
                <div class="small text-white-50 text-uppercase fw-semibold">Dokter Bertugas</div>
                <div class="fs-3 fw-bold font-mono-code text-white mt-1">{{ number_format($stats['dokter']) }}</div>
            </div>
        </div>
    </div>

    <!-- Aksi Cepat -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <a href="{{ route('admin.rekam-medis.index') }}" class="mr-quick-link">
                <div>
                    <div class="fw-bold text-white">Data Rekam Medis</div>
                    <div class="small text-white-50">Lihat dan kelola seluruh data pasien</div>
                </div>
                <span class="fas fa-arrow-right text-white-50"></span>
            </a>
        </div>
        <div class="col-md-4">
            <a href="{{ route('admin.rekam-medis.create') }}" class="mr-quick-link" style="border-left: 3px solid var(--mr-green);">
                <div>
                    <div class="fw-bold" style="color: #4ade80;">Tambah Data Baru</div>
                    <div class="small text-white-50">Input rekam medis &amp; foto pasien</div>
                </div>
                <span class="fas fa-plus" style="color: #4ade80;"></span>
            </a>
        </div>
        <div class="col-md-4">
            <a href="{{ route('admin.rekam-medis.pdf') }}" class="mr-quick-link" style="border-left: 3px solid var(--mr-purple);">
                <div>
                    <div class="fw-bold" style="color: #c4b5fd;">Export Laporan PDF</div>
                    <div class="small text-white-50">Unduh laporan format PDF</div>
                </div>
                <span class="fas fa-file-pdf" style="color: #c4b5fd;"></span>
            </a>
        </div>
    </div>

    <!-- Kunjungan Pasien Terbaru -->
    <div class="mr-panel overflow-hidden">
        <div class="px-3 py-3 border-bottom mr-border-subtle d-flex justify-content-between align-items-center">
            <h2 class="h6 fw-bold text-white mb-0">Kunjungan Pasien Terbaru</h2>
            <a href="{{ route('admin.rekam-medis.index') }}" class="btn btn-sm btn-outline-mr-purple">Lihat Semua</a>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="mr-thead">
                    <tr>
                        <th>ID Pasien</th>
                        <th>Gambar</th>
                        <th>Nama Pasien</th>
                        <th>Diagnosa</th>
                        <th>Dokter</th>
                        <th>Tanggal Kunjungan</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentRecords as $item)
                        <tr>
                            <td class="text-nowrap"><span class="mr-id-tag font-mono-code">{{ $item->id_pasien }}</span></td>
                            <td><img src="{{ $item->gambar_url }}" alt="{{ $item->nama_pasien }}" class="patient-thumb" /></td>
                            <td class="fw-semibold">{{ $item->nama_pasien }}</td>
                            <td class="small text-white-50">{{ \Illuminate\Support\Str::limit($item->diagnosa, 55) }}</td>
                            <td class="text-nowrap small">{{ $item->dokter }}</td>
                            <td class="text-nowrap font-mono-code small">{{ $item->tanggal_kunjungan->format('d-m-Y') }}</td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('admin.rekam-medis.show', $item) }}" class="btn btn-sm btn-outline-mr-black">Detail</a>
                                <a href="{{ route('admin.rekam-medis.edit', $item) }}" class="btn btn-sm btn-mr-purple">Edit</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-white-50">
                                Belum ada data rekam medis. Klik <strong>Tambah Data Baru</strong> untuk memulai.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
