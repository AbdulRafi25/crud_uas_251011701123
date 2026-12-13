<?php

namespace App\Http\Controllers;

use App\Models\RekamMedis;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class PublicController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $selectedDokter = trim((string) $request->query('dokter', ''));

        $query = RekamMedis::query();

        if ($search !== '') {
            $query->where(function ($builder) use ($search) {
                $builder
                    ->where('id_pasien', 'like', "%{$search}%")
                    ->orWhere('nama_pasien', 'like', "%{$search}%")
                    ->orWhere('diagnosa', 'like', "%{$search}%")
                    ->orWhere('dokter', 'like', "%{$search}%");
            });
        }

        if ($selectedDokter !== '') {
            $query->where('dokter', $selectedDokter);
        }

        $rekamMedis = $query
            ->orderByDesc('tanggal_kunjungan')
            ->orderBy('id_pasien')
            ->get();

        $daftarDokter = RekamMedis::query()
            ->select('dokter')
            ->distinct()
            ->orderBy('dokter')
            ->pluck('dokter');

        return view('public.home', [
            'rekamMedis' => $rekamMedis,
            'daftarDokter' => $daftarDokter,
            'search' => $search,
            'selectedDokter' => $selectedDokter,
            'stats' => [
                'total_pasien' => RekamMedis::count(),
                'kunjungan_hari_ini' => RekamMedis::whereDate('tanggal_kunjungan', Carbon::today())->count(),
                'total_dokter' => $daftarDokter->count(),
            ],
        ]);
    }

    public function show(RekamMedis $rekamMedis): View
    {
        $rekamTerkait = RekamMedis::query()
            ->where('id', '!=', $rekamMedis->id)
            ->orderByDesc('tanggal_kunjungan')
            ->limit(4)
            ->get();

        return view('public.show', compact('rekamMedis', 'rekamTerkait'));
    }
}
