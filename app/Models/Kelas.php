<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    use HasFactory;

    protected $fillable = [
        'santri_id',
        'pengajar_id',
        'paket_belajar_id',
        'hari_jam',
        'jumlah_pertemuan',
        'tanggal_mulai',
        'status',
        'payment_status',
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
    ];

    public function santri()
    {
        return $this->belongsTo(Santri::class);
    }

    public function pengajar()
    {
        return $this->belongsTo(Pengajar::class, 'pengajar_id');
    }

    public function paketBelajar()
    {
        return $this->belongsTo(PaketBelajar::class);
    }

    public function presensis()
    {
        return $this->hasMany(Presensi::class);
    }

    public function evaluasi()
    {
        return $this->hasOne(Evaluasi::class);
    }

    public function raports()
    {
        return $this->hasMany(Raport::class)->orderBy('periode_ke');
    }

    public function tanggalAwalKelas(): Carbon
    {
        if ($this->tanggal_mulai) {
            return $this->tanggal_mulai->copy()->startOfDay();
        }

        // Gunakan tanggal absen (presensi) pertama jika ada
        if (array_key_exists('presensis_min_tanggal', $this->attributes)) {
            $firstPresensi = $this->attributes['presensis_min_tanggal'];
            if ($firstPresensi) {
                return Carbon::parse($firstPresensi)->startOfDay();
            }
        } elseif ($this->relationLoaded('presensis')) {
            $firstPresensi = $this->presensis->min('tanggal');
            if ($firstPresensi) {
                return Carbon::parse($firstPresensi)->startOfDay();
            }
        } else {
            $firstPresensi = $this->presensis()->min('tanggal');
            if ($firstPresensi) {
                return Carbon::parse($firstPresensi)->startOfDay();
            }
        }

        return ($this->created_at ?? now())->copy()->startOfDay();
    }

    public static function formatPeriodeRaport(Carbon $start, Carbon $end): string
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

        $startMonth = $bulanIndo[(int) $start->month];
        $endMonth = $bulanIndo[(int) $end->month];

        if ($start->year === $end->year) {
            return "{$startMonth} – {$endMonth} {$end->year}";
        }

        return "{$startMonth} {$start->year} – {$endMonth} {$end->year}";
    }

    /**
     * Hitung status tanda raport 3 bulan berdasarkan awal kelas.
     *
     * @return array<string, mixed>
     */
    public function statusRaport3Bulan(?Carbon $asOf = null): array
    {
        $now = ($asOf ?? now())->copy()->startOfDay();
        $awal = $this->tanggalAwalKelas();

        $monthsElapsed = max(0, (int) $awal->diffInMonths($now, false));
        $completedCycles = intdiv($monthsElapsed, 3);

        $existingPeriodes = $this->relationLoaded('raports')
            ? $this->raports->pluck('periode_ke')->all()
            : $this->raports()->pluck('periode_ke')->all();

        $existingCount = count($existingPeriodes);

        // Cek apakah ada periode yang sudah jatuh tempo (>= 3 bulan) namun belum dibuat raportnya
        for ($periode = 1; $periode <= $completedCycles; $periode++) {
            if (!in_array($periode, $existingPeriodes, true)) {
                $pStart = $awal->copy()->addMonths(($periode - 1) * 3);
                $pEnd = $awal->copy()->addMonths($periode * 3)->subDay();

                return [
                    'state' => 'due',
                    'label' => "Waktunya Raport ke-{$periode}",
                    'periode_ke' => $periode,
                    'start_date' => $pStart,
                    'target_date' => $pEnd,
                    'periode_label' => self::formatPeriodeRaport($pStart, $pEnd),
                    'days_remaining' => 0,
                    'months_elapsed' => $monthsElapsed,
                    'existing_raports_count' => $existingCount,
                ];
            }
        }

        // Jika semua siklus yang sudah lewat sudah dibuat raportnya, hitung target berikutnya
        $nextPeriode = $completedCycles + 1;
        $nextStart = $awal->copy()->addMonths(($nextPeriode - 1) * 3);
        $nextEnd = $awal->copy()->addMonths($nextPeriode * 3)->subDay();
        $nextDueDate = $awal->copy()->addMonths($nextPeriode * 3);
        $daysRemaining = max(0, (int) $now->diffInDays($nextDueDate, false));

        if ($daysRemaining <= 14) {
            return [
                'state' => 'soon',
                'label' => "Hampir 3 Bulan ({$daysRemaining} hari lagi)",
                'periode_ke' => $nextPeriode,
                'start_date' => $nextStart,
                'target_date' => $nextEnd,
                'periode_label' => self::formatPeriodeRaport($nextStart, $nextEnd),
                'days_remaining' => $daysRemaining,
                'months_elapsed' => $monthsElapsed,
                'existing_raports_count' => $existingCount,
            ];
        }

        if ($existingCount > 0) {
            return [
                'state' => 'done',
                'label' => "Raport ke-{$completedCycles} Selesai",
                'periode_ke' => $nextPeriode,
                'start_date' => $nextStart,
                'target_date' => $nextEnd,
                'periode_label' => self::formatPeriodeRaport($nextStart, $nextEnd),
                'days_remaining' => $daysRemaining,
                'months_elapsed' => $monthsElapsed,
                'existing_raports_count' => $existingCount,
            ];
        }

        return [
            'state' => 'berjalan',
            'label' => "Raport ke-{$nextPeriode} ({$daysRemaining} hari lagi)",
            'periode_ke' => $nextPeriode,
            'start_date' => $nextStart,
            'target_date' => $nextEnd,
            'periode_label' => self::formatPeriodeRaport($nextStart, $nextEnd),
            'days_remaining' => $daysRemaining,
            'months_elapsed' => $monthsElapsed,
            'existing_raports_count' => $existingCount,
        ];
    }

    // --- Scopes ---

    public function scopeBerjalan($query)
    {
        return $query->where('status', 'berjalan');
    }

    public function scopeMenungguEvaluasi($query)
    {
        return $query->where('status', 'menunggu_evaluasi');
    }

    public function scopeSelesai($query)
    {
        return $query->where('status', 'selesai');
    }

    public function scopeFilterByMonthYear($query, $dateColumn, $bulan, $tahun)
    {
        if ($bulan !== 'all') {
            $query->whereMonth($dateColumn, $bulan);
        }
        if ($tahun !== 'all') {
            $query->whereYear($dateColumn, $tahun);
        }
        return $query;
    }

    // --- Methods ---

    public function isFull(): bool
    {
        return $this->presensis()->count() >= $this->jumlah_pertemuan;
    }

    public function canBeManagedBy(User $user): bool
    {
        if ($user->isAdminOrSuperAdmin()) {
            return true;
        }

        return $user->pengajar?->id === $this->pengajar_id;
    }
}
