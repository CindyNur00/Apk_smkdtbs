{{-- FIELD COMPONENT: DROPDOWN PILIHAN SUB TEMA PROJEK (CASCADE LEVEL 4) --}}
<div class="space-y-1.5 mb-4">
    <label class="block text-xs font-bold text-gray-700 dark:text-gray-300">Sub Tema Projek</label> 
    <div class="w-full">
        {{-- Value dikirim berpasangan (id_subtema|id_tema) menggunakan delimiter pipe (|) sesuai legacy code --}}
        <select class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm select2" 
                name="id_subtema" 
                id="id_subtema" 
                onchange="cascadeAJAX('id_subtema', 'cekkelasp', 'loadData4');" 
                required>
            <option value="">-- Pilih Sub Tema --</option>
            @foreach($subtema as $s)
                <option value="{{ $s->id_subtema }}|{{ $id_tema }}">{{ $s->subtema }}</option>
            @endforeach
        </select>
    </div>
</div>

{{-- Container Target Akhir AJAX Bersambung (Untuk Memuat Tabel Penilaian/Siswa) --}}
<div id="loadData4" class="w-full space-y-4"></div>