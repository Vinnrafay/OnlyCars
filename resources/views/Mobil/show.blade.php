@extends('layouts.main')

@section('title', 'Detail Mobil - ' . $mobil->nama_mobil)

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-12 py-12 mt-5 mb-28">

  {{-- Header --}}
  <header class="text-center mb-14 max-w-4xl mx-auto" data-aos="fade-down">
    <h1 class="text-4xl sm:text-5xl font-extrabold text-white tracking-tight">
      {{ $mobil->nama_mobil }}
    </h1>
    <p class="text-gray-400 text-base sm:text-lg mt-4 leading-relaxed">
      Detail lengkap mobil, harga transparan, dan spesifikasi terkini.
    </p>
  </header>

  {{-- Card Detail --}}
  <section class="bg-gray-900 border border-gray-800 rounded-3xl shadow-lg p-6 sm:p-8 max-w-4xl mx-auto
                  transform transition duration-500 hover:-translate-y-2 hover:shadow-2xl"
           data-aos="zoom-in">
    <div class="relative h-80 sm:h-96 overflow-hidden rounded-2xl mb-6 group">
      <img src="{{ asset($mobil->gambar_mobil) }}" 
           alt="{{ $mobil->nama_mobil }}" 
           class="w-full h-full object-cover object-center transition-transform duration-700 ease-in-out group-hover:scale-110 rounded-2xl" />
    </div>

    <h2 class="text-2xl sm:text-3xl font-bold text-white mb-2">{{ $mobil->nama_mobil }}</h2>

    {{-- Price --}}
    <div class="mb-4">
      <span class="inline-block bg-indigo-600 text-white font-bold px-3 py-1 rounded-full text-sm shadow-md
                   animate-pulse">
        Rp {{ number_format($mobil->harga_mobil, 0, ',', '.') }}
      </span>
    </div>

    {{-- Specs --}}
    <div class="flex flex-wrap gap-5 mb-6 text-gray-400 text-sm sm:text-base">
      <div class="flex items-center gap-2 transition transform hover:scale-105">
        <i class="fa-solid fa-calendar text-indigo-400"></i>
        <span>{{ $mobil->tahun_mobil }}</span>
      </div>
      @if(isset($mobil->km_mobil))
      <div class="flex items-center gap-2 transition transform hover:scale-105">
        <i class="fa-solid fa-road text-indigo-400"></i>
        <span>{{ number_format($mobil->km_mobil, 0, ',', '.') }} KM</span>
      </div>
      @endif
      <div class="flex items-center gap-2 transition transform hover:scale-105">
        <i class="fa-solid fa-palette text-indigo-400"></i>
        <span>{{ $mobil->warna_mobil }}</span>
      </div>
    </div>

    {{-- Description --}}
    @if(!empty($mobil->deskripsi))
    <p class="text-gray-400 text-sm mb-6 leading-relaxed transition duration-500 ease-in-out hover:text-gray-300">
      {{ $mobil->deskripsi }}
    </p>
    @endif

    {{-- Actions --}}
    <div class="flex flex-col sm:flex-row gap-4">
      <a href="https://wa.me/6281234567890?text=Halo,%20saya%20tertarik%20dengan%20{{ urlencode($mobil->nama_mobil) }}"
         target="_blank"
         class="flex-1 bg-green-600 hover:bg-green-700 text-white font-semibold py-3 rounded-2xl shadow-md text-center
                transition-all duration-300 transform hover:-translate-y-1 hover:shadow-lg">
        Order via WhatsApp
      </a>

      <a href="{{ route('belimobil.edit', $mobil->id) }}"
         class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-3 rounded-2xl shadow-md text-center
                transition-all duration-300 transform hover:-translate-y-1 hover:shadow-lg">
        Edit
      </a>
      
      <form action="{{ route('belimobil.destroy', $mobil->id) }}" method="POST" class="flex-1">
        @csrf
        @method('DELETE')
        <button type="submit"
                class="w-full bg-red-600 hover:bg-red-700 text-white font-semibold py-3 rounded-2xl shadow-md text-center
                       transition-all duration-300 transform hover:-translate-y-1 hover:shadow-lg">
          Delete
        </button>
      </form>
    </div>
  </section>
</div>
@endsection
