@extends('layouts.main')

@section('styles')
    <style>
        /* Mencegah horizontal scroll */
        body, html { overflow-x: hidden; }
    </style>
@endsection

@section('content')

<div class="w-full font-sans text-gray-800 bg-gray-50 relative min-h-screen overflow-x-hidden">
    
    {{-- Background Texture --}}
    <div class="absolute inset-0 pointer-events-none" 
         style="background-image: radial-gradient(#86423B 1px, transparent 1px); background-size: 32px 32px; opacity: 0.05;">
    </div>

    {{-- ======================================================================= --}}
    {{-- 1. HEADER SECTION --}}
    {{-- ======================================================================= --}}
    <div class="w-full px-6 md:px-12 pt-24 pb-16 md:pt-32 md:pb-24 relative z-10 border-b-2 border-gray-200">
        
        <div class="absolute inset-0 pointer-events-none opacity-20" 
             style="background-image: linear-gradient(hsla(0, 0%, 0%, 0.2) 0.5px, transparent 1px), linear-gradient(90deg, hsla(0, 0%, 0%, 0.2) 0.5px, transparent 1px); background-size: 40px 40px;">
        </div>
        
        <div class="absolute bottom-0 left-0 w-full h-20 md:h-32 bg-gradient-to-t from-gray-50 to-transparent"></div>

        <div class="flex flex-col lg:flex-row items-start lg:items-end justify-between gap-8 md:gap-16 relative z-10" data-aos="fade-up">
            
            <div class="max-w-4xl w-full">
                <div class="flex items-center gap-3 md:gap-4 mb-4 md:mb-6 group w-fit">
                    <div class="w-8 md:w-12 h-[3px] bg-[#86423B] group-hover:w-16 md:group-hover:w-24 transition-all duration-500 ease-out"></div>
                    <span class="text-[#86423B] font-bold tracking-[0.2em] md:tracking-[0.25em] text-xs md:text-sm uppercase">Portofolio Kami</span>
                </div>
                
                {{-- Font Responsif --}}
                <h1 class="text-5xl sm:text-6xl md:text-8xl font-black text-gray-900 leading-[0.95] tracking-tight">
                    <span class="transition-colors duration-500 hover:text-[#86423B] cursor-default">
                        Karya
                    </span> 
                    <br> 
                    <span class="inline-block text-transparent bg-clip-text bg-gradient-to-r from-[#86423B] to-[#5e2d28] transition-transform duration-500 hover:scale-[1.02] cursor-default origin-left hover:drop-shadow-sm">
                        Pilihan.
                    </span>
                </h1>
            </div>

            <div class="w-full lg:max-w-xl p-6 md:p-8 bg-white/80 backdrop-blur-md border border-white/50 shadow-lg border-l-[6px] border-l-[#86423B] hover:bg-white transition-all duration-300 group mt-6 lg:mt-0">
                <p class="text-gray-700 leading-relaxed text-sm md:text-lg text-justify font-medium group-hover:text-black transition-colors">
                    Menampilkan koleksi proyek terbaik kami. Dari hunian nyaman hingga ruang komersial yang fungsional, setiap karya dibangun dengan presisi, dedikasi, dan standar kualitas tinggi.
                </p>
            </div>
        </div>
    </div>

    {{-- ======================================================================= --}}
    {{-- 2. PROJECT GRID SECTION --}}
    {{-- ======================================================================= --}}
    <div class="w-full px-6 md:px-12 py-16 md:py-24 relative z-10">

        {{-- Admin Action: Add Project --}}
        @auth('admin')
            <div class="mb-8 md:mb-12 flex justify-start md:justify-end" data-aos="fade-in">
                <a href="{{ route('projects.create') }}" 
                   class="group relative inline-flex items-center justify-center px-10 py-4 w-full md:w-auto overflow-hidden font-bold text-xs uppercase tracking-[0.2em] shadow-xl transition-all duration-300 border border-[#86423B] text-[#86423B] hover:text-white hover:shadow-2xl">
                    
                    <span class="absolute inset-0 w-full h-full bg-[#86423B] -translate-x-full group-hover:translate-x-0 transition-transform duration-500 ease-out"></span>
                    
                    <span class="relative flex items-center gap-3">
                        <svg class="w-5 h-5 transform group-hover:rotate-90 transition-transform duration-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        <span>Tambah Proyek Baru</span>
                    </span>
                </a>
            </div>
        @endauth

        {{-- Notification Popup (Responsif: Bawah Tengah di Mobile, Kanan Bawah di Desktop) --}}
        @if(session('success') || session('error'))
            <div x-data="{ show: true }"
                 x-init="setTimeout(() => show = false, 3000)"
                 x-show="show"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-10 scale-90"
                 x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                 x-transition:leave="transition ease-in duration-300"
                 x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                 x-transition:leave-end="opacity-0 translate-y-10 scale-90"
                 class="fixed bottom-4 left-4 right-4 md:left-auto md:bottom-10 md:right-10 z-[9999] flex items-stretch shadow-[0_20px_50px_rgba(0,0,0,0.15)] drop-shadow-xl w-auto md:min-w-[350px]"
                 style="display: none;"> 
                
                <div class="bg-[#86423B] w-2"></div>

                <div class="bg-white border border-gray-200 p-4 md:p-6 flex items-center gap-4 md:gap-5 w-full">
                    <div class="flex-shrink-0">
                        <div class="w-10 h-10 md:w-12 md:h-12 border-2 border-[#86423B] flex items-center justify-center text-[#86423B]">
                            @if(session('error'))
                                <svg class="w-5 h-5 md:w-6 md:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                            @else
                                <svg class="w-5 h-5 md:w-6 md:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            @endif
                        </div>
                    </div>

                    <div class="flex flex-col">
                        <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Notifikasi</span>
                        <span class="text-xs md:text-sm font-black text-gray-900 uppercase tracking-tight leading-tight">
                            {{ session('success') ?? session('error') }}
                        </span>
                    </div>

                    <button @click="show = false" class="ml-auto text-gray-300 hover:text-[#86423B] transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
            </div>
        @endif

        {{-- Grid Content --}}
        @if($projects->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 md:gap-8">
                @foreach($projects as $index => $project)
                    <div class="interactable h-full" data-aos="fade-up" data-aos-delay="{{ $index * 50 }}">
                        <x-project-card :project="$project" />
                    </div>
                @endforeach
            </div>

            {{-- Pagination --}}
            <div class="mt-16 md:mt-20">
                {{ $projects->links() }}
            </div>

        @else
            {{-- Empty State --}}
            <div class="flex flex-col items-center justify-center py-16 md:py-24 bg-white border-2 border-dashed border-gray-300 hover:border-[#86423B] transition-colors duration-300 group px-4 text-center">
                <div class="p-4 md:p-6 bg-gray-50 mb-6 group-hover:scale-110 transition-transform duration-300">
                    <svg class="h-12 w-12 md:h-16 md:w-16 text-gray-300 group-hover:text-[#86423B] transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                    </svg>
                </div>
                <h3 class="text-lg md:text-xl font-bold text-gray-900 mb-2 uppercase tracking-wider">Belum Ada Proyek</h3>
                <p class="text-gray-500 text-xs md:text-sm mb-8">Saat ini belum ada data proyek yang diunggah ke dalam sistem.</p>
                
                @auth('admin')
                    <a href="{{ route('projects.create') }}" class="interactable inline-block bg-[#86423B] text-white text-xs md:text-sm font-bold py-4 px-10 border-2 border-[#86423B] hover:bg-transparent hover:text-[#86423B] transition-all duration-300 uppercase tracking-[0.1em] shadow-lg hover:shadow-none w-full md:w-auto">
                        Unggah Proyek Baru
                    </a>
                @endauth
            </div>
        @endif
    </div>

</div>

@endsection