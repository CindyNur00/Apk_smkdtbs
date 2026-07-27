<div>
    <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">
        Mata Pelajaran
    </label>

    <select
        class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 select2"
        name="idmapel"
        id="idmapel"
        required
    >
        <option value="">-- Pilih Mata Pelajaran --</option>

        @foreach ($tmapel as $m)
            <option value="{{ $m->id_mapel }}-{{ $m->id_kelas }}">
                {{ $m->nama_mapel }}
            </option>
        @endforeach
    </select>
</div>