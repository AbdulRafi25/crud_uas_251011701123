<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RekamMedis extends Model
{
    use HasFactory;

    protected $table = 'rekam_medis';

    public const DEFAULT_GAMBAR = 'images/patient-placeholder.png';

    public const DAFTAR_DOKTER = [
        'dr. Andi Pratama, Sp.PD',
        'dr. Hendra Kusuma, Sp.JP',
        'dr. Maya Sari, Sp.KK',
        'dr. Rina Kartika',
    ];

    protected $fillable = [
        'id_pasien',
        'gambar',
        'nama_pasien',
        'diagnosa',
        'dokter',
        'tanggal_kunjungan',
    ];

    /**
     * Daftar pilihan dokter yang tersedia (gabungan dokter klinik dan dokter yang sudah ada di database).
     *
     * @return list<string>
     */
    public static function daftarDokter(): array
    {
        $dokterTersimpan = self::query()
            ->select('dokter')
            ->whereNotNull('dokter')
            ->where('dokter', '!=', '')
            ->distinct()
            ->pluck('dokter')
            ->all();

        $daftar = array_values(array_unique(array_merge(self::DAFTAR_DOKTER, $dokterTersimpan)));
        sort($daftar, SORT_NATURAL | SORT_FLAG_CASE);

        return $daftar;
    }

    protected function casts(): array
    {
        return [
            'tanggal_kunjungan' => 'date',
        ];
    }

    public function getGambarUrlAttribute(): string
    {
        if (str_starts_with($this->gambar, 'images/')) {
            return asset($this->gambar);
        }

        return asset('storage/' . ltrim($this->gambar, '/'));
    }

    public function getGambarLocalPathAttribute(): ?string
    {
        if (str_starts_with($this->gambar, 'images/')) {
            $path = public_path($this->gambar);

            return is_file($path) ? $path : null;
        }

        $path = storage_path('app/public/' . ltrim($this->gambar, '/'));

        return is_file($path) ? $path : null;
    }

    public function getGambarDataUriAttribute(): ?string
    {
        $path = $this->gambar_local_path;

        if (! $path) {
            return null;
        }

        $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        $mime = match ($extension) {
            'jpg', 'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'webp' => 'image/webp',
            'gif' => 'image/gif',
            default => null,
        };

        if (! $mime) {
            $fallback = public_path('images/patient-placeholder.png');

            if (is_file($fallback)) {
                return 'data:image/png;base64,' . base64_encode((string) file_get_contents($fallback));
            }

            return null;
        }

        return 'data:' . $mime . ';base64,' . base64_encode((string) file_get_contents($path));
    }
}
