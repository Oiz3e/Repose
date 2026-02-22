<footer class="w-full bg-[#462D2B] text-white font-sans border-t-[8px] md:border-t-[12px] border-[#3d2523]">
    
    <div class="w-full px-6 md:px-12 py-12 md:py-20">
        
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 md:gap-12 lg:gap-8">
            
            {{-- 1. Brand Identity --}}
            <div class="lg:col-span-4 flex flex-col gap-4 md:gap-6">
                <div class="interactable inline-block w-fit">
                    {{-- Logo Responsif --}}
                    <img src="{{ asset('images/LogoWhite.png')}}" alt="REPOSE Logo" class="w-32 md:w-48">
                </div>
                <p class="text-gray-300 text-xs md:text-sm leading-relaxed max-w-sm text-justify">
                    <strong>PT. REKATAMA POLA SEJAHTERA</strong>. Mitra terpercaya bidang konstruksi, arsitektur, dan interior. Berkomitmen memberikan hasil terbaik, tepat waktu, dengan kepuasan klien sebagai prioritas utama.
                </p>
            </div>

            {{-- 2. Navigation --}}
            <div class="lg:col-span-2">
                <h4 class="text-white font-bold tracking-[0.2em] uppercase text-xs md:text-md mb-4 md:mb-6 border-b border-white/20 pb-2 md:pb-4 inline-block">Jelajahi</h4>
                <ul class="space-y-2 md:space-y-4">
                    @foreach(['Beranda' => '/', 'Tentang Kami' => '/about', 'Layanan' => '/service', 'Proyek Kami' => '/projects'] as $name => $link)
                        <li>
                            <a href="{{ $link }}" class="interactable text-xs md:text-sm font-medium hover:text-[#dcb5b1] hover:pl-2 transition-all duration-300 block">
                                {{ $name }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            {{-- 3. Office Address --}}
            <div class="lg:col-span-3">
                <h4 class="text-white font-bold tracking-[0.2em] uppercase text-xs md:text-md mb-4 md:mb-6 border-b border-white/20 pb-2 md:pb-4 inline-block">Lokasi Kami</h4>
                <div class="space-y-4 md:space-y-6 text-xs md:text-sm text-gray-300">
                    <div>
                        <span class="block text-white font-bold mb-1">KANTOR PUSAT</span>
                        <p>Jln. Pinang 1 Barat No.16,<br>Pondok Labu, Jakarta Selatan.</p>
                    </div>
                    <div>
                        <span class="block text-white font-bold mb-1">WORKSHOP #1</span>
                        <p>Jalan Jeruk Raya,<br>Pamulang, Tangerang Selatan.</p>
                    </div>
                </div>
            </div>

            {{-- 4. Socials & CTA --}}
            <div class="lg:col-span-3">
                <h4 class="text-white font-bold tracking-[0.2em] uppercase text-xs md:text-md mb-4 md:mb-6 border-b border-white/20 pb-2 md:pb-4 inline-block">Ikuti Kami</h4>
                
                {{-- Social Icons --}}
                <div class="flex flex-wrap gap-2 md:gap-4 mb-6 md:mb-8">
                    @foreach(['whatsapp', 'instagram', 'tiktok', 'tokped', 'shopee'] as $social)
                        <a href="#" class="interactable bg-white/10 p-2 md:p-3 hover:bg-white hover:text-[#462D2B] transition-all duration-300 group">
                            <img src="{{ asset('images/' . $social . '.svg') }}" class="w-4 h-4 md:w-5 md:h-5 invert brightness-0 group-hover:invert-0 group-hover:brightness-0 group-hover:opacity-100">
                        </a>
                    @endforeach
                </div>

                {{-- CTA Button --}}
                <a href="https://wa.me/628122796988" target="_blank" class="interactable block w-full text-center bg-white text-[#462D2B] py-3 md:py-4 font-bold text-[10px] md:text-xs uppercase tracking-[0.2em] hover:bg-[#3d2523] hover:text-white hover:border-white border border-transparent hover:border-white transition-all duration-300">
                    MULAI KONSULTASI
                </a>
            </div>

        </div>
    </div>

    {{-- Copyright Strip --}}
    <div class="border-t border-white/10 bg-[#3d2523]">
        <div class="w-full px-6 md:px-12 py-4 md:py-6 flex flex-col md:flex-row justify-between items-center text-[10px] md:text-xs text-white/40 gap-2 md:gap-4 text-center md:text-left">
            <p>&copy; 2025 PT. REKATAMA POLA SEJAHTERA. Hak Cipta Dilindungi.</p>
            <p class="tracking-widest hidden md:block">ISTIRAHAT. TIDUR. KETENANGAN.</p>
        </div>
    </div>
</footer>