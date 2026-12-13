<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RekamMedis;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $today = Carbon::today();

        return view('admin.dashboard', [
            'stats' => [
                'total' => RekamMedis::count(),
                'hari_ini' => RekamMedis::whereDate('tanggal_kunjungan', $today)->count(),
                'bulan_ini' => RekamMedis::whereYear('tanggal_kunjungan', $today->year)
                    ->whereMonth('tanggal_kunjungan', $today->month)
                    ->count(),
                'dokter' => RekamMedis::query()->distinct('dokter')->count('dokter'),
            ],
            'recentRecords' => RekamMedis::query()
                ->orderByDesc('tanggal_kunjungan')
                ->orderBy('id_pasien')
                ->limit(5)
                ->get(),
        ]);
    }
}
