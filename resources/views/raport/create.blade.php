<x-layouts.app title="Buat Raport 3 Bulan - {{ $kelas->santri?->nama ?? 'Santri' }}">
    <div class="max-w-4xl">
        <div class="mb-4">
            <a href="{{ route('kelas.show', $kelas->id) }}" class="inline-flex items-center gap-x-1.5 text-sm text-gray-600 hover:text-primary-600">
                <i class="fa-solid fa-arrow-left text-xs"></i> Kembali ke Detail Kelas
            </a>
        </div>

        <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-sky-200 bg-sky-50 flex flex-wrap items-center justify-between gap-2">
                <div class="flex items-center gap-2.5">
                    <div class="size-9 rounded-lg bg-sky-600 text-white flex items-center justify-center">
                        <i class="fa-solid fa-file-pdf"></i>
                    </div>
                    <div>
                        <h2 class="text-lg font-semibold text-sky-900">Buat Raport 3 Bulan (Periode ke-{{ $defaultData['periode_ke'] }})</h2>
                        <p class="text-xs text-sky-700">Awal kelas: {{ $kelas->tanggalAwalKelas()->translatedFormat('d F Y') }} &bull; Status: {{ $status['label'] }}</p>
                    </div>
                </div>
                <span class="inline-flex items-center py-1 px-3 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">
                    Skala: A (85–100) · B (70–84) · C (&lt;70)
                </span>
            </div>

            <div class="p-6">
                @if ($errors->any())
                    <div class="mb-6 p-4 rounded-lg bg-red-50 border border-red-200 text-sm text-red-700">
                        <ul class="list-disc list-inside space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('raport.store', $kelas->id) }}" method="POST" class="space-y-6">
                    @csrf
                    <input type="hidden" name="periode_ke" value="{{ old('periode_ke', $defaultData['periode_ke']) }}">

                    <!-- Informasi Santri & Periode -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-medium text-gray-800 mb-1.5">Nama Santri</label>
                            <input type="text" name="nama_santri" value="{{ old('nama_santri', $defaultData['nama_santri']) }}"
                                class="py-2.5 px-3.5 block w-full border border-gray-200 rounded-lg text-sm focus:border-primary-500 focus:ring-primary-500"
                                placeholder="Nama yang tampil di raport">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-800 mb-1.5">Program/Metode <span class="text-red-500">*</span></label>
                            <input type="text" name="program_metode" value="{{ old('program_metode', $defaultData['program_metode']) }}" required
                                class="py-2.5 px-3.5 block w-full border border-gray-200 rounded-lg text-sm focus:border-primary-500 focus:ring-primary-500"
                                placeholder="Contoh: Tahsin & Tahfidz · Ummi">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-800 mb-1.5">Pengajar</label>
                            <input type="text" name="nama_pengajar" value="{{ old('nama_pengajar', $defaultData['nama_pengajar']) }}"
                                class="py-2.5 px-3.5 block w-full border border-gray-200 rounded-lg text-sm focus:border-primary-500 focus:ring-primary-500"
                                placeholder="Contoh: Ustadzah Aisyah">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-800 mb-1.5">Label Periode <span class="text-red-500">*</span></label>
                            <input type="text" name="periode_label" value="{{ old('periode_label', $defaultData['periode_label']) }}" required
                                class="py-2.5 px-3.5 block w-full border border-gray-200 rounded-lg text-sm focus:border-primary-500 focus:ring-primary-500"
                                placeholder="Contoh: Januari – Maret 2027">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-800 mb-1.5">Tanggal Mulai Periode</label>
                            <input type="date" name="tanggal_mulai_periode" value="{{ old('tanggal_mulai_periode', $defaultData['tanggal_mulai_periode']) }}"
                                class="py-2.5 px-3.5 block w-full border border-gray-200 rounded-lg text-sm focus:border-primary-500 focus:ring-primary-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-800 mb-1.5">Tanggal Selesai Periode</label>
                            <input type="date" name="tanggal_selesai_periode" value="{{ old('tanggal_selesai_periode', $defaultData['tanggal_selesai_periode']) }}"
                                class="py-2.5 px-3.5 block w-full border border-gray-200 rounded-lg text-sm focus:border-primary-500 focus:ring-primary-500">
                        </div>
                    </div>

                    <!-- Capaian -->
                    <div class="pt-4 border-t border-gray-100">
                        <h3 class="text-sm font-semibold text-gray-800 uppercase tracking-wide mb-3">Capaian Pembelajaran</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-sm font-medium text-gray-800 mb-1.5">Dari (Awal)</label>
                                <input type="text" name="capaian_awal" value="{{ old('capaian_awal') }}"
                                    class="py-2.5 px-3.5 block w-full border border-gray-200 rounded-lg text-sm focus:border-primary-500 focus:ring-primary-500"
                                    placeholder="Contoh: Jilid 3 halaman 12">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-800 mb-1.5">Sampai (Akhir)</label>
                                <input type="text" name="capaian_akhir" value="{{ old('capaian_akhir') }}"
                                    class="py-2.5 px-3.5 block w-full border border-gray-200 rounded-lg text-sm focus:border-primary-500 focus:ring-primary-500"
                                    placeholder="Contoh: Jilid 4 halaman 20">
                            </div>
                        </div>
                    </div>

                    <!-- Penilaian -->
                    <div class="pt-4 border-t border-gray-100">
                        <h3 class="text-sm font-semibold text-gray-800 uppercase tracking-wide mb-3">Aspek Penilaian (0 – 100)</h3>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                            <div>
                                <label class="block text-sm font-medium text-gray-800 mb-1.5">Makharijul Huruf &amp; Tajwid <span class="text-red-500">*</span></label>
                                <div class="flex items-center gap-2">
                                    <input type="number" min="0" max="100" name="nilai_makharijul_huruf" id="nilai_makharijul"
                                        value="{{ old('nilai_makharijul_huruf', 85) }}" required oninput="updatePredikat('nilai_makharijul', 'predikat_makharijul')"
                                        class="py-2.5 px-3.5 block w-full border border-gray-200 rounded-lg text-sm focus:border-primary-500 focus:ring-primary-500">
                                    <span id="predikat_makharijul" class="shrink-0 w-10 h-10 rounded-lg bg-amber-100 text-amber-800 font-bold flex items-center justify-center text-base">A</span>
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-800 mb-1.5">Adab <span class="text-red-500">*</span></label>
                                <div class="flex items-center gap-2">
                                    <input type="number" min="0" max="100" name="nilai_adab" id="nilai_adab"
                                        value="{{ old('nilai_adab', 90) }}" required oninput="updatePredikat('nilai_adab', 'predikat_adab')"
                                        class="py-2.5 px-3.5 block w-full border border-gray-200 rounded-lg text-sm focus:border-primary-500 focus:ring-primary-500">
                                    <span id="predikat_adab" class="shrink-0 w-10 h-10 rounded-lg bg-amber-100 text-amber-800 font-bold flex items-center justify-center text-base">A</span>
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-800 mb-1.5">Kelancaran <span class="text-red-500">*</span></label>
                                <div class="flex items-center gap-2">
                                    <input type="number" min="0" max="100" name="nilai_kelancaran" id="nilai_kelancaran"
                                        value="{{ old('nilai_kelancaran', 80) }}" required oninput="updatePredikat('nilai_kelancaran', 'predikat_kelancaran')"
                                        class="py-2.5 px-3.5 block w-full border border-gray-200 rounded-lg text-sm focus:border-primary-500 focus:ring-primary-500">
                                    <span id="predikat_kelancaran" class="shrink-0 w-10 h-10 rounded-lg bg-amber-100 text-amber-800 font-bold flex items-center justify-center text-base">B</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Catatan Pengajar -->
                    <div class="pt-4 border-t border-gray-100">
                        <label class="block text-sm font-medium text-gray-800 mb-1.5">Catatan Pengajar</label>
                        <textarea name="catatan_pengajar" rows="4"
                            class="py-3 px-3.5 block w-full border border-gray-200 rounded-lg text-sm focus:border-primary-500 focus:ring-primary-500"
                            placeholder="Tulis tiap paragraf di baris baru. Contoh:&#10;Bacaan sudah lebih tartil, huruf yang dahulu tertukar mulai tepat.&#10;Hafalan baru bertambah baik; murajaah perlu lebih rutin di rumah.&#10;Semangat belajar dan adabnya sangat baik.">{{ old('catatan_pengajar') }}</textarea>
                        <p class="mt-1 text-xs text-gray-500">Setiap baris baru akan tampil sebagai paragraf terpisah di kolom Catatan Pengajar pada PDF.</p>
                    </div>

                    <!-- Pengesahan / Tanda Tangan -->
                    <div class="pt-4 border-t border-gray-100">
                        <h3 class="text-sm font-semibold text-gray-800 uppercase tracking-wide mb-3">Pengesahan Raport</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-sm font-medium text-gray-800 mb-1.5">Kota <span class="text-red-500">*</span></label>
                                <input type="text" name="kota" value="{{ old('kota', $defaultData['kota']) }}" required
                                    class="py-2.5 px-3.5 block w-full border border-gray-200 rounded-lg text-sm focus:border-primary-500 focus:ring-primary-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-800 mb-1.5">Tanggal Raport <span class="text-red-500">*</span></label>
                                <input type="date" name="tanggal_raport" value="{{ old('tanggal_raport', $defaultData['tanggal_raport']) }}" required
                                    class="py-2.5 px-3.5 block w-full border border-gray-200 rounded-lg text-sm focus:border-primary-500 focus:ring-primary-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-800 mb-1.5">Jabatan Pengasuh <span class="text-red-500">*</span></label>
                                <input type="text" name="jabatan_pengasuh" value="{{ old('jabatan_pengasuh', $defaultData['jabatan_pengasuh']) }}" required
                                    class="py-2.5 px-3.5 block w-full border border-gray-200 rounded-lg text-sm focus:border-primary-500 focus:ring-primary-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-800 mb-1.5">Nama Pengasuh <span class="text-red-500">*</span></label>
                                <input type="text" name="nama_pengasuh" value="{{ old('nama_pengasuh', $defaultData['nama_pengasuh']) }}" required
                                    class="py-2.5 px-3.5 block w-full border border-gray-200 rounded-lg text-sm focus:border-primary-500 focus:ring-primary-500">
                            </div>
                        </div>
                    </div>

                    <div class="pt-6 border-t border-gray-200 flex justify-end gap-x-3">
                        <a href="{{ route('kelas.show', $kelas->id) }}" class="py-2.5 px-4 inline-flex items-center text-sm font-medium rounded-lg border border-gray-200 bg-white text-gray-800 hover:bg-gray-50">
                            Batal
                        </a>
                        <button type="submit" class="py-2.5 px-5 inline-flex items-center gap-x-2 text-sm font-semibold rounded-lg bg-sky-600 text-white hover:bg-sky-700">
                            <i class="fa-solid fa-floppy-disk"></i> Simpan Raport
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        function updatePredikat(inputId, badgeId) {
            const val = parseInt(document.getElementById(inputId).value || '0', 10);
            const badge = document.getElementById(badgeId);
            badge.textContent = val >= 85 ? 'A' : (val >= 70 ? 'B' : 'C');
        }
        updatePredikat('nilai_makharijul', 'predikat_makharijul');
        updatePredikat('nilai_adab', 'predikat_adab');
        updatePredikat('nilai_kelancaran', 'predikat_kelancaran');
    </script>
    @endpush
</x-layouts.app>
