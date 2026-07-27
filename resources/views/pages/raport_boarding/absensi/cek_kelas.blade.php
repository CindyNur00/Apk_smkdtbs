<div class="overflow-x-auto rounded-xl border border-gray-200 dark:border-gray-800 mt-4">
    <table class="w-full border-collapse text-left text-sm text-gray-500 dark:text-gray-400">
        <thead class="bg-gray-50 dark:bg-gray-900 text-xs font-bold text-gray-700 dark:text-gray-300 uppercase tracking-wider border-b border-gray-200 dark:border-gray-800">
            <tr>
                <th scope="col" class="p-4 text-center w-12">
                    <input type="checkbox" id="allbox" onclick="toggleAllCheckboxes(this)" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 dark:bg-gray-700 dark:border-gray-600 cursor-pointer">
                </th>
                <th scope="col" class="px-4 py-3.5 text-center w-14">No</th>
                <th scope="col" class="px-6 py-3.5 w-36">NIS</th>
                <th scope="col" class="px-6 py-3.5">Nama</th>
                <th scope="col" class="px-6 py-3.5">Catatan Perkembangan / Kedisiplinan</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200 dark:divide-gray-800 bg-white dark:bg-transparent">
            @forelse ($tampilsiswa as $r)
                <tr class="hover:bg-gray-50/80 dark:hover:bg-gray-800/40 transition-colors">
                    {{-- 1. Checkbox Kolom Multi --}}
                    <td class="p-4 text-center">
                        <input type="checkbox" name="idsiswa[]" value="{{ $r->id_siswa }}" class="child-checkbox w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 dark:bg-gray-700 dark:border-gray-600 cursor-pointer">
                    </td>
                    
                    {{-- 2. Nomor --}}
                    <td class="px-4 py-3 text-center font-medium text-gray-900 dark:text-white">
                        {{ $loop->iteration }}
                    </td>
                    
                    {{-- 3. NIS --}}
                    <td class="px-6 py-3 font-semibold text-gray-700 dark:text-gray-300 tracking-wider">
                        {{ $r->nis }}
                    </td>
                    
                    {{-- 4. Nama Lengkap --}}
                    <td class="px-6 py-3 font-medium text-gray-900 dark:text-white uppercase text-xs">
                        {{ $r->nama_lengkap }}
                    </td>
                    
                    {{-- 5. Input Textarea Catatan --}}
                    <td class="px-6 py-2">
                        <textarea name="catatan{{ $r->id_siswa }}" 
                                  rows="1" 
                                  placeholder="Masukkan catatan kedisiplinan atau hafalan santri..."
                                  class="w-full rounded-lg border border-gray-300 bg-white px-3 py-1.5 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 focus:ring-1 focus:ring-blue-500 transition-all resize-y min-h-[38px]"></textarea>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center py-8 text-sm text-gray-500 dark:text-gray-400">
                        Tidak ada data santri aktif dalam rombel ini.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<script>
    /**
     * Fitur Check-All Dinamis
     */
    function toggleAllCheckboxes(master) {
        const checkboxes = document.querySelectorAll('.child-checkbox');
        checkboxes.forEach(cb => {
            cb.checked = master.checked;
        });
    }
</script>