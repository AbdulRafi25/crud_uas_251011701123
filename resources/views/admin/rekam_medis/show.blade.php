@extends('layouts.admin')

@section('title', 'Detail Rekam Medis ' . $rekamMedis->id_pasien)
@section('heading', 'Detail Rekam Medis Pasien')
@section('description', $rekamMedis->id_pasien . ' · ' . $rekamMedis->nama_pasien)

@section('content')
    <div class="mr-panel mr-accent-black p-4">
        <div class="row g-4 align-items-start">
            <div class="col-md-4 text-center">
                <img src="{{ $rekamMedis->gambar_url }}" alt="Foto {{ $rekamMedis->nama_pasien }}" class="patient-detail-photo mb-3" />
                <div class="small text-white-50 font-mono-code">
                    Diperbarui: {{ $rekamMedis->updated_at->format('d M Y, H:i') }} WIB
                </div>
            </div>
            <div class="col-md-8">
                <div class="table-responsive">
                    <table class="table table-bordered align-middle">
                        <tbody>
                            <tr><th class="mr-th-label text-nowrap" style="width: 30%;">ID Pasien</th><td class="font-mono-code">{{ $rekamMedis->id_pasien }}</td></tr>
                            <tr><th class="mr-th-label text-nowrap">Nama Pasien</th><td class="fw-semibold">{{ $rekamMedis->nama_pasien }}</td></tr>
                            <tr><th class="mr-th-label text-nowrap">Dokter</th><td>{{ $rekamMedis->dokter }}</td></tr>
                            <tr><th class="mr-th-label text-nowrap">Tanggal Kunjungan</th><td>{{ $rekamMedis->tanggal_kunjungan->translatedFormat('d F Y') }}</td></tr>
                            <tr><th class="mr-th-label text-nowrap">Diagnosa</th><td>{{ $rekamMedis->diagnosa }}</td></tr>
                        </tbody>
                    </table>
                </div>
                <div class="d-flex flex-wrap gap-2 mt-3">
                    <a href="{{ route('admin.rekam-medis.edit', $rekamMedis) }}" class="btn btn-mr-purple">
                        <span class="fas fa-edit me-1"></span>Edit
                    </a>
                    <button type="button" class="btn btn-danger"
                        data-delete-url="{{ route('admin.rekam-medis.destroy', $rekamMedis) }}"
                        data-delete-label="{{ $rekamMedis->id_pasien }} ({{ $rekamMedis->nama_pasien }})">
                        <span class="fas fa-trash me-1"></span>Hapus
                    </button>
                    <a href="{{ route('admin.rekam-medis.index') }}" class="btn btn-outline-mr-black">Kembali</a>
                </div>
            </div>
        </div>
    </div>
@endsection
