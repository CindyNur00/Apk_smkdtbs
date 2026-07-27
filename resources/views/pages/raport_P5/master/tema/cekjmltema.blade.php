<div class="space-y-4 my-3">
    <div class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-2">
        Form Entri Judul Tema Tambahan ({{ $jml }} Slot Baru)
    </div>

    @for ($i = 0; $i < $jml; $i++)
        <div class="p-4 rounded-xl border border-gray-200 bg-gray-50/50 dark:bg-gray-800/40 dark:border-gray-700 space-y-3 relative shadow-sm">
            <div class="absolute top-3 right-4 text-xs font-mono font-bold text-gray-300 dark:text-gray-600">
                #{{ $i + 1 }}
            </div>

            <input type="hidden" name="id[]" value="{{ $i }}">

            <div>
                <label class="block mb-1 text-xs font-bold text-gray-600 dark:text-gray-400">
                    Uraian Nama Tema Projek <span class="text-rose-500">*</span>
                </label>
                <input type="text" 
                       name="tema{{ $i }}" 
                       class="w-full rounded-lg border border-gray-300 bg-white px-3 py-1.5 text-sm outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition-all dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200" 
                       placeholder="Masukkan deskripsi judul tema baru..." 
                       required>
            </div>
        </div>
    @endfor
</div>