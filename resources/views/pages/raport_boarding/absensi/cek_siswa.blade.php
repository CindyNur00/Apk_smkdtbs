<div class="overflow-x-auto rounded-xl border border-gray-200 dark:border-gray-800 mt-4">
    <table class="w-full border-collapse text-left text-sm text-gray-500 dark:text-gray-400">
        <thead class="bg-gray-50 dark:bg-gray-900 text-xs font-bold text-gray-700 dark:text-gray-300 uppercase tracking-wider border-b border-gray-200 dark:border-gray-800">
            <tr>
                <th scope="col" class="p-4 text-center w-12">
                    <input type="checkbox" id="allbox" onclick="toggleAllCheckboxes(this)" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 dark:bg-gray-700 dark:border-gray-600 cursor-pointer">
                </th>
                <th scope="col" class="px-4 py-3.5 text-center w-14">No</th>
                <th scope="col" class="px-6 py-3.5 w-36">NIS</th>
                <th scope="col" class="px-6 py-3.5">Nama Lengkap Santri</th>
                <th scope="col" class="px-4 py-3.5 text-center w-24">Hadir</th>
                <th scope="col" class="px-4 py-3.5 text-center w-24">Sakit</th>
                <th scope="col" class="px-4 py-3.5 text-center w-24">Izin</th>
                <th scope="col" class="px-4 py-3.5 text-center w-24">Alpa (TK)</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200 dark:divide-gray-800 bg-white dark:bg-transparent">
            @forelse ($rombel as $r)
                <tr class="hover:bg-gray-50/80 dark:hover:bg-gray-800/40 transition-colors">
                    {{-- Checkbox Multi-Select --}}
                    <td class="p-4 text-center">
                        <input type="checkbox" name="pos_utama[]" value="{{ $r->id_siswa }}" class="child-checkbox w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 dark:bg-gray-700 dark:border-gray-600 cursor-pointer">
                    </td>
                    
                    {{-- Nomor Baris --}}
                    <td class="px-4 py-3 text-center font-medium text-gray-900 dark:text-white">
                        {{ $loop->iteration }}
                    </td>
                    
                    {{-- NIS --}}
                    <td class="px-6 py-3 font-semibold text-gray-700 dark:text-gray-300 tracking-wider">
                        {{ $r->nis }}
                        <input type="hidden" name="id_siswa[]" value="{{ $r->id_siswa }}">
                    </td>
                    
                    {{-- Nama Lengkap --}}
                    <td class="px-6 py-3 font-medium text-gray-900 dark:text-white uppercase text-xs">
                        {{ $r->nama_lengkap }}
                    </td>
                    
                    {{-- Input Nilai Absensi Numerik --}}
                    <td class="px-4 py-2"><input type="number" name="hadir{{ $r->id_siswa }}" min="0" placeholder="0" class="w-full rounded-lg border border-gray-300 bg-white px-2 py-1 text-center text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 focus:ring-1 focus:ring-blue-500"></td>
                    <td class="px-4 py-2"><input type="number" name="sakit{{ $r->id_siswa }}" min="0" placeholder="0" class="w-full rounded-lg border border-gray-300 bg-white px-2 py-1 text-center text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 focus:ring-1 focus:ring-blue-500"></td>
                    <td class="px-4 py-2"><input type="number" name="izin{{ $r->id_siswa }}" min="0" placeholder="0" class="w-full rounded-lg border border-gray-300 bg-white px-2 py-1 text-center text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 focus:ring-1 focus:ring-blue-500"></td>
                    <td class="px-4 py-2"><input type="number" name="tk{{ $r->id_siswa }}" min="0" placeholder="0" class="w-full rounded-lg border border-gray-300 bg-white px-2 py-1 text-center text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 focus:ring-1 focus:ring-blue-500"></td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center py-8 text-sm text-gray-500 dark:text-gray-400">
                        Tidak ada data santri aktif dalam rombel halaqah ini.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<input type="hidden" name="no" value="{{ count($rombel) }}">

<script>
    function toggleAllCheckboxes(master) {
        const checkboxes = document.querySelectorAll('.child-checkbox');
        checkboxes.forEach(cb => { cb.checked = master.checked; });
    }
</script>