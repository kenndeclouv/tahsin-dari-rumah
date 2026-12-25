<x-layouts.app title="Edit Raport 3 Bulan - {{ $raport->display_nama_santri }}">
    <div class="max-w-4xl">
        <div class="mb-4 flex items-center justify-between gap-3">
            <a href="{{ route('kelas.show', $kelas->id) }}" class="inline-flex items-center gap-x-1.5 text-sm text-gray-600 hover:text-primary-600">
                <i class="fa-solid fa-arrow-left text-xs"></i> Kembali ke Detail Kelas
            </a>
            <div class="flex items-center gap-2">
                <a href="{{ route('raport.preview', $raport->id) }}" target="_blank" class="py-2 px-3 inline-flex items-center gap-x-1.5 text-xs font-medium rounded-lg border border-gray-200 bg-white text-gray-800 hover:bg-gray-50">
                    <i class="fa-solid fa-eye"></i> Preview
                </a>
                <a href="{{ route('raport.pdf', $raport->id) }}" class="py-2 px-3 inline-flex items-center gap-x-1.5 text-xs font-semibold rounded-lg bg-amber-600 text-white hover:bg-amber-700">
                    <i class="fa-solid fa-file-pdf"></i> Download PDF
                </a>
            </div>
        </div>

        <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-sky-200 bg-sky-50 flex flex-wrap items-center justify-between gap-2">
                <div class="flex items-center gap-2.5">
                    <div class="size-9 rounded-lg bg-sky-600 text-white flex items-center justify-center">
                        <i class="fa-solid fa-file-pen"></i>
                    </div>
                    <div>
                        <h2 class="text-lg font-semibold text-sky-900">Edit Raport 3 Bulan (Periode ke-{{ $raport->periode_ke }})</h2>
                        <p class="text-xs text-sky-700">Santri: {{ $raport->display_nama_santri }} &bull; Periode: {{ $raport->periode_label }}</p>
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

                <form action="{{ route('raport.update', $raport->id) }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="periode_ke" value="{{ old('periode_ke', $raport->periode_ke) }}">

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-medium text-gray-800 mb-1.5">Nama Santri</label>
                            <input type="text" name="nama_santri" value="{{ old('nama_santri', $raport->nama_santri ?? $kelas->santri?->nama) }}"
                                class="py-2.5 px-3.5 block w-full border border-gray-200 rounded-lg text-sm focus:border-primary-500 focus:ring-primary-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-800 mb-1.5">Program/Metode <span class="text-red-500">*</span></label>
                            <input type="text" name="program_metode" value="{{ old('program_metode', $raport->program_metode) }}" required
                                class="py-2.5 px-3.5 block w-full border border-gray-200 rounded-lg text-sm focus:border-primary-500 focus:ring-primary-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-800 mb-1.5">Pengajar</label>
                            <input type="text" name="nama_pengajar" value="{{ old('nama_pengajar', $raport->nama_pengajar ?? $kelas->pengajar?->nama) }}"
                                class="py-2.5 px-3.5 block w-full border border-gray-200 rounded-lg text-sm focus:border-primary-500 focus:ring-primary-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-800 mb-1.5">Label Periode <span class="text-red-500">*</span></label>
                            <input type="text" name="periode_label" value="{{ old('periode_label', $raport->periode_label) }}" required
                                class="py-2.5 px-3.5 block w-full border border-gray-200 rounded-lg text-sm focus:border-primary-500 focus:ring-primary-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-800 mb-1.5">Tanggal Mulai Periode</label>
                            <input type="date" name="tanggal_mulai_periode" value="{{ old('tanggal_mulai_periode', $raport->tanggal_mulai_periode?->format('Y-m-d')) }}"
                                class="py-2.5 px-3.5 block w-full border border-gray-200 rounded-lg text-sm focus:border-primary-500 focus:ring-primary-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-800 mb-1.5">Tanggal Selesai Periode</label>
                            <input type="date" name="tanggal_selesai_periode" value="{{ old('tanggal_selesai_periode', $raport->tanggal_selesai_periode?->format('Y-m-d')) }}"
                                class="py-2.5 px-3.5 block w-full border border-gray-200 rounded-lg text-sm focus:border-primary-500 focus:ring-primary-500">
                        </div>
                    </div>

                    <div class="pt-4 border-t border-gray-100">
                        <h3 class="text-sm font-semibold text-gray-800 uppercase tracking-wide mb-3">Capaian Pembelajaran</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-sm font-medium text-gray-800 mb-1.5">Dari (Awal)</label>
                                <input type="text" name="capaian_awal" value="{{ old('capaian_awal', $raport->capaian_awal) }}"
                                    class="py-2.5 px-3.5 block w-full border border-gray-200 rounded-lg text-sm focus:border-primary-500 focus:ring-primary-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-800 mb-1.5">Sampai (Akhir)</label>
                                <input type="text" name="capaian_akhir" value="{{ old('capaian_akhir', $raport->capaian_akhir) }}"
                                    class="py-2.5 px-3.5 block w-full border border-gray-200 rounded-lg text-sm focus:border-primary-500 focus:ring-primary-500">
                            </div>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-gray-100">
                        <h3 class="text-sm font-semibold text-gray-800 uppercase tracking-wide mb-3">Aspek Penilaian (0 – 100)</h3>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                            <div>
                                <label class="block text-sm font-medium text-gray-800 mb-1.5">Makharijul Huruf &amp; Tajwid <span class="text-red-500">*</span></label>
                                <div class="flex items-center gap-2">
                                    <input type="number" min="0" max="100" name="nilai_makharijul_huruf" id="nilai_makharijul"
                                        value="{{ old('nilai_makharijul_huruf', $raport->nilai_makharijul_huruf) }}" required oninput="updatePredikat('nilai_makharijul', 'predikat_makharijul')"
                                        class="py-2.5 px-3.5 block w-full border border-gray-200 rounded-lg text-sm focus:border-primary-500 focus:ring-primary-500">
                                    <span id="predikat_makharijul" class="shrink-0 w-10 h-10 rounded-lg bg-amber-100 text-amber-800 font-bold flex items-center justify-center text-base">{{ $raport->predikat_makharijul_huruf }}</span>
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-800 mb-1.5">Adab <span class="text-red-500">*</span></label>
                                <div class="flex items-center gap-2">
                                    <input type="number" min="0" max="100" name="nilai_adab" id="nilai_adab"
                                        value="{{ old('nilai_adab', $raport->nilai_adab) }}" required oninput="updatePredikat('nilai_adab', 'predikat_adab')"
                                        class="py-2.5 px-3.5 block w-full border border-gray-200 rounded-lg text-sm focus:border-primary-500 focus:ring-primary-500">
                                    <span id="predikat_adab" class="shrink-0 w-10 h-10 rounded-lg bg-amber-100 text-amber-800 font-bold flex items-center justify-center text-base">{{ $raport->predikat_adab }}</span>
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-800 mb-1.5">Kelancaran <span class="text-red-500">*</span></label>
                                <div class="flex items-center gap-2">
                                    <input type="number" min="0" max="100" name="nilai_kelancaran" id="nilai_kelancaran"
                                        value="{{ old('nilai_kelancaran', $raport->nilai_kelancaran) }}" required oninput="updatePredikat('nilai_kelancaran', 'predikat_kelancaran')"
                                        class="py-2.5 px-3.5 block w-full border border-gray-200 rounded-lg text-sm focus:border-primary-500 focus:ring-primary-500">
                                    <span id="predikat_kelancaran" class="shrink-0 w-10 h-10 rounded-lg bg-amber-100 text-amber-800 font-bold flex items-center justify-center text-base">{{ $raport->predikat_kelancaran }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-gray-100">
                        <label class="block text-sm font-medium text-gray-800 mb-1.5">Catatan Pengajar</label>
                        <textarea name="catatan_pengajar" rows="4"
                            class="py-3 px-3.5 block w-full border border-gray-200 rounded-lg text-sm focus:border-primary-500 focus:ring-primary-500">{{ old('catatan_pengajar', $raport->catatan_pengajar) }}</textarea>
                        <p class="mt-1 text-xs text-gray-500">Setiap baris baru akan tampil sebagai paragraf terpisah di kolom Catatan Pengajar pada PDF.</p>
                    </div>

                    <div class="pt-4 border-t border-gray-100">
                        <h3 class="text-sm font-semibold text-gray-800 uppercase tracking-wide mb-3">Pengesahan Raport</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-sm font-medium text-gray-800 mb-1.5">Kota <span class="text-red-500">*</span></label>
                                <input type="text" name="kota" value="{{ old('kota', $raport->kota) }}" required
                                    class="py-2.5 px-3.5 block w-full border border-gray-200 rounded-lg text-sm focus:border-primary-500 focus:ring-primary-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-800 mb-1.5">Tanggal Raport <span class="text-red-500">*</span></label>
                                <input type="date" name="tanggal_raport" value="{{ old('tanggal_raport', $raport->tanggal_raport?->format('Y-m-d')) }}" required
                                    class="py-2.5 px-3.5 block w-full border border-gray-200 rounded-lg text-sm focus:border-primary-500 focus:ring-primary-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-800 mb-1.5">Jabatan Pengasuh <span class="text-red-500">*</span></label>
                                <input type="text" name="jabatan_pengasuh" value="{{ old('jabatan_pengasuh', $raport->jabatan_pengasuh) }}" required
                                    class="py-2.5 px-3.5 block w-full border border-gray-200 rounded-lg text-sm focus:border-primary-500 focus:ring-primary-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-800 mb-1.5">Nama Pengasuh <span class="text-red-500">*</span></label>
                                <input type="text" name="nama_pengasuh" value="{{ old('nama_pengasuh', $raport->nama_pengasuh) }}" required
                                    class="py-2.5 px-3.5 block w-full border border-gray-200 rounded-lg text-sm focus:border-primary-500 focus:ring-primary-500">
                            </div>
                        </div>
                    </div>

                    <div class="pt-6 border-t border-gray-200 flex justify-end gap-x-3">
                        <a href="{{ route('kelas.show', $kelas->id) }}" class="py-2.5 px-4 inline-flex items-center text-sm font-medium rounded-lg border border-gray-200 bg-white text-gray-800 hover:bg-gray-50">
                            Batal
                        </a>
                        <button type="submit" class="py-2.5 px-5 inline-flex items-center gap-x-2 text-sm font-semibold rounded-lg bg-sky-600 text-white hover:bg-sky-700">
                            <i class="fa-solid fa-floppy-disk"></i> Simpan Perubahan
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
    </script>
    @endpush
</x-layouts.app>
