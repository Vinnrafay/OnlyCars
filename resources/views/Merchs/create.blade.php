@extends('layouts.main')
@section('title', 'Tambah Merchandise')

@section('content')
<section class="min-h-screen bg-gray-900 flex items-center justify-center py-12 px-6">
  <div class="w-full max-w-3xl bg-gray-800 rounded-2xl shadow-xl p-8" data-aos="fade-up">

    <header class="mb-8 text-center">
      <h2 class="text-3xl font-bold text-indigo-400">Tambah Merchandise</h2>
      <p class="text-gray-400 mt-2 text-sm">Tambah produk merchandise baru ke katalog</p>
    </header>

    <form action="{{ route('merch.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
      @csrf

      <div>
        <label class="block text-sm font-medium text-gray-300 mb-2">Nama Produk</label>
        <input type="text" name="nama_produk" value="{{ old('nama_produk') }}" 
               class="w-full px-4 py-2 rounded-lg bg-gray-900 text-gray-100 border border-gray-700 focus:border-indigo-400 focus:ring focus:ring-indigo-400/30 outline-none">
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-300 mb-2">Harga</label>
        <input type="number" name="harga" value="{{ old('harga') }}" 
               class="w-full px-4 py-2 rounded-lg bg-gray-900 text-gray-100 border border-gray-700 focus:border-indigo-400 focus:ring focus:ring-indigo-400/30 outline-none">
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-300 mb-2">Gambar Produk</label>
        <input type="file" name="gambar_produk" class="w-full text-gray-300 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-indigo-500 file:text-white hover:file:bg-indigo-600">
      </div>

      <div class="flex justify-between items-center pt-6">
        <a href="{{ route('merch.index') }}" class="px-6 py-2 rounded-lg bg-gray-700 hover:bg-gray-600 text-gray-200 transition">Batal</a>
        <button type="submit" class="px-6 py-2 rounded-lg bg-indigo-500 hover:bg-indigo-600 text-white font-semibold transition">Tambah Produk</button>
      </div>
    </form>
  </div>
</section>
@endsection
