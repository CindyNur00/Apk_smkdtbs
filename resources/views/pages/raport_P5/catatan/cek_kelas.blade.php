{{-- FIELD COMPONENT: SELECT PILIHAN MASTER PROJEK KHIDMAT --}}
<div class="space-y-1.5 mb-4">
    <label class="block text-xs font-bold text-gray-700 dark:text-gray-300">Target Projek Khidmat Santri</label> 
    <div class="w-full">
        <select class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm select2" name="id_projek" id="id_projek" required>
            <option value="">-- Pilih Projek --</option>
            @foreach($projek as $p)
                <option value="{{ $p->id_projek }}">{{ $p->projek }}</option>
            @endforeach
        </select>
    </div>
</div>

{{-- MATRIKS TABEL LEMBAR EVALUASI CATATAN PROSES --}}
<div class="overflow-x-auto w-full my-4 border border-gray-200 dark:border-gray-800 rounded-xl shadow-sm bg-white dark:bg-gray-900">
    <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
        <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-800 dark:text-gray-300 border-b border-gray-200 dark:border-gray-700">
            <tr>
                <th scope="col" class="p-4 text-center width-12">
                    <div class="flex items-center justify-center">
                        <input type="checkbox" 
                               id="check_all_siswa" 
                               class="w-4 h-4 text-emerald-600 bg-gray-100 border-gray-300 rounded focus:ring-emerald-500 cursor-pointer dark:bg-gray-700 dark:border-gray-600" 
                               onclick="toggleSelectAllCatatan(this);">
                    </div>
                </th>
                <th scope="col" class="px-4 py-3 text-center width-12">No</th>
                <th scope="col" class="px-4 py-3 text-center width-28">NIS</th>
                <th scope="col" class="px-6 py-3 min-w-[180px]">Nama Lengkap Santri</th>
                <th scope="col" class="px-6 py-3">Uraian Catatan Proses Projek</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
            @forelse ($tampilsiswa as $s)
                <tr class="bg-white hover:bg-gray-50 dark:bg-gray-900 dark:hover:bg-gray-800/40 transition-colors">
                    <td class="p-4 text-center">
                        <div class="flex items-center justify-center">
                            <input type="checkbox" 
                                   name="idsiswa[]" 
                                   value="{{ $s->id_siswa }}" 
                                   class="catatan-siswa-checkbox w-4 h-4 text-emerald-600 bg-gray-100 border-gray-300 rounded focus:ring-emerald-500 cursor-pointer dark:bg-gray-700 dark:border-gray-600">
                        </div>
                    </td>
                    <td class="px-4 py-3 text-center font-medium text-gray-900 dark:text-white">{{ $loop->iteration }}</td>
                    <td class="px-4 py-3 text-center font-mono text-xs tracking-wider">{{ $s->nis }}</td>
                    <td class="px-6 py-3 font-semibold text-gray-800 dark:text-gray-200 uppercase text-xs">
                        {{ $s->nama_lengkap }}
                    </td>
                    <td class="px-4 py-2">
                        <textarea name="catatan{{ $s->id_siswa }}" 
                                  rows="2" 
                                  class="w-full rounded-lg border border-gray-300 bg-white px-3 py-1.5 text-xs text-gray-800 focus:border-blue-500 focus:ring-1 focus:ring-blue-500 outline-none transition-all dark:bg-gray-900 dark:border-gray-700 dark:text-gray-200" 
                                  placeholder="Tulis capaian perkembangan proses khidmat santri..."></textarea>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-6 py-8 text-center text-sm text-gray-400 dark:text-gray-500 italic bg-gray-50/50">
                        Tidak ada siswa aktif ditemukan di dalam kelompok rombel kelas ini.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- Script JS Checkbox Master Select All (Modern Vanilla JS ES6 DOM) --}}
<script type="text/javascript">
    /**
     * Mengendalikan status centang massal checkbox input list siswa catatan
     */
    function toggleSelectAllCatatan(masterCheckbox) {
        const checkboxes = document.querySelectorAll('.catatan-siswa-checkbox');
        checkboxes.forEach((cb) => {
            cb.checked = masterCheckbox.checked;
        });
    }
</script>