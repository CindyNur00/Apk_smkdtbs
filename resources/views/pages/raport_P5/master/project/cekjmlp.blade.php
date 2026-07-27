<div class="space-y-4 my-3">
    <div class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">
        Form Entri Form Tambahan ({{ $jml }} Kaster)
    </div>

    @for ($i = 0; $i < $jml; $i++)
        <div class="p-4 rounded-xl border border-gray-200 bg-gray-50/50 dark:bg-gray-800/40 dark:border-gray-700 space-y-3 relative shadow-sm">
            {{-- Penanda Nomor Slot Input --}}
            <div class="absolute top-3 right-4 text-xs font-mono font-bold text-gray-300 dark:text-gray-600">
                #{{ $i + 1 }}
            </div>

            {{-- Input Hidden Tracker ID Array Loop --}}
            <input type="hidden" name="id[]" value="{{ $i }}">

            {{-- Input Nama Projek --}}
            <div>
                <label class="block mb-1 text-xs font-bold text-gray-600 dark:text-gray-400">
                    Nama Projek Khidmat <span class="text-rose-500">*</span>
                </label>
                <input type="text" 
                       name="projek{{ $i }}" 
                       class="w-full rounded-lg border border-gray-300 bg-white px-3 py-1.5 text-sm outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition-all dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200" 
                       placeholder="Masukkan judul sub-projek..." 
                       required>
            </div>

            {{-- Input Deskripsi Lengkap Projek --}}
            <div>
                <label class="block mb-1 text-xs font-bold text-gray-600 dark:text-gray-400">
                    Deskripsi Lengkap Kegiatan <span class="text-rose-500">*</span>
                </label>
                <textarea name="deskripsi{{ $i }}" 
                          rows="3" 
                          class="w-full rounded-lg border border-gray-300 bg-white px-3 py-1.5 text-sm outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition-all dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200" 
                          placeholder="Tuliskan gambaran ringkas kriteria capaian target khidmat..." 
                          required></textarea>
            </div>
        </div>
    @endfor
</div>