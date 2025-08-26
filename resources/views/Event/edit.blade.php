@extends('layouts.main')
@section('title', 'Edit Event')

@section('content')
<section class="min-h-screen bg-gray-900 flex items-center justify-center py-12 px-6">
  <div class="w-full max-w-3xl bg-gray-800 rounded-2xl shadow-xl p-8" data-aos="fade-up">
    
    <!-- Header -->
    <header class="mb-8 text-center">
      <h2 class="text-3xl font-bold text-indigo-400">Edit Event</h2>
      <p class="text-gray-400 mt-2 text-sm">Update detail event kamu di bawah ini</p>
    </header>

    <!-- Form -->
    <form action="{{ route('events.update', $event->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
      @csrf
      @method('PUT')

      <!-- Section: Informasi Event -->
      <section class="space-y-4">
        <h3 class="text-lg font-semibold text-gray-300 border-b border-gray-700 pb-2">Informasi Event</h3>

        <div>
          <label class="block text-sm font-medium text-gray-300 mb-2">Nama Event</label>
          <input type="text" name="nama_event" value="{{ old('nama_event', $event->nama_event) }}" 
                 class="w-full px-4 py-2 rounded-lg bg-gray-900 text-gray-100 border border-gray-700 focus:border-indigo-400 focus:ring focus:ring-indigo-400/30 outline-none">
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-300 mb-2">Tanggal Event</label>
          <input type="date" name="tanggal_event" value="{{ old('tanggal_event', $event->tanggal_event) }}" 
                 class="w-full px-4 py-2 rounded-lg bg-gray-900 text-gray-100 border border-gray-700 focus:border-indigo-400 focus:ring focus:ring-indigo-400/30 outline-none">
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-300 mb-2">Lokasi Event</label>
          <input type="text" name="lokasi_event" value="{{ old('lokasi_event', $event->lokasi_event) }}" 
                 class="w-full px-4 py-2 rounded-lg bg-gray-900 text-gray-100 border border-gray-700 focus:border-indigo-400 focus:ring focus:ring-indigo-400/30 outline-none">
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-300 mb-2">Deskripsi Event</label>
          <textarea name="deskripsi_event" rows="4"
                    class="w-full px-4 py-2 rounded-lg bg-gray-900 text-gray-100 border border-gray-700 focus:border-indigo-400 focus:ring focus:ring-indigo-400/30 outline-none">{{ old('deskripsi_event', $event->deskripsi_event) }}</textarea>
        </div>
      </section>

      <!-- Section: Gambar -->
      <section class="space-y-4">
        <h3 class="text-lg font-semibold text-gray-300 border-b border-gray-700 pb-2">Gambar Event</h3>

        <div>
          <input type="file" name="gambar_event" 
                 class="w-full text-gray-300 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-indigo-500 file:text-white hover:file:bg-indigo-600">
          @if($event->gambar_event)
            <img src="{{ asset($event->gambar_event) }}" alt="Gambar Event" class="mt-3 w-40 h-28 object-cover rounded-lg shadow">
          @endif
        </div>
      </section>

      <!-- Tombol -->
      <div class="flex justify-between items-center pt-6">
        <a href="{{ route('events.index') }}" 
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
