<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Raport extends Model
{
    use HasFactory;

    protected $fillable = [
        'kelas_id',
        'periode_ke',
        'nama_santri',
        'program_metode',
        'nama_pengajar',
        'periode_label',
        'tanggal_mulai_periode',
        'tanggal_selesai_periode',
        'capaian_awal',
        'capaian_akhir',
        'nilai_makharijul_huruf',
        'nilai_adab',
        'nilai_kelancaran',
        'catatan_pengajar',
        'kota',
        'tanggal_raport',
        'nama_pengasuh',
        'jabatan_pengasuh',
    ];

    protected $casts = [
        'tanggal_mulai_periode' => 'date',
        'tanggal_selesai_periode' => 'date',
        'tanggal_raport' => 'date',
        'nilai_makharijul_huruf' => 'integer',
        'nilai_adab' => 'integer',
        'nilai_kelancaran' => 'integer',
        'periode_ke' => 'integer',
    ];

    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }

    public static function predikat(int $nilai): string
    {
        if ($nilai >= 85) {
            return 'A';
        }
        if ($nilai >= 70) {
            return 'B';
        }

        return 'C';
    }

    public function getPredikatMakharijulHurufAttribute(): string
    {
        return self::predikat($this->nilai_makharijul_huruf);
    }

    public function getPredikatAdabAttribute(): string
    {
        return self::predikat($this->nilai_adab);
    }

    public function getPredikatKelancaranAttribute(): string
    {
        return self::predikat($this->nilai_kelancaran);
    }

    public function getDisplayNamaSantriAttribute(): string
    {
        return $this->nama_santri ?: ($this->kelas?->santri?->nama ?? '-');
    }

    public function getDisplayNamaPengajarAttribute(): string
    {
        return $this->nama_pengajar ?: ($this->kelas?->pengajar?->nama ?? '-');
    }

    /**
     * Split catatan_pengajar into clean non-empty paragraphs.
     *
     * @return array<int, string>
     */
    public function getCatatanParagraphsAttribute(): array
    {
        if (!$this->catatan_pengajar) {
            return [];
        }

        $lines = preg_split('/\r\n|\r|\n/', trim($this->catatan_pengajar));

        return array_values(array_filter(array_map('trim', $lines), fn ($line) => $line !== ''));
    }

    public function getTanggalRaportFormattedAttribute(): string
    {
        $bulanIndo = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ];

        $date = $this->tanggal_raport ?? now();

        return $date->day . ' ' . $bulanIndo[(int) $date->month] . ' ' . $date->year;
    }
}
