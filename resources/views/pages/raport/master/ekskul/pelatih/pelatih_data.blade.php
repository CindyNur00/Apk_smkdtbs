@extends('layouts.app')

@section('content')
    {{-- Breadcrumb Halaman --}}
    <x-common.page-breadcrumb pageTitle="Data Pelatih Ekstrakurikuler" />

    <div class="max-w-7xl mx-auto space-y-6">

        {{-- Blok Notifikasi Status (Flash Message) --}}
        @if(session('sukses'))
            <div class="flex items-center gap-3 p-4 text-sm text-emerald-800 bg-emerald-50 dark:bg-emerald-950/30 dark:text-emerald-400 rounded-xl border border-emerald-200 dark:border-emerald-900/60 shadow-sm" role="alert">
                <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <div>
                    <span class="font-bold">BERHASIL!</span> {{ session('sukses') }}
                </div>
            </div>
        @elseif(session('gagal'))
            <div class="flex items-center gap-3 p-4 text-sm text-rose-800 bg-rose-50 dark:bg-rose-950/30 dark:text-rose-400 rounded-xl border border-rose-200 dark:border-rose-900/60 shadow-sm" role="alert">
                <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <div>
                    <span class="font-bold">GAGAL!</span> {{ session('gagal') }}
                </div>
            </div>
        @endif

        {{-- MAIN CARD --}}
        <x-common.component-card title="Data Pelatih Ekstrakurikuler">
            
            <div class="box-header with-border mb-4 flex justify-between items-center">
                <h3 class="box-title font-bold text-base text-gray-800 dark:text-gray-200">Data Pelatih Ekstrakurikuler</h3>
            </div>

            {{-- Form Filter Sekolah --}}
            <form action="" method="POST" class="form-horizontal p-4 bg-gray-50 dark:bg-gray-900/40 rounded-xl border border-gray-100 dark:border-gray-800/60 mb-6" enctype="multipart/form-data" onsubmit="return validateForm();">
                @csrf
                <div class="row" align="center">
                    <div class="form-group flex flex-wrap gap-4 items-center">
                        <div class="col-sm-1"></div>
                 
                        <div class="col-xs-12 col-sm-3">
                            <select class="form-control select2 w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 focus:ring-1 focus:ring-blue-500" name='id_sekolah' required>                            
                                <option value=''>---Sekolah---</option> 
                                @foreach($sekolah as $d)  
                                    <option value="{{ $d->id_sekolah }}" {{ (isset($id_sekolah_input) && $id_sekolah_input == $d->id_sekolah) ? 'selected' : '' }}>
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

            {{-- Penanganan Variabel Judul Sekolah --}}
            @php
                $ids = request('id_sekolah') ?? ($id_sekolah_input ?? null);
                $namasekolah = $ids ? DB::table('sekolah')->where('id_sekolah', $ids)->value('nama') : '-';
            @endphp
           
            <div class="text-center font-bold uppercase mb-4 text-gray-800 dark:text-gray-200">
                DATA PELATIH EKSTRAKULIKULER {{ strtoupper($namasekolah) }}
            </div>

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
                                    <th class="px-4 py-3">Username</th>
                                    <th class="px-4 py-3">Password</th>
                                    <th class="px-4 py-3 text-center">Status Pelatih</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-800 bg-white dark:bg-transparent">
                                @php $no = 0; @endphp
                                @foreach ($pelatih_ekskul as $ks) 
                                    @php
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
                                            <td class="px-4 py-3">{{ $dname[$ks->jenis_pelatih][$ks->id_pelatih_ekskul] ?? '-' }}</td>
                                            <td class="px-4 py-3">{{ $dpass[$ks->jenis_pelatih][$ks->id_pelatih_ekskul] ?? '-' }}</td>
                                        @else
                                            <td class="px-4 py-3">{{ $nama }}</td>
                                            <td class="px-4 py-3">{{ $jk }}</td>
                                            <td class="px-4 py-3">{{ $almt }}</td>
                                            <td class="px-4 py-3">{{ $telepon }}</td>
                                            <td class="px-4 py-3">{{ $ks->keahlian }}</td>
                                            <td class="px-4 py-3">{{ $ks->jenis_pelatih }}</td>
                                            <td class="px-4 py-3">{{ $dname[$ks->jenis_pelatih][$ks->id_pelatih_ekskul] ?? '-' }}</td>
                                            <td class="px-4 py-3">{{ $dpass[$ks->jenis_pelatih][$ks->id_pelatih_ekskul] ?? '-' }}</td>
                                        @endif
                                        
                                        <td class="px-4 py-3 text-center font-bold">
                                            @if($ks->status_pelatih == "on")
                                                <span class="text-emerald-600 dark:text-emerald-400 uppercase">{{ $ks->status_pelatih }}</span>
                                            @else
                                                <span class="text-rose-600 dark:text-rose-400 uppercase">{{ $ks->status_pelatih }}</span>
                                            @endif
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
@endsection