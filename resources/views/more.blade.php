@extends('layouts.main')
@section('title', 'Tambah Data - OnlyCars')

@section('content')

<section class="min-h-screen via-gray-800 to-black text-white flex flex-col items-center justify-center px-6 py-20">
  <h1 class="text-5xl font-extrabold mb-16 tracking-wide" data-aos="fade-down">Tambah Data Baru</h1>

  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-12 max-w-5xl w-full">
    
    <a href="/mobil/create" class="group bg-gray-900 bg-opacity-70 backdrop-blur-md rounded-3xl shadow-lg p-10 flex flex-col items-center text-center transition transform hover:scale-105 hover:bg-indigo-600 hover:bg-opacity-40 hover:shadow-indigo-500/50 border border-gray-700">
      <i class="fa-solid fa-car text-6xl mb-6 text-indigo-400 group-hover:text-white transition"></i>
      <span class="text-xl font-semibold group-hover:text-white">Tambah Mobil</span>
    </a>

    <a href="/event/create" class="group bg-gray-900 bg-opacity-70 backdrop-blur-md rounded-3xl shadow-lg p-10 flex flex-col items-center text-center transition transform hover:scale-105 hover:bg-indigo-600 hover:bg-opacity-40 hover:shadow-indigo-500/50 border border-gray-700">
      <i class="fa-solid fa-calendar-plus text-6xl mb-6 text-indigo-400 group-hover:text-white transition"></i>
      <span class="text-xl font-semibold group-hover:text-white">Tambah Event</span>
    </a>

    <a href="/gallery/create" class="group bg-gray-900 bg-opacity-70 backdrop-blur-md rounded-3xl shadow-lg p-10 flex flex-col items-center text-center transition transform hover:scale-105 hover:bg-indigo-600 hover:bg-opacity-40 hover:shadow-indigo-500/50 border border-gray-700">
      <i class="fa-solid fa-image text-6xl mb-6 text-indigo-400 group-hover:text-white transition"></i>
      <span class="text-xl font-semibold group-hover:text-white">Tambah Galeri</span>
    </a>

    <a href="/merchs/create" class="group bg-gray-900 bg-opacity-70 backdrop-blur-md rounded-3xl shadow-lg p-10 flex flex-col items-center text-center transition transform hover:scale-105 hover:bg-indigo-600 hover:bg-opacity-40 hover:shadow-indigo-500/50 border border-gray-700">
      <i class="fa-solid fa-shirt text-6xl mb-6 text-indigo-400 group-hover:text-white transition"></i>
      <span class="text-xl font-semibold group-hover:text-white">Tambah Merchandise</span>
    </a>

  </div>
</section>

@push('scripts')
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
  AOS.init({ once: true, duration: 800 });
</script>
@endpush

@endsection
