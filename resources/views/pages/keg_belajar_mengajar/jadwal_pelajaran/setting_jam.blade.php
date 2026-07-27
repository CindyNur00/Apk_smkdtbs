@extends('layouts.app')

@section('content')
    {{-- Breadcrumb Halaman --}}
    <x-common.page-breadcrumb pageTitle="Setting Jam Belajar" />

    <div class="max-w-6xl mx-auto space-y-6">

        {{-- Komponen Flash Notification Sukses --}}
        @if (session('sukses'))
            <div class="flex items-center p-4 mb-4 text-sm text-emerald-800 border border-emerald-300 rounded-xl bg-emerald-50 dark:bg-gray-800 dark:text-emerald-400 dark:border-emerald-800 shadow-sm" role="alert">
                <svg class="flex-shrink-0 inline w-4 h-4 mr-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5Zm3.707 8.207-4 4a1 1 0 0 1-1.414 0l-2-2a1 1 0 0 1 1.414-1.414L9 10.586l3.293-3.293a1 1 0 0 1 1.414 1.414Z"/>
                </svg>
                <div>
                    <span class="font-bold">BERHASIL:</span> {{ session('sukses') }}
                </div>
            </div>
        @endif

        {{-- Komponen Flash Notification Gagal --}}
        @if (session('gagal'))
            <div class="flex items-center p-4 mb-4 text-sm text-red-800 border border-red-300 rounded-xl bg-red-50 dark:bg-gray-800 dark:text-red-400 dark:border-red-800 shadow-sm" role="alert">
                <svg class="flex-shrink-0 inline w-4 h-4 mr-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
                <div>
                    <span class="font-bold">GAGAL:</span> {{ session('gagal') }}
                </div>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
            
            {{-- KOLOM KIRI: FORM INPUT SETTING JAM BARU --}}
            <div class="lg:col-span-1">
                <x-common.component-card title="Input Jam Belajar">
                    {{-- Ditambahkan pt-4 agar form tidak terlalu menempel ke header card --}}
                    <form action="{{ url('jadwal/simpan_jam_belajar') }}" method="POST" class="space-y-4 pt-4">
                        @csrf
                        <input type="hidden" name="jam_ke" value="1">

                        <div class="space-y-1.5">
                            <label class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Jam Mulai</label>
                            <input type="time" class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white" name="jam_mulai" required>
                        </div>

                        <div class="space-y-1.5">
                            <label class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Jam Selesai</label>
                            <input type="time" class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white" name="jam_selesai" required>
                        </div>

                        <div class="space-y-1.5">
                            <label class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Status Keaktifan</label>
                            <select class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white select2" name="status" required>
                                <option value="">--- Pilih ---</option>
                                <option value="Aktif">Aktif</option>
                                <option value="Tidak Aktif">Tidak Aktif</option>
                            </select>
                        </div>

                        <div class="flex items-center justify-end gap-2 pt-4 border-t border-gray-100 dark:border-gray-800">
                            <button type="reset" class="rounded-lg bg-gray-100 text-gray-600 dark:bg-gray-800 dark:text-gray-400 px-4 py-2 text-xs font-medium hover:bg-gray-200 dark:hover:bg-gray-700 transition-colors">Reset</button>
                            <button type="submit" 
                                    class="rounded-lg px-4 py-2 text-xs font-medium shadow-sm transition-colors
                                        /* Mode Terang & Gelap: Paksa warna background biru dan teks putih bersih */
                                        !bg-blue-600 !text-white hover:!bg-blue-700 active:!bg-blue-800
                                        /* Penyesuaian khusus mode gelap */
                                        dark:!bg-blue-500 dark:hover:!bg-blue-600">
                                {{-- Teks dikunci dengan span !text-white --}}
                                <span class="!text-white font-semibold">Simpan</span>
                            </button>
                        </div>
                    </form>
                </x-common.component-card>
            </div>

            {{-- KOLOM KANAN: TABEL DATA SETTINGAN JAM BELAJAR --}}
            <div class="lg:col-span-2">
                <x-common.component-card title="Data Settingan Jam Belajar">
                    <div class="overflow-x-auto rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700 text-sm text-left" id="datatablefull">
                            <thead class="bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300 font-semibold text-center">
                                <tr>
                                    <th class="px-4 py-3 border-r border-gray-200 dark:border-gray-700 w-12">No</th>
                                    <th class="px-4 py-3 border-r border-gray-200 dark:border-gray-700">Jam Mulai</th>
                                    <th class="px-4 py-3 border-r border-gray-200 dark:border-gray-700">Jam Selesai</th>
                                    <th class="px-4 py-3 border-r border-gray-200 dark:border-gray-700 w-28">Status</th>
                                    <th class="px-4 py-3 w-20">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-700 bg-white dark:bg-gray-900 text-center text-gray-700 dark:text-gray-300">
                                @php $no = 0; @endphp
                                @foreach ($tampil_jam as $jm)
                                    @php $no++; @endphp
                                    <tr class="hover:bg-gray-50/80 dark:hover:bg-gray-800/40 transition-colors">
                                        <td class="px-4 py-3 border-r border-gray-200 dark:border-gray-700 font-medium bg-gray-50/30">{{ $no }}</td>
                                        <td class="px-4 py-3 border-r border-gray-200 dark:border-gray-700 font-mono text-gray-900 dark:text-white font-medium">{{ substr($jm->jam_mulai, 0, 5) }}</td>
                                        <td class="px-4 py-3 border-r border-gray-200 dark:border-gray-700 font-mono text-gray-900 dark:text-white font-medium">{{ substr($jm->jam_selesai, 0, 5) }}</td>
                                        <td class="px-4 py-3 border-r border-gray-200 dark:border-gray-700">
                                            @if($jm->status_jam == "Aktif")
                                                <span class="inline-flex items-center rounded-md bg-emerald-50 px-2.5 py-1 text-xs font-medium text-emerald-700 ring-1 ring-inset ring-emerald-600/20 dark:bg-emerald-900/30 dark:text-emerald-400">AKTIF</span>
                                            @else
                                                <span class="inline-flex items-center rounded-md bg-rose-50 px-2.5 py-1 text-xs font-medium text-rose-700 ring-1 ring-inset ring-rose-600/20 dark:bg-rose-900/30 dark:text-rose-400">TIDAK AKTIF</span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3 flex items-center justify-center">
                                            <button type="button" 
                                                    class="rounded p-1.5 text-blue-600 hover:bg-blue-50 dark:hover:bg-blue-950/50 transition-colors" 
                                                    onclick="toggleModal('modal-edit-{{ $jm->id_jam }}')"
                                                    {{ $status_btn ?? '' }}>
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                                                </svg>
                                            </button>
                                        </td>
                                    </tr>

                                    {{-- MODAL CONTAINER EDIT JAM --}}
                                    <div id="modal-edit-{{ $jm->id_jam }}" class="fixed inset-0 z-50 hidden overflow-y-auto bg-gray-900/50 backdrop-blur-sm items-center justify-center p-4">
                                        <div class="relative w-full max-w-md bg-white dark:bg-gray-800 rounded-xl shadow-xl border border-gray-200 dark:border-gray-700 transform transition-all text-left">
                                            
                                            <div class="flex items-center justify-between p-4 border-b border-gray-100 dark:border-gray-800">
                                                <h4 class="text-base font-bold text-gray-900 dark:text-white">Edit Settingan Jam Belajar</h4>
                                                <button type="button" class="text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700 p-1.5 rounded-lg" onclick="toggleModal('modal-edit-{{ $jm->id_jam }}')">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                                </button>
                                            </div>

                                            <form action="{{ url('jadwal/edit_jam_belajar') }}" method="POST" class="space-y-4 p-4 text-sm">
                                                @csrf
                                                <input type="hidden" name="id_jam" value="{{ $jm->id_jam }}">

                                                <div class="space-y-1.5">
                                                    <label class="font-semibold text-gray-500 dark:text-gray-400">Jam Mulai</label>
                                                    <input type="time" name="jam_mulai" value="{{ $jm->jam_mulai }}" class="w-full rounded-lg border border-gray-300 bg-gray-100 px-3 py-2 text-sm dark:border-gray-700 dark:bg-gray-900/50 text-gray-500" readonly />
                                                </div>

                                                <div class="space-y-1.5">
                                                    <label class="font-semibold text-gray-500 dark:text-gray-400">Jam Selesai</label>
                                                    <input type="time" name="jam_selesai" value="{{ $jm->jam_selesai }}" class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white" required />
                                                </div>

                                                <div class="space-y-1.5">
                                                    <label class="font-semibold text-gray-500 dark:text-gray-400">Status</label>
                                                    <select class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500 dark:border-gray-700 dark:bg-gray-900 dark:text-white select2" name="status_jam" required>
                                                        <option value="Aktif" {{ $jm->status_jam == "Aktif" ? 'selected' : '' }}>Aktif</option>
                                                        <option value="Tidak Aktif" {{ $jm->status_jam == "Tidak Aktif" ? 'selected' : '' }}>Tidak Aktif</option>
                                                    </select>
                                                </div>

                                                <div class="flex justify-end gap-2 pt-3 border-t border-gray-100 dark:border-gray-800">
                                                    <button type="button" class="rounded-lg bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-300 px-4 py-2 text-xs font-medium hover:bg-gray-200" onclick="toggleModal('modal-edit-{{ $jm->id_jam }}')">Batal</button>
                                                    <button type="submit" class="rounded-lg bg-emerald-600 text-white px-4 py-2 text-xs font-medium hover:bg-emerald-700">Simpan Perubahan</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                    {{-- Double increment $no++ bawaan lama di sini sudah dihapus agar penomoran berurutan normal --}}
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </x-common.component-card>
            </div>
        </div>
    </div>

    {{-- INTERFACES INTERAKSI JAVASCRIPT --}}
    <script type="text/javascript">
        var bb = "{{ url('siswa') }}/";

        function cekkelas(id, tampil) {
            var key = $("#" + id).val();
            
            $.ajax({
                url: bb + "pilihkelas", 
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    jml_kelas: key
                },
                cache: false,
                beforeSend: function () {
                    $("#" + tampil).html("<div class='flex items-center gap-1 text-xs text-gray-400'><svg class='animate-spin h-4 w-4' fill='none' viewBox='0 0 24 24'><circle class='opacity-25' cx='12' cy='12' r='10' stroke='currentColor' stroke-width='4'></circle><path class='opacity-75' fill='currentColor' d='M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z'></path></svg> memuat data...</div>");
                },
                success: function (msg) {
                    $("#" + tampil).html(msg);
                }
            });
        }

        function toggleModal(id) {
            const modal = document.getElementById(id);
            modal.classList.toggle('hidden');
            modal.classList.toggle('flex');
        }
    </script>
@endsection