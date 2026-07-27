@extends('layouts.app')
@section('content')
<x-common.page-breadcrumb pageTitle="Data Rombongan Belajar" />

<div class="w-full mx-auto space-y-6 px-2">
    <x-common.component-card title="Filter Rombongan Belajar">
        <form action="{{ route('santri.rombongan_belajar.data') }}" method="POST" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block mb-1.5 text-xs font-bold text-gray-700">Tahun Akademik</label>
                    <select name="idta" id="idta" class="w-full rounded-lg border border-gray-300 p-2 text-sm select2" onchange="cek_ta('idta', 'loadData1')" required>
                        <option value="">--Pilih Tahun Akademik--</option>
                        @foreach ($tampilta as $pr)
                            <option value="{{ $pr->id_tahun }}">{{ $pr->tahun1 }}/{{ $pr->tahun2 }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div id="loadData1" class="my-3"></div>
            <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-red-700">Cari</button>
        </form>
    </x-common.component-card>

    <x-common.component-card title="Daftar Rombongan Belajar">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left border" id="datatablefull">
                <thead>
                    <tr class="bg-gray-50">
                        <th class="p-3">No.</th>
                        <th class="p-3">NIS</th>
                        <th class="p-3">Nama</th>
                        <th class="p-3">Jenis Kelamin</th>
                        <th class="p-3">Usia</th>
                        <th class="p-3">Kelas</th>
                        <th class="p-3">TA</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($tampilrombel as $r)
                    <tr>
                        <td class="p-3">{{ $loop->iteration }}</td>
                        <td class="p-3">{{ $r->nis }}</td>
                        <td class="p-3">{{ strtoupper($r->nama_lengkap) }}</td>
                        <td class="p-3">{{ $r->jk }}</td>
                        <td class="p-3">{{ \Carbon\Carbon::parse($r->tanggal_lahir)->age }} Tahun</td>
                        <td class="p-3">{{ $r->nama_kelas }}</td>
                        <td class="p-3">{{ $r->tahun1 }}/{{ $r->tahun2 }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </x-common.component-card>
</div>
@endsection

@push('scripts')
<script>
    function cek_ta(id, tampil) {
        let key = $("#" + id).val();
        $.ajax({
            url: "{{ route('santri.pilihkelas') }}",
            data: { idta: key },
            beforeSend: () => { $("#" + tampil).html("<i class='fa fa-cog fa-spin'></i> Memuat data..."); },
            success: (msg) => { $("#" + tampil).html(msg); }
        });
    }
</script>
@endpush