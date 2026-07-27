<div>
    <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Periode (Semester)</label>
    <select class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100" name="periode" id="id_satuan_waktu" required>
        <option value="">-- Pilih Periode Semester --</option>
        
        {{-- 🟢 Berikan proteksi count() agar jika data di DB kosong tidak bikin crash --}}
        @if(isset($periode) && count($periode) > 0)
            @foreach ($periode as $p)
                {{-- Format value gabungan id_satuan_waktu dengan id_tahun untuk estafet ke Rantai 2 --}}
                <option value="{{ $p->id_satuan_waktu }}-{{ $p->id_tahun }}">{{ $p->nama_satuan }}</option>
            @endforeach
        @else
            <option value="" disabled>Periode tidak ditemukan pada tahun ini</option>
        @endif
    </select>
</div>