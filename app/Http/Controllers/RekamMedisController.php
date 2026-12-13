<?php

namespace App\Http\Controllers;

use App\Models\RekamMedis;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class RekamMedisController extends Controller
{
    public function index(): View
    {
        $rekamMedis = RekamMedis::query()
            ->orderByDesc('tanggal_kunjungan')
            ->orderBy('id_pasien')
            ->get();

        return view('admin.rekam_medis.index', compact('rekamMedis'));
    }

    public function create(): View
    {
        return view('admin.rekam_medis.create', [
            'rekamMedis' => new RekamMedis(),
            'daftarDokter' => RekamMedis::daftarDokter(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $daftarDokter = RekamMedis::daftarDokter();

        $data = $request->validate([
            'id_pasien' => ['required', 'string', 'max:30', 'unique:rekam_medis,id_pasien'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'nama_pasien' => ['required', 'string', 'max:120'],
            'diagnosa' => ['required', 'string', 'max:1000'],
            'dokter' => ['required', 'string', 'max:120', Rule::in($daftarDokter)],
            'tanggal_kunjungan' => ['required', 'date', 'before_or_equal:today'],
        ], $this->validationMessages());

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('rekam-medis', 'public');
        } else {
            $data['gambar'] = RekamMedis::DEFAULT_GAMBAR;
        }

        RekamMedis::create($data);

        return redirect()
            ->route('admin.rekam-medis.index')
            ->with('status', 'Data rekam medis berhasil ditambahkan.');
    }

    public function show(RekamMedis $rekamMedis): View
    {
        return view('admin.rekam_medis.show', compact('rekamMedis'));
    }

    public function edit(RekamMedis $rekamMedis): View
    {
        return view('admin.rekam_medis.edit', [
            'rekamMedis' => $rekamMedis,
            'daftarDokter' => RekamMedis::daftarDokter(),
        ]);
    }

    public function update(Request $request, RekamMedis $rekamMedis): RedirectResponse
    {
        $daftarDokter = RekamMedis::daftarDokter();

        $data = $request->validate([
            'id_pasien' => [
                'required',
                'string',
                'max:30',
                Rule::unique('rekam_medis', 'id_pasien')->ignore($rekamMedis->id),
            ],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'nama_pasien' => ['required', 'string', 'max:120'],
            'diagnosa' => ['required', 'string', 'max:1000'],
            'dokter' => ['required', 'string', 'max:120', Rule::in($daftarDokter)],
            'tanggal_kunjungan' => ['required', 'date', 'before_or_equal:today'],
        ], $this->validationMessages());

        if ($request->hasFile('gambar')) {
            if (str_starts_with($rekamMedis->gambar, 'rekam-medis/')) {
                Storage::disk('public')->delete($rekamMedis->gambar);
            }

            $data['gambar'] = $request->file('gambar')->store('rekam-medis', 'public');
        } else {
            unset($data['gambar']);
        }

        $rekamMedis->update($data);

        return redirect()
            ->route('admin.rekam-medis.index')
            ->with('status', 'Data rekam medis berhasil diperbarui.');
    }

    public function destroy(RekamMedis $rekamMedis): RedirectResponse
    {
        if (str_starts_with($rekamMedis->gambar, 'rekam-medis/')) {
            Storage::disk('public')->delete($rekamMedis->gambar);
        }

        $rekamMedis->delete();

        return redirect()
            ->route('admin.rekam-medis.index')
            ->with('status', 'Data rekam medis berhasil dihapus.');
    }

    public function exportPdf(): Response
    {
        $rekamMedis = RekamMedis::query()
            ->orderByDesc('tanggal_kunjungan')
            ->orderBy('id_pasien')
            ->get();

        $pdf = Pdf::loadView('admin.rekam_medis.pdf', [
            'rekamMedis' => $rekamMedis,
            'generatedAt' => now(),
        ])->setPaper('a4', 'landscape');

        return $pdf->download('laporan-rekam-medis-pasien.pdf');
    }

    private function validationMessages(): array
    {
        return [
            'id_pasien.required' => 'ID Pasien wajib diisi.',
            'id_pasien.max' => 'ID Pasien maksimal 30 karakter.',
            'id_pasien.unique' => 'ID Pasien sudah terdaftar, gunakan ID lain.',
            'gambar.required' => 'Gambar pasien wajib diunggah.',
            'gambar.image' => 'File yang diunggah harus berupa gambar.',
            'gambar.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
            'nama_pasien.required' => 'Nama Pasien wajib diisi.',
            'nama_pasien.max' => 'Nama Pasien maksimal 120 karakter.',
            'diagnosa.required' => 'Diagnosa wajib diisi.',
            'diagnosa.max' => 'Diagnosa maksimal 1000 karakter.',
            'dokter.required' => 'Dokter wajib dipilih.',
            'dokter.max' => 'Nama Dokter maksimal 120 karakter.',
            'dokter.in' => 'Dokter yang dipilih tidak tersedia dalam daftar.',
            'tanggal_kunjungan.required' => 'Tanggal Kunjungan wajib diisi.',
            'tanggal_kunjungan.date' => 'Format Tanggal Kunjungan tidak valid.',
            'tanggal_kunjungan.before_or_equal' => 'Tanggal Kunjungan tidak boleh melebihi hari ini.',
        ];
    }
}
