@extends('layouts.main')

@section('styles')
    <style>
        /* Mencegah horizontal scroll */
        body, html { overflow-x: hidden; }
    </style>
@endsection

@section('content')

@php
    // Data layanan diterjemahkan ke Bahasa Indonesia
    $services = [
        [
            'title' => 'Arsitektur & Hunian',
            'desc' => 'Perencanaan dan pembangunan hunian yang mengutamakan estetika serta kenyamanan. Mulai dari Rumah Tinggal pribadi hingga kawasan Town House.',
            'items' => ['Hunian Mewah', 'Pengembangan Town House', 'Rumah Pribadi', 'Villa & Resor'],
            'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'
        ],
        [
            'title' => 'Desain & Bangun Interior',
            'desc' => 'Solusi interior komprehensif untuk menciptakan suasana produktif dan inspiratif. Spesialisasi pada ruang kantor, unit apartemen, dan area komersial.',
            'items' => ['Interior Kantor', 'Unit Apartemen', 'Ritel & Kafe', 'Ruang Komersial'],
            'icon' => 'M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z'
        ],
        [
            'title' => 'Konstruksi Industrial',
            'desc' => 'Konstruksi skala besar dengan standar teknis tinggi. Berpengalaman dalam pembangunan pabrik, gudang, dan fasilitas industri lainnya.',
            'items' => ['Bangunan Pabrik', 'Pergudangan', 'Fasilitas Industri', 'Struktur Baja'],
            'icon' => 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4'
        ],
        [
            'title' => 'Teknik Spesialis',
            'desc' => 'Layanan teknis spesifik untuk perkuatan dan keamanan bangunan. Menangani retrofit struktur gedung hingga instalasi sistem keamanan.',
            'items' => ['Retrofit Struktur', 'ME & Alarm Kebakaran', 'Sistem Fire Stop', 'Perawatan Gedung'],
            'icon' => 'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z M15 12a3 3 0 11-6 0 3 3 0 016 0z'
        ]
    ];
@endphp

