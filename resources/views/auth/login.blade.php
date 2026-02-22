@extends('layouts.main')

@section('content')

{{-- GLOBAL BACKGROUND: Dot Pattern --}}
<div class="min-h-screen flex items-center justify-center bg-gray-50 relative overflow-hidden font-sans text-gray-800 px-4">
    
    {{-- Texture --}}
    <div class="absolute inset-0 pointer-events-none" 
         style="background-image: radial-gradient(#86423B 1px, transparent 1px); background-size: 30px 30px; opacity: 0.05;">
    </div>

    {{-- LOGIN CARD --}}
    <div class="w-full max-w-md p-6 md:p-10 bg-white border-2 border-gray-100 shadow-2xl relative z-10 group interactable hover:border-[#86423B]/30 transition-colors duration-500">
        
        {{-- Decorative Top Line --}}
        <div class="absolute top-0 left-0 w-full h-1 bg-[#86423B]"></div>

        {{-- Header --}}
        <div class="text-center mb-8 md:mb-10">
            <img src="{{ asset('images/logo_center.png') }}" alt="Logo REPOSE" class="w-24 md:w-32 mx-auto mb-4 md:mb-6 hover:scale-105 transition-transform duration-300">
            
            {{-- Ukuran font judul responsif --}}
            <h2 class="text-2xl md:text-3xl font-black text-gray-900 uppercase tracking-tight mb-2">
                Welcome Back
            </h2>
            <p class="text-[10px] md:text-xs font-bold text-[#86423B] tracking-[0.2em] uppercase">
                Admin Panel Access
            </p>
        </div>

        {{-- Error Alert --}}
        @if (session('error'))
            <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-600 text-red-700 text-xs md:text-sm font-medium">
                {{ session('error') }}
            </div>
        @endif

        <form class="space-y-5 md:space-y-6" action="{{ route('admin.login.store') }}" method="POST">
            @csrf
            
            {{-- Username --}}
            <div>
                <label for="username" class="block text-[10px] md:text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Username</label>
                <input 
                    id="username" 
                    name="username" 
                    type="text" 
                    required 
                    class="interactable w-full bg-gray-50 border-2 border-gray-200 p-3 text-sm md:text-base text-gray-900 focus:border-[#86423B] focus:bg-white focus:outline-none transition-all duration-300 placeholder-gray-300"
                    placeholder="Enter your username"
                    value="{{ old('username') }}"
                >
                @error('username')
                    <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            {{-- Password --}}
            <div>
                <label for="password" class="block text-[10px] md:text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Password</label>
                <input 
                    id="password" 
                    name="password" 
                    type="password" 
                    required 
                    class="interactable w-full bg-gray-50 border-2 border-gray-200 p-3 text-sm md:text-base text-gray-900 focus:border-[#86423B] focus:bg-white focus:outline-none transition-all duration-300 placeholder-gray-300"
                    placeholder="••••••••"
                >
                @error('password')
                    <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            {{-- Button --}}
            <div class="pt-2 md:pt-4">
                <button 
                    type="submit" 
                    class="interactable w-full bg-[#86423B] text-white font-bold py-3 md:py-4 text-xs md:text-sm uppercase tracking-[0.2em] hover:bg-[#462D2B] transition-all duration-300 shadow-lg hover:shadow-none hover:translate-y-[1px]"
                >
                    Sign In
                </button>
            </div>
        </form>

        {{-- Footer Kecil --}}
        <div class="mt-6 md:mt-8 text-center">
            <p class="text-[9px] md:text-[10px] text-gray-400 font-medium uppercase tracking-widest">
                &copy; 2025 PT. Rekatama Pola Sejahtera
            </p>
        </div>
    </div>
</div>

@endsection