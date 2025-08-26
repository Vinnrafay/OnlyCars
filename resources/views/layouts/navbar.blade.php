<nav class="bg-gray-900 shadow-md sticky top-0 z-50 border-b border-gray-800">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex h-14 items-center justify-between">
      
      <!-- Logo -->
      <a href="/" class="flex items-center space-x-2 select-none group">
        <i class="fa-solid fa-car text-indigo-500 text-2xl group-hover:scale-110 transition-transform duration-300"></i>
        <span class="text-white font-bold text-lg group-hover:text-indigo-400 transition-colors duration-300">
          OnlyCars
        </span>
      </a>

      <!-- Desktop Menu -->
      <div class="hidden sm:flex items-center space-x-6 text-sm font-medium">
        <a href="/belimobil" class="flex items-center space-x-2 text-gray-300 hover:text-indigo-400 transition-all group">
          <i class="fa-solid fa-car-side text-lg transition-transform duration-300 group-hover:scale-125 group-hover:-rotate-6"></i>
          <span>Beli Mobil</span>
        </a>
        <a href="/events" class="flex items-center space-x-2 text-gray-300 hover:text-indigo-400 transition-all group">
          <i class="fa-solid fa-calendar-days text-lg transition-transform duration-300 group-hover:scale-125 group-hover:-rotate-6"></i>
          <span>Event</span>
        </a>
        <a href="/galeri" class="flex items-center space-x-2 text-gray-300 hover:text-indigo-400 transition-all group">
          <i class="fa-solid fa-photo-film text-lg transition-transform duration-300 group-hover:scale-125 group-hover:-rotate-6"></i>
          <span>Galeri</span>
        </a>
        <a href="/merch" class="flex items-center space-x-2 text-gray-300 hover:text-indigo-400 transition-all group">
          <i class="fa-solid fa-shirt text-lg transition-transform duration-300 group-hover:scale-125 group-hover:-rotate-6"></i>
          <span>Merch</span>
        </a>
        <a href="/more" class="flex items-center space-x-2 text-gray-300 hover:text-indigo-400 transition-all group">
          <i class="fa-solid fa-plus-circle text-lg transition-transform duration-300 group-hover:scale-125 group-hover:-rotate-6"></i>
          <span>Tambah</span>
        </a>
      </div>

      <!-- Mobile Menu Button -->
      <button id="mobile-menu-button" class="sm:hidden text-gray-300 hover:text-white">
        <i class="fa-solid fa-bars text-lg"></i>
      </button>
    </div>
  </div>

  <!-- Mobile Menu -->
  <div id="mobile-menu" class="sm:hidden hidden bg-gray-900 border-t border-gray-800">
    <a href="/belimobil" class="flex items-center px-4 py-3 space-x-3 text-gray-300 hover:text-indigo-400 transition-all group">
      <i class="fa-solid fa-car-side text-lg transition-transform duration-300 group-hover:scale-125 group-hover:-rotate-6"></i>
      <span>Beli Mobil</span>
    </a>
    <a href="/events" class="flex items-center px-4 py-3 space-x-3 text-gray-300 hover:text-indigo-400 transition-all group">
      <i class="fa-solid fa-calendar-days text-lg transition-transform duration-300 group-hover:scale-125 group-hover:-rotate-6"></i>
      <span>Event</span>
    </a>
    <a href="/galeri" class="flex items-center px-4 py-3 space-x-3 text-gray-300 hover:text-indigo-400 transition-all group">
      <i class="fa-solid fa-photo-film text-lg transition-transform duration-300 group-hover:scale-125 group-hover:-rotate-6"></i>
      <span>Galeri</span>
    </a>
    <a href="/merch" class="flex items-center px-4 py-3 space-x-3 text-gray-300 hover:text-indigo-400 transition-all group">
      <i class="fa-solid fa-shirt text-lg transition-transform duration-300 group-hover:scale-125 group-hover:-rotate-6"></i>
      <span>Merch</span>
    </a>
    <a href="/more" class="flex items-center px-4 py-3 space-x-3 text-gray-300 hover:text-indigo-400 transition-all group">
      <i class="fa-solid fa-plus-circle text-lg transition-transform duration-300 group-hover:scale-125 group-hover:-rotate-6"></i>
      <span>Tambah</span>
    </a>
  </div>

  <script>
    const mobileMenuButton = document.getElementById('mobile-menu-button');
    const mobileMenu = document.getElementById('mobile-menu');
    mobileMenuButton.addEventListener('click', () => {
      mobileMenu.classList.toggle('hidden');
      mobileMenuButton.innerHTML = mobileMenu.classList.contains('hidden')
        ? '<i class="fa-solid fa-bars text-lg"></i>'
        : '<i class="fa-solid fa-xmark text-lg"></i>';
    });
  </script>
</nav>
