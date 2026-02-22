@props(['project'])

@php
    $gallery = $project->gallery_images ?? [];
    $hasGallery = count($gallery) > 0;
@endphp

<div class="group bg-white shadow-sm hover:shadow-xl transition-all duration-500 overflow-hidden border border-gray-200 hover:border-[#86423B] flex flex-col h-full relative interactable">
    
    {{-- 1. Area Gambar --}}
    <div onclick="document.getElementById('trigger-{{ $project->id }}').click();" class="relative aspect-[4/3] overflow-hidden bg-gray-200 cursor-pointer group/image">
        <img src="{{ asset('storage/' . $project->cover_image) }}" 
             alt="{{ $project->title }}" 
             class="w-full h-full object-cover transition-transform duration-[1200ms] group-hover/image:scale-110">

        {{-- Overlay Hover (Desktop Only visual cue) --}}
        <div class="absolute inset-0 bg-black/40 backdrop-blur-sm opacity-0 group-hover/image:opacity-100 transition-all duration-500 flex items-center justify-center z-20">
            <div class="transform translate-y-4 group-hover/image:translate-y-0 transition-transform duration-500 flex flex-col items-center">
                {{-- Icon size responsif --}}
                <div class="w-12 h-12 md:w-16 md:h-16 border-2 border-white flex items-center justify-center text-white mb-2 md:mb-3 hover:bg-white hover:text-[#86423B] transition-colors duration-300">
                    <svg class="w-6 h-6 md:w-8 md:h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                </div>
                <span class="text-white font-bold tracking-[0.2em] text-[8px] md:text-[10px] uppercase">LIHAT GALERI</span>
            </div>
        </div>
    </div>

    {{-- 2. Hidden Gallery (Lightbox Logic) --}}
    <div class="hidden">
        @if($hasGallery)
            @foreach($gallery as $index => $image)
                <a href="{{ asset('storage/' . $image) }}" 
                   @if($index === 0) id="trigger-{{ $project->id }}" @endif
                   class="glightbox"
                   data-description="{{ $project->title }} - {{ $project->location }}"
                   data-gallery="project-gallery-{{ $project->id }}">
                </a>
            @endforeach
        @else
            <a href="{{ asset('storage/' . $project->cover_image) }}" 
               id="trigger-{{ $project->id }}"
               class="glightbox"
               data-description="{{ $project->title }}"
               data-gallery="project-gallery-{{ $project->id }}">
            </a>
        @endif
    </div>

    {{-- 3. Area Informasi --}}
    {{-- Padding diubah: p-5 di mobile, p-8 di desktop --}}
    <div class="p-5 md:p-8 flex flex-col flex-grow bg-white relative z-10">
        @if($project->location)
            <div class="flex items-center gap-2 md:gap-3 mb-2 md:mb-3">
                <div class="w-6 md:w-8 h-[1px] bg-[#86423B]"></div>
                <p class="text-[9px] md:text-[10px] font-bold text-[#86423B] uppercase tracking-[0.15em] line-clamp-1">{{ $project->location }}</p>
            </div>
        @endif

        {{-- Judul responsif --}}
        <h3 onclick="document.getElementById('trigger-{{ $project->id }}').click();" class="text-lg md:text-xl font-black text-gray-900 leading-tight cursor-pointer hover:text-[#86423B] transition-colors mb-2 line-clamp-2 uppercase tracking-tight">
            {{ $project->title }}
        </h3>
        
        <p class="text-[10px] md:text-xs text-gray-400 font-medium mb-6 md:mb-8 tracking-wider">
            {{ $hasGallery ? count($gallery) . ' FOTO' : '1 FOTO' }}
        </p>

        <div class="mt-auto pt-4 md:pt-5 border-t border-gray-100 flex justify-between items-center group/btn cursor-pointer" onclick="document.getElementById('trigger-{{ $project->id }}').click();">
            <span class="text-[10px] md:text-xs font-bold text-gray-500 group-hover/btn:text-[#86423B] transition-colors uppercase tracking-[0.1em]">BUKA GALERI</span>
            <div class="w-7 h-7 md:w-8 md:h-8 bg-gray-100 flex items-center justify-center group-hover/btn:bg-[#86423B] group-hover/btn:text-white transition-all duration-300">
                <svg class="w-3.5 h-3.5 md:w-4 md:h-4 transform group-hover/btn:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
            </div>
        </div>
    </div>

    {{-- 4. Panel Admin (Jika Login) --}}
    @auth('admin')
        <div class="bg-gray-50 border-t border-gray-200 p-3 md:p-4 flex gap-2 md:gap-3">
            <a href="{{ route('projects.edit', $project) }}" class="flex-1 bg-white border border-gray-300 text-gray-600 hover:text-white hover:bg-[#86423B] hover:border-[#86423B] py-2 md:py-2 px-2 md:px-4 text-[10px] md:text-xs font-bold text-center transition-all uppercase tracking-wider flex items-center justify-center">
                UBAH
            </a>
            <form action="{{ route('projects.destroy', $project) }}" method="POST" onsubmit="return confirm('Hapus proyek ini?');" class="flex-1">
                @csrf @method('DELETE')
                <button type="submit" class="w-full bg-white border border-gray-300 text-gray-600 hover:text-white hover:bg-red-600 hover:border-red-600 py-2 md:py-2 px-2 md:px-4 text-[10px] md:text-xs font-bold transition-all uppercase tracking-wider flex items-center justify-center">
                    HAPUS
                </button>
            </form>
        </div>
    @endauth
</div>