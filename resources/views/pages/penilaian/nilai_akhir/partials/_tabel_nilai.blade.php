<div class="space-y-6">
    {{-- Card Informasi Header Mengajar Guru (Readonly) --}}
    @if(isset($infotanggal))
        <x-common.component-card title="Detail Informasi Penilaian">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 pt-2">
                @foreach ($infotanggal as $info)
                    @php
                        $nama_sat = DB::table('satuan_waktu_pendidikan')->where('id_satuan_waktu', $info->id_satuan_waktu)->value('nama_satuan');
                        $kelas = DB::table('kelas')->where('id_kelas', $info->id_kelas)->value('nama_kelas');
                        $mapel = DB::table('mata_pelajaran')->where('id_mapel', $info->id_mapel)->value('nama_mapel');
                        $guru = DB::table('pegawai')->where('nrp', $info->nrp)->value('nama');
                    @endphp
                    <div>
                        <label class="block text-xs font-bold text-gray-500 dark:text-gray-400 mb-1">Periode</label>
                        <input type="text" class="w-full rounded-lg border border-gray-300 bg-gray-50 dark:bg-gray-800 px-3 py-1.5 text-sm font-medium text-gray-700 dark:text-gray-300" value="{{ $nama_sat ?? '-' }}" readonly>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 dark:text-gray-400 mb-1">Kelas</label>
                        <input type="text" class="w-full rounded-lg border border-gray-300 bg-gray-50 dark:bg-gray-800 px-3 py-1.5 text-sm font-medium text-gray-700 dark:text-gray-300" value="{{ $kelas ?? '-' }}" readonly>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 dark:text-gray-400 mb-1">Mata Pelajaran</label>
                        <input type="text" class="w-full rounded-lg border border-gray-300 bg-gray-50 dark:bg-gray-800 px-3 py-1.5 text-sm font-medium text-gray-700 dark:text-gray-300" value="{{ $mapel ?? '-' }}" readonly>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 dark:text-gray-400 mb-1">Guru Pengajar</label>
                        <input type="text" class="w-full rounded-lg border border-gray-300 bg-gray-50 dark:bg-gray-800 px-3 py-1.5 text-sm font-medium text-gray-700 dark:text-gray-300" value="{{ $guru ?? '-' }}" readonly>
                    </div>
                @endforeach
            </div>
        </x-common.component-card>
    @endif

    {{-- Tabel Ledger Nilai Siswa --}}
    <x-common.component-card title="Daftar Nilai Akhir Siswa">
        <div class="overflow-x-auto rounded-xl border border-gray-200 dark:border-gray-800 shadow-sm">
            <table class="w-full text-left border-collapse text-sm text-gray-600 dark:text-gray-400">
                <thead class="bg-gray-50 dark:bg-gray-900/50 text-gray-700 dark:text-gray-300 border-b border-gray-200 dark:border-gray-800">
                    <tr>
                        <th class="px-4 py-3 font-semibold text-center border-r border-gray-200 dark:border-gray-800" rowspan="2">No.</th>
                        <th class="px-4 py-3 font-semibold text-center border-r border-gray-200 dark:border-gray-800" rowspan="2">NIS</th>
                        <th class="px-4 py-3 font-semibold text-center border-r border-gray-200 dark:border-gray-800" rowspan="2">Nama Siswa</th>
                        <th class="px-4 py-3 font-semibold text-center border-b border-gray-200 dark:border-gray-800" colspan="{{ count($komponen) }}">Nilai Komponen</th>
                        <th class="px-4 py-3 font-semibold text-center" rowspan="2">Keterangan</th>
                    </tr>
                    <tr class="bg-gray-100/50 dark:bg-gray-900/30 border-b border-gray-200 dark:border-gray-800">
                        @foreach ($komponen as $kmp)
                            <th class="px-4 py-2 font-medium text-center border-r border-gray-200 dark:border-gray-800 text-xs">{{ $kmp->nama_komponen }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                    @php $no = 0; @endphp
                    @foreach ($nssw as $ssw)
                        @php $no++; @endphp
                        <tr class="hover:bg-gray-50/50 dark:hover:bg-gray-800/30 transition-colors">
                            <td class="px-4 py-3 text-center border-r border-gray-100 dark:border-gray-800/50">{{ $no }}</td>
                            <td class="px-4 py-3 text-center font-mono border-r border-gray-100 dark:border-gray-800/50">{{ $ssw->nis }}</td>
                            <td class="px-4 py-3 font-medium text-gray-900 dark:text-gray-100 border-r border-gray-100 dark:border-gray-800/50">{{ $ssw->nama_lengkap }}</td>
                            
                            {{-- Render Nilai Berdasarkan Matriks ID Siswa dan ID Komponen Penilaian --}}
                            @foreach ($komponen as $kmp)
                                <td class="px-4 py-3 text-center border-r border-gray-100 dark:border-gray-800/50 font-semibold text-gray-800 dark:text-gray-200">
                                    {{ $tnilai[$ssw->id_siswa][$kmp->id_komponen_penilaian] ?? '0' }}
                                </td>
                            @endforeach

                            <td class="px-4 py-3 text-center">
                                @php $status = $ssw->keterangan ?? '-'; @endphp
                                <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ strtolower($status) == 'lulus' ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-300' : 'bg-red-100 text-red-800 dark:bg-red-950 dark:text-red-300' }}">
                                    {{ $status }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </x-common.component-card>
</div>