<nav class="navbar-vertical navbar" style="background-color: #4b2b9a;">
    <div id="myScrollableElement" class="h-screen" data-simplebar>
        <!-- brand logo -->
        <div class="flex items-center px-6 py-3 mb-2 border-b border-violet-600">
            <div class="shadow-md bg-gray-50 rounded-full w-12 h-12 flex justify-center items-center">
                <img src="{{ asset('images/logo.png') }}" alt="Logo" class="h-8">
            </div>
            <div class="ml-4">
                <h5 class="text-white font-bold leading-2">Lembang Paku Masanda</h5>
            </div>
        </div>

        <!-- navbar nav -->
        @if (Auth::user()->role === 'super_admin')
            <ul class="space-y-1.5 p-2">
                <li>
                    <a class="group flex items-center px-4 py-2 rounded-lg transition-colors duration-200 text-gray-50 {{ request()->routeIs('super_admin.dashboard') ? 'bg-violet-200 text-gray-800' : 'hover:bg-violet-400' }}"
                        href="{{ route('super_admin.dashboard') }}">
                        <i class="fa-solid fa-house w-3"></i>
                        <span class="ml-3 font-medium">Dashboard</span>
                    </a>
                </li>

                <li class="pt-3 pb-1 font-bold px-4 text-xs uppercase text-gray-50 tracking-wider">Menu</li>

                <li class="relative">
                    <button
                        class="group flex items-center w-full px-4 py-2 rounded-lg transition-colors duration-200 text-gray-50 {{ request()->routeIs('super_admin.manage_village_profile.index') || request()->routeIs('super_admin.government_structure.index') || request()->routeIs('super_admin.gallery_index') ? 'bg-violet-400' : 'hover:bg-violet-400' }} focus:outline-none"
                        onclick="toggleDropdown(event, 'dropdown-menu-profile')">
                        <i class="fa-solid fa-list w-3"></i>
                        <span class="ml-3 font-medium">Menu Lembang</span>
                        <i class="fa-solid fa-chevron-down ml-auto"></i>
                    </button>
                    <ul id="dropdown-menu-profile" class="hidden mt-1 w-full bg-white/20 rounded-lg shadow-lg">
                        <li>
                            <a class="group flex items-center px-4 py-2 rounded-lg transition-colors duration-200 text-gray-50 {{ request()->routeIs('super_admin.manage_village_profile.index') ? 'bg-violet-200 text-gray-800' : 'hover:bg-violet-400' }}"
                                href="{{ route('super_admin.manage_village_profile.index') }}">
                                <i class="fa-solid fa-user w-3"></i>
                                <span class="ml-3 font-medium">Profile Lembang</span>
                            </a>
                        </li>
                        <li>
                            <a class="group flex items-center px-4 py-2 rounded-lg transition-colors duration-200 text-gray-50 {{ request()->routeIs('super_admin.government_structure.index') ? 'bg-violet-200 text-gray-800' : 'hover:bg-violet-400' }}"
                                href="{{ route('super_admin.government_structure.index') }}">
                                <i class="fa-solid fa-sitemap w-3"></i>
                                <span class="ml-3 font-medium">Struktur Organisasi</span>
                            </a>
                        </li>
                        <li>
                            <a class="group flex items-center px-4 py-2 rounded-lg transition-colors duration-200 text-gray-50 {{ request()->routeIs('super_admin.gallery_index') ? 'bg-violet-200 text-gray-800' : 'hover:bg-violet-400' }}"
                                href="{{ route('super_admin.gallery_index') }}">
                                <i class="fa-solid fa-images w-3"></i>
                                <span class="ml-3 font-medium">Galeri Kegiatan</span>
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="relative">
                    <button
                        class="group flex items-center w-full px-4 py-2 rounded-lg transition-colors duration-200 text-gray-50 {{ request()->routeIs('super_admin.village_event.index') ? 'bg-violet-400' : 'hover:bg-violet-400' }} focus:outline-none"
                        onclick="toggleDropdown(event, 'dropdown-menu-information')">
                        <i class="fa-solid fa-info-circle w-3"></i>
                        <span class="ml-3 font-medium">Informasi Lembang</span>
                        <i class="fa-solid fa-chevron-down ml-auto"></i>
                    </button>
                    <ul id="dropdown-menu-information" class="hidden mt-1 w-full bg-white/20 rounded-lg shadow-lg">
                        <li>
                            <a class="group flex items-center px-4 py-2 rounded-lg transition-colors duration-200 text-gray-50 {{ request()->routeIs('super_admin.village_event.index') ? 'bg-violet-200 text-gray-800' : 'hover:bg-violet-400' }}"
                                href="{{ route('super_admin.village_event.index') }}">
                                <i class="fa-solid fa-calendar-alt w-3"></i>
                                <span class="ml-3 font-medium">Kegiatan</span>
                            </a>
                        </li>
                        <li>
                            <a class="group flex items-center px-4 py-2 rounded-lg transition-colors duration-200 text-gray-50 {{ request()->routeIs('super_admin.village_strategy.index') ? 'bg-violet-200 text-gray-800' : 'hover:bg-violet-400' }}"
                                href="{{ route('super_admin.village_strategy.index') }}">
                                <i class="fa-solid fa-chart-line w-3"></i>
                                <span class="ml-3 font-medium">Strategi Pembangunan</span>
                            </a>
                        </li>
                        <li>
                            <a class="group flex items-center px-4 py-2 rounded-lg transition-colors duration-200 text-gray-50 {{ request()->routeIs('super_admin.village_program.index') ? 'bg-violet-200 text-gray-800' : 'hover:bg-violet-400' }}"
                                href="{{ route('super_admin.village_program.index') }}">
                                <i class="fa-solid fa-cogs w-3"></i>
                                <span class="ml-3 font-medium">Program Pembangunan</span>
                            </a>
                        </li>
                    </ul>
                </li>

                <li>
                    <a class="group flex items-center px-4 py-2 rounded-lg transition-colors duration-200 text-gray-50 {{ request()->routeIs('super_admin.hamlet_data.index') ? 'bg-violet-200 text-gray-800' : 'hover:bg-violet-400' }}"
                        href="{{ route('super_admin.hamlet_data.index') }}">
                        <i class="fa-solid fa-map-marker-alt w-3"></i>
                        <span class="ml-3 font-medium">Data Dusun</span>
                    </a>
                </li>

                <li>
                    <a class="group flex items-center px-4 py-2 rounded-lg transition-colors duration-200 text-gray-50 {{ request()->routeIs('super_admin.service.index') ? 'bg-violet-200 text-gray-800' : 'hover:bg-violet-400' }}"
                        href="{{ route('super_admin.service.index') }}">
                        <i class="fa-solid fa-book-open-reader w-3"></i>
                        <span class="ml-3 font-medium">Layanan Lembang</span>
                    </a>
                </li>
            </ul>
        @endif

        @if (Auth::user()->role === 'admin')
            <ul class="space-y-1.5 p-2">
                <li>
                    <a class="group flex items-center px-4 py-2 rounded-lg transition-colors duration-200 text-gray-50 {{ request()->routeIs('admin.dashboard') ? 'bg-violet-200 text-gray-800' : 'hover:bg-violet-400' }}"
                        href="{{ route('admin.dashboard') }}">
                        <i class="fa-solid fa-house w-3"></i>
                        <span class="ml-3 font-medium">Dashboard</span>
                    </a>
                </li>

                <li class="pt-3 pb-1 font-bold px-4 text-xs uppercase text-gray-50 tracking-wider">Menu</li>

                <li>
                    <a class="group flex items-center px-4 py-2 rounded-lg transition-colors duration-200 text-gray-50 {{ request()->routeIs('admin.population_data.index') ? 'bg-violet-200 text-gray-800' : 'hover:bg-violet-400' }}"
                        href="{{ route('admin.population_data.index') }}">
                        <i class="fa-solid fa-users w-3"></i>
                        <span class="ml-3 font-medium">Data Penduduk</span>
                    </a>
                </li>
            </ul>
        @endif
    </div>
</nav>

<script>
    function toggleDropdown(event, menuId) {
        const menu = document.getElementById(menuId);
        const button = event.currentTarget;

        menu.classList.toggle('hidden');

        if (menu.classList.contains('hidden')) {
            button.querySelector('i:last-child').classList.remove('fa-chevron-up');
            button.querySelector('i:last-child').classList.add('fa-chevron-down');
        } else {
            button.querySelector('i:last-child').classList.remove('fa-chevron-down');
            button.querySelector('i:last-child').classList.add('fa-chevron-up');
        }
    }
</script>
