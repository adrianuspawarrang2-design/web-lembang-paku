<nav class="fixed w-full bg-gray-200 dark:bg-gray-800 shadow-lg z-50">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex justify-between items-center h-16">
            <!-- Logo -->
            <div class="flex items-center">
                <div class="shadow p-1 rounded-full mr-2">
                    <img src="{{ asset('images/logo.png') }}" alt="logo" class="w-6">
                </div>
                <span class="text-xl font-bold text-gray-900 dark:text-gray-100">Lembang Paku</span>
            </div>

            <!-- Menu Desktop -->
            <div id="desktop-menu" class="hidden md:flex space-x-8">
                <a href="{{ url('/') }}"
                    class="relative inline-block pb-1 transition
                    {{ request()->is('/') ? 'text-gray-900 dark:text-white after:content-[\'\'] after:absolute after:bottom-0 after:left-1/2 after:-translate-x-1/2 after:w-10 after:border-b-2 after:border-blue-600' : 'text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-gray-100' }}">
                    Home
                </a>
                <a href="{{ route('gallery') }}"
                    class="relative inline-block pb-1 transition
                    {{ request()->routeIs('gallery') ? 'text-gray-900 dark:text-white after:content-[\'\'] after:absolute after:bottom-0 after:left-1/2 after:-translate-x-1/2 after:w-10 after:border-b-2 after:border-blue-600' : 'text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-gray-100' }}">
                    Galeri
                </a>
                <a href="{{ route('activities.index') }}"
                    class="relative inline-block pb-1 transition
                    {{ request()->routeIs('activities.index') ? 'text-gray-900 dark:text-white after:content-[\'\'] after:absolute after:bottom-0 after:left-1/2 after:-translate-x-1/2 after:w-10 after:border-b-2 after:border-blue-600' : 'text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-gray-100' }}">
                    Informasi
                </a>
                <a href="{{ route('government_structure.index') }}"
                    class="relative inline-block pb-1 transition
                    {{ request()->routeIs('government_structure.index') ? 'text-gray-900 dark:text-white after:content-[\'\'] after:absolute after:bottom-0 after:left-1/2 after:-translate-x-1/2 after:w-10 after:border-b-2 after:border-blue-600' : 'text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-gray-100' }}">
                    Struktur Pemerintahan
                </a>
                <a href="{{ route('service.index') }}"
                    class="relative inline-block pb-1 transition
                    {{ request()->routeIs('service.index') ? 'text-gray-900 dark:text-white after:content-[\'\'] after:absolute after:bottom-0 after:left-1/2 after:-translate-x-1/2 after:w-10 after:border-b-2 after:border-blue-600' : 'text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-gray-100' }}">
                    Layanan Masyarakat
                </a>
            </div>

            <!-- Mobile Menu Button -->
            <div class="md:hidden">
                <button id="mobile-menu-button"
                    class="p-2 rounded-md text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-gray-100">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>
        </div>
    </div>
</nav>

<!-- Mobile Menu -->
<div id="mobile-menu" class="hidden fixed top-0 right-0 w-64 h-full bg-white dark:bg-gray-800 shadow-lg z-50">
    <button id="close-menu"
        class="absolute top-4 right-4 p-2 rounded-md text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-gray-100">
        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
        </svg>
    </button>
    <div class="flex flex-col items-center pt-8 space-y-4 p-4">
        <a href="{{ url('/') }}"
            class="text-gray-600 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400 transition">Home</a>

        <a href="{{ route('gallery') }}"
            class="text-gray-600 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400 transition">Galeri</a>

        <a href="{{ route('activities.index') }}"
            class="text-gray-600 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400 transition">Informasi</a>

        <a href="{{ route('government_structure.index') }}"
            class="text-gray-600 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400 transition">Struktur Pemerintahan</a>

        <a href="{{ route('service.index') }}"
            class="text-gray-600 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400 transition">Layanan Masyarakat</a>
    </div>
</div>

<!-- Script for Menu Toggle -->
<script>
    const mobileMenuButton = document.getElementById('mobile-menu-button');
    const mobileMenu = document.getElementById('mobile-menu');
    const desktopMenu = document.getElementById('desktop-menu');
    const closeMenuButton = document.getElementById('close-menu');

    function closeAllMenus() {
        mobileMenu.classList.add('hidden');
        desktopMenu.classList.remove('hidden'); // Optional: show desktop again if hidden
    }

    mobileMenuButton.addEventListener('click', () => {
        mobileMenu.classList.remove('hidden');
    });

    closeMenuButton.addEventListener('click', () => {
        mobileMenu.classList.add('hidden');
    });

    window.addEventListener('resize', () => {
        if (window.innerWidth >= 768) {
            closeAllMenus();
        }
    });

    document.addEventListener('click', (e) => {
        if (!e.target.closest('#mobile-menu') &&
            !e.target.closest('#mobile-menu-button')) {
            mobileMenu.classList.add('hidden');
        }
    });
</script>