<div class="w-full font-sans text-gray-800 bg-gray-50 relative overflow-hidden">
    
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

        <div class="flex flex-col lg:flex-row items-end justify-between gap-8 md:gap-16 relative z-10" data-aos="fade-up">
            <div class="max-w-4xl w-full">
                <div class="flex items-center gap-3 md:gap-4 mb-4 md:mb-6 group w-fit">
                    <div class="w-8 md:w-12 h-[3px] bg-[#86423B] group-hover:w-16 md:group-hover:w-24 transition-all duration-500 ease-out"></div>
                    <span class="text-[#86423B] font-bold tracking-[0.2em] md:tracking-[0.25em] text-xs md:text-sm uppercase">Keahlian Kami</span>
                </div>
                
                {{-- Font Responsif --}}
                <h1 class="text-5xl sm:text-6xl md:text-8xl font-black text-gray-900 leading-[1] md:leading-[0.95] tracking-tight transform transition-transform duration-700 ease-out hover:scale-[1.02] origin-left interactable cursor-default">
                    Lingkup <br> 
                    <span class="text-[#86423B]">
                        Layanan.
                    </span>
                </h1>
            </div>

            <div class="w-full lg:max-w-xl p-6 md:p-8 bg-white/80 backdrop-blur-md border border-white/50 shadow-lg border-l-[6px] border-l-[#86423B] group transform transition-transform duration-700 ease-out hover:scale-[1.01] origin-left interactable cursor-default mt-6 lg:mt-0">
                <p class="text-gray-700 leading-relaxed text-sm md:text-base lg:text-lg text-justify font-medium">
                    Kami menawarkan layanan konstruksi terintegrasi. Dari perencanaan arsitektur, desain interior, hingga eksekusi struktur bangunan dan sistem mekanikal, kami memastikan setiap aspek proyek ditangani oleh tenaga ahli.
                </p>
            </div>
        </div>
    </div>

    {{-- ======================================================================= --}}
    {{-- 2. SERVICES GRID --}}
    {{-- ======================================================================= --}}
    <div class="w-full px-6 md:px-12 py-20 md:py-32 bg-white relative overflow-hidden z-10 min-h-screen flex flex-col justify-center border-b border-gray-200">
        
        {{-- Watermark Background --}}
        <div class="absolute top-10 md:top-20 right-0 w-full overflow-hidden select-none pointer-events-none opacity-[0.03]">
            {{-- Ukuran Watermark Responsif --}}
            <h3 class="text-[6rem] md:text-[20rem] font-black text-black leading-none whitespace-nowrap text-right -mr-10 md:-mr-24">
                LAYANAN
            </h3>
        </div>

        <div class="relative z-10">
            <div class="mb-12 md:mb-20 border-l-4 border-[#86423B] pl-6 md:pl-8" data-aos="fade-right">
                <span class="text-[#86423B] font-bold tracking-[0.2em] uppercase text-[10px] md:text-xs mb-2 md:mb-4 block">Fokus Kami</span>
                
                <h2 class="text-3xl md:text-5xl lg:text-6xl font-black text-gray-900 leading-tight interactable cursor-default transform transition-transform duration-700 ease-out hover:scale-[1.02] origin-left">
                    Solusi <br> Komprehensif.
                </h2>
            </div>

            {{-- Cards Grid --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 md:gap-8">
                @foreach($services as $index => $service)
                    {{-- Padding Card dikurangi di mobile (p-6) --}}
                    <div class="interactable group p-6 md:p-10 bg-gray-50 border-2 border-gray-200 hover:border-[#86423B] hover:-translate-y-2 hover:shadow-2xl transition-all duration-500 relative overflow-hidden flex flex-col h-full" data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
                        
                        {{-- Slide Up Background --}}
                        <div class="absolute inset-0 bg-[#86423B] translate-y-full group-hover:translate-y-0 transition-transform duration-500 ease-[cubic-bezier(0.4,0,0.2,1)] -z-0"></div>
                        
                        {{-- Icon Box --}}
                        <div class="w-14 h-14 md:w-16 md:h-16 bg-white border-2 border-[#86423B] flex items-center justify-center mb-6 md:mb-8 group-hover:bg-white group-hover:border-white transition-colors duration-300 relative z-10 shadow-md">
                            <svg class="w-6 h-6 md:w-8 md:h-8 text-[#86423B]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $service['icon'] }}"></path></svg>
                        </div>

                        {{-- Content --}}
                        <div class="relative z-10 flex-1 flex flex-col">
                            <h3 class="text-xl md:text-2xl font-black text-gray-900 mb-3 md:mb-4 uppercase tracking-tight group-hover:text-white transition-colors duration-300">
                                {{ $service['title'] }}
                            </h3>
                            
                            <p class="text-xs md:text-sm text-gray-600 leading-relaxed mb-6 md:mb-8 group-hover:text-white/90 transition-colors duration-300">
                                {{ $service['desc'] }}
                            </p>

                            {{-- List Items --}}
                            <ul class="mt-auto space-y-2 md:space-y-3">
                                @foreach($service['items'] as $item)
                                    <li class="flex items-center gap-3 text-[10px] md:text-xs font-bold uppercase tracking-wider text-gray-500 group-hover:text-white/80 transition-colors duration-300">
                                        <div class="w-1.5 h-1.5 bg-[#86423B] group-hover:bg-white transition-colors flex-shrink-0"></div>
                                        {{ $item }}
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- ======================================================================= --}}
    {{-- 3. CTA SECTION --}}
    {{-- ======================================================================= --}}
    <div class="w-full bg-[#1a1a1a] relative border-t-[8px] md:border-t-[12px] border-[#86423B]">
        <div class="w-full px-6 md:px-12 py-20 md:py-32 relative z-10 text-center">
            
            <div class="absolute inset-0 opacity-10 pointer-events-none" 
                 style="background-image: radial-gradient(#ffffff 1px, transparent 1px); background-size: 30px 30px;">
            </div>

            <div class="max-w-3xl mx-auto relative z-20" data-aos="zoom-in">
                <h2 class="text-4xl sm:text-5xl md:text-7xl font-black text-white mb-6 md:mb-8 tracking-tighter leading-none interactable cursor-default transform transition-transform duration-700 ease-out hover:scale-[1.02]">
                    SIAP UNTUK <br> <span class="text-[#86423B]">BERKOLABORASI?</span>
                </h2>
                
                <p class="text-white/80 text-sm md:text-lg lg:text-xl mb-8 md:mb-12 leading-relaxed font-light interactable cursor-default transform transition-transform duration-700 ease-out hover:scale-[1.01]">
                    Wujudkan proyek impian Anda bersama tim profesional kami. Konsultasi gratis untuk perencanaan konstruksi dan estimasi biaya.
                </p>
                
                <a href="https://wa.me/628122796988" target="_blank" class="interactable inline-block bg-transparent text-white text-xs md:text-sm font-bold py-4 md:py-6 px-10 md:px-16 border-2 border-white hover:bg-white hover:text-[#86423B] transition-all duration-300 ease-in-out shadow-none hover:shadow-lg uppercase tracking-[0.2em]">
                    MULAI KONSULTASI
                </a>
            </div>
        </div>
    </div>

</div>

@endsection