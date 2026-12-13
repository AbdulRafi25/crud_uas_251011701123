@php($isEditing = $rekamMedis->exists)
@php($selectedDokter = old('dokter', $rekamMedis->dokter))

@if ($errors->any())
    <div class="alert alert-danger" role="alert">
        <strong>Terdapat kesalahan pada isian form:</strong>
        <ul class="mb-0 mt-2">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="row g-3">
    <div class="col-md-6">
        <label for="id_pasien" class="form-label fw-semibold small">ID Pasien <span class="text-danger">*</span></label>
        <input type="text" name="id_pasien" id="id_pasien" value="{{ old('id_pasien', $rekamMedis->id_pasien) }}" placeholder="Contoh: PSN-009" maxlength="30" class="form-control font-mono-code @error('id_pasien') is-invalid @enderror" />
        @error('id_pasien')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6">
        <label for="nama_pasien" class="form-label fw-semibold small">Nama Pasien <span class="text-danger">*</span></label>
        <input type="text" name="nama_pasien" id="nama_pasien" value="{{ old('nama_pasien', $rekamMedis->nama_pasien) }}" placeholder="Contoh: Budi Santoso" maxlength="120" class="form-control @error('nama_pasien') is-invalid @enderror" />
        @error('nama_pasien')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6">
        <label for="dokter" class="form-label fw-semibold small">Dokter <span class="text-danger">*</span></label>
        <select name="dokter" id="dokter" class="form-select @error('dokter') is-invalid @enderror">
            <option value="">-- Pilih Dokter --</option>
            @foreach ($daftarDokter as $dokter)
                <option value="{{ $dokter }}" @selected($selectedDokter === $dokter)>{{ $dokter }}</option>
            @endforeach
        </select>
        @error('dokter')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6">
        <label for="tanggal_kunjungan" class="form-label fw-semibold small">Tanggal Kunjungan <span class="text-danger">*</span></label>
        <input type="date" name="tanggal_kunjungan" id="tanggal_kunjungan" value="{{ old('tanggal_kunjungan', $rekamMedis->tanggal_kunjungan?->format('Y-m-d')) }}" max="{{ now()->toDateString() }}" class="form-control @error('tanggal_kunjungan') is-invalid @enderror" />
        @error('tanggal_kunjungan')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12">
        <label for="diagnosa" class="form-label fw-semibold small">Diagnosa <span class="text-danger">*</span></label>
        <textarea name="diagnosa" id="diagnosa" rows="4" maxlength="1000" placeholder="Tuliskan hasil diagnosa medis pasien..." class="form-control @error('diagnosa') is-invalid @enderror">{{ old('diagnosa', $rekamMedis->diagnosa) }}</textarea>
        @error('diagnosa')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12">
        <label for="gambar" class="form-label fw-semibold small">Gambar Pasien <span class="text-white-50 fw-normal">(Opsional)</span></label>
        <div class="d-flex align-items-center gap-3 mb-2">
            <img id="preview-gambar" class="patient-thumb-lg" src="{{ $isEditing ? $rekamMedis->gambar_url : asset(\App\Models\RekamMedis::DEFAULT_GAMBAR) }}" alt="Preview gambar pasien" />
            <div class="small text-white-50">
                @if ($isEditing)
                    <strong class="text-white">Gambar saat ini tersimpan.</strong><br />
                    Biarkan kosong jika tidak ingin mengganti gambar.
                @else
                    <strong class="text-white">Gambar template default aktif.</strong><br />
                    Opsional &mdash; biarkan kosong untuk memakai gambar template pasien, atau unggah foto baru.
                @endif
                <div id="nama-file-gambar" class="fw-semibold mt-1" style="color: #c4b5fd;"></div>
            </div>
        </div>
        <input type="file" name="gambar" id="gambar" accept="image/jpeg,image/png,image/webp" class="form-control @error('gambar') is-invalid @enderror" />
        <div class="form-text">Format JPG, JPEG, PNG, atau WEBP. Ukuran maksimal 2 MB.</div>
        @error('gambar')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>

<div class="d-flex flex-wrap gap-2 mt-4 pt-3 border-top mr-border-subtle">
    <button type="submit" class="btn btn-mr-green">
        <span class="fas fa-save me-1"></span>{{ $isEditing ? 'Simpan Perubahan' : 'Simpan Data' }}
    </button>
    <a href="{{ route('admin.rekam-medis.index') }}" class="btn btn-outline-mr-black">Batal</a>
</div>
