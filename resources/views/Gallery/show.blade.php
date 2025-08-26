@extends('layouts.main')
@section('title', $galeri->judul . ' - Galeri OnlyCars')

@section('content')
<section class="min-h-screen py-20 text-white">
  <div class="max-w-4xl mx-auto px-6">

    <div class="bg-gray-800 rounded-2xl shadow-xl p-6" data-aos="fade-up">
      <h1 class="text-3xl font-bold mb-4 text-indigo-400">{{ $galeri->judul }}</h1>
      <img src="{{ asset($galeri->gambar) }}" alt="{{ $galeri->judul }}" class="w-full h-96 object-cover rounded-lg shadow mb-4">
      @if($galeri->deskripsi)
        <p class="text-gray-300">{{ $galeri->deskripsi }}</p>
      @endif

      <div class="mt-4 flex gap-3">
        <a href="{{ route('galeri.edit', $galeri->id) }}" class="bg-indigo-500 hover:bg-indigo-600 px-4 py-2 rounded-lg">Edit</a>
        <form action="{{ route('galeri.destroy', $galeri->id) }}" method="POST" onsubmit="return confirm('Hapus foto ini?')">
          @csrf
          @method('DELETE')
          <button type="submit" class="bg-red-500 hover:bg-red-600 px-4 py-2 rounded-lg">Hapus</button>
        </form>
        <a href="{{ route('galeri.index') }}" class="bg-gray-700 hover:bg-gray-600 px-4 py-2 rounded-lg">Kembali</a>
      </div>
    </div>

  </div>
</section>
@endsection
