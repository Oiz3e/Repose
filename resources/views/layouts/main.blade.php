<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>REPOSE Company Profile</title>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/glightbox/dist/css/glightbox.min.css" />

    @yield('styles')
</head>

<script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

<body class="min-h-screen flex flex-col bg-gray-50 text-gray-800 font-helvetica overflow-x-hidden">

    {{-- ELEMENT SPOTLIGHT --}}
    <div class="cursor-spotlight"></div>

    <x-navbar/>

    <main class="flex-1 {{ request()->is('/') ? '' : 'pt-40 md:pt-44' }}">
        @yield('content')
    </main>

    <x-footer class="mt-auto"/>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="https://cdn.jsdelivr.net/gh/mcstudios/glightbox/dist/js/glightbox.min.js"></script>

    <script>
        AOS.init({ once: true, offset: 50, duration: 800, easing: 'ease-out-cubic' });
        
        const lightbox = GLightbox({
            selector: '.glightbox',
            touchNavigation: true,
            loop: false,
            zoomable: true
        });

        // === SMART SPOTLIGHT LOGIC ===
        document.addEventListener("DOMContentLoaded", function() {
            if (window.matchMedia("(hover: hover) and (pointer: fine)").matches) {
                const spotlight = document.querySelector(".cursor-spotlight");

                window.addEventListener("mousemove", function(e) {
                    // 1. Gerakin Spotlight
                    requestAnimationFrame(() => {
                        spotlight.style.left = `${e.clientX}px`;
                        spotlight.style.top = `${e.clientY}px`;
                    });

                    // 2. Deteksi Background Gelap
                    // Logic: Cek apakah mouse ada di atas elemen yang backgroundnya gelap/merah
                    const target = e.target;
                    
                    // List class background gelap/merah yang dipake di project lu
                    const isDarkSection = target.closest('.bg-\\[\\#86423B\\]') || // Section Merah
                                          target.closest('.bg-\\[\\#111\\]') ||    // Section Hitam (Map/Contact)
                                          target.closest('.bg-gray-900') ||       // Hero Section
                                          target.closest('.bg-\\[\\#56312d\\]') || // CTA Bar
                                          target.closest('footer');               // Footer (biasanya gelap)

                    if (isDarkSection) {
                        spotlight.classList.add('on-dark'); // Ganti jadi Putih Redup
                    } else {
                        spotlight.classList.remove('on-dark'); // Balik jadi Merah Jelas
                    }
                });
            }
        });
    </script>

    @yield('scripts')
</body>
</html>