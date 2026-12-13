@extends('layouts.template')

@section('title', 'Detail Rekam Medis ' . $rekamMedis->id_pasien . ' — Medika Hospital')

@section('content')
    <section class="mr-hero py-4">
        <div class="container">
            <nav aria-label="breadcrumb" class="mb-2">
                <ol class="breadcrumb mb-0 small">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none text-white-50">Beranda</a></li>
                    <li class="breadcrumb-item active text-white font-mono-code" aria-current="page">{{ $rekamMedis->id_pasien }}</li>
                </ol>
            </nav>
            <h1 class="h3 fw-bold text-white mb-0">Detail Rekam Medis Pasien</h1>
        </div>
    </section>

    <div class="container py-5">
        <div class="mr-panel-framed p-4 p-lg-5 mb-5">
            <div class="row align-items-start g-4">
                <div class="col-lg-4 text-center">
                    <img src="{{ $rekamMedis->gambar_url }}" alt="Foto {{ $rekamMedis->nama_pasien }}" class="patient-detail-photo" />
                </div>
                <div class="col-lg-8">
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                        <span class="mr-id-tag font-mono-code">{{ $rekamMedis->id_pasien }}</span>
                        <span class="mr-doctor-tag"><span class="fas fa-user-md"></span> {{ $rekamMedis->dokter }}</span>
                    </div>
                    <h2 class="h3 fw-bold text-white mb-3">{{ $rekamMedis->nama_pasien }}</h2>
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle mb-4">
                            <tbody>
                                <tr><th class="mr-th-label text-nowrap" style="width: 30%;">ID Pasien</th><td class="font-mono-code">{{ $rekamMedis->id_pasien }}</td></tr>
                                <tr><th class="mr-th-label text-nowrap">Nama Pasien</th><td>{{ $rekamMedis->nama_pasien }}</td></tr>
                                <tr><th class="mr-th-label text-nowrap">Dokter</th><td>{{ $rekamMedis->dokter }}</td></tr>
                                <tr><th class="mr-th-label text-nowrap">Tanggal Kunjungan</th><td>{{ $rekamMedis->tanggal_kunjungan->translatedFormat('d F Y') }}</td></tr>
                                <tr><th class="mr-th-label text-nowrap">Diagnosa</th><td>{{ $rekamMedis->diagnosa }}</td></tr>
                            </tbody>
                        </table>
                    </div>
                    <a href="{{ route('home') }}#data-pasien" class="btn btn-outline-mr-black">
                        <span class="fas fa-arrow-left me-1"></span>Kembali ke Daftar
                    </a>
                </div>
            </div>
        </div>

        @if ($rekamTerkait->isNotEmpty())
            <h3 class="h5 fw-bold text-white mb-3 pb-2 border-bottom mr-border-subtle">Rekam Medis Lainnya</h3>
            <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4">
                @foreach ($rekamTerkait as $item)
                    <div class="col">
                        <article class="mr-patient-card h-100 d-flex flex-column overflow-hidden">
                            <a href="{{ route('public.rekam-medis.show', $item) }}">
                                <img src="{{ $item->gambar_url }}" class="w-100 patient-card-img" alt="Foto {{ $item->nama_pasien }}" />
                            </a>
                            <div class="p-3 d-flex flex-column flex-grow-1">
                                <span class="mr-id-tag font-mono-code align-self-start mb-2">{{ $item->id_pasien }}</span>
                                <h6 class="fw-bold text-white mb-1">{{ $item->nama_pasien }}</h6>
                                <p class="small mb-3 mr-doctor-tag">
                                    <span class="fas fa-user-md"></span> {{ $item->dokter }}
                                </p>
                                <a href="{{ route('public.rekam-medis.show', $item) }}" class="btn btn-sm btn-outline-mr-black mt-auto">
                                    Lihat Detail
                                </a>
                            </div>
                        </article>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endsection
