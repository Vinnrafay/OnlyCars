@extends('layouts.main')

@section('title', 'Tambah Mobil - OnlyCars')

@section('content')
<div class="max-w-3xl mx-auto px-6 py-12 mt-10 bg-gray-900 rounded-3xl shadow-lg text-white" data-aos="fade-up">

  <h1 class="text-3xl font-bold mb-8 text-center">Tambah Mobil Baru</h1>

  @if ($errors->any())
  <div class="mb-6 bg-red-700 bg-opacity-70 p-4 rounded-md">
    <ul class="list-disc list-inside text-sm">
      @foreach ($errors->all() as $error)
      <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
  @endif

  <form action="{{ route('belimobil.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    
    <div>
      <label for="nama_mobil" class="block mb-2 font-semibold">Nama Mobil</label>
      <input type="text" name="nama_mobil" id="nama_mobil" value="{{ old('nama_mobil') }}" required
             class="w-full rounded-lg border border-gray-700 bg-gray-800 text-white px-4 py-2 focus:ring-2 focus:ring-indigo-500" />
    </div>

    <div>
      <label for="harga_mobil" class="block mb-2 font-semibold">Harga Mobil (Rp)</label>
      <input type="number" name="harga_mobil" id="harga_mobil" value="{{ old('harga_mobil') }}" required
             class="w-full rounded-lg border border-gray-700 bg-gray-800 text-white px-4 py-2 focus:ring-2 focus:ring-indigo-500" />
    </div>

    <div>
      <label for="tahun_mobil" class="block mb-2 font-semibold">Tahun Mobil</label>
      <input type="number" name="tahun_mobil" id="tahun_mobil" value="{{ old('tahun_mobil') }}" required min="1900" max="{{ date('Y') }}"
             class="w-full rounded-lg border border-gray-700 bg-gray-800 text-white px-4 py-2 focus:ring-2 focus:ring-indigo-500" />
    </div>

    <div>
      <label for="warna_mobil" class="block mb-2 font-semibold">Warna Mobil</label>
      <input type="text" name="warna_mobil" id="warna_mobil" value="{{ old('warna_mobil') }}" required
             class="w-full rounded-lg border border-gray-700 bg-gray-800 text-white px-4 py-2 focus:ring-2 focus:ring-indigo-500" />
    </div>

        <div>
      <label for="km_mobil" class="block mb-2 font-semibold">Kilometer Mobil</label>
      <input type="number" name="km_mobil" id="km_mobil" value="{{ old('km_mobil') }}" required min="100" max="{{ date('Y') }}"
             class="w-full rounded-lg border border-gray-700 bg-gray-800 text-white px-4 py-2 focus:ring-2 focus:ring-indigo-500" />
    </div>

    <div>
      <label for="gambar_mobil" class="block mb-2 font-semibold">Upload Gambar Mobil</label>
      <input type="file" name="gambar_mobil" id="gambar_mobil" accept="image/*" required
             class="w-full rounded-lg border border-gray-700 bg-gray-800 text-white focus:ring-2 focus:ring-indigo-500" />
    </div>

    <button type="submit" 
            class="w-full bg-indigo-600 hover:bg-indigo-700 transition text-white py-3 rounded-lg font-semibold shadow-md">
      Tambah Mobil
    </button>
  </form>
</div>
@endsection
