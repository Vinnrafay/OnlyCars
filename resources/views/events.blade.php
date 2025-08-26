@extends('layouts.main')
@section('title', 'Event - OnlyCars')

@section('content')

@push('styles')
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet" />
@endpush

<section class="min-h-screen py-20 text-white">
  <div class="max-w-7xl mx-auto px-6">
    
    <!-- Heading -->
    <h1 class="text-4xl sm:text-5xl font-extrabold mb-12 border-l-4 border-indigo-500 pl-4" data-aos="fade-right">
      Event OnlyCars
    </h1>

    <!-- Kalau ga ada event -->
    @if($event->isEmpty())
      <div class="text-center text-gray-400 max-w-2xl mx-auto bg-gray-800 border border-gray-700 rounded-2xl shadow-lg p-8 text-lg" data-aos="fade-up">
        Belum ada event yang tersedia.
      </div>
    @else
    <!-- Grid Event -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
      @foreach ($event as $item)
      <div class="bg-gray-800/80 backdrop-blur-sm rounded-2xl shadow-xl overflow-hidden group border border-gray-700 hover:border-indigo-500 transition" 
           data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
        
        <!-- Gambar -->
        <a href="{{ route('events.show', $item->id) }}" class="block relative overflow-hidden">
          <img src="{{ asset($item->gambar_event) }}" alt="{{ $item->nama_event }}" 
               class="w-full h-56 object-cover group-hover:scale-110 transition-transform duration-500 ease-out" />
          <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent"></div>
        </a>

        <!-- Konten -->
        <div class="p-5">
          <h2 class="text-2xl font-bold mb-2 text-white group-hover:text-indigo-400 transition">
            {{ $item->nama_event }}
          </h2>
          <p class="text-gray-400 mb-1 text-sm flex items-center gap-2">
            <i class="fa-regular fa-calendar"></i> {{ $item->tanggal_event }}
          </p>
          <p class="text-gray-400 mb-3 text-sm flex items-center gap-2">
            <i class="fa-solid fa-location-dot"></i> {{ $item->lokasi_event }}
          </p>
          <p class="text-gray-300 text-sm line-clamp-3">
            {{ $item->deskripsi_event }}
          </p>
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
