@extends('layouts.main')
@section('title', 'Edit Galeri')

@section('content')
<section class="min-h-screen bg-gray-900 flex items-center justify-center py-12 px-6">
  <div class="w-full max-w-3xl bg-gray-800 rounded-2xl shadow-xl p-8" data-aos="fade-up">
    
    <!-- Header -->
    <header class="mb-8 text-center">
      <h2 class="text-3xl font-bold text-indigo-400">Edit Galeri</h2>
      <p class="text-gray-400 mt-2 text-sm">Update foto dan detail galeri kamu di bawah ini</p>
    </header>

    <!-- Form -->
    <form action="{{ route('galeri.update', $galeri->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
      @csrf
      @method('PUT')

      <!-- Section: Informasi Galeri -->
      <section class="space-y-4">
        <h3 class="text-lg font-semibold text-gray-300 border-b border-gray-700 pb-2">Informasi Galeri</h3>

        <div>
          <label class="block text-sm font-medium text-gray-300 mb-2">Judul Foto</label>
          <input type="text" name="judul" value="{{ old('judul', $galeri->judul) }}" 
                 class="w-full px-4 py-2 rounded-lg bg-gray-900 text-gray-100 border border-gray-700 focus:border-indigo-400 focus:ring focus:ring-indigo-400/30 outline-none">
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-300 mb-2">Deskripsi Foto</label>
          <textarea name="deskripsi" rows="4"
                    class="w-full px-4 py-2 rounded-lg bg-gray-900 text-gray-100 border border-gray-700 focus:border-indigo-400 focus:ring focus:ring-indigo-400/30 outline-none">{{ old('deskripsi', $galeri->deskripsi) }}</textarea>
        </div>
      </section>

      <!-- Section: Gambar -->
      <section class="space-y-4">
        <h3 class="text-lg font-semibold text-gray-300 border-b border-gray-700 pb-2">Gambar Foto</h3>

        <div>
          <input type="file" name="gambar" 
                 class="w-full text-gray-300 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-indigo-500 file:text-white hover:file:bg-indigo-600">
          @if($galeri->gambar)
            <img src="{{ asset($galeri->gambar) }}" alt="Gambar Galeri" class="mt-3 w-40 h-28 object-cover rounded-lg shadow">
          @endif
        </div>
      </section>

      <!-- Tombol -->
      <div class="flex justify-between items-center pt-6">
        <a href="{{ route('galeri.index') }}" 
           class="px-6 py-2 rounded-lg bg-gray-700 hover:bg-gray-600 text-gray-200 transition">
          Batal
        </a>
        <button type="submit" 
                class="px-6 py-2 rounded-lg bg-indigo-500 hover:bg-indigo-600 text-white font-semibold transition">
          Simpan Perubahan
        </button>
      </div>
    </form>
  </div>
</section>
@endsection
