<div class="overflow-x-auto w-full my-4 border border-gray-200 dark:border-gray-800 rounded-xl shadow-sm bg-white dark:bg-gray-900">
    <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
        <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-800 dark:text-gray-300 border-b border-gray-200 dark:border-gray-700">
            <tr>
                <th scope="col" class="p-4 text-center width-12">
                    <div class="flex items-center justify-center">
                        <input type="checkbox" 
                               id="th_allbox" 
                               class="w-4 h-4 text-emerald-600 bg-gray-100 border-gray-300 rounded focus:ring-emerald-500 dark:focus:ring-emerald-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600 cursor-pointer" 
                               onclick="toggleSelectAllSiswa(this);">
                    </div>
                </th>
                <th scope="col" class="px-4 py-3 text-center width-12">No</th>
                <th scope="col" class="px-4 py-3 text-center width-28">NIS</th>
                <th scope="col" class="px-6 py-3">Nama Lengkap Santri</th>
                
                {{-- Loop Header Dinamis Kriteria Penilaian P5RA --}}
                @foreach ($kriteria as $k)
                    <th scope="col" class="px-4 py-3 text-center font-bold text-gray-800 dark:text-gray-200 min-w-[100px]">
                        {{ $k->kriteria }}
                    </th>
                @endforeach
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
                                   class="siswa-checkbox w-4 h-4 text-emerald-600 bg-gray-100 border-gray-300 rounded focus:ring-emerald-500 cursor-pointer dark:bg-gray-700 dark:border-gray-600">
                        </div>
                    </td>
                    <td class="px-4 py-3 text-center font-medium text-gray-900 dark:text-white">{{ $loop->iteration }}</td>
                    <td class="px-4 py-3 text-center font-mono text-xs tracking-wider">{{ $s->nis }}</td>
                    <td class="px-6 py-3 font-semibold text-gray-800 dark:text-gray-200 uppercase text-xs">
                        {{ $s->nama_lengkap }}
                    </td>
                    
                    {{-- Loop Input Radio Pilihan Nilai Kriteria Per Siswa --}}
                    @foreach ($kriteria as $k)
                        <td class="px-4 py-3 text-center bg-gray-50/30 dark:bg-gray-800/10">
                            <div class="flex items-center justify-center">
                                <input type="radio" 
                                       name="nilai{{ $s->id_siswa }}" 
                                       value="{{ $k->kriteria }}" 
                                       class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600 cursor-pointer"
                                       required>
                            </div>
                        </td>
                    @endforeach
                </tr>
            @empty
                <tr>
                    <td colspan="{{ 4 + count($kriteria) }}" class="px-6 py-8 text-center text-sm text-gray-400 dark:text-gray-500 italic bg-gray-50/50">
                        Tidak ada siswa aktif ditemukan di dalam kelompok rombel kelas ini.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- Script Otomatis Checkbox Select All (Modern Vanilla JS ES6) --}}
<script type="text/javascript">
    /**
     * Mengendalikan status centang masal seluruh checkbox siswa
     */
    function toggleSelectAllSiswa(masterCheckbox) {
        const checkboxes = document.querySelectorAll('.siswa-checkbox');
        checkboxes.forEach((cb) => {
            cb.checked = masterCheckbox.checked;
        });
    }
</script>