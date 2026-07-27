<div>
    <label class="block mb-1.5 text-xs font-bold text-gray-700 dark:text-gray-300">Kelas</label>
    <select class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 select2" name="idkelas" id="idkelas" required>
        <option value="">-- Pilih Kelas --</option>
        @foreach ($tkelas as $k)
            {{-- 🟢 Format value digabung menggunakan strip (-) untuk kebutuhan Rantai 3 --}}
            <option value="{{ $k->id_kelas }}-{{ $k->id_tahun }}">{{ $k->nama_kelas }}</option>
        @endforeach
    </select>
</div>