@extends('layouts.main')

@section('title', 'Tambah Galeri - OnlyCars')

@section('content')
<div class="max-w-3xl mx-auto px-6 py-12 mt-10 bg-gray-900 rounded-3xl shadow-lg text-white" data-aos="fade-up">

  <h1 class="text-3xl font-bold mb-8 text-center">Tambah Galeri Baru</h1>

  @if ($errors->any())
  <div class="mb-6 bg-red-700 bg-opacity-70 p-4 rounded-md">
    <ul class="list-disc list-inside text-sm">
      @foreach ($errors->all() as $error)
      <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
  @endif

  <form action="{{ route('galeri.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    
    <div>
      <label for="judul" class="block mb-2 font-semibold">Judul Galeri</label>
      <input type="text" name="judul" id="judul" value="{{ old('judul') }}" required
             class="w-full rounded-lg border border-gray-700 bg-gray-800 text-white px-4 py-2 focus:ring-2 focus:ring-indigo-500" />
    </div>

    <div>
      <label for="deskripsi" class="block mb-2 font-semibold">Deskripsi</label>
      <textarea name="deskripsi" id="deskripsi" rows="4" required
             class="w-full rounded-lg border border-gray-700 bg-gray-800 text-white px-4 py-2 focus:ring-2 focus:ring-indigo-500">{{ old('deskripsi') }}</textarea>
    </div>

    <div>
      <label for="gambar" class="block mb-2 font-semibold">Upload Gambar</label>
      <input type="file" name="gambar" id="gambar" accept="image/*" required
             class="w-full rounded-lg border border-gray-700 bg-gray-800 text-white focus:ring-2 focus:ring-indigo-500" />
    </div>

    <button type="submit" 
            class="w-full bg-indigo-600 hover:bg-indigo-700 transition text-white py-3 rounded-lg font-semibold shadow-md">
      Tambah Galeri
    </button>
  </form>
</div>
@endsection
