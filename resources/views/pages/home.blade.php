@extends('layouts.main')

@section('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/glightbox/dist/css/glightbox.min.css" />
    <style>
        /* Mencegah scroll horizontal di HP */
        body, html { overflow-x: hidden; }
    </style>
@endsection

@section('content')

{{-- Global Background Texture --}}
<div class="w-full font-sans text-gray-800 relative bg-gray-50 overflow-hidden">
    <div class="absolute inset-0 pointer-events-none" style="background-image: radial-gradient(#86423B 1px, transparent 1px); background-size: 30px 30px; opacity: 0.08;"></div>

    {{-- ======================================================================= --}}
    {{-- 1. HERO SECTION --}}
    {{-- ======================================================================= --}}
    <section class="relative w-full h-screen min-h-[600px] bg-gray-900 overflow-hidden z-0">
        {{-- Slider Logic --}}
        <div x-data="{ active: 0, total: {{ $featuredProjects->count() }}, interval: null }"
             x-init="interval = setInterval(() => { active = (active + 1) % total }, 6000)"
             class="absolute inset-0">
            
            {{-- Static Content (Text & Nav) --}}
            <div class="absolute inset-0 z-20 flex items-center pointer-events-none">
                {{-- Container: Pada mobile pakai flex-col agar rapi, Desktop tetap row --}}
                <div class="w-full h-full md:h-auto px-6 md:px-12 flex flex-col md:flex-row justify-center md:justify-between items-center pt-20 md:pt-0">
                    
                    {{-- Left Content: Title & CTA --}}
                    <div class="pointer-events-auto max-w-4xl w-full text-center md:text-left">
                        <h1 data-aos="fade-down" data-aos-duration="1200" class="text-4xl sm:text-5xl lg:text-7xl font-bold leading-tight text-white drop-shadow-lg mb-4 md:mb-6 interactable cursor-default transform transition-transform duration-700 ease-out hover:scale-[1.02] origin-center md:origin-left">
                            KONSTRUKSI <br> 
                            <span>ARSITEKTUR & INTERIOR</span>
                        </h1>
                        
                        <p data-aos="fade-up" data-aos-delay="200" class="text-base md:text-lg text-white font-medium mb-8 md:mb-10 max-w-xl mx-auto md:mx-0 md:border-l-4 border-[#86423B] md:pl-6 interactable cursor-default transform transition-transform duration-700 ease-out hover:scale-[1.02] origin-left">
                            Mitra Terpercaya Dalam Jasa Konstruksi, Arsitek, dan Interior.
                        </p>
                        
                        <div data-aos="fade-up" data-aos-delay="400" class="flex flex-col sm:flex-row gap-4 justify-center md:justify-start">
                            <a href="#featured-projects" class="interactable group relative overflow-hidden bg-[#86423B] text-white border-2 border-[#86423B] font-bold text-sm py-4 w-full sm:w-auto md:min-w-[280px] text-center transition-all duration-300 ease-in-out hover:bg-transparent hover:text-white uppercase tracking-[0.1em]">
                                <span class="relative z-10">LIHAT PROYEK</span>
                            </a>
                            <a href="/about" class="interactable group relative overflow-hidden bg-transparent text-white border-2 border-white font-bold text-sm py-4 w-full sm:w-auto md:min-w-[280px] text-center transition-all duration-300 ease-in-out hover:bg-white hover:text-[#86423B] uppercase tracking-[0.1em]">
                                <span class="relative z-10">HUBUNGI KAMI</span>
                            </a>
                        </div>
                    </div>

                    {{-- Right Content: Social Media --}}
                    <div data-aos="fade-left" data-aos-delay="600" class="flex flex-row md:flex-col gap-5 md:gap-8 pointer-events-auto items-center mt-8 md:mt-20">
                        <a href="https://api.whatsapp.com/send/?phone=6281317565990&text&type=phone_number&app_absent=0" class="interactable hover:scale-110 transition-transform duration-500 ease-out">
                            <img src="{{ asset('images/whatsapp.svg') }}" alt="WhatsApp" class="w-6 h-6 md:w-8 md:h-8 drop-shadow-md">
                        </a>
                        
                        <a href="https://www.instagram.com/reposekontraktor" class="interactable hover:scale-110 transition-transform duration-500 ease-out">
                            <img src="{{ asset('images/instagram.svg') }}" alt="Instagram" class="w-6 h-6 md:w-8 md:h-8 drop-shadow-md">
                        </a>
                        
                        <a href="#" class="interactable hover:scale-110 transition-transform duration-500 ease-out">
                            <img src="{{ asset('images/tiktok.svg') }}" alt="TikTok" class="w-6 h-6 md:w-8 md:h-8 drop-shadow-md">
                        </a>
                        
                        <a href="#" class="interactable hover:scale-110 transition-transform duration-500 ease-out">
                            <img src="{{ asset('images/tokped.svg') }}" alt="Tokopedia" class="w-6 h-6 md:w-8 md:h-8 drop-shadow-md">
                        </a>
                        
                        <a href="#" class="interactable hover:scale-110 transition-transform duration-500 ease-out">
                            <img src="{{ asset('images/shopee.svg') }}" alt="Shopee" class="w-7 h-7 md:w-9 md:h-9 drop-shadow-md">
                        </a>
                    </div>
                </div>
            </div>

            {{-- Slider Images & Info Box --}}
            @foreach($featuredProjects as $index => $project)
                <div x-show="active === {{ $index }}" 
                     x-transition:enter="transition-opacity duration-1000 ease-in-out"
                     x-transition:enter-start="opacity-0"
                     x-transition:enter-end="opacity-100"
                     x-transition:leave="transition-opacity duration-1000 ease-in-out"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0"
                     class="absolute inset-0">
                    
                    {{-- Background Image --}}
                    <img src="{{ asset('storage/' . $project->cover_image) }}" alt="{{ $project->title }}" class="absolute inset-0 w-full h-full object-cover transition-transform duration-[10000ms] ease-linear transform" :class="active === {{ $index }} ? 'scale-110' : 'scale-100'">
                    <div class="absolute inset-0 bg-black/40 mix-blend-multiply"></div>

                    {{-- Hidden Gallery Logic for Lightbox --}}
                    <div class="hidden">
                        @if($project->gallery_images && count($project->gallery_images) > 0)
                            @foreach($project->gallery_images as $gIndex => $image)
                                <a href="{{ asset('storage/' . $image) }}" 
                                   @if($gIndex === 0) id="home-trigger-{{ $project->id }}" @endif
                                   class="glightbox"
                                   data-gallery="home-gallery-{{ $project->id }}">
                                </a>
                            @endforeach
                        @else
                            <a href="{{ asset('storage/' . $project->cover_image) }}" 
                               id="home-trigger-{{ $project->id }}"
                               class="glightbox"
                               data-gallery="home-gallery-{{ $project->id }}">
                            </a>
                        @endif
                    </div>

                    <div class="absolute bottom-0 right-0 z-30 hidden lg:block" 
                         x-show="active === {{ $index }}"
                         x-transition:enter="transition-all duration-700 ease-out delay-300"
                         x-transition:enter-start="opacity-0 transform translate-y-full"
                         x-transition:enter-end="opacity-100 transform translate-y-0"
                         x-transition:leave="transition-all duration-300 ease-in"
                         x-transition:leave-start="opacity-100"
                         x-transition:leave-end="opacity-0">
                        
                        <div class="w-[750px] h-[180px] bg-[#86423B] flex shadow-2xl overflow-hidden group border-t-4 border-[#462D2B] interactable" onclick="document.getElementById('home-trigger-{{ $project->id }}').click();">
                            <div class="w-[340px] p-8 flex flex-col justify-between h-full relative z-10">
                                <div>
                                    <div class="flex items-center gap-2 mb-2">
                                        <div class="w-3 h-[1px] bg-white/50"></div>
                                        <p class="text-[10px] uppercase tracking-[0.2em] text-white/70 font-medium">Karya Pilihan</p>
                                    </div>
                                    <h3 class="text-2xl font-black text-white leading-none tracking-tight line-clamp-1 transition-transform duration-500 group-hover:scale-[1.02] origin-left" title="{{ $project->title }}">{{ $project->title }}</h3>
                                    @if($project->location)
                                        <p class="text-xs text-white/80 mt-3 flex items-center gap-2 font-medium uppercase tracking-wider">
                                            <svg class="w-3.5 h-3.5 opacity-70" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                            {{ $project->location }}
                                        </p>
                                    @endif
                                </div>
                                <div>
                                    <a href="javascript:void(0);" class="group/btn inline-flex items-center gap-2 text-white text-[11px] font-bold hover:text-white/80 transition-all duration-300 uppercase tracking-wider cursor-pointer">
                                        <span>Lihat Galeri</span>
                                        <svg class="w-3 h-3 transform group-hover/btn:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                                    </a>
                                </div>
                            </div>
                            
                            {{-- Mini Thumbnail Preview --}}
                            <div class="flex-1 bg-[#653A35] flex items-center justify-center gap-4 h-full relative hover:bg-[#5a332e] transition-colors duration-500">
                                 @if($project->gallery_images && count($project->gallery_images) > 0)
                                    @foreach(collect($project->gallery_images)->take(2) as $galleryImage)
                                        <div class="w-[180px] h-[130px] bg-gray-900 shadow-lg flex-shrink-0 relative group/mini overflow-hidden cursor-pointer hover:transition-all duration-500 hover:scale-105">
                                            <img src="{{ asset('storage/' . $galleryImage) }}" alt="Gallery" class="w-full h-full object-cover opacity-80 group-hover/mini:opacity-100 transition duration-700 ease-out">
                                        </div>
                                    @endforeach
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach

            {{-- Slider Indicators --}}
            <div class="absolute bottom-10 left-1/2 transform -translate-x-1/2 flex gap-3 z-30">
                @foreach($featuredProjects as $index => $p)
                    <button @click="active = {{ $index }}; clearInterval(interval);" class="interactable h-1.5 rounded-none transition-all duration-300 shadow-sm hover:scale-125" :class="active === {{ $index }} ? 'bg-[#86423B] w-8 md:w-12' : 'bg-white/50 w-3 md:w-4 hover:bg-white'"></button>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ======================================================================= --}}
    {{-- 2. FEATURES SECTION --}}
    {{-- ======================================================================= --}}
    <section class="pt-16 md:pt-24 bg-[#86423B] relative overflow-hidden flex flex-col">
        <div class="absolute inset-0 opacity-10 pointer-events-none" style="background-image: radial-gradient(#ffffff 1.5px, transparent 1.5px); background-size: 24px 24px;"></div>

        <div class="container mx-auto max-w-[1440px] px-6 md:px-12 relative z-10 flex-1">
            <div class="text-center mb-12 md:mb-16 text-white" data-aos="fade-up">
                <span class="block text-white/60 font-bold tracking-[0.2em] text-xs uppercase mb-2">MENGAPA MEMILIH KAMI</span>
                
                <h2 class="text-3xl md:text-5xl font-bold mb-4 tracking-tight transform transition-transform duration-700 ease-out hover:scale-[1.02] interactable cursor-default inline-block">
                    Ruang Berkualitas, Hidup Lebih Tenang
                </h2>
                
                <div class="w-24 h-1 bg-white/50 mx-auto mb-6 md:mb-8"></div>
                
                <p class="max-w-4xl mx-auto text-base md:text-xl drop-shadow-md text-white/90 leading-relaxed font-light transform transition-transform duration-700 ease-out hover:scale-[1.01] interactable cursor-default">
                    Dengan pengalaman lebih dari 10 tahun, REPOSE hadir sebagai partner terpercaya untuk mewujudkan desain, arsitektur, dan konstruksi yang presisi.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 md:gap-8 mb-16 md:mb-24">
                @foreach([
                    ['icon' => 'trophy_icon.svg', 'title' => 'Pengalaman Teruji', 'desc' => 'Didukung tenaga ahli berpengalaman dan berdedikasi tinggi.'],
                    ['icon' => null, 'svg' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z', 'title' => 'Tim Profesional', 'desc' => 'Tim solid yang bekerja sama untuk hasil terbaik.'],
                    ['icon' => null, 'svg' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z', 'title' => 'Tepat Waktu', 'desc' => 'Waktu adalah komitmen. Proyek selesai sesuai target.'],
                    ['icon' => null, 'svg' => 'M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z', 'title' => 'Desain Inovatif', 'desc' => 'Solusi kreatif dan modern selaras dengan kebutuhan klien.']
                ] as $index => $item)
                <div data-aos="fade-up" data-aos-delay="{{ $index * 100 }}" class="interactable group relative bg-white p-8 md:p-10 flex flex-col items-center justify-center text-center shadow-xl hover:-translate-y-2 transition-all duration-500 min-h-[350px] md:min-h-[380px] border-2 border-transparent hover:border-white/20">
                    <div class="w-16 h-16 md:w-20 md:h-20 bg-[#86423B] flex items-center justify-center text-white mb-6 md:mb-8 shadow-lg group-hover:scale-110 group-hover:rotate-3 transition-transform duration-500 rounded-none">
                        @if($item['icon'])
                            <img src="/images/{{ $item['icon'] }}" alt="Icon" class="w-8 h-8 md:w-10 md:h-10 brightness-0 invert">
                        @else
                            <svg class="w-8 h-8 md:w-10 md:h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $item['svg'] }}"></path></svg>
                        @endif
                    </div>
                    <h3 class="text-lg md:text-xl font-bold text-gray-900 mb-3 md:mb-4 uppercase tracking-wide transition-transform duration-300 group-hover:scale-105">{{ $item['title'] }}</h3>
                    <p class="text-sm text-gray-500 leading-relaxed">{{ $item['desc'] }}</p>
                    <div class="absolute bottom-0 left-0 h-2 bg-[#462D2B] w-0 group-hover:w-full transition-all duration-500"></div>
                </div>
                @endforeach
            </div>
        </div>

        {{-- CTA Bar --}}
        <div class="w-full bg-[#56312d] mt-auto relative z-20">
            <div class="container mx-auto max-w-[1440px] px-6 md:px-12 py-8 flex flex-col md:flex-row items-center justify-between">
                <div class="mb-6 md:mb-0 text-center md:text-left" data-aos="fade-right">
                    <h3 class="text-2xl md:text-3xl font-bold text-white leading-tight transform transition-transform duration-500 hover:scale-[1.01] origin-center md:origin-left interactable cursor-default">Siap Mewujudkan Bangunan Impian?</h3>
                    <p class="text-white/60 text-sm font-md mt-2 uppercase tracking-widest">Konsultasikan dengan kami hari ini.</p>
                </div>
                
                <a href="/service" data-aos="fade-left" class="interactable whitespace-nowrap bg-[#86423B] text-white text-sm font-bold px-12 py-5 border-2 border-[#86423B] hover:bg-transparent hover:border-white hover:text-white transition-all duration-300 shadow-lg uppercase tracking-[0.2em] w-full md:w-auto text-center block md:inline-block">
                    HUBUNGI KAMI
                </a>
            </div>
        </div>
    </section>

    {{-- ======================================================================= --}}
    {{-- 3. PROJECTS CAROUSEL --}}
    {{-- ======================================================================= --}}
    <section id="featured-projects" class="py-16 md:py-24 pb-32 md:pb-40 lg:pb-48 bg-[#F9F9F9] relative overflow-hidden z-0 border-b border-gray-200">
        {{-- Watermark Text (Ukuran Desktop dikembalikan ke V1: md:text-[25rem]) --}}
        <div class="absolute top-10 md:top-20 left-0 w-full overflow-hidden select-none pointer-events-none opacity-[0.03]">
            <h3 class="text-[8rem] sm:text-[15rem] md:text-[25rem] font-black text-[#1a1a1a] leading-none whitespace-nowrap -ml-4 md:-ml-10">
                PROYEK
            </h3>
        </div>

        <div class="absolute inset-0 pointer-events-none opacity-[0.05]" style="background-image: radial-gradient(#86423B 1px, transparent 1px); background-size: 32px 32px;"></div>

        <div class="w-full px-6 md:px-12 relative z-10"
             x-data="{ 
                currentSlide: 0, 
                totalSlides: {{ ceil($featuredProjects->count() / 3) }}, 
                next() { if (this.currentSlide < this.totalSlides - 1) this.currentSlide++; },
                prev() { if (this.currentSlide > 0) this.currentSlide--; }
             }">
            
            {{-- Header Project Section --}}
            <div class="flex flex-col md:flex-row items-end justify-between mb-12 md:mb-16 relative z-20">
                <div class="max-w-2xl w-full md:w-auto" data-aos="fade-right">
                    <span class="text-[#86423B] font-bold tracking-[0.2em] uppercase text-xs mb-4 block border-l-4 border-[#86423B] pl-4">Portofolio</span>
                    
                    <h2 class="text-4xl md:text-5xl lg:text-7xl font-black text-gray-900 mb-6 uppercase tracking-tight leading-none transform transition-transform duration-700 ease-out hover:scale-[1.02] interactable cursor-default origin-left">
                        Proyek <br> Unggulan
                    </h2>
                    
                    <p class="text-gray-500 text-base md:text-lg font-medium border-l-2 border-gray-300 pl-6 transform transition-transform duration-700 ease-out hover:translate-x-2 interactable cursor-default">
                        Dari rumah tinggal hingga ruang komersial, setiap proyek kami wujudkan dengan penuh dedikasi.
                    </p>
                </div>

                {{-- Navigation Arrows --}}
                <div class="flex gap-4 mt-8 md:mt-0" data-aos="fade-left">
                    <button @click="prev()" :class="currentSlide === 0 ? 'opacity-50 cursor-not-allowed' : 'hover:bg-[#86423B] hover:text-white hover:border-[#86423B]'" class="interactable w-12 h-12 md:w-14 md:h-14 border-2 border-gray-300 flex items-center justify-center text-gray-500 transition-all duration-300 bg-white hover:scale-105 rounded-none">
                        <svg class="w-5 h-5 md:w-6 md:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                    </button>
                    <button @click="next()" :class="currentSlide >= totalSlides - 1 ? 'opacity-50 cursor-not-allowed' : 'hover:bg-[#86423B] hover:text-white hover:border-[#86423B]'" class="interactable w-12 h-12 md:w-14 md:h-14 border-2 border-gray-300 flex items-center justify-center text-gray-500 transition-all duration-300 bg-white hover:scale-105 rounded-none">
                        <svg class="w-5 h-5 md:w-6 md:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </button>
                </div>
            </div>

            {{-- Slider Content --}}
            <div class="overflow-hidden -mx-4 px-4 py-4" data-aos="fade-up" data-aos-delay="200"> 
                <div class="flex transition-transform duration-700 ease-out" :style="'transform: translateX(-' + (currentSlide * 100) + '%)'">
                    @foreach($featuredProjects->chunk(3) as $chunk)
                        <div class="w-full flex-shrink-0 grid grid-cols-1 md:grid-cols-3 gap-8 px-1">
                            @foreach($chunk as $project)
                                <div class="interactable h-full transform transition-transform duration-500 hover:-translate-y-2">
                                    <x-project-card :project="$project" />
                                </div>
                            @endforeach
                            @if($chunk->count() < 3)
                                @for($i = 0; $i < (3 - $chunk->count()); $i++)
                                    <div class="hidden md:block"></div> 
                                @endfor
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Dots Pagination --}}
            <div class="flex justify-center items-center gap-3 mt-10 md:mt-12 mb-8" data-aos="fade-up" data-aos-delay="300">
                @for($i = 0; $i < ceil($featuredProjects->count() / 3); $i++)
                    <button @click="currentSlide = {{ $i }}" 
                            class="interactable h-1 transition-all duration-500 ease-out"
                            :class="currentSlide === {{ $i }} ? 'w-12 md:w-16 bg-[#86423B]' : 'w-4 bg-gray-300 hover:bg-[#86423B] hover:w-8'">
                    </button>
                @endfor
            </div>

            <div class="text-center mt-6 md:mt-8" data-aos="fade-up">
                <a href="{{ route('projects.index') }}" 
                   class="interactable inline-block bg-[#86423B] text-white text-sm font-bold py-4 md:py-5 px-10 md:px-16 border-2 border-[#86423B] hover:bg-transparent hover:text-[#86423B] transition-all duration-300 ease-in-out shadow-lg hover:shadow-none uppercase tracking-[0.2em]">
                    LIHAT SEMUA PROYEK
                </a>
            </div>
        </div>
    </section>

    {{-- ======================================================================= --}}
    {{-- 4. ABOUT US SECTION --}}
    {{-- ======================================================================= --}}
    <div class="bg-[#86423B] text-white relative z-20 pb-20 md:pb-32 border-t border-white/10">
        
        {{-- Background Container --}}
        <div class="absolute inset-0 pointer-events-none overflow-hidden">
            <div class="absolute top-10 right-0 w-full select-none opacity-[0.05]">
                <h3 class="text-[8rem] md:text-[25rem] font-black text-white leading-none whitespace-nowrap text-right -mr-10 md:-mr-20">
                    TENTANG
                </h3>
            </div>
            <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(#ffffff 1px, transparent 1px); background-size: 30px 30px;"></div>
        </div>

        <div class="w-full px-6 md:px-12 relative z-20">
            <div class="flex flex-col lg:flex-row items-start gap-12"> 
                
                {{-- Left Column: Map (Overlapping) --}}
                {{-- Margin negative desktop (lg:-mt-20) dikembalikan, tapi di mobile pakai margin positive (mt-8) agar tidak numpuk --}}
                <div class="w-full lg:w-1/2 relative z-30 mt-8 lg:-mt-20 mb-10 lg:mb-0" data-aos="fade-right" data-aos-duration="1000">
                    <div class="interactable bg-white p-3 shadow-2xl transform transition hover:scale-[1.01] duration-500 border-4 border-white/20">
                        {{-- Tinggi Map: Mobile (300px), Desktop (600px) --}}
                        <div class="relative w-full h-[300px] lg:h-[600px] overflow-hidden">
                            <iframe 
                                width="100%" 
                                height="100%" 
                                frameborder="0" 
                                scrolling="no" 
                                marginheight="0" 
                                marginwidth="0" 
                                src="https://maps.google.com/maps?q=-6.363237,106.728493&hl=id&z=16&output=embed"
                                class="absolute inset-0 w-full h-full object-cover"
                                allowfullscreen="" 
                                loading="lazy">
                            </iframe>
                        </div>
                    </div>
                </div>

                {{-- Right Column: Content --}}
                <div class="w-full lg:w-1/2 lg:pl-16 pt-0 lg:pt-20 flex flex-col justify-center" data-aos="fade-left" data-aos-duration="1000">
                    
                    <span class="text-white/60 font-bold tracking-[0.2em] uppercase text-xs mb-4 block border-l-4 border-white pl-4 interactable cursor-default">
                        Siapa Kami
                    </span>
                    
                    <h2 class="text-4xl md:text-5xl lg:text-7xl font-black mb-6 uppercase tracking-tighter leading-none interactable cursor-default transform transition-transform duration-700 hover:scale-[1.02] origin-left">
                        Tentang Kami
                    </h2>
                    
                    <div class="w-24 h-1 bg-white/50 mb-8"></div>
                    
                    <p class="text-white/90 leading-loose mb-6 text-justify font-light text-base md:text-lg interactable cursor-default transform transition-transform duration-700 hover:scale-[1.01] origin-left">
                        Sejak berdiri, PT. REKATAMA POLA SEJAHTERA tumbuh dari semangat dan passion di bidang konstruksi dan pengembangan. Kami percaya bahwa sebuah bangunan bukan hanya sekadar struktur fisik, melainkan ruang yang memberikan nilai tambah bagi lingkungannya.
                    </p>

                    <p class="text-white/90 leading-loose mb-12 text-justify font-light text-base md:text-lg interactable cursor-default transform transition-transform duration-700 hover:scale-[1.01] origin-left">
                        Didukung oleh tim profesional yang berpengalaman dan berintegritas tinggi, kami menghadirkan solusi menyeluruh dengan standar kualitas terbaik. Komitmen kami adalah ketepatan waktu, efisiensi biaya, dan kepuasan klien sebagai prioritas utama.
                    </p>

                    <div>
                        <a href="/about" class="interactable inline-block bg-transparent text-white font-bold py-4 px-12 border-2 border-white hover:bg-white hover:text-[#86423B] transition-all duration-300 ease-in-out shadow-none uppercase tracking-[0.2em] text-sm">
                            BACA SELENGKAPNYA
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection