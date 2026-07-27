@extends('layouts.app')

@section('content')
    <x-common.page-breadcrumb pageTitle="Data Informasi Rekapitulasi Alumni" />

    <div class="w-full mx-auto space-y-6 px-2">
        
        {{-- PANEL FILTER PENCARIAN ALUMNI --}}
        <x-common.component-card title="Filter Parameter Pencarian Alumni">
            <form action="{{ route('santri.kelulusan_santri.data') }}" method="GET" class="pt-2">
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4 items-end">
                    
                    {{-- Dropdown Tahun Keluar --}}
                    <div>
                        <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Tahun Keluar / Kelulusan</label>
                        <select name="id_tahun" class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm select2">
                            <option value="">- Pilih Tahun Keluar -</option>
                            <option value="2008/2009" @selected(request('id_tahun') == '2008/2009')>2008/2009</option>
                            <option value="2009/2010" @selected(request('id_tahun') == '2009/2010')>2009/2010</option>
                            @foreach($ta as $thn)
                                <option value="{{ $thn->id_tahun }}" @selected(request('id_tahun', $taktif->id_tahun ?? null) == $thn->id_tahun)>
                                    {{ $thn->periode }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Dropdown Pilihan Sekolah --}}
                    <div>
                        <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Asal Unit Sekolah</label>
                        <select name="id_sekolah" class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm select2">
                            <option value="">- Pilih Sekolah -</option>
                            @foreach($sekolah as $skl)
                                <option value="{{ $skl->id_sekolah }}" @selected(request('id_sekolah') == $skl->id_sekolah)>
                                    {{ $skl->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Tombol Aksi --}}
                    <div class="sm:col-span-2 md:col-span-1">
                        <button type="submit" class="w-full inline-flex items-center justify-center gap-2 rounded-lg bg-blue-600 hover:bg-blue-700 px-5 py-2 text-sm font-semibold text-white transition-colors h-[38px] shadow-sm">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                            Tampilkan Data
                        </button>
                    </div>

                </div>
            </form>
        </x-common.component-card>

        {{-- MATRIKS TABEL UTAMA REKAP ALUMNI --}}
        @if(request()->has('id_tahun') || request()->has('id_sekolah'))
            <x-common.component-card title="Lembar Data Alumni">
                <div class="text-center py-4 border-b border-gray-100 dark:border-gray-800 space-y-1 mb-4">
                    <h3 class="text-sm font-extrabold tracking-wide uppercase text-gray-800 dark:text-white">
                        DATA ALUMNI {{ $namasekolah ?? 'SELURUH UNIT' }}
                    </h3>
                    <p class="text-xs font-bold text-gray-500">
                        ANGKATAN KE - {{ $angkatan ?? '-' }} | TAHUN AKADEMIK KELUAR: {{ $period_title ?? '-' }}
                    </p>
                </div>

                <div class="overflow-x-auto w-full pt-2">
                    <table class="w-full text-sm text-left text-gray-500 border border-gray-200 dark:border-gray-800 rounded-lg overflow-hidden" id="datatableall">
                        <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-800 dark:text-gray-300 border-b border-gray-200">
                            <tr>
                                <th scope="col" class="px-3 py-3 text-center">No.</th>
                                <th scope="col" class="px-4 py-3">NIA</th>
                                <th scope="col" class="px-4 py-3">NIS</th>
                                <th scope="col" class="px-6 py-3">Nama Lengkap</th>
                                <th scope="col" class="px-3 py-3 text-center">JK</th>
                                <th scope="col" class="px-4 py-3">Tempat, Tgl Lahir</th>
                                <th scope="col" class="px-3 py-3 text-center">Status</th>
                                <th scope="col" class="px-4 py-3 text-center">Kelas Terakhir</th>
                                <th scope="col" class="px-4 py-3 text-center">Prodi Terakhir</th>
                                <th scope="col" class="px-6 py-3 max-w-[250px]">Alamat Lengkap</th>
                                <th scope="col" class="px-4 py-3">No. Telp</th>
                                <th scope="col" class="px-4 py-3 text-center">Foto</th>
                                <th scope="col" class="px-4 py-3 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-800 text-xs">
                            @forelse ($tampilsiswa as $r)
                                <tr class="bg-white hover:bg-gray-50 dark:bg-gray-900 transition-colors">
                                    <td class="px-3 py-3 text-center font-medium text-gray-900 dark:text-white">{{ $loop->iteration }}</td>
                                    <td class="px-4 py-3 font-mono text-gray-600 dark:text-gray-400 font-bold">{{ $r->nia ?? '-' }}</td>
                                    <td class="px-4 py-3 font-mono text-xs">{{ $r->nis }}</td>
                                    <td class="px-6 py-3 font-bold text-gray-800 dark:text-gray-200 uppercase">{{ $r->nama_lengkap }}</td>
                                    <td class="px-3 py-3 text-center font-semibold">{{ $r->jk }}</td>
                                    <td class="px-4 py-3 leading-relaxed">
                                        {{ $r->tempat_lahir }}, <span class="text-gray-400">{{ \Carbon\Carbon::parse($r->tanggal_lahir)->translatedFormat('d F Y') }}</span>
                                    </td>
                                    <td class="px-3 py-3 text-center">
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-amber-50 text-amber-800 border border-amber-200 uppercase">
                                            {{ $r->status_aktif }}
                                        </span>
                                    </td>
                                    
                                    {{-- Kolom Relasi Rombel Kelas Terakhir --}}
                                    <td class="px-4 py-3 text-center font-medium">
                                        @if($r->nama_kelas)
                                            <span class="px-1.5 py-0.5 bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300 rounded font-mono">
                                                {{ $r->nama_kelas }} @if($r->keterangan_kelas) ({{ $r->keterangan_kelas }}) @endif
                                            </span>
                                        @else
                                            <span class="text-gray-300">-</span>
                                        @endif
                                    </td>

                                    {{-- Kolom Prodi Terakhir --}}
                                    <td class="px-4 py-3 text-center font-semibold text-blue-700 dark:text-blue-400">
                                        {{ $r->nama_prodi ?? $r->id_prodi }}
                                    </td>

                                    {{-- Gabungan Alamat Lengkap GeoJSON String Builder --}}
                                    <td class="px-6 py-3 max-w-[250px] leading-relaxed text-gray-600 dark:text-gray-400">
                                        {{ $r->jalan }} RT/RW : {{ $r->rt }}/{{ $r->rw }}, 
                                        Ds./Kel: <span class="font-medium text-gray-700 dark:text-gray-300">{{ $r->nama_kelurahan }}</span>, 
                                        Kec: {{ $r->nama_kecamatan }}, {{ $r->nama_kabupaten }}, 
                                        Prov: {{ $r->nama_provinsi }} - {{ $r->kodepos }}
                                    </td>

                                    {{-- Kolom Telepon --}}
                                    <td class="px-4 py-3 font-mono">
                                        {{ $r->telepon ? '+'.$r->telepon : '-' }}
                                    </td>

                                    {{-- Kolom Preview Foto Siswa --}}
                                    <td class="px-4 py-3 text-center">
                                        @if($r->foto)
                                            <img src="{{ asset('assets/gambar_siswa/siswa_sma/' . $r->foto) }}" class="w-10 h-12 object-cover rounded shadow-sm border mx-auto bg-gray-100" alt="Foto">
                                        @else
                                            <div class="w-10 h-12 rounded border border-dashed border-gray-300 flex items-center justify-center text-[9px] text-gray-400 bg-gray-50 mx-auto">No Pic</div>
                                        @endif
                                    </td>

                                    {{-- Tombol Detail Aksi --}}
                                    <td class="px-4 py-3 text-center">
                                        <a href="{{ route('alumni.show', $r->id_siswa) }}" class="inline-flex items-center justify-center p-1.5 text-blue-600 hover:text-white bg-blue-50 hover:bg-blue-600 rounded-lg transition-all" title="Buka Detail Profil Alumni">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr class="bg-white dark:bg-gray-900">
                                    <td colspan="13" class="px-6 py-10 text-center text-sm text-gray-400 italic">
                                        Tidak ditemukan rekapitulasi data alumni untuk parameter filter di atas.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </x-common.component-card>
        @endif
    </div>
@endsection

@push('scripts')
<script type="text/javascript">
    $(document).ready(function() {
        if ($('#datatableall').length) {
            $('#datatableall').DataTable({
                "lengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
                "autoWidth": false,
                "language": {
                    "search": "Cari Alumni:",
                    "lengthMenu": "Tampilkan _MENU_ baris data"
                }
            });
        }
    });
</script>
@endpush