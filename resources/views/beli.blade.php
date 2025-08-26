@extends('layouts.main')

@section('title', 'OnlyCars')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-12 py-16 mt-5 mb-28">

  <!-- Header -->
  <header class="text-center mb-16 max-w-3xl mx-auto" data-aos="fade-up">
    <h1 class="text-4xl sm:text-5xl font-extrabold text-white tracking-tight">
      OnlyCars Marketplace
    </h1>
    <p class="text-gray-400 text-base sm:text-lg mt-4 leading-relaxed">
      Jelajahi koleksi mobil pilihan dengan kualitas terbaik, harga transparan, dan detail lengkap.
    </p>
  </header>

  <!-- Empty State -->
 @if($mobil->isEmpty())
  <div class="max-w-2xl mx-auto bg-gray-800 border border-gray-700 rounded-2xl shadow-lg p-8 text-center" data-aos="fade-up">
    <p class="text-gray-400 text-lg ">
      Belum ada mobil yang tersedia untuk dijual.
    </p>
  </div>
@else

  <!-- Grid -->
  <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-10">
    @foreach ($mobil as $item)
    <article
      class="bg-gray-900 border border-gray-800 rounded-3xl shadow-lg hover:shadow-xl transform transition-all duration-300 hover:-translate-y-2 hover:border-indigo-400/60 group"
      data-aos="fade-up"
      data-aos-delay="{{ $loop->index * 100 }}"
    >
      <!-- Image -->
      <a href="{{ route('belimobil.show', $item->id) }}" class="block overflow-hidden rounded-t-3xl relative">
        <img
          src="{{ asset($item->gambar_mobil) }}"
          alt="{{ $item->nama_mobil }}"
          class="w-full h-64 sm:h-72 object-cover object-center transition-transform duration-500 group-hover:scale-110"
        />
        <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent"></div>
      </a>

      <!-- Content -->
      <div class="flex flex-col p-6 flex-grow">
        <h2 class="text-xl sm:text-2xl font-bold text-white mb-2 truncate">
          {{ $item->nama_mobil }}
        </h2>

        <!-- Price -->
        <div class="mb-4">
          <span class="inline-block bg-indigo-500 text-white font-bold px-4 py-1.5 rounded-full text-sm shadow-sm">
            Rp {{ number_format($item->harga_mobil, 0, ',', '.') }}
          </span>
        </div>

        <!-- Specs -->
        <div class="flex flex-wrap gap-5 mb-6 text-gray-400 text-sm sm:text-base">
          <div class="flex items-center gap-2">
            <i class="fa-solid fa-calendar text-indigo-400"></i>
            <span>{{ $item->tahun_mobil }}</span>
          </div>
          <div class="flex items-center gap-2">
            <i class="fa-solid fa-road text-indigo-400"></i>
            <span>{{ number_format($item->km_mobil, 0, ',', '.') }} KM</span>
          </div>
          @if(!empty($item->fitur))
          <div class="flex items-center gap-2">
            <i class="fa-solid fa-star text-indigo-400"></i>
            <span>{{ $item->fitur }}</span>
          </div>
          @endif
        </div>

        <!-- Description -->
        @if(!empty($item->deskripsi))
        <p class="text-gray-400 text-sm mb-6 line-clamp-3 leading-relaxed">
          {{ $item->deskripsi }}
        </p>
        @endif

        <!-- Button -->
        <a href="{{ route('belimobil.show', $item->id) }}"
          class="mt-auto inline-block w-full bg-indigo-500 hover:bg-indigo-600 text-white font-semibold py-3 rounded-2xl shadow-md text-center transition-all duration-300"
        >
          Lihat Detail
        </a>
      </div>
    </article>
    @endforeach
  </section>
  @endif

</div>
@endsection
