@extends('layouts.main')
@section('title', $merch->nama_produk)

@section('content')

@push('styles')
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet" />
@endpush

<section class="min-h-screen bg-gray-900 py-20 text-white">
  <div class="max-w-4xl mx-auto px-6" data-aos="fade-up">

    <!-- Card -->
    <div class="bg-gray-800 rounded-2xl shadow-xl overflow-hidden">
      <!-- Gambar -->
      <div class="relative h-72 w-full">
        <img src="{{ asset($merch->gambar_produk) }}" alt="{{ $merch->nama_produk }}" 
             class="w-full h-full object-cover transition-transform duration-500 ease-out hover:scale-105">
        <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
      </div>

      <!-- Konten -->
      <div class="p-6">
        <h1 class="text-3xl font-bold mb-2 text-indigo-400">{{ $merch->nama_produk }}</h1>
        <p class="text-gray-300 text-lg mb-4">Harga: <span class="font-semibold">Rp {{ number_format($merch->harga,0,',','.') }}</span></p>

        <div class="flex gap-3 mb-6">
          <a href="{{ route('merch.edit', $merch->id) }}" 
             class="px-5 py-2 bg-indigo-500 hover:bg-indigo-600 rounded-lg font-medium transition">
            Edit
          </a>

          <form action="{{ route('merch.destroy', $merch->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus merchandise ini?')">
            @csrf
            @method('DELETE')
            <button type="submit" 
                    class="px-5 py-2 bg-red-500 hover:bg-red-600 rounded-lg font-medium transition">
              Hapus
            </button>
          </form>
        </div>

      <a href="{{ route('merch.index') }}" 
   class="block mt-6 bg-gray-700 hover:bg-gray-600 text-white text-center px-6 py-3 rounded-xl font-semibold shadow transition">
   Kembali ke Daftar Merchandise
</a>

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
