@extends('layouts.main')

@section('title', 'Tambah Event - OnlyCars')

@section('content')
<div class="max-w-3xl mx-auto px-6 py-12 mt-10 bg-gray-900 rounded-3xl shadow-lg text-white" data-aos="fade-up">

  <h1 class="text-3xl font-bold mb-8 text-center">Tambah Event Baru</h1>

  @if ($errors->any())
  <div class="mb-6 bg-red-700 bg-opacity-70 p-4 rounded-md">
    <ul class="list-disc list-inside text-sm">
      @foreach ($errors->all() as $error)
      <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
  @endif

  <form action="{{ route('events.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    
    <div>
      <label for="nama_event" class="block mb-2 font-semibold">Nama Event</label>
      <input type="text" name="nama_event" id="nama_event" value="{{ old('nama_event') }}" required
             class="w-full rounded-lg border border-gray-700 bg-gray-800 text-white px-4 py-2 focus:ring-2 focus:ring-indigo-500" />
    </div>

    <div>
      <label for="tanggal_event" class="block mb-2 font-semibold">Tanggal Event</label>
      <input type="text" name="tanggal_event" id="tanggal_event" value="{{ old('tanggal_event') }}" required
             class="w-full rounded-lg border border-gray-700 bg-gray-800 text-white px-4 py-2 focus:ring-2 focus:ring-indigo-500" />
    </div>

    <div>
      <label for="lokasi_event" class="block mb-2 font-semibold">Lokasi Event</label>
      <input type="text" name="lokasi_event" id="lokasi_event" value="{{ old('lokasi_event') }}" required min="1900" max="{{ date('Y') }}"
             class="w-full rounded-lg border border-gray-700 bg-gray-800 text-white px-4 py-2 focus:ring-2 focus:ring-indigo-500" />
    </div>

    <div>
      <label for="jam_event" class="block mb-2 font-semibold">Waktu Event</label>
      <input type="text" name="jam_event" id="jam_event" value="{{ old('jam_event') }}" required
             class="w-full rounded-lg border border-gray-700 bg-gray-800 text-white px-4 py-2 focus:ring-2 focus:ring-indigo-500" />
    </div>

       <div>
      <label for="deskripsi_event" class="block mb-2 font-semibold">Deskripsi Event</label>
      <input type="text" name="deskripsi_event" id="deskripsi_event" value="{{ old('deskripsi_event') }}" required
             class="w-full rounded-lg border border-gray-700 bg-gray-800 text-white px-4 py-2 focus:ring-2 focus:ring-indigo-500" />
    </div>

    <div>
      <label for="gambar_event" class="block mb-2 font-semibold">Upload Banner Event</label>
      <input type="file" name="gambar_event" id="gambar_event" accept="image/*" required
             class="w-full rounded-lg border border-gray-700 bg-gray-800 text-white focus:ring-2 focus:ring-indigo-500" />
    </div>

    <button type="submit" 
            class="w-full bg-indigo-600 hover:bg-indigo-700 transition text-white py-3 rounded-lg font-semibold shadow-md">
      Tambah Mobil
    </button>
  </form>
</div>
@endsection
