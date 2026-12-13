@extends('layouts.admin')

@section('title', 'Data Rekam Medis')
@section('heading', 'Data Rekam Medis Pasien')
@section('description', 'Cari, urutkan, ubah, hapus, dan ekspor data rekam medis.')

@section('content')
    <div class="mr-panel">
        <div class="px-3 py-3 border-bottom mr-border-subtle d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h2 class="h6 fw-bold text-white mb-0">Daftar Data Rekam Medis</h2>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('admin.rekam-medis.create') }}" class="btn btn-sm btn-mr-green">
                    <span class="fas fa-plus me-1"></span>Tambah Data
                </a>
                <a href="{{ route('admin.rekam-medis.pdf') }}" class="btn btn-sm btn-outline-mr-purple">
                    <span class="fas fa-file-pdf me-1"></span>Export PDF
                </a>
            </div>
        </div>
        <div class="p-3">
            <div class="table-responsive">
                <table id="tabel-rekam-medis" class="table table-striped table-hover align-middle w-100">
                    <thead class="mr-thead">
                        <tr>
                            <th>No</th>
                            <th>ID Pasien</th>
                            <th>Gambar</th>
                            <th>Nama Pasien</th>
                            <th>Diagnosa</th>
                            <th>Dokter</th>
                            <th>Tanggal Kunjungan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($rekamMedis as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td class="text-nowrap"><span class="mr-id-tag font-mono-code">{{ $item->id_pasien }}</span></td>
                                <td><img src="{{ $item->gambar_url }}" alt="Foto {{ $item->nama_pasien }}" class="patient-thumb" /></td>
                                <td class="fw-semibold">{{ $item->nama_pasien }}</td>
                                <td title="{{ $item->diagnosa }}" class="small">{{ \Illuminate\Support\Str::limit($item->diagnosa, 70) }}</td>
                                <td class="text-nowrap small">{{ $item->dokter }}</td>
                                <td data-order="{{ $item->tanggal_kunjungan->format('Y-m-d') }}" class="text-nowrap font-mono-code small">{{ $item->tanggal_kunjungan->format('d-m-Y') }}</td>
                                <td class="text-nowrap">
                                    <a href="{{ route('admin.rekam-medis.show', $item) }}" class="btn btn-sm btn-outline-mr-black">Detail</a>
                                    <a href="{{ route('admin.rekam-medis.edit', $item) }}" class="btn btn-sm btn-mr-purple">Edit</a>
                                    <button type="button" class="btn btn-sm btn-danger"
                                        data-delete-url="{{ route('admin.rekam-medis.destroy', $item) }}"
                                        data-delete-label="{{ $item->id_pasien }} ({{ $item->nama_pasien }})">Hapus</button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
