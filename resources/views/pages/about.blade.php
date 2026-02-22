@extends('layouts.main')

@section('styles')
    <style>
        /* Mencegah horizontal scroll */
        body, html { overflow-x: hidden; }
    </style>
@endsection

@section('content')

@php
    use App\Models\Project;
    // Mengambil project featured atau project terbaru jika tidak ada featured
    $heroProjects = Project::where('is_featured', true)->latest()->take(5)->get();
    if ($heroProjects->isEmpty()) {
        $heroProjects = Project::latest()->take(5)->get();
    }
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

        <div class="flex flex-col lg:flex-row items-start lg:items-end justify-between gap-8 md:gap-16 relative z-10" data-aos="fade-up">
            
            <div class="max-w-4xl w-full">
                <div class="flex items-center gap-3 md:gap-4 mb-4 md:mb-6 group w-fit">
                    <div class="w-8 md:w-12 h-[3px] bg-[#86423B] group-hover:w-16 md:group-hover:w-24 transition-all duration-500 ease-out"></div>
                    <span class="text-[#86423B] font-bold tracking-[0.2em] md:tracking-[0.25em] text-xs md:text-sm uppercase">Profil Perusahaan</span>
                </div>
                
                <h1 class="text-4xl sm:text-5xl md:text-7xl lg:text-8xl font-bold text-gray-900 leading-[1.1] md:leading-[0.95] tracking-tight">
                    <span class="transition-colors duration-500 hover:text-[#86423B] cursor-default">
                        Mitra Terpercaya
                    </span> 
                    <br> 
                    <span class="inline-block text-transparent bg-clip-text bg-gradient-to-r from-[#86423B] to-[#5e2d28] transition-transform duration-500 hover:scale-[1.02] cursor-default origin-left hover:drop-shadow-sm">
                        Jasa Konstruksi.
                    </span>
                </h1>
            </div>

            <div class="w-full lg:max-w-xl p-6 md:p-8 bg-white/80 backdrop-blur-md border border-white/50 shadow-lg border-l-[6px] border-l-[#86423B] hover:bg-white transition-all duration-300 group mt-4 lg:mt-0">
                <p class="text-gray-700 leading-relaxed text-sm md:text-base lg:text-lg text-justify font-medium group-hover:text-black transition-colors">
                    <strong>PT. REKATAMA POLA SEJAHTERA (REPOSE)</strong> hadir dengan komitmen penuh untuk mewujudkan visi Anda. Didukung tenaga ahli berpendidikan, kami menempatkan profesionalisme sebagai landasan utama dalam setiap goresan desain dan struktur bangunan.
                </p>
            </div>
        </div>
    </div>

    {{-- ======================================================================= --}}
    {{-- 2. HISTORY SECTION --}}
    {{-- ======================================================================= --}}
    <div class="w-full px-6 md:px-12 py-16 md:py-32 bg-white relative border-b border-gray-200 z-10 min-h-screen flex flex-col justify-center">
        <div class="flex flex-col lg:flex-row gap-12 lg:gap-24 items-stretch relative z-10">
            
            {{-- Image Slider --}}
            <div class="w-full lg:w-1/2 relative lg:sticky lg:top-32 self-start pl-0 lg:pl-4 pt-4" data-aos="fade-right">
                <div class="relative">
                    {{-- Decorative Border --}}
                    <div class="absolute -top-3 -left-3 w-full h-full border border-[#86423B]/40 z-0 hidden md:block">
                         <div class="absolute top-0 left-0 w-2 h-2 bg-[#86423B]"></div>
                         <div class="absolute bottom-0 right-0 w-2 h-2 bg-[#86423B]"></div>
                    </div>

                    <div class="relative aspect-[4/3] md:aspect-[4/5] bg-gray-100 shadow-2xl z-10 group overflow-hidden border-[4px] md:border-[8px] border-white outline outline-1 outline-gray-200"
                         x-data="{ active: 0, total: {{ $heroProjects->count() }} }"
                         x-init="setInterval(() => { active = (active + 1) % total }, 5000)">
                        
                        @if($heroProjects->count() > 0)
                            @foreach($heroProjects as $index => $project)
                                <div class="absolute inset-0 w-full h-full transition-opacity duration-1000"
                                     x-show="active === {{ $index }}">
                                    {{-- FIX: Di Mobile langsung berwarna (grayscale-0), di Desktop (lg) baru grayscale --}}
                                    <img src="{{ asset('storage/' . $project->cover_image) }}" alt="Repose Project" 
                                         class="w-full h-full object-cover grayscale-0 lg:grayscale lg:group-hover:grayscale-0 group-hover:scale-105 transition-all duration-[2000ms] ease-out">
                                    <div class="absolute inset-0 bg-[#86423B]/10 mix-blend-multiply group-hover:opacity-0 transition-opacity duration-500"></div>
                                </div>
                            @endforeach
                        @else
                            <div class="absolute inset-0 flex items-center justify-center text-gray-400">Tidak Ada Gambar</div>
                        @endif

                        <div class="absolute bottom-0 right-0 bg-[#86423B] text-white p-4 md:p-6 z-20 group-hover:bg-[#462D2B] transition-colors duration-300">
                            <p class="text-3xl md:text-5xl font-black mb-0 leading-none">10+</p>
                            <p class="text-[8px] md:text-[10px] uppercase tracking-[0.2em] font-bold mt-1 opacity-90">Tahun Pengalaman</p>
                        </div>

                        {{-- Progress Bar --}}
                        <div class="absolute bottom-0 left-0 h-[4px] bg-[#86423B] w-full origin-left transition-transform duration-[5000ms] ease-linear z-30"
                             x-bind:style="'transform: scaleX(' + ((active + 1) / total) + ')'"></div>
                    </div>
                </div>
            </div>

            {{-- Timeline Details --}}
            <div class="w-full lg:w-1/2 flex flex-col mt-8 lg:mt-0" data-aos="fade-left">
                <div class="flex items-center gap-4 mb-10 md:mb-16">
                    <h2 class="text-3xl md:text-5xl font-black text-gray-900 uppercase tracking-tighter">
                        Perjalanan <span class="text-[#86423B]">Kami</span>
                    </h2>
                    <div class="flex-1 h-[2px] bg-gray-200"></div>
                </div>
                
                <div class="relative border-l-2 border-dashed border-gray-300 pl-8 md:pl-12 ml-2 md:ml-4 flex-1 pb-10 space-y-12 md:space-y-16">
                    
                    {{-- 2012 --}}
                    <div class="relative group cursor-pointer interactable">
                        <div class="absolute -left-[43px] md:-left-[59px] top-1 w-5 h-5 md:w-6 md:h-6 bg-white border-4 border-[#86423B] rounded-full group-hover:scale-125 group-hover:bg-[#86423B] transition-all duration-300 z-10 shadow-md"></div>
                        <span class="inline-block mb-3 md:mb-4 text-[10px] md:text-xs font-bold text-white tracking-widest bg-[#86423B] px-3 md:px-4 py-1 rounded-sm shadow-sm group-hover:translate-x-2 transition-transform">2012 - 2014</span>
                        <h3 class="text-xl md:text-2xl font-bold text-gray-900 mb-2 md:mb-3 group-hover:text-[#86423B] transition-colors">Awal Mula</h3>
                        <p class="text-gray-600 leading-loose text-justify text-sm md:text-base group-hover:text-black transition-colors">
                            Perjalanan kami bermula dari dedikasi Founder yang mengawali langkah melalui proyek-proyek pribadi sebagai <em>side job</em>. Pada fase awal ini, meskipun belum terbentuk tim kerja formal, komitmen untuk memberikan hasil terbaik mulai membangun fondasi kepercayaan yang kuat dari para klien perdana kami.
                        </p>
                    </div>

                    {{-- 2015 --}}
                    <div class="relative group cursor-pointer interactable">
                        <div class="absolute -left-[43px] md:-left-[59px] top-1 w-5 h-5 md:w-6 md:h-6 bg-gray-200 border-4 border-gray-400 rounded-full group-hover:border-[#86423B] group-hover:bg-[#86423B] transition-colors duration-300 z-10"></div>
                        <span class="inline-block mb-3 md:mb-4 text-[10px] md:text-xs font-bold text-gray-500 tracking-widest border border-gray-300 bg-white px-3 md:px-4 py-1 rounded-sm group-hover:border-[#86423B] group-hover:text-[#86423B] group-hover:translate-x-2 transition-all">Akhir 2015</span>
                        <h3 class="text-xl md:text-2xl font-bold text-gray-900 mb-2 md:mb-3 group-hover:text-[#86423B] transition-colors">Lahirnya Repose Arsitek</h3>
                        <p class="text-gray-600 leading-loose text-justify text-sm md:text-base group-hover:text-black transition-colors">
                            Di penghujung tahun 2015, kami resmi membentuk tim kerja solid di bawah bendera <strong>REPOSE ARSITEK</strong>. Didukung oleh tenaga ahli yang berpendidikan, berpengalaman, dan berketerampilan tinggi, kami semakin percaya diri membuktikan kapasitas kami dalam menangani berbagai proyek yang dipercayakan.
                        </p>
                    </div>

                    {{-- 2019 --}}
                    <div class="relative group cursor-pointer interactable">
                        <div class="absolute -left-[43px] md:-left-[59px] top-1 w-5 h-5 md:w-6 md:h-6 bg-gray-200 border-4 border-gray-400 rounded-full group-hover:border-[#86423B] group-hover:bg-[#86423B] transition-colors duration-300 z-10"></div>
                        <span class="inline-block mb-3 md:mb-4 text-[10px] md:text-xs font-bold text-gray-500 tracking-widest border border-gray-300 bg-white px-3 md:px-4 py-1 rounded-sm group-hover:border-[#86423B] group-hover:text-[#86423B] group-hover:translate-x-2 transition-all">2019 - Sekarang</span>
                        <h3 class="text-xl md:text-2xl font-bold text-gray-900 mb-2 md:mb-3 group-hover:text-[#86423B] transition-colors">PT. REKATAMA POLA SEJAHTERA</h3>
                        <p class="text-gray-600 leading-loose text-justify text-sm md:text-base group-hover:text-black transition-colors">
                            Pada 10 Oktober 2019, kami mengukuhkan langkah dengan legalitas resmi menjadi <strong>PT. REKATAMA POLA SEJAHTERA</strong>. Transformasi ini memperkuat komitmen kami sebagai mitra terpercaya dalam Jasa Konstruksi, Arsitektur, dan Interior. Kami menempatkan kepuasan klien sebagai prioritas utama dan terus berinovasi.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ======================================================================= --}}
    {{-- 3. PHILOSOPHY SECTION --}}
    {{-- ======================================================================= --}}
    <div class="w-full py-20 md:py-32 bg-[#86423B] text-white relative overflow-hidden group interactable min-h-[60vh] md:min-h-[80vh] flex flex-col justify-center">
        
        <div class="absolute inset-0 opacity-20 pointer-events-none transition-opacity duration-700 group-hover:opacity-30" 
             style="background-image: radial-gradient(#ffffff 1px, transparent 1.5px); background-size: 30px 30px;">
        </div>

        <div class="px-6 md:px-12 relative z-10 text-center max-w-4xl mx-auto" data-aos="zoom-in">
            
            <span class="inline-block border border-white/30 px-4 py-2 md:px-6 text-[10px] md:text-xs font-bold uppercase tracking-[0.3em] mb-6 md:mb-10 text-white/80 transition-all duration-300 hover:bg-white hover:text-[#86423B] hover:border-white cursor-default">
                Filosofi Kami
            </span>
            
            <h2 class="text-5xl sm:text-7xl md:text-9xl font-bold mb-4 md:mb-6 tracking-tight text-white opacity-100 transition-transform duration-700 ease-out group-hover:scale-105">
                REPOSE
            </h2>
            
            <div class="flex items-center justify-center gap-4 md:gap-6 text-sm sm:text-lg md:text-2xl font-light italic opacity-90 mb-8 md:mb-12">
                <span class="w-8 md:w-12 h-[1px] bg-white/50"></span>
                <span>Istirahat &bullet; Tidur &bullet; Ketenangan</span>
                <span class="w-8 md:w-12 h-[1px] bg-white/50"></span>
            </div>

            <div class="relative py-6 md:py-8 px-2 md:px-4">
                <div class="absolute top-0 left-1/2 -translate-x-1/2 w-16 md:w-24 h-[1px] bg-white/40 group-hover:w-full transition-all duration-1000 ease-in-out"></div>
                <div class="absolute bottom-0 left-1/2 -translate-x-1/2 w-16 md:w-24 h-[1px] bg-white/40 group-hover:w-full transition-all duration-1000 ease-in-out"></div>

                <p class="text-white/90 leading-loose text-base md:text-lg lg:text-2xl font-light">
                    "Kami memberikan desain dan hasil pekerjaan yang mengutamakan <strong>kepuasan, ketepatan waktu, dan hasil maksimal</strong> demi menciptakan rasa tenang dan kepercayaan penuh bagi para klien kami."
                </p>
            </div>
        </div>
    </div>

    {{-- ======================================================================= --}}
    {{-- 4. VISION & MISSION SECTION --}}
    {{-- ======================================================================= --}}
    <div class="w-full px-6 md:px-12 py-20 md:py-32 bg-white relative overflow-hidden min-h-screen flex flex-col justify-center">
        
        <div class="absolute top-10 left-0 w-full overflow-hidden select-none pointer-events-none opacity-[0.03]">
            <h3 class="text-[6rem] md:text-[20rem] font-black text-black leading-none whitespace-nowrap -ml-4 md:-ml-24">
                VISI
            </h3>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-20 relative z-10 w-full">
            
            {{-- Vision --}}
            <div class="lg:col-span-5" data-aos="fade-right">
                <div class="relative lg:sticky lg:top-32">
                    <span class="text-[#86423B] font-bold tracking-[0.2em] mb-3 md:mb-4 block uppercase text-xs md:text-sm border-l-4 border-[#86423B] pl-4">Nilai Inti</span>
                    
                    <h3 class="text-5xl md:text-7xl font-black leading-none mb-6 md:mb-8 text-gray-900 tracking-tight">
                        VISI
                    </h3>

                    <h4 class="text-2xl md:text-3xl font-bold text-gray-800 leading-tight mb-4 md:mb-6">
                        Mitra Terpercaya <br>
                        <span class="text-[#86423B]">Konstruksi & Interior.</span>
                    </h4>
                    
                    <p class="text-gray-600 leading-relaxed text-justify text-base md:text-lg border-l-2 border-gray-200 pl-4 md:pl-6">
                        Kami bertekad menempatkan diri sebagai yang terbaik secara agresif namun pasti, berlandaskan semangat profesionalisme yang tinggi untuk menjadi pilihan utama Anda.
                    </p>
                </div>
            </div>

            {{-- Mission --}}
            <div class="lg:col-span-7" data-aos="fade-left">
                <div class="flex items-center gap-4 md:gap-6 mb-8 md:mb-12">
                     <div class="h-2 w-8 md:w-12 bg-[#86423B]"></div>
                     <h3 class="text-2xl md:text-3xl font-black text-gray-900 uppercase tracking-widest">Misi Kami</h3>
                </div>

                {{-- Di Mobile, card dibikin border color tipis biar ga terlalu polos --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 md:gap-8">
                    @foreach([
                        ['01', 'Kepuasan Client', 'Menempatkan kepuasan client sebagai komitmen utama kami dalam setiap pekerjaan.'],
                        ['02', 'SDM Profesional', 'Memiliki sumber daya manusia yang profesional, berintegritas, dan berorientasi pada peningkatan.'],
                        ['03', 'Inovasi Teknologi', 'Menciptakan inovasi melalui pemanfaatan teknologi modern serta memperluas jejaring profesi.'],
                        ['04', 'Mitra Handal', 'Menjalin dan memilih hubungan kerjasama dengan mitra kerja yang handal sebagai bagian integral tim.']
                    ] as $misi)
                    <div class="p-6 md:p-8 bg-white border border-[#86423B]/20 lg:border-gray-200 hover:border-[#86423B] group hover:-translate-y-2 hover:shadow-xl transition-all duration-300 relative overflow-hidden interactable h-full flex flex-col justify-between">
                        <div class="absolute inset-0 bg-[#86423B] translate-y-full group-hover:translate-y-0 transition-transform duration-500 ease-[cubic-bezier(0.4,0,0.2,1)] -z-0"></div>
                        <div class="relative z-10">
                            <span class="text-4xl md:text-6xl font-black text-gray-100 group-hover:text-white/20 transition-colors duration-300 mb-4 md:mb-6 block">{{ $misi[0] }}</span>
                            <h5 class="font-bold text-lg md:text-xl mb-3 md:mb-4 text-gray-900 group-hover:text-white transition-colors duration-300">{{ $misi[1] }}</h5>
                            <p class="text-gray-600 text-sm leading-relaxed group-hover:text-white/90 transition-colors duration-300">{{ $misi[2] }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    {{-- ======================================================================= --}}
    {{-- 5. MAP & CONTACT SECTION --}}
    {{-- ======================================================================= --}}
    <div class="w-full bg-[#111] relative border-t-[8px] md:border-t-[12px] border-[#86423B]">
        <div class="flex flex-col lg:flex-row h-auto lg:h-[700px]">
            
            {{-- Map Frame --}}
            <div class="w-full lg:w-[55%] h-[300px] lg:h-full relative overflow-hidden group interactable border-b-4 lg:border-b-0 lg:border-r-4 border-gray-800">
                {{-- FIX: Map langsung berwarna di Mobile, Grayscale di Desktop --}}
                <iframe width="100%" height="100%" frameborder="0" scrolling="no" marginheight="0" marginwidth="0" 
                        src="https://maps.google.com/maps?q=Jln.+Pinang+1+Barat+No.16,+Pondok+Labu,+Jakarta&t=&z=15&ie=UTF8&iwloc=&output=embed"
                        class="absolute inset-0 w-full h-full object-cover grayscale-0 opacity-100 lg:grayscale lg:opacity-60 lg:group-hover:grayscale-0 lg:group-hover:opacity-100 transition-all duration-700 filter contrast-110" 
                        allowfullscreen="" loading="lazy"></iframe>
            </div>

            {{-- Contact Info --}}
            <div class="w-full lg:w-[45%] bg-[#1a1a1a] p-8 md:p-12 lg:p-24 flex flex-col justify-center text-white relative">
                <div class="absolute top-6 right-6 lg:top-10 lg:right-10 w-12 h-12 lg:w-20 lg:h-20 border-t-4 border-r-4 border-[#86423B] opacity-50 lg:opacity-100"></div>
                <div class="absolute bottom-6 left-6 lg:bottom-10 lg:left-10 w-12 h-12 lg:w-20 lg:h-20 border-b-4 border-l-4 border-[#86423B] opacity-50 lg:opacity-100"></div>

                <div data-aos="fade-left" class="relative z-10">
                    <div class="mb-10 md:mb-16 border-l-[4px] md:border-l-[6px] border-[#86423B] pl-6 md:pl-8">
                        <span class="text-[#86423B] font-bold tracking-[0.2em] uppercase text-[10px] md:text-xs mb-2 md:mb-3 block">Hubungi Kami</span>
                        <h3 class="text-3xl md:text-5xl font-black text-white leading-none">KUNJUNGI<br>KANTOR KAMI</h3>
                    </div>
                    
                    <div class="space-y-8 md:space-y-10">
                        <div class="flex gap-4 md:gap-6 items-start group interactable">
                            <div class="w-12 h-12 md:w-16 md:h-16 bg-[#222] border-2 border-[#333] flex items-center justify-center flex-shrink-0 group-hover:border-[#86423B] transition-colors duration-300">
                                <span class="text-gray-400 font-black text-lg md:text-xl group-hover:text-white">HO</span>
                            </div>
                            <div>
                                <h4 class="text-xs md:text-sm font-bold text-white uppercase tracking-wider mb-1 md:mb-2 group-hover:text-[#86423B] transition-colors">Kantor Pusat</h4>
                                <p class="text-gray-400 text-sm md:text-base leading-relaxed group-hover:text-white transition-colors">Jln. Pinang 1 Barat No.16,<br>Pondok Labu, Jakarta Selatan.</p>
                            </div>
                        </div>

                        <div class="flex gap-4 md:gap-6 items-start group interactable">
                            <div class="w-12 h-12 md:w-16 md:h-16 bg-[#222] border-2 border-[#333] flex items-center justify-center flex-shrink-0 group-hover:border-[#86423B] transition-colors duration-300">
                                <span class="text-gray-400 font-black text-lg md:text-xl group-hover:text-white">WS</span>
                            </div>
                            <div>
                                <h4 class="text-xs md:text-sm font-bold text-white uppercase tracking-wider mb-1 md:mb-2 group-hover:text-[#86423B] transition-colors">Workshop #1</h4>
                                <p class="text-gray-400 text-sm md:text-base leading-relaxed group-hover:text-white transition-colors">Jalan Jeruk Raya,<br>Pamulang, Tangerang Selatan.</p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-12 md:mt-20">
                        <a href="https://wa.me/628122796988" target="_blank" class="interactable block w-full text-center bg-[#86423B] text-white py-4 md:py-6 font-bold text-xs md:text-sm uppercase tracking-[0.2em] border-2 border-[#86423B] hover:bg-transparent hover:text-[#86423B] transition-all duration-300">
                            MULAI KONSULTASI
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

@endsection