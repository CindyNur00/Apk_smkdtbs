{{-- FIELD COMPONENT: DROPDOWN PILIHAN MASTER PROJEK KHIDMAT (CASCADE LEVEL 2) --}}
<div class="space-y-1.5 mb-4">
    <label class="block text-xs font-bold text-gray-700 dark:text-gray-300">Target Projek Khidmat Santri</label> 
    <div class="w-full">
        {{-- Value dikirim berpasangan (id_projek|id_kelas) menggunakan delimiter pipe (|) sesuai kebutuhan parsing CI3 lama --}}
        <select class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm select2" 
                name="id_projek" 
                id="id_projek" 
                onchange="cascadeAJAX('id_projek', 'cektema', 'loadData2');" 
                required>
            <option value="">-- Pilih Projek --</option>
            @foreach($projek as $p)
                <option value="{{ $p->id_projek }}|{{ $kelas }}">{{ $p->projek }}</option>
            @endforeach
        </select>
    </div>
</div>

{{-- Container Target AJAX Bersambung Level 3 (Untuk Memuat Dropdown Tema) --}}
<div id="loadData2" class="w-full space-y-4"></div>