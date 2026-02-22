@php
    $isHome = request()->is('/');
@endphp

<nav x-data="{ 
        isScrolled: false, 
        isHome: {{ $isHome ? 'true' : 'false' }},
        mobileMenuOpen: false
     }"
     @scroll.window="isScrolled = (window.pageYOffset > 20)"
     class="fixed top-0 left-0 w-full z-50 text-white transition-all duration-500 ease-in-out"
     :class="(!isHome || isScrolled || mobileMenuOpen) ? 'bg-[#86423B] shadow-lg' : 'bg-transparent py-4'">

    {{-- ============================================================== --}}
    {{-- TAMPILAN DESKTOP (Hidden di Mobile/Tablet) --}}
    {{-- ============================================================== --}}
    <div class="hidden lg:block">
        {{-- BAGIAN ATAS: KONTAK & LOGO --}}
        <div class="w-full px-12 flex justify-between items-center py-4 relative">
            
            {{-- Email --}}
            <div class="flex items-center gap-2">
                <a href="mailto:reposearsitek@gmail.com" class="interactable flex items-center gap-2 text-white font-bold no-underline text-sm transition-transform duration-300 hover:scale-105 group">
                    <img src="{{ asset('images/Mail.svg') }}" alt="Email Icon" class="w-6 h-6 drop-shadow-glow group-hover:drop-shadow-lg">
                    <span class="drop-shadow-glow">reposearsitek@gmail.com</span>
                </a>
            </div>

            {{-- Logo Tengah --}}
            <div class="absolute left-1/2 transform -translate-x-1/2 top-1/2 -translate-y-1/2">
                <a href="/" class="interactable block group">
                    <img src="{{ asset('images/LogoWhite.png')}}" alt="Logo Repose" 
                          class="h-12 w-auto transition-transform duration-500 ease-out group-hover:scale-110 group-hover:drop-shadow-md">
                </a>
            </div>

            {{-- Telepon --}}
            <div class="flex items-center gap-2">
                <a href="tel:+622122796988" class="interactable flex items-center gap-2 text-white font-bold no-underline text-sm transition-transform duration-300 hover:scale-105 group">
                    <img src="{{ asset('images/Phone.svg') }}" alt="Phone Icon" class="w-6 h-6 drop-shadow-glow group-hover:drop-shadow-lg">
                    <span class="drop-shadow-glow">(021) 22796988</span>
                </a>
            </div>
        </div>

        {{-- Garis Pemisah --}}
        <div class="w-full">
            <div class="border-t border-white/30 w-full transition-opacity duration-500" :class="isScrolled ? 'opacity-30' : 'opacity-80'"></div>
        </div>

        {{-- BAGIAN BAWAH: MENU NAVIGASI --}}
        <div class="w-full px-12 flex justify-center items-center py-6 text-sm drop-shadow-glow">
             
            @auth('admin')
                {{-- MODE ADMIN DESKTOP --}}
                <div class="flex items-center gap-12">
                    @foreach(['/' => 'Beranda', '/about' => 'Tentang Kami', '/service' => 'Layanan', '/projects' => 'Proyek'] as $link => $label)
                        <a href="{{ $link }}" class="interactable relative text-white no-underline font-bold transition-all duration-300 group hover:text-white/80">
                            {{ $label }}
                            {{-- Logic Active State: Cek URL atau jika Proyek, cek sub-halaman projects --}}
                            <span class="absolute -bottom-1 left-0 w-0 h-[2px] bg-white transition-all duration-300 ease-out group-hover:w-full 
                            {{ (request()->is(ltrim($link, '/'))) || ($link == '/projects' && request()->is('projects*')) ? 'w-full' : '' }}"></span>
                        </a>
                    @endforeach

                    {{-- Dropdown Admin --}}
                    <div x-data="{ open: false }" @click.outside="open = false" class="relative">
                        <button @click="open = ! open" class="interactable flex items-center gap-2 text-white bg-white/10 px-4 py-2 no-underline font-bold transition-transform duration-200 hover:scale-105 drop-shadow-glow border border-white/20">
                            <span class="text-xs uppercase tracking-wider">{{ auth('admin')->user()->name }}</span> 
                            <svg class="w-4 h-4 transition-transform duration-300" :class="{ 'transform rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>
                        
                        <div x-show="open" x-transition x-cloak class="absolute right-0 mt-3 w-48 rounded-md shadow-xl bg-white ring-1 ring-black ring-opacity-5 z-50 text-gray-800 overflow-hidden">
                            <div class="py-1">
                                <a href="{{ route('projects.create') }}" class="interactable block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-[#86423B]/10 hover:text-[#86423B] transition flex items-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                                    <span>Tambah Proyek</span>
                                </a>
                                <div class="border-t border-gray-100">
                                    <form method="POST" action="{{ route('admin.logout') }}">
                                        @csrf
                                        <button type="submit" class="interactable block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition flex items-center gap-2">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                                            <span>Keluar</span>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div> 
                    </div> 
                </div> 
            @else
                {{-- MODE PUBLIK DESKTOP --}}
                <div class="flex justify-center items-center gap-16">
                    @foreach([
                        '/' => 'Beranda', 
                        '/about' => 'Tentang Kami', 
                        '/service' => 'Layanan', 
                        '/projects' => 'Proyek'
                    ] as $url => $label)
                        <a href="{{ $url }}" class="interactable relative text-white no-underline font-bold transition-all duration-300 group hover:text-white/80">
                            {{ $label }}
                            <span class="absolute -bottom-2 left-0 w-0 h-[2px] bg-white transition-all duration-300 ease-out group-hover:w-full 
                            {{ (request()->is(ltrim($url, '/'))) || ($url == '/projects' && request()->is('projects*')) ? 'w-full' : '' }}"></span>
                        </a>
                    @endforeach
                </div>
            @endauth
        </div>
    </div>


    {{-- ============================================================== --}}
    {{-- TAMPILAN MOBILE & TABLET (Hamburger Menu) --}}
    {{-- ============================================================== --}}
    <div class="lg:hidden">
        <div class="flex justify-between items-center px-6 py-4">
            {{-- Logo Kiri --}}
            <a href="/" class="interactable">
                <img src="{{ asset('images/LogoWhite.png')}}" alt="Logo Repose" class="h-10 w-auto">
            </a>

            {{-- Hamburger Button --}}
            <button @click="mobileMenuOpen = !mobileMenuOpen" class="interactable text-white focus:outline-none">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path x-show="!mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    <path x-show="mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        {{-- Mobile Dropdown Menu --}}
        <div x-show="mobileMenuOpen" 
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 -translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-2"
             class="absolute top-full left-0 w-full bg-[#86423B] border-t border-white/10 shadow-xl overflow-hidden">
            
            <div class="flex flex-col p-6 space-y-4">
                {{-- Menu Links --}}
                @foreach([
                    '/' => 'Beranda', 
                    '/about' => 'Tentang Kami', 
                    '/service' => 'Layanan', 
                    '/projects' => 'Proyek'
                ] as $url => $label)
                    <a href="{{ $url }}" class="block text-white font-bold text-lg border-b border-white/10 pb-2 hover:text-white/70 hover:pl-2 transition-all">
                        {{ $label }}
                    </a>
                @endforeach

                {{-- Admin Menu Mobile --}}
                @auth('admin')
                    <div class="mt-4 pt-4 border-t border-white/30">
                        <p class="text-xs uppercase text-white/60 mb-2">Admin Panel</p>
                        <p class="text-white font-bold mb-4">Halo, {{ auth('admin')->user()->name }}</p>
                        
                        <a href="{{ route('projects.create') }}" class="block text-white mb-3 flex items-center gap-2">
                             <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                             Tambah Proyek
                        </a>
                        
                        <form method="POST" action="{{ route('admin.logout') }}">
                            @csrf
                            <button type="submit" class="text-red-300 font-bold flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                                Keluar
                            </button>
                        </form>
                    </div>
                @endauth

                {{-- Contact Info Mobile (Pindah ke bawah) --}}
                <div class="mt-6 pt-6 border-t-2 border-white/20 flex flex-col gap-4">
                    <a href="mailto:reposearsitek@gmail.com" class="flex items-center gap-3 text-white text-sm opacity-80">
                        <img src="{{ asset('images/Mail.svg') }}" class="w-5 h-5">
                        reposearsitek@gmail.com
                    </a>
                    <a href="tel:+622122796988" class="flex items-center gap-3 text-white text-sm opacity-80">
                        <img src="{{ asset('images/Phone.svg') }}" class="w-5 h-5">
                        (021) 22796988
                    </a>
                </div>
            </div>
        </div>
    </div>
</nav>