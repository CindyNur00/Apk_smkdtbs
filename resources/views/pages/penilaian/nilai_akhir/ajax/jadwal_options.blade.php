<div>
    <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">
        Mata Pelajaran
    </label>

    <select
        name="id_mapel"
        id="id_mapel"
        class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 select2"
    >
        <option value="">-- Pilih Mata Pelajaran --</option>

        @foreach($jadwal as $j)
            <option value="{{ $j->id_mapel }}">
                {{ $j->nama_mapel }}
            </option>
        @endforeach
    </select>
</div>