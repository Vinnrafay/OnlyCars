@extends('layouts.main')
@section('title', 'Merchandise - OnlyCars')

@section('content')
@push('styles')
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet" />
@endpush

<section class="min-h-screen py-20 text-white">
  <div class="max-w-7xl mx-auto px-6">

    <h1 class="text-4xl sm:text-5xl font-extrabold mb-12 border-l-4 border-indigo-500 pl-4" data-aos="fade-right">
      Merchandise OnlyCars
    </h1>

    @if($merch->isEmpty())
      <div class="text-center text-gray-400 max-w-2xl mx-auto bg-gray-800 border border-gray-700 rounded-2xl shadow-lg p-8 text-lg" data-aos="fade-up">
        Belum ada merchandise yang tersedia.
      </div>
    @else
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
        @foreach ($merch as $item)
        <div class="bg-gray-800/80 backdrop-blur-sm rounded-2xl shadow-xl overflow-hidden group border border-gray-700 hover:border-indigo-500 transition" 
             data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">

          <a href="{{ route('merch.show', $item->id) }}" class="block relative overflow-hidden">
            <img src="{{ asset($item->gambar_produk) }}" alt="{{ $item->nama_produk }}" 
                 class="w-full h-56 object-cover group-hover:scale-110 transition-transform duration-500 ease-out" />
            <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent"></div>
          </a>

          <div class="p-5">
            <h2 class="text-2xl font-bold mb-2 text-white group-hover:text-indigo-400 transition">{{ $item->nama_produk }}</h2>
            <p class="text-gray-300 font-semibold">Rp {{ number_format($item->harga,0,',','.') }}</p>
            </div>
          </div>
        </div>
        @endforeach
      </div>
    @endif

  </div>
</section>

@push('scripts')
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
  AOS.init({ once: true, duration: 800 });
</script>
@endpush
@endsection
