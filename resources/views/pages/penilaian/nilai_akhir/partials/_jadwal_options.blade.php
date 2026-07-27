<div>
    <label class="block mb-1.5 text-xs font-bold">
        Mata Pelajaran
    </label>

    <select
        name="id_mapel"
        id="id_mapel"
        class="w-full rounded-lg border px-3 py-2"
    >
        <option value="">-- Pilih Mata Pelajaran --</option>

        @foreach($jadwal as $j)
            <option value="{{ $j->id_mapel }}">
                {{ $j->nama_mapel }}
            </option>
        @endforeach
    </select>
</div>