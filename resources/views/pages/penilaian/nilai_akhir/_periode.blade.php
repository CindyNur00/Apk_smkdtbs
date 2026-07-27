{{-- resources/views/penilaian/nilai-akhir/_periode.blade.php --}}
{{-- Partial ini di-load via AJAX ke #loadData1 --}}

@if($satuan->isNotEmpty())
<div class="mt-4">
    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
        Periode / Semester
    </label>
    <select name="id_satuan_waktu" id="id_satuan_waktu"
        class="w-full md:w-64 rounded-lg border border-gray-300 dark:border-gray-600
               bg-white dark:bg-gray-800 text-gray-900 dark:text-white
               px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500 focus:border-transparent">
        <option value="">-- Pilih Periode --</option>
        @foreach($satuan as $s)
            <option value="{{ $s->id_satuan_waktu }}">{{ $s->nama_satuan }}</option>
        @endforeach
    </select>
</div>
@else
<p class="mt-2 text-sm text-red-500">Tidak ada periode untuk tahun akademik ini.</p>
@endif