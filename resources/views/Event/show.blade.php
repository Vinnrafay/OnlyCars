@extends('layouts.main')

@section('title', $event->nama_event . ' - OnlyCars')

@section('content')
@push('styles')
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
@endpush

<!-- Hero Section -->
<section class="relative min-h-[60vh] flex items-center justify-center text-white">
  <img src="{{ asset($event->gambar_event) }}" 
       alt="{{ $event->nama_event }}" 
       class="absolute inset-0 w-full h-full object-cover" />
  <div class="absolute inset-0 bg-gradient-to-b from-black/80 via-black/50 to-black"></div>
  <div class="relative text-center px-6" data-aos="fade-up" data-aos-duration="1000">
    <h1 class="text-4xl sm:text-5xl font-extrabold mb-4 tracking-wide">
      {{ $event->nama_event }}
    </h1>
    <p class="text-gray-300 text-lg">
      {{ $event->lokasi_event }} • {{ $event->tanggal_event }}
    </p>
  </div>
</section>

<!-- Detail Event -->
<section class="bg-gradient-to-b from-black to-gray-900 py-16 text-white">
  <div class="max-w-5xl mx-auto px-6">
    <div class="bg-gray-800 rounded-xl shadow-lg p-8" data-aos="fade-up">
      <h2 class="text-2xl font-bold mb-4">Tentang Event</h2>
      <p class="text-gray-300 leading-relaxed">
        {{ $event->deskripsi_event }}
      </p>

      <div class="mt-8 grid grid-cols-1 sm:grid-cols-2 gap-6">
        <div class="bg-gray-900 p-5 rounded-lg">
          <h3 class="text-lg font-semibold mb-2">Tanggal</h3>
          <p class="text-gray-400"> {{ $event->tanggal_event }}</p>
        </div>
        <div class="bg-gray-900 p-5 rounded-lg">
          <h3 class="text-lg font-semibold mb-2">Lokasi</h3>
          <p class="text-gray-400">{{ $event->lokasi_event }}</p>
        </div>
      </div>

      <div class="mt-10 flex gap-3">
        <!-- Back -->
        <a href="{{ route('events.index') }}" 
           class="inline-block bg-white text-black px-6 py-3 rounded-lg font-semibold hover:bg-gray-200 transition">
          Kembali Ke Halaman
        </a>

        <!-- Edit -->
        <a href="{{ route('events.edit', $event->id) }}" 
           class="inline-block bg-yellow-400 text-black px-6 py-3 rounded-lg font-semibold hover:bg-yellow-500 transition">
          Edit
        </a>

        <!-- Delete -->
        <form action="{{ route('events.destroy', $event->id) }}" method="POST" onsubmit="return confirm('Yakin mau hapus event ini?')">
          @csrf
          @method('DELETE')
          <button type="submit" 
                  class="inline-block bg-red-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-red-700 transition">
            Delete
          </button>
        </form>
      </div>
    </div>
  </div>
</section>

@push('scripts')
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
  AOS.init({ once: true, duration: 800 });
</script>
@endpush
@endsection
