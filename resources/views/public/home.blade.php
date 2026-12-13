@extends('layouts.template')

@section('title', 'Medika Hospital — Sistem Informasi Rekam Medis Pasien')

@section('content')
    <!-- Header Editorial Putih-Hitam -->
    <section class="mr-hero py-5">
        <div class="container py-lg-3">
            <div class="row align-items-center g-4 g-lg-5">
                <div class="col-lg-7">
                    <div class="mr-kicker mb-3">Arsip Layanan Klinik Sehat</div>
                    <h1 class="display-5 fw-bold text-white lh-sm mb-3">
                        Data Rekam Medis Pasien
                    </h1>
                    <p class="text-white-50 fs-6 mb-4" style="max-width: 560px;">
                        Daftar riwayat kunjungan pasien, hasil diagnosa, dan dokter pemeriksa pada Klinik Sehat.
                        Gunakan pencarian di bawah untuk menemukan data berdasarkan ID pasien, nama, atau dokter.
                    </p>
                    <div class="d-flex flex-wrap gap-2 mb-4">
                        <a href="#data-pasien" class="btn btn-mr-black px-4 py-2">
                            Buka Daftar Pasien
                        </a>
                        <a href="#tentang" class="btn btn-outline-mr-purple px-4 py-2">
                            Informasi Proyek
                        </a>
                    </div>

                    <!-- Strip Angka Ringkas (tanpa kotak ikon generik) -->
                    <div class="row g-0 mr-stat-strip mt-4">
                        <div class="col-4 py-3 px-3 border-end">
                            <div class="h4 fw-bold mb-0 font-mono-code text-white">{{ number_format($stats['total_pasien']) }}</div>
                            <div class="small text-white-50">Total Rekam Medis</div>
                        </div>
                        <div class="col-4 py-3 px-3 border-end">
                            <div class="h4 fw-bold mb-0 font-mono-code" style="color: #4ade80;">{{ number_format($stats['kunjungan_hari_ini']) }}</div>
                            <div class="small text-white-50">Kunjungan Hari Ini</div>
                        </div>
                        <div class="col-4 py-3 px-3">
                            <div class="h4 fw-bold mb-0 font-mono-code" style="color: #c4b5fd;">{{ number_format($stats['total_dokter']) }}</div>
                            <div class="small text-white-50">Dokter Pemeriksa</div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5">
                    <img src="{{ asset('images/medical-hero.jpg') }}" alt="Dokter berkonsultasi dengan pasien di ruang klinik" class="mr-hero-photo" />
                </div>
            </div>
        </div>
    </section>

    <div class="container py-5">
        @if (session('status'))
            <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                {{ session('status') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif

        <!-- Bagian Data Rekam Medis -->
        <section id="data-pasien" class="mb-5">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-3 pb-2 border-bottom mr-border-subtle">
                <div>
                    <h2 class="h4 fw-bold text-white mb-1">Daftar Rekam Medis Pasien</h2>
                    <p class="small text-white-50 mb-0">ID pasien, foto, nama pasien, diagnosa, dokter pemeriksa, dan tanggal kunjungan.</p>
                </div>
                <div class="small text-white-50 mt-2 mt-md-0 font-mono-code">
                    Total tampil: <strong class="text-white">{{ $rekamMedis->count() }}</strong> data
                </div>
            </div>

            <!-- Bar Pencarian & Filter Dokter -->
            <div class="mr-panel-framed p-3 mb-4">
                <form method="GET" action="{{ route('home') }}#data-pasien" class="row g-2 align-items-center">
                    <div class="col-md-5">
                        <input type="text" name="q" value="{{ $search }}" class="form-control" placeholder="Cari ID pasien, nama, diagnosa, atau dokter..." />
                    </div>
                    <div class="col-md-4">
                        <select name="dokter" class="form-select">
                            <option value="">Semua Dokter</option>
                            @foreach ($daftarDokter as $dokter)
                                <option value="{{ $dokter }}" @selected($selectedDokter === $dokter)>{{ $dokter }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3 d-flex gap-2">
                        <button type="submit" class="btn btn-mr-purple flex-grow-1">
                            <span class="fas fa-search me-1"></span>Cari
                        </button>
                        @if ($search !== '' || $selectedDokter !== '')
                            <a href="{{ route('home') }}#data-pasien" class="btn btn-outline-mr-black">Reset</a>
                        @endif
                    </div>
                </form>
            </div>

            @if ($search !== '' || $selectedDokter !== '')
                <div class="mr-panel mr-accent-purple px-3 py-2 small mb-4">
                    Hasil filter: <strong>{{ $rekamMedis->count() }}</strong> data
                    @if ($search !== '') untuk &ldquo;<strong>{{ $search }}</strong>&rdquo; @endif
                    @if ($selectedDokter !== '') &middot; dokter <strong>{{ $selectedDokter }}</strong> @endif
                </div>
            @endif

            @if ($rekamMedis->isEmpty())
                <div class="mr-panel p-5 text-center text-white-50">
                    Data rekam medis tidak ditemukan. Coba kata kunci lain atau reset filter.
                </div>
            @else
                <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
                    @foreach ($rekamMedis as $item)
                        <div class="col">
                            <article class="mr-patient-card h-100 d-flex flex-column overflow-hidden">
                                <a href="{{ route('public.rekam-medis.show', $item) }}">
                                    <img src="{{ $item->gambar_url }}" class="w-100 patient-card-img" alt="Foto {{ $item->nama_pasien }}" />
                                </a>
                                <div class="p-3 d-flex flex-column flex-grow-1">
                                    <div class="d-flex justify-content-between align-items-center mb-2 gap-2">
                                        <span class="mr-id-tag font-mono-code">{{ $item->id_pasien }}</span>
                                        <small class="text-white-50 font-mono-code">
                                            {{ $item->tanggal_kunjungan->format('d/m/Y') }}
                                        </small>
                                    </div>
                                    <h3 class="h5 fw-bold text-white mb-2">{{ $item->nama_pasien }}</h3>
                                    <p class="small text-white-50 mb-3">
                                        {{ \Illuminate\Support\Str::limit($item->diagnosa, 105) }}
                                    </p>
                                    <div class="mt-auto pt-2 border-top mr-border-subtle d-flex justify-content-between align-items-center gap-2">
                                        <span class="mr-doctor-tag text-truncate">
                                            <span class="fas fa-user-md"></span>
                                            <span class="text-truncate">{{ $item->dokter }}</span>
                                        </span>
                                        <a href="{{ route('public.rekam-medis.show', $item) }}" class="btn btn-sm btn-outline-mr-black text-nowrap">
                                            Detail
                                        </a>
                                    </div>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>

        <!-- Bagian Tentang -->
        <section id="tentang" class="pt-2">
            <div class="mr-panel mr-accent-green p-4">
                <div class="row align-items-center g-4">
                    <div class="col-md-8">
                        <div class="mr-kicker mb-2">Keterangan Akademik</div>
                        <h2 class="h4 fw-bold text-white mb-2">Medika Hospital &middot; Rekam Medis Pasien</h2>
                        <p class="text-white-50 small mb-0">
                            Dibangun untuk Ujian Akhir Semester Mata Kuliah Rekayasa Web menggunakan Laravel 12,
                            Bootstrap 5, MySQL, jQuery DataTables, dan DomPDF sesuai kategori digit terakhir NIM <strong class="text-white">3</strong>.
                        </p>
                    </div>
                    <div class="col-md-4">
                        <dl class="row small mb-0">
                            <dt class="col-5 text-white-50">Mahasiswa</dt>
                            <dd class="col-7 fw-semibold text-white mb-1">Abdul Rafi Hidayatullah</dd>
                            <dt class="col-5 text-white-50">NIM</dt>
                            <dd class="col-7 font-mono-code text-white mb-1">251011701123</dd>
                            <dt class="col-5 text-white-50">Prodi</dt>
                            <dd class="col-7 text-white mb-0">Sistem Informasi S-1</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
