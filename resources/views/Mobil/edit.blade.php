@extends('layouts.main')
@section('title', 'Edit Mobil')

@section('content')
<section class="min-h-screen bg-gray-900 flex items-center justify-center py-12 px-6">
  <div class="w-full max-w-3xl bg-gray-800 rounded-2xl shadow-xl p-8" data-aos="fade-up">
    
    <!-- Header -->
    <header class="mb-8 text-center">
      <h2 class="text-3xl font-bold text-indigo-400">Edit Mobil</h2>
      <p class="text-gray-400 mt-2 text-sm">Update detail mobil kamu di bawah ini</p>
    </header>

    <!-- Form -->
    <form action="{{ route('belimobil.update', $mobil->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
      @csrf
      @method('PUT')

      <!-- Section: Informasi Mobil -->
      <section class="space-y-4">
        <h3 class="text-lg font-semibold text-gray-300 border-b border-gray-700 pb-2">Informasi Mobil</h3>

        <div>
          <label class="block text-sm font-medium text-gray-300 mb-2">Nama Mobil</label>
          <input type="text" name="nama_mobil" value="{{ old('nama_mobil', $mobil->nama_mobil) }}" 
                 class="w-full px-4 py-2 rounded-lg bg-gray-900 text-gray-100 border border-gray-700 focus:border-indigo-400 focus:ring focus:ring-indigo-400/30 outline-none">
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-300 mb-2">Harga Mobil</label>
          <input type="number" name="harga_mobil" value="{{ old('harga_mobil', $mobil->harga_mobil) }}" 
                 class="w-full px-4 py-2 rounded-lg bg-gray-900 text-gray-100 border border-gray-700 focus:border-indigo-400 focus:ring focus:ring-indigo-400/30 outline-none">
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-300 mb-2">Tahun Mobil</label>
          <input type="number" name="tahun_mobil" value="{{ old('tahun_mobil', $mobil->tahun_mobil) }}" 
                 class="w-full px-4 py-2 rounded-lg bg-gray-900 text-gray-100 border border-gray-700 focus:border-indigo-400 focus:ring focus:ring-indigo-400/30 outline-none">
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-300 mb-2">Warna Mobil</label>
          <input type="text" name="warna_mobil" value="{{ old('warna_mobil', $mobil->warna_mobil) }}" 
                 class="w-full px-4 py-2 rounded-lg bg-gray-900 text-gray-100 border border-gray-700 focus:border-indigo-400 focus:ring focus:ring-indigo-400/30 outline-none">
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-300 mb-2">Kilometer Mobil</label>
          <input type="number" name="km_mobil" value="{{ old('km_mobil', $mobil->km_mobil) }}" 
                 class="w-full px-4 py-2 rounded-lg bg-gray-900 text-gray-100 border border-gray-700 focus:border-indigo-400 focus:ring focus:ring-indigo-400/30 outline-none">
        </div>
      </section>

      <!-- Section: Gambar -->
      <section class="space-y-4">
        <h3 class="text-lg font-semibold text-gray-300 border-b border-gray-700 pb-2">Gambar Mobil</h3>

        <div>
          <input type="file" name="gambar_mobil" 
                 class="w-full text-gray-300 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-indigo-500 file:text-white hover:file:bg-indigo-600">
          @if($mobil->gambar_mobil)
            <img src="{{ asset($mobil->gambar_mobil) }}" alt="Gambar Mobil" class="mt-3 w-40 h-28 object-cover rounded-lg shadow">
          @endif
        </div>
      </section>

      <!-- Tombol -->
      <div class="flex justify-between items-center pt-6">
        <a href="{{ route('belimobil.index') }}" 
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
