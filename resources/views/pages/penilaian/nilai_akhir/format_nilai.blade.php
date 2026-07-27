@extends('layouts.app')

@section('content')
    <x-common.page-breadcrumb pageTitle="Master Pengisian Nilai Akhir Raport" />

    <div class="space-y-6">
        {{-- Panduan Alur Kerja --}}
        <div class="bg-blue-50 dark:bg-blue-950/40 text-blue-800 dark:text-blue-300 p-5 rounded-xl text-sm leading-relaxed border border-blue-200 dark:border-blue-900 shadow-sm">
            <h4 class="font-bold text-base mb-2 flex items-center gap-1.5">💡 Alur Penggunaan Sistem Dokumen:</h4>
            <ul class="list-decimal list-inside space-y-1.5 text-gray-600 dark:text-gray-300">
                <li>Pilih target kelas di kolom unduhan, kemudian klik <strong class="text-blue-700 dark:text-blue-400">Download</strong> untuk mengamankan blanko.</li>
                <li>Lakukan pengisian/edit nilai siswa di komputer Anda sesuai dengan format instruksi kolom contoh.</li>
                <li>Simpan kembali file Excel dengan ekstensi standar <strong>(.xlsx atau .xls)</strong>. Hindari nama file dengan karakter aneh (seperti spasi ganda, tanda titik berlebih, atau tanda koma).</li>
                <li>Gunakan formulir sisi kanan untuk mengunggah dan menyinkronkan data langsung ke database raport.</li>
            </ul>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
            {{-- Panel Download Master --}}
            <x-common.component-card title="1. Unduh Blanko Kelas">
                <form action="{{ url('penilaian/download_format_na') }}" method="POST" class="space-y-4">
                    @csrf
                    <div class="space-y-2">
                        <label class="text-xs font-semibold text-gray-500 uppercase">Pilih Kelas</label>
                        <select class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-900" name="kelas" required>
                            <option value="">--- Pilih Kelas ---</option>
                            @foreach($kelas as $k)
                                <option value="{{ $k->id_kelas }}">{{ $k->nama_kelas }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="w-full rounded-lg bg-emerald-600 py-2.5 text-sm font-medium text-white hover:bg-emerald-700 transition-colors shadow-sm">
                        Unduh File Blanko
                    </button>
                </form>
            </x-common.component-card>

            {{-- Panel Upload Dokumen --}}
            <div class="lg:col-span-2">
                <x-common.component-card title="2. Unggah Konfigurasi & Berkas Excel">
                    <form action="{{ url('penilaian/save_upload_akhir') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="space-y-1">
                                <label class="text-xs font-medium text-gray-500">Tahun Akademik</label>
                                <select class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-900" name="id_ta" required>
                                    <option value="">--Pilih--</option>
                                    @foreach($tahun as $t)
                                        <option value="{{ $t->id_tahun }}">{{ $t->periode }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="space-y-1">
                                <label class="text-xs font-medium text-gray-500">Kategori Ujian</label>
                                <select class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-900" name="id_kategori_ujian">
                                    <option value="">--Pilih--</option>
                                    @foreach ($kategori_ujian as $k)
                                        <option value="{{ $k->id_kategori_ujian }}">{{ $k->keterangan_kategori }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="space-y-1">
                                <label class="text-xs font-medium text-gray-500">Satuan Waktu</label>
                                <select class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-900" 
                                        name="id_satuan_waktu" id="id_satuan_waktu" onchange="cekmapel('id_satuan_waktu','loadDataUpload')" required>
                                    <option value="">--Pilih--</option>
                                    <option value="Semester I">Semester I</option>
                                    <option value="Semester II">Semester II</option>
                                </select>
                            </div>

                            <div class="space-y-1">
                                <label class="text-xs font-medium text-gray-500">Tanggal Upload</label>
                                <input type="text" class="w-full rounded-lg bg-gray-100 border border-gray-300 px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-800 cursor-not-allowed" 
                                       value="{{ date('d-m-Y') }}" name="tanggal_upload" readonly>
                            </div>
                        </div>

                        {{-- Dynamic Field Load via AJAX --}}
                        <div id="loadDataUpload" class="mt-2"></div>

                        <div class="space-y-2 pt-2 border-t border-gray-100 dark:border-gray-800">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Pilih Berkas Excel Master</label>
                            <input type="file" class="w-full rounded-lg border border-gray-300 bg-white px-3 py-1.5 text-sm dark:border-gray-700 dark:bg-gray-900" name="file" required>
                            <p class="text-[11px] text-amber-600 font-medium">⚠️ Peringatan: Mohon pastikan kembali kebenaran Nomor Induk Siswa (NIS) sebelum mengunggah.</p>
                        </div>

                        <div class="pt-2">
                            <button type="submit" class="rounded-lg bg-blue-600 px-6 py-2.5 text-sm font-medium text-white hover:bg-blue-700 transition-colors shadow-sm">
                                Eksekusi Upload
                            </button>
                        </div>
                    </form>
                </x-common.component-card>
            </div>
        </div>
    </div>

    <script type="text/javascript">
        function cekmapel(id, target) {
            var key = $("#" + id).val();
            if(!key) return;
            $.ajax({
                url: "{{ url('penilaian/cek_mapel') }}",
                method: "GET",
                data: { id_satuan_waktu: key },
                cache: false,
                beforeSend: function () {
                    $("#" + target).html("<div class='text-xs text-gray-400 py-2 animate-pulse'>🔄 Mengambil daftar relasi mapel...</div>");
                },
                success: function (msg) {
                    $("#" + target).html(msg);
                }
            });
        }
    </script>
@endsection