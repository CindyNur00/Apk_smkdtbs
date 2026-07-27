@extends('layouts.app')

@section('content')
  <div class="grid grid-cols-12 gap-4 md:gap-6">
    
    {{-- Ubah col-span-6 menjadi col-span-12 agar memenuhi layar --}}
    <div class="col-span-12"> 
      <x-ecommerce.ecommerce-metrics />
    </div>

  </div>
@endsection