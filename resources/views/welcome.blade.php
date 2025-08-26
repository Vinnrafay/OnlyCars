@extends ('layouts.main')
@section('title', 'OnlyCars')

@section('content')

@push('styles')
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<style>
  .parallax-bg {
    background-image: url('/gambar/LandingPage.jpg');
    background-size: cover;
    background-position: center;
    background-attachment: fixed;
  }
</style>
@endpush

<!-- Hero Section -->
<section class="relative min-h-screen flex items-center justify-center text-white">
  <img src="/gambar/LandingPage.jpg" 
       alt="OnlyCars" 
       class="absolute inset-0 w-full h-full object-cover" />
  <div class="absolute inset-0 bg-gradient-to-b from-black/80 via-black/50 to-black"></div>

  <div class="relative text-center px-6 max-w-3xl" data-aos="fade-up" data-aos-duration="1000">
    <span class="inline-block bg-white/10 backdrop-blur-md px-4 py-1 text-sm font-medium rounded-full mb-6 tracking-wide uppercase">
      Welcome to OnlyCars
    </span>
    <h1 class="text-5xl sm:text-6xl lg:text-7xl font-extrabold mb-6 tracking-widest">
      ONLYCARS
    </h1>
    <p class="text-lg sm:text-xl text-gray-300 leading-relaxed">
      Komunitas otomotif yang menghubungkan para pecinta mobil dari seluruh penjuru. 
      Bergabunglah dan nikmati <span class="text-indigo-400 font-semibold">event</span>, 
      <span class="text-indigo-400 font-semibold">galeri foto</span>, dan 
      <span class="text-indigo-400 font-semibold">merchandise eksklusif</span>.
    </p>
    <div class="mt-10 flex flex-wrap justify-center gap-4">
      <a href="/events" class="bg-indigo-500 text-white px-8 py-3 rounded-xl font-semibold hover:bg-indigo-600 transition shadow-lg">
        Lihat Event
      </a>
      <a href="/galeri" class="bg-white/10 border border-white/20 text-white px-8 py-3 rounded-xl font-medium hover:bg-white/20 transition">
        Lihat Galeri
      </a>
    </div>
  </div>
</section>


<!-- Event Terbaru -->
<section class="bg-gradient-to-b from-black to-gray-900 py-20 text-white">
  <div class="max-w-7xl mx-auto px-6">
    <h2 class="text-3xl font-bold mb-12 border-l-4 border-indigo-400 pl-4" data-aos="fade-right">
      Event Highlight
    </h2>
    
    @if($event->isEmpty())
      <div class="max-w-2xl mx-auto bg-gray-800/60 border border-gray-700 rounded-2xl shadow-lg p-10 text-center backdrop-blur-sm" data-aos="fade-up">
        <i class="fa-solid fa-calendar-xmark text-indigo-400 text-5xl mb-4"></i>
        <p class="text-gray-400 text-lg">
          Belum ada event yang tersedia untuk saat ini.
        </p>
      </div>
    @else
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-10">
        @foreach ( $event as $item )
          <div class="bg-gray-800/80 rounded-xl overflow-hidden shadow-lg hover:shadow-xl transform hover:-translate-y-2 transition duration-300 backdrop-blur-sm" data-aos="zoom-in">
            <img src="{{ asset($item->gambar_event) }}" class="w-full h-52 object-cover" alt="{{ $item->nama_event }}">
            <div class="p-5">
              <h3 class="text-xl font-semibold mb-2">{{ $item->nama_event }}</h3>
              <p class="text-gray-400 mb-1 text-sm">
                <i class="fa-regular fa-calendar"></i> {{ $item->tanggal_event }}
              </p>
              <p class="text-gray-400 mb-3 text-sm">
                <i class="fa-solid fa-location-dot"></i> {{ $item->lokasi_event }}
              </p>
              <p class="text-gray-300 text-sm">{{ $item->deskripsi_event }}</p>
            </div>
          </div>
        @endforeach
      </div>
    @endif
  </div>
</section>


<!-- Galeri -->
<section id="galeri" class="bg-gray-900 py-20 text-white">
  <div class="max-w-7xl mx-auto px-6">
    <h2 class="text-3xl font-bold mb-12 border-l-4 border-indigo-400 pl-4" data-aos="fade-right">
      Galeri Kegiatan
    </h2>

    @if($galeri->isEmpty())
         <div class="max-w-2xl mx-auto bg-gray-800/60 border border-gray-700 rounded-2xl shadow-lg p-10 text-center backdrop-blur-sm" data-aos="fade-up">
        <i class="fa-solid fa-square-xmark text-indigo-400 text-5xl mb-4"></i>
        <p class="text-gray-400 text-lg">
          Belum ada Galeri yang tersedia untuk saat ini.
        </p>
    @else
      <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
        @foreach($galeri as $index => $item)
          <img src="{{ asset($item->gambar) }}" 
               alt="{{ $item->judul ?? 'Galeri ' . ($index+1) }}" 
               class="rounded-lg object-cover w-full h-40 transform hover:scale-110 transition duration-300 shadow-md"
               data-aos="zoom-in" data-aos-delay="{{ $index * 100 }}">
        @endforeach
      </div>
    @endif
  </div>
</section>

<!-- Merchandise -->
<section class="bg-gradient-to-b from-gray-900 to-black py-20 text-white">
  <div class="max-w-7xl mx-auto px-6">
    <h2 class="text-3xl font-bold mb-12 border-l-4 border-indigo-400 pl-4" data-aos="fade-right">
      Merchandise
    </h2>

    @if($merch->isEmpty())
        <div class="max-w-2xl mx-auto bg-gray-800/60 border border-gray-700 rounded-2xl shadow-lg p-10 text-center backdrop-blur-sm" data-aos="fade-up">
        <i class="fa-solid fa-square-xmark text-indigo-400 text-5xl mb-4"></i>
        <p class="text-gray-400 text-lg">
          Belum ada merchandise yang tersedia untuk saat ini.
        </p>
    @else
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-10">
        @foreach($merch as $index => $item)
          <div class="bg-gray-800/80 rounded-xl overflow-hidden shadow-lg hover:shadow-2xl transform hover:-translate-y-2 transition duration-300 backdrop-blur-sm" 
               data-aos="fade-up" data-aos-delay="{{ $index * 150 }}">
            <img src="{{ asset($item->gambar_produk) }}" class="w-full h-52 object-cover" alt="{{ $item->nama_produk }}">
            <div class="p-5">
              <h3 class="text-xl font-semibold mb-2">{{ $item->nama_produk }}</h3>
              <p class="text-gray-400 mb-3">Rp {{ number_format($item->harga,0,',','.') }}</p>
              <a href="{{ route('merch.show', $item->id) }}" class="bg-indigo-500 text-white px-4 py-2 rounded-md text-sm font-medium hover:bg-indigo-600 transition">
                Lihat / Beli
              </a>
            </div>
          </div>
        @endforeach
      </div>
    @endif
  </div>
</section>


@push('scripts')
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
  AOS.init({ once: true, duration: 800, offset: 120 });
</script>
@endpush

@endsection
