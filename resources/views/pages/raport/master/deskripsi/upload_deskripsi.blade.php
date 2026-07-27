@extends('layouts.app')

@section('content')
<script type="text/javascript">
    var bb = "{{ url('raport') }}/";
    function cekmapel(id, tampil) {
        var key = $("#" + id).val();
        var ajx = $.ajax({
            url: bb + "cek_mapel",
            data: "id_satuan_waktu=" + key,
            cache: false,
            beforeSend: function (msg) {
                $("#" + tampil).html("<div class='flex items-center gap-2 py-2 text-sm text-gray-500'><svg class='animate-spin h-4 w-4 text-blue-600' fill='none' viewBox='0 0 24 24'><circle class='opacity-25' cx='12' cy='12' r='10' stroke='currentColor' stroke-width='4'></circle><path class='opacity-75' fill='currentColor' d='M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z'></path></svg><span>Memuat data...</span></div>");
            },
            success: function (msg) {
                $("#" + tampil).html(msg);
            }
        });
    }
</script>

<div class="max-w-7xl mx-auto space-y-6">
    {{-- Notifikasi Sukses / Gagal --}}
    @if(session('sukses'))
        <div class="flex items-center gap-3 p-4 text-sm text-emerald-800 bg-emerald-50 dark:bg-emerald-950/30 dark:text-emerald-400 rounded-xl border border-emerald-200 dark:border-emerald-900/60 shadow-sm" role="alert">
            <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <div><span class="font-bold">Berhasil!</span> {{ session('sukses') }}</div>
        </div>
    @elseif(session('gagal'))
        <div class="flex items-center gap-3 p-4 text-sm text-rose-800 bg-rose-50 dark:bg-rose-950/30 dark:text-rose-400 rounded-xl border border-rose-200 dark:border-rose-900/60 shadow-sm" role="alert">
            <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <div><span class="font-bold">Gagal!</span> {{ session('gagal') }}</div>
        </div>
    @endif

    {{-- 1. KOTAK DOWNLOAD MASTER FORMAT --}}
    <div class="bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-800 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-800 flex justify-between items-center bg-gray-50 dark:bg-gray-800/50">
            <h3 class="font-bold text-gray-800 dark:text-gray-200 text-sm">Download Master Pengisian Deskripsi (Untuk Ke Raport)</h3>
        </div>

        {{-- Navigasi Tab --}}
        <div class="border-b border-gray-200 dark:border-gray-800 px-6 pt-3">
            <ul class="flex flex-wrap -mb-px text-sm font-medium text-center text-gray-500 dark:text-gray-400">
                <li class="me-2">
                    <a href="{{ url('raport/master/deskripsi/deskripsi_mapel') }}" class="inline-block p-3 border-b-2 border-transparent rounded-t-lg hover:text-gray-600 dark:hover:text-gray-300 transition-colors">Input</a>
                </li>
                <li class="me-2">
                    <a href="{{ url('raport/master/deskripsi/upload_deskripsi') }}" class="inline-block p-3 text-blue-600 border-b-2 border-blue-600 rounded-t-lg font-bold dark:text-blue-500 dark:border-blue-500">Upload</a>
                </li>
            </ul>
        </div>

        <div class="p-6 space-y-4">
            <div class="text-xs text-gray-600 dark:text-gray-400 space-y-1 bg-gray-50 dark:bg-gray-800/40 p-4 rounded-lg border border-gray-100 dark:border-gray-800">
                <p><b>1. Download Blanko Format Deskripsi (Pilih Kelas kemudian Klik Tombol "Download" Untuk Mendownload Blanko).</b></p>
                <p><b>2. Edit dan Isi Blanko Sesuai Dengan Contoh Yang Telah di Berikan.</b></p>
                <p><b>3. Save As kembali Blanko Yang Sudah Diisi dengan format Excel Workbook / Excel 97-2003 tanpa karakter khusus (titik, koma, dsb).</b></p>
                <p><b>4. Pilih Tahun Akademik, Kategori Ujian, Satuan Waktu, lalu Pilih File dan Klik Upload.</b></p>
            </div>

            <form action="{{ url('raport/master/deskripsi/download_format_deskripsi') }}" method="post" enctype="multipart/form-data">
                @csrf
                <div class="flex items-end gap-4 max-w-xl">
                    <div class="w-full sm:w-72">
                        <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Pilih Kelas</label>
                        <select class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100" name="kelas" required>
                            <option value="">--- Pilih Kelas ---</option>
                            @foreach($kelas as $k)
                                <option value="{{ $k->id_kelas }}">{{ $k->nama_kelas }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <button value="simpan" type="submit" class="rounded-lg bg-cyan-600 hover:bg-cyan-700 px-5 py-2 text-sm font-semibold text-white transition-colors shadow-sm">
                            Download
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- 2. KOTAK UPLOAD DESKRIPSI --}}
    <div class="bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-800 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-800 bg-gray-50 dark:bg-gray-800/50">
            <h3 class="font-bold text-gray-800 dark:text-gray-200 text-sm">Upload Deskripsi</h3>
        </div>
        <div class="p-6">
            <form action="{{ url('raport/save_upload_deskripsi') }}" method="post" enctype="multipart/form-data" class="space-y-4 max-w-3xl">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 items-center">
                    <label class="text-xs font-bold text-gray-700 dark:text-gray-300">Tahun Akademik</label>
                    <div class="sm:col-span-2">
                        <select class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100" name="id_ta" required>
                            <option value="">-- Pilih Tahun Akademik --</option>
                            @foreach($thn_akademik as $t)
                                <option value="{{ $t->id_tahun }}">{{ $t->periode }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 items-center">
                    <label class="text-xs font-bold text-gray-700 dark:text-gray-300">Kategori Ujian</label>
                    <div class="sm:col-span-2">
                        <select class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100" name="id_kategori_ujian" id="id_kategori_ujian">
                            <option value="">-- Pilih Kategori --</option>
                            @foreach ($kategori_ujian as $kat)
                                <option value="{{ $kat->id_kategori_ujian }}" {{ ($id_kat_ujian ?? '') == $kat->id_kategori_ujian ? 'selected' : '' }}>{{ $kat->keterangan_kategori }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 items-center">
                    <label class="text-xs font-bold text-gray-700 dark:text-gray-300">Satuan Waktu</label>
                    <div class="sm:col-span-2">
                        <select class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100" name="id_satuan_waktu" id="id_satuan_waktu" onchange="cekmapel('id_satuan_waktu','loadData1');" required>
                            <option value=''>-- Pilih Satuan Waktu --</option>
                            <option value='Semester I'>Semester I</option>
                            <option value='Semester II'>Semester II</option>
                        </select>
                    </div>
                </div>

                <div id="loadData1"></div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 items-center">
                    <label class="text-xs font-bold text-gray-700 dark:text-gray-300">Tanggal Upload</label>
                    <div class="sm:col-span-2">
                        <input type="text" class="w-full rounded-lg border border-gray-300 bg-gray-50 px-3 py-2 text-sm text-gray-500 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-400" value="{{ date('Y-m-d') }}" name="tanggal_upload" readonly>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 items-center">
                    <label class="text-xs font-bold text-gray-700 dark:text-gray-300">Upload Berkas Excel</label>
                    <div class="sm:col-span-2">
                        <input type="file" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 dark:file:bg-gray-800 dark:file:text-gray-300" name="file" required>
                    </div>
                </div>

                <div class="pt-4 border-t border-gray-100 dark:border-gray-800 flex items-center gap-3">
                    <button value="simpan" type="submit" class="rounded-lg bg-emerald-600 hover:bg-emerald-700 px-5 py-2 text-sm font-semibold text-white transition-colors shadow-sm">Upload</button>
                    <button value="reset" type="reset" class="rounded-lg bg-gray-100 hover:bg-gray-200 text-gray-700 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700/80 px-5 py-2 text-sm font-semibold transition-colors">Reset</button>
                </div>
            </form>
        </div>
    </div>

    {{-- 3. KOTAK TABEL NILAI DESKRIPSI --}}
    <div class="bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-800 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-800 bg-gray-50 dark:bg-gray-800/50">
            <h3 class="font-bold text-gray-800 dark:text-gray-200 text-sm">NILAI DESKRIPSI</h3>
        </div>
        <div class="p-6 space-y-6">
            <form action="{{ url('raport/master/deskripsi/upload_deskripsi') }}" method="post" onsubmit="return validateForm();">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-4 gap-4 items-end">
                    <div>
                        <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Kelas</label>
                        <select class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100" name='kelas' required>
                            <option value=''>--- Pilih Kelas ---</option>
                            @foreach($kelas as $k)
                                <option value='{{ $k->id_kelas }}' {{ (isset($id_kelas) && $id_kelas == $k->id_kelas) ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Tahun Akademik</label>
                        <select class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100" name='thn' required>
                            <option value=''>--- Pilih Tahun ---</option>
                            @foreach($thn_akademik as $t)
                                <option value='{{ $t->id_tahun }}' {{ (isset($thn) && $thn == $t->id_tahun) ? 'selected' : '' }}>{{ $t->periode }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Semester</label>
                        <select class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100" name='smt' required>
                            <option value="">--- Pilih Semester ---</option>
                            @foreach($semester as $s)
                                <option value='{{ $s->id_satuan_waktu }}' {{ (isset($smt) && $smt == $s->id_satuan_waktu) ? 'selected' : '' }}>{{ $s->nama_satuan }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <button type="submit" name="submit" class="w-full sm:w-auto rounded-lg bg-blue-600 hover:bg-blue-700 px-5 py-2 text-sm font-semibold text-white transition-colors shadow-sm">Tampilkan</button>
                    </div>
                </div>
            </form>

            <div class="overflow-x-auto rounded-xl border border-gray-200 dark:border-gray-800 shadow-sm">
                <table class="w-full text-left border-collapse text-xs text-gray-600 dark:text-gray-400 min-w-max" id="datatablefull">
                    <thead class="bg-gray-50 dark:bg-gray-900 text-gray-700 dark:text-gray-300 font-bold border-b border-gray-200 dark:border-gray-800 text-center">
                        <tr>
                            <th class="px-4 py-3 w-14">NO</th>
                            <th class="px-4 py-3 w-32">NIS</th>
                            <th class="px-6 py-3 text-left">NAMA SISWA</th>
                            <th class="px-4 py-3 w-36">KELAS</th>
                            <th class="px-4 py-3 w-40">MAPEL</th>
                            <th class="px-6 py-3 text-left">PENGETAHUAN</th>
                            <th class="px-6 py-3 text-left">KETERAMPILAN</th>
                            <th class="px-6 py-3 text-left">SIKAP</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-800 font-medium">
                        @php $no = 1; @endphp
                        @if(isset($dt_deskripsi) && count($dt_deskripsi) > 0)
                            @foreach ($dt_deskripsi as $d)
                            <tr class="hover:bg-gray-50/60 dark:hover:bg-gray-800/40 transition-colors">
                                <td class="px-4 py-3 text-center text-gray-400 font-mono">{{ $no++ }}</td>
                                <td class="px-4 py-3 text-center font-mono text-gray-700 dark:text-gray-300">{{ $d->nis }}</td>
                                <td class="px-6 py-3 font-bold text-gray-900 dark:text-white text-left">{{ $d->nama_lengkap }}</td>
                                <td class="px-4 py-3 text-center">{{ function_exists('all') ? all("kelas", "id_kelas", $id_kelas ?? null, "nama_kelas") : '-' }}</td>
                                <td class="px-4 py-3 text-center">{{ function_exists('all') ? all("mata_pelajaran", "id_mapel", $d->id_mapel, "nama_mapel") : '-' }}</td>
                                <td class="px-6 py-3 text-left text-gray-700 dark:text-gray-300">{{ $d->deskripsi_pengetahuan }}</td>
                                <td class="px-6 py-3 text-left text-gray-700 dark:text-gray-300">{{ $d->deskripsi_keterampilan }}</td>
                                <td class="px-6 py-3 text-left text-gray-700 dark:text-gray-300">{{ $d->deskripsi_sikap }}</td>
                            </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="8" class="text-center py-6 text-gray-400">Belum ada data atau silakan lakukan pencarian terlebih dahulu.</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection