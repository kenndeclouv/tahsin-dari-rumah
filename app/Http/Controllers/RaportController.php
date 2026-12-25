<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Raport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class RaportController extends Controller
{
    public function create(Request $request, Kelas $kelas)
    {
        if (!Auth::user()->canManageKelas($kelas)) {
            abort(403, 'Anda tidak memiliki akses untuk membuat raport kelas ini.');
        }

        $kelas->load(['santri', 'pengajar', 'raports']);
        $status = $kelas->statusRaport3Bulan();

        $periodeKe = max(1, (int) $request->query('periode_ke', $status['periode_ke']));

        $existing = $kelas->raports->firstWhere('periode_ke', $periodeKe);
        if ($existing) {
            return redirect()->route('raport.edit', $existing->id)
                ->with('info', "Raport periode ke-{$periodeKe} sudah ada. Silakan perbarui jika diperlukan.");
        }

        $awal = $kelas->tanggalAwalKelas();
        $defaultStart = $awal->copy()->addMonths(($periodeKe - 1) * 3);
        $defaultEnd = $awal->copy()->addMonths($periodeKe * 3)->subDay();

        $defaultData = [
            'periode_ke' => $periodeKe,
            'nama_santri' => $kelas->santri?->nama ?? '',
            'program_metode' => 'Tahsin & Tahfidz · Ummi',
            'nama_pengajar' => $kelas->pengajar?->nama ?? '',
            'tanggal_mulai_periode' => $defaultStart->format('Y-m-d'),
            'tanggal_selesai_periode' => $defaultEnd->format('Y-m-d'),
            'periode_label' => Kelas::formatPeriodeRaport($defaultStart, $defaultEnd),
            'kota' => 'Malang',
            'tanggal_raport' => $defaultEnd->format('Y-m-d'),
            'nama_pengasuh' => 'Ustad Yusufa Ichlasul Amal, Lc.',
            'jabatan_pengasuh' => 'Pengasuh TDR',
        ];

        return view('raport.create', compact('kelas', 'status', 'defaultData'));
    }

    public function store(Request $request, Kelas $kelas)
    {
        if (!Auth::user()->canManageKelas($kelas)) {
            abort(403, 'Anda tidak memiliki akses untuk menyimpan raport kelas ini.');
        }

        $validated = $this->validateRaport($request);
        $validated['kelas_id'] = $kelas->id;

        $exists = Raport::where('kelas_id', $kelas->id)
            ->where('periode_ke', $validated['periode_ke'])
            ->exists();

        if ($exists) {
            return redirect()->back()
                ->withInput()
                ->with('error', "Raport periode ke-{$validated['periode_ke']} sudah dibuat untuk kelas ini.");
        }

        $raport = Raport::create($validated);

        return redirect()->route('kelas.show', $kelas->id)
            ->with('success', "Raport 3 Bulan periode ke-{$raport->periode_ke} berhasil disimpan.");
    }

    public function edit(Raport $raport)
    {
        $raport->load('kelas.santri', 'kelas.pengajar');
        $kelas = $raport->kelas;

        if (!Auth::user()->canManageKelas($kelas)) {
            abort(403, 'Anda tidak memiliki akses untuk mengedit raport ini.');
        }

        return view('raport.edit', compact('kelas', 'raport'));
    }

    public function update(Request $request, Raport $raport)
    {
        $raport->load('kelas');
        $kelas = $raport->kelas;

        if (!Auth::user()->canManageKelas($kelas)) {
            abort(403, 'Anda tidak memiliki akses untuk memperbarui raport ini.');
        }

        $validated = $this->validateRaport($request);

        $raport->update($validated);

        return redirect()->route('kelas.show', $kelas->id)
            ->with('success', "Raport 3 Bulan periode ke-{$raport->periode_ke} berhasil diperbarui.");
    }

    public function destroy(Raport $raport)
    {
        $raport->load('kelas');
        $kelas = $raport->kelas;

        if (!Auth::user()->canManageKelas($kelas)) {
            abort(403, 'Anda tidak memiliki akses untuk menghapus raport ini.');
        }

        $raport->delete();

        return redirect()->route('kelas.show', $kelas->id)
            ->with('success', 'Raport berhasil dihapus.');
    }

    public function preview(Raport $raport)
    {
        $raport->load('kelas.santri', 'kelas.pengajar');
        $logoBase64 = $this->getLogoBase64();

        return view('raport.pdf', compact('raport', 'logoBase64'));
    }

    public function pdf(Raport $raport)
    {
        $raport->load('kelas.santri', 'kelas.pengajar');
        $logoBase64 = $this->getLogoBase64();

        $fileName = 'Raport-3-Bulan-' . Str::slug($raport->display_nama_santri) . '-Periode-' . $raport->periode_ke . '.pdf';

        if (class_exists(\Barryvdh\DomPDF\Facade\Pdf::class)) {
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('raport.pdf', [
                'raport' => $raport,
                'logoBase64' => $logoBase64,
                'isPdf' => true,
            ])->setPaper('a4', 'portrait')
                ->setOption([
                    'isRemoteEnabled' => true,
                    'isHtml5ParserEnabled' => true,
                    'dpi' => 150,
                    'defaultFont' => 'DejaVu Sans',
                ]);

            return $pdf->download($fileName);
        }

        return view('raport.pdf', [
            'raport' => $raport,
            'logoBase64' => $logoBase64,
            'isPdf' => false,
            'autoPrint' => true,
        ]);
    }

    public function publicPdf(Raport $raport)
    {
        return $this->pdf($raport);
    }

    private function validateRaport(Request $request): array
    {
        return $request->validate([
            'periode_ke' => 'required|integer|min:1|max:100',
            'nama_santri' => 'nullable|string|max:255',
            'program_metode' => 'required|string|max:255',
            'nama_pengajar' => 'nullable|string|max:255',
            'periode_label' => 'required|string|max:255',
            'tanggal_mulai_periode' => 'nullable|date',
            'tanggal_selesai_periode' => 'nullable|date|after_or_equal:tanggal_mulai_periode',
            'capaian_awal' => 'nullable|string|max:255',
            'capaian_akhir' => 'nullable|string|max:255',
            'nilai_makharijul_huruf' => 'required|integer|min:0|max:100',
            'nilai_adab' => 'required|integer|min:0|max:100',
            'nilai_kelancaran' => 'required|integer|min:0|max:100',
            'catatan_pengajar' => 'nullable|string',
            'kota' => 'required|string|max:100',
            'tanggal_raport' => 'required|date',
            'nama_pengasuh' => 'required|string|max:255',
            'jabatan_pengasuh' => 'required|string|max:100',
        ]);
    }

    private function getLogoBase64(): ?string
    {
        $pngPath = public_path('assets/logo/tahsindarirumah256.png');
        if (file_exists($pngPath)) {
            return 'data:image/png;base64,' . base64_encode(file_get_contents($pngPath));
        }

        $webpPath = public_path('assets/logo/tahsindarirumah256.webp');
        if (file_exists($webpPath)) {
            return 'data:image/webp;base64,' . base64_encode(file_get_contents($webpPath));
        }

        return null;
    }
}
