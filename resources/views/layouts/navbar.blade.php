<nav class="h-14 px-6 py-[10px] flex items-center justify-between z-40 text-black bg-violet-100 shadow"
    style="position: sticky; top: 0;">
    <a id="nav-toggle" href="#" class="text-black">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
            class="w-6 h-6">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
        </svg>
    </a>

    <ul class="flex ml-auto items-center">
        <li class="dropdown ml-2">
            <a class="rounded-full" href="#" role="button" id="dropdownUser" data-bs-toggle="dropdown"
                aria-haspopup="true" aria-expanded="false">
                <div class="flex items-center space-x-2 focus:outline-none">
                    <div class="relative">
                        <img src="{{ asset('images/admin_logo.png') }}" alt="Profile"
                            class="w-10 h-10 rounded-full border-2 border-white shadow-sm">
                        <div class="absolute bottom-0 right-0 w-3 h-3 bg-green-600 rounded-full border-2 border-white">
                        </div>
                    </div>
                    <div class="text-left block">
                        <p class="text-sm font-medium text-gray-800">{{ Auth::guard('web')->user()->name }}</p>
                    </div>
                    <i class="fa-solid fa-chevron-down text-black text-sm"></i>
                </div>
            </a>
            <div class="dropdown-menu dropdown-menu-end p-2" aria-labelledby="dropdownUser">
                <div class="px-4 pb-0 pt-2">
                    <div class="leading-4">
                        <h5 class="mb-1">{{ Auth::guard('web')->user()->name }}</h5>
                    </div>
                    <div class="border-b mt-3"></div>
                </div>

                <ul class="list-unstyled">
                    {{-- <li>
                        <a href="{{ route('profile.edit') }}"
                            class="flex items-center px-3 py-2 text-sm text-gray-700 hover:bg-gray-100 rounded-lg transition-colors">
                            <i class="fa-regular fa-user mr-2 text-gray-500"></i>
                            Edit Profile
                        </a>
                    </li> --}}
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                class="w-full flex items-center px-3 py-2 text-sm text-red-600 hover:bg-red-50 rounded-lg 
                                           transition-colors mt-1">
                                <i class="fa-solid fa-right-from-bracket mr-2"></i>
                                {{ __('Sign Out') }}
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </li>
    </ul>
</nav>
