@extends('layouts.app')

@section('content')
    {{-- Breadcrumb Halaman --}}
    <x-common.page-breadcrumb pageTitle="Edit Kelompok Ekstrakurikuler" />

    <div class="max-w-7xl mx-auto space-y-6">

        {{-- Blok Notifikasi Status (Flash Message) --}}
        @if(session('sukses'))
            <div class="alert alert-success alert-dismissible bg-emerald-50 text-emerald-800 p-4 rounded-xl border border-emerald-200 mb-4" role="alert">
                <button type="button" class="close float-right" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h6><i class="icon fa fa-check"></i><b>BERHASIL</b></h6>
                {{ session('sukses') }}
            </div>
        @elseif(session('gagal'))
            <div class="alert alert-info alert-dismissible bg-rose-50 text-rose-800 p-4 rounded-xl border border-rose-200 mb-4" role="alert">
                <button type="button" class="close float-right" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h6><i class="icon fa fa-check"></i>GAGAL</h6>
                {{ session('gagal') }}
            </div>
        @endif

        {{-- MAIN CARD --}}
        <x-common.component-card title="Edit Data Pelatih Ekstrakulikuler">
            
            <div class="box-header with-border mb-4">
                <h3 class="box-title"><b>Edit Data Pelatih Ekstrakulikuler</b></h3>
            </div>

            {{-- Form Filter Pencarian / Tampilkan --}}
            <form action="" method="POST" class="form-horizontal p-4 bg-gray-50 dark:bg-gray-900/40 rounded-xl border border-gray-100 dark:border-gray-800/60 mb-6" enctype="multipart/form-data" onsubmit="return validateForm();">
                @csrf
                <div class="row" align="center">
                    <div class="form-group flex flex-wrap gap-4 items-center">
                        <div class="col-sm-1"></div>
                 
                        <div class="col-xs-12 col-sm-3">
                            <select class="form-control select2 w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100" name="id_sekolah" required>            
                                <option value="">---Sekolah---</option> 
                                @foreach($sekolah as $d)  
                                    <option value="{{ $d->id_sekolah }}" {{ request('id_sekolah') == $d->id_sekolah ? 'selected' : '' }}>
                                        {{ $d->nama }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-xs-12 col-sm-2">
                            <button type="submit" name="submit" class="btn btn-primary rounded-lg bg-blue-600 hover:bg-blue-700 px-5 py-2 text-sm font-semibold text-white transition-colors shadow-sm">Tampilkan</button>
                        </div>
                    </div>
                </div>
            </form>
            <br>

            {{-- Logika Penangkapan Request Input via Laravel --}}
            @php
                $ids = request('id_sekolah');
                // Catatan: Fungsi all() kustom dapat diganti dengan Eloquent / Query Builder standar Laravel jika diperlukan
                $namasekolah = $ids ? DB::table('sekolah')->where('id_sekolah', $ids)->value('nama') : '-';
            @endphp
           
            <center class="mb-4"><b>DATA PELATIH EKSTRAKULIKULER {{ strtoupper($namasekolah) }}</b></center>

            <div class="box-body">
                <div class="box">
                    <div class="box-body table-responsive no-padding overflow-x-auto rounded-xl border border-gray-200 dark:border-gray-800">
                        <table class="table table-bordered table-hover w-full border-collapse text-left text-sm text-gray-500 dark:text-gray-400" rules="all" id="datatablefull">
                            <thead class="bg-gray-50 dark:bg-gray-900 text-xs font-bold text-gray-700 dark:text-gray-300 uppercase tracking-wider border-b border-gray-200 dark:border-gray-800">
                                <tr>
                                    <th class="px-4 py-3 text-center">No</th>
                                    <th class="px-4 py-3">Nama Pelatih</th>
                                    <th class="px-4 py-3">Jenis Kelamin</th>
                                    <th class="px-4 py-3">Alamat</th>
                                    <th class="px-4 py-3">No. Telepon</th>
                                    <th class="px-4 py-3">Keahlian</th>
                                    <th class="px-4 py-3">Jenis Pelatih</th>
                                    <th class="px-4 py-3 text-center">Status Pelatih</th>
                                    <th class="px-4 py-3 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-800 bg-white dark:bg-transparent">
                                @php $no = 0; @endphp
                                @foreach ($pelatih_ekskul as $ks) 
                                    @php
                                        // Mengambil data pendukung pegawai jika internal
                                        $pegawai_data = DB::table('pegawai')->where('nrp', $ks->nrp)->first();
                                        $nama = $pegawai_data->nama ?? '-';
                                        $jk = $pegawai_data->jk ?? '-';
                                        $telepon = $pegawai_data->tlp ?? '-';
                                        $almt = $pegawai_data->alamat ?? '-';
                                        $no++;
                                    @endphp
                                    <tr class="hover:bg-gray-50/80 dark:hover:bg-gray-800/40 transition-colors">
                                        <td class="px-4 py-3 text-center font-medium text-gray-900 dark:text-white">{{ $no }}</td>
                                        
                                        @if($ks->jenis_pelatih == "Eksternal")
                                            <td class="px-4 py-3">{{ $ks->nama_pelatih }}</td>
                                            <td class="px-4 py-3">{{ $ks->jk }}</td>
                                            <td class="px-4 py-3">{{ $ks->alamat_pelatih }}</td>
                                            <td class="px-4 py-3">{{ $ks->no_telepon_pelatih }}</td>
                                            <td class="px-4 py-3">{{ $ks->keahlian }}</td>
                                            <td class="px-4 py-3">{{ $ks->jenis_pelatih }}</td>
                                        @else
                                            <td class="px-4 py-3">{{ $nama }}</td>
                                            <td class="px-4 py-3">{{ $jk }}</td>
                                            <td class="px-4 py-3">{{ $almt }}</td>
                                            <td class="px-4 py-3">{{ $telepon }}</td>
                                            <td class="px-4 py-3">{{ $ks->keahlian }}</td>
                                            <td class="px-4 py-3">{{ $ks->jenis_pelatih }}</td>
                                        @endif
                                        
                                        <td class="px-4 py-3 text-center">
                                            @if($ks->status_pelatih == "on")
                                                <span class="badge bg-green-500 text-white px-2 py-1 rounded text-xs">ON</span>
                                            @else
                                                <span class="badge bg-red-500 text-white px-2 py-1 rounded text-xs">OFF</span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3 text-center">
                                            <button type="button" class="btn btn-xs btn-primary bg-blue-600 text-white px-3 py-1 rounded shadow-sm hover:bg-blue-700 relative z-10" data-toggle="modal" data-target="#modal_edit{{ $ks->id_pelatih_ekskul }}"> 
												<i class='fa fa-pencil-square-o mr-1'></i> Edit 
											</button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </x-common.component-card>
    </div>

   {{-- Modal Edit Loop --}}
    @foreach($pelatih_ekskul as $i)
        @php
            $id_pelatih_ekskul = $i->id_pelatih_ekskul;
            $nama_pelatih = $i->nama_pelatih;
            $alamat_pelatih = $i->alamat_pelatih;
            $jk = $i->jk; 
            $no_telepon_pelatih = $i->no_telepon_pelatih; 
            $keahlian = $i->keahlian; 
            $jenis_pelatih = $i->jenis_pelatih;   
            $nm_pelatih = DB::table('pegawai')->where('nrp', $i->nrp)->value('nama');
        @endphp

        {{-- Gunakan kelas Tailwind untuk memastikan modal tersembunyi secara default --}}
        <div id="modal_edit{{ $id_pelatih_ekskul }}" class="modal-box-wrapper fixed inset-0 z-50 hidden items-center justify-center bg-black/50 overflow-y-auto">
            <div class="modal-dialog relative w-full max-w-lg mx-auto p-4">
                <div class="modal-content bg-white dark:bg-gray-900 rounded-xl p-6 shadow-2xl border border-gray-200 dark:border-gray-800">
                    <div class="modal-header flex justify-between items-center border-b border-gray-200 dark:border-gray-800 pb-3 mb-4">
                        <h4 class="box-title font-bold text-lg text-gray-800 dark:text-gray-200">Edit Pelatih Ekstrakulikuler</h4>
                        <button type="button" class="close-modal text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 text-xl font-bold" data-id="{{ $id_pelatih_ekskul }}">&times;</button>
                    </div>

                    <form class="form-horizontal space-y-4" action="{{ route('raport.master.ekskul.pelatih.pelatih_edit') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group">
                            <label class="block text-xs font-bold text-gray-700 dark:text-gray-300 mb-1">Jenis Pelatih</label>
                            <div>
                                <input type="text" class="form-control rounded-lg border px-3 py-2 text-sm w-full bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300" value="{{ $jenis_pelatih }}" name="jenis_pelatih" readonly>
                                <input type="hidden" value="{{ $id_pelatih_ekskul }}" name="id_pelatih_ekskul">
                            </div>
                        </div>

                        @if($jenis_pelatih == "Eksternal")
                            <div class="form-group">
                                <label class="block text-xs font-bold text-gray-700 dark:text-gray-300 mb-1">Nama Pelatih</label>
                                <div>
                                    <input type="text" class="form-control rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 px-3 py-2 text-sm w-full" value="{{ $nama_pelatih }}" name="nama_pelatih">    
                                </div>
                            </div> 
                            <div class="form-group">
                                <label class="block text-xs font-bold text-gray-700 dark:text-gray-300 mb-1">Jenis Kelamin</label>
                                <div>
                                    <select class="form-control select2 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 px-3 py-2 text-sm w-full" name="jk" required>
                                        <option value="">---Pilih---</option>
                                        <option value="Laki-laki" {{ $i->jk == "Laki-laki" ? 'selected' : '' }}>Laki-laki</option>
                                        <option value="Perempuan" {{ $i->jk == "Perempuan" ? 'selected' : '' }}>Perempuan</option>
                                    </select>
                                </div>
                            </div>
                        @else
                            <div class="form-group">
                                <label class="block text-xs font-bold text-gray-700 dark:text-gray-300 mb-1">Nama Pelatih</label>
                                <div>
                                    <input type="text" class="form-control rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 px-3 py-2 text-sm w-full" value="{{ $nm_pelatih }}" name="nama_pelatih">  
                                </div>
                            </div> 
                        @endif

                        <div class="form-group">
                            <label class="block text-xs font-bold text-gray-700 dark:text-gray-300 mb-1">Keahlian</label>
                            <div>
                                <textarea name="keahlian" class="form-control rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 px-3 py-2 text-sm w-full">{{ $i->keahlian }}</textarea>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="block text-xs font-bold text-gray-700 dark:text-gray-300 mb-1">Status</label>
                            <div>
                                <select class="form-control select2 rounded-lg border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 px-3 py-2 text-sm w-full" name="status_pelatih" required>
                                    <option value="">---Pilih---</option>
                                    <option value="on" {{ $i->status_pelatih == "on" ? 'selected' : '' }}>on</option>
                                    <option value="off" {{ $i->status_pelatih == "off" ? 'selected' : '' }}>off</option>
                                </select>
                            </div>
                        </div>

                        <div class="box-footer pt-4 flex gap-3 border-t border-gray-200 dark:border-gray-800">
                            <button type="reset" class="btn btn-danger rounded-lg bg-rose-600 hover:bg-rose-700 text-white px-4 py-2 text-sm font-semibold">Reset</button>
                            <button type="submit" class="btn btn-info rounded-lg bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 text-sm font-semibold" onclick="return confirm('Apakah Anda Yakin Akan Mengubah Data Ini ?')">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endforeach

    {{-- Script JavaScript Sederhana untuk Mengaktifkan Modal & Tombol Edit --}}
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            // Ketika tombol Edit diklik, tampilkan modal yang sesuai
            $('[data-target^="#modal_edit"]').on('click', function() {
                var targetModal = $(this).attr('data-target');
                $(targetModal).removeClass('hidden').addClass('flex');
            });

            // Ketika tombol close (X) diklik, sembunyikan modal
            $('.close-modal').on('click', function() {
                var id = $(this).attr('data-id');
                $('#modal_edit' + id).removeClass('flex').addClass('hidden');
            });
        });
    </script>
@endsection