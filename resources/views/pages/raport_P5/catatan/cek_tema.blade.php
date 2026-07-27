{{-- FIELD COMPONENT: DROPDOWN PILIHAN MASTER TEMA PROJEK (CASCADE LEVEL 3) --}}
<div class="space-y-1.5 mb-4">
    <label class="block text-xs font-bold text-gray-700 dark:text-gray-300">Tema Projek P5RA</label> 
    <div class="w-full">
        {{-- Value dikirim berpasangan (id_tema|id_projek) menggunakan delimiter pipe (|) sesuai kebutuhan legacy parser --}}
        <select class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm select2" 
                name="id_tema" 
                id="id_tema" 
                onchange="cascadeAJAX('id_tema', 'ceksubtema', 'loadData3');" 
                required>
            <option value="">-- Pilih Tema --</option>
            @foreach($tema as $t)
                <option value="{{ $t->id_tema }}|{{ $id_projek }}">{{ $t->tema }}</option>
            @endforeach
        </select>
    </div>
</div>

{{-- Container Target AJAX Bersambung Level 4 (Untuk Memuat Dropdown Sub-Tema) --}}
<div id="loadData3" class="w-full space-y-4"></div>