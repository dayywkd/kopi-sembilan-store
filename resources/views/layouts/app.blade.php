<!DOCTYPE html>
<html class="light" lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Toko Kopi Sembilan | Specialty Coffee | SCA Certified | Roastery')</title>
    <meta name="description" content="@yield('meta_description', 'Toko Kopi Sembilan menyediakan biji kopi pilihan (specialty coffee) berkualitas tinggi yang disangrai dengan standar SCA Certified Roastery.')">
    <meta name="keywords" content="toko kopi, biji kopi, specialty coffee, roastery, kopi tuban, kopi sembilan, kopi indonesia">
    <meta name="author" content="Toko Kopi Sembilan">
    
    @if (request()->is('order/*') || request()->is('cart') || request()->is('checkout') || request()->routeIs('order.*'))
        <meta name="robots" content="noindex, nofollow, noarchive, nosnippet">
        <meta name="googlebot" content="noindex, nofollow, noarchive, nosnippet">
    @else
        <meta name="robots" content="index, follow">
    @endif

    <!-- Favicon / Logo Icon (Google Search Snippet & Device Optimized) -->
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('images/logo.png') }}">
    <link rel="icon" type="image/png" sizes="96x96" href="{{ asset('images/logo-96.png') }}">
    <link rel="icon" type="image/png" sizes="48x48" href="{{ asset('images/logo-48.png') }}">
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo.jpg') }}">
    <link rel="apple-touch-icon" sizes="192x192" href="{{ asset('images/logo.png') }}">
    <link rel="shortcut icon" href="{{ asset('images/logo.png') }}">
    <!-- OpenGraph / Facebook / WhatsApp -->
    @php
        $defaultMetaImage = secure_asset('images/hero_default.jpg');
        $rawMetaImage = trim($__env->yieldContent('meta_image', $defaultMetaImage));
        $metaImage = preg_replace('/^http:/i', 'https:', $rawMetaImage);
        $metaUrl = preg_replace('/^http:/i', 'https:', request()->url());
    @endphp
    <meta property="og:type" content="website">
    <meta property="og:title" content="@yield('title', 'Toko Kopi Sembilan | Specialty Coffee | SCA Certified | Roastery')">
    <meta property="og:description" content="@yield('meta_description', 'Toko Kopi Sembilan menyediakan biji kopi pilihan (specialty coffee) berkualitas tinggi yang disangrai dengan standar SCA Certified Roastery.')">
    <meta property="og:image" content="{{ $metaImage }}">
    <meta property="og:image:secure_url" content="{{ $metaImage }}">
    <meta property="og:image:type" content="image/jpeg">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:url" content="{{ $metaUrl }}">
    <meta property="og:site_name" content="Toko Kopi Sembilan">
    <link rel="image_src" href="{{ $metaImage }}">
    
    <!-- Microdata / Fallbacks for Messaging Apps (WhatsApp, Telegram, iMessage) -->
    <meta itemprop="name" content="@yield('title', 'Toko Kopi Sembilan | Specialty Coffee | SCA Certified | Roastery')">
    <meta itemprop="description" content="@yield('meta_description', 'Toko Kopi Sembilan menyediakan biji kopi pilihan (specialty coffee) berkualitas tinggi.')">
    <meta itemprop="image" content="{{ $metaImage }}">
    <meta name="thumbnail" content="{{ $metaImage }}">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('title', 'Toko Kopi Sembilan | Specialty Coffee | SCA Certified | Roastery')">
    <meta name="twitter:description" content="@yield('meta_description', 'Toko Kopi Sembilan menyediakan biji kopi pilihan (specialty coffee) berkualitas tinggi.')">
    <!-- Google Sitelinks & Structured Data Schema (JSON-LD) -->
    <script type="application/ld+json">
    {!! json_encode([
      '@context' => 'https://schema.org',
      '@graph' => [
        [
          '@type' => 'WebSite',
          '@id' => 'https://tokokopisembilan.com/#website',
          'url' => 'https://tokokopisembilan.com',
          'name' => 'Toko Kopi Sembilan',
          'description' => 'Specialty Coffee Roastery in Tuban offering premium single origin and signature blend coffee beans.',
          'inLanguage' => 'id-ID',
          'potentialAction' => [
            '@type' => 'SearchAction',
            'target' => 'https://tokokopisembilan.com/shop?search={search_term_string}',
            'query-input' => 'required name=search_term_string'
          ]
        ],
        [
          '@type' => 'CafeOrCoffeeShop',
          '@id' => 'https://tokokopisembilan.com/#store',
          'name' => 'Toko Kopi Sembilan',
          'image' => 'https://tokokopisembilan.com/images/logo.jpg',
          'url' => 'https://tokokopisembilan.com',
          'telephone' => '+628132869806',
          'priceRange' => 'Rp 70.000 - Rp 150.000',
          'servesCuisine' => 'Specialty Coffee',
          'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => 'Jl. Pemuda Kutorejo Gg. II No.230',
            'addressLocality' => 'Tuban',
            'addressRegion' => 'Jawa Timur',
            'postalCode' => '62311',
            'addressCountry' => 'ID'
          ],
          'geo' => [
            '@type' => 'GeoCoordinates',
            'latitude' => -6.8972,
            'longitude' => 112.0645
          ],
          'openingHoursSpecification' => [
            [
              '@type' => 'OpeningHoursSpecification',
              'dayOfWeek' => ['Tuesday', 'Wednesday', 'Thursday'],
              'opens' => '10:00',
              'closes' => '23:00'
            ],
            [
              '@type' => 'OpeningHoursSpecification',
              'dayOfWeek' => ['Friday'],
              'opens' => '14:00',
              'closes' => '23:00'
            ],
            [
              '@type' => 'OpeningHoursSpecification',
              'dayOfWeek' => ['Saturday', 'Sunday'],
              'opens' => '07:00',
              'closes' => '23:00'
            ]
          ],
          'sameAs' => [
            'https://www.instagram.com/tokokopisembilan',
            'https://www.tiktok.com/@tokokopisembilan'
          ]
        ],
        [
          '@type' => 'ItemList',
          'itemListElement' => [
            [
              '@type' => 'SiteNavigationElement',
              'position' => 1,
              'name' => 'Shop Coffee',
              'description' => 'Jelajahi pilihan biji kopi specialty fresh roasted weekly',
              'url' => 'https://tokokopisembilan.com/shop'
            ],
            [
              '@type' => 'SiteNavigationElement',
              'position' => 2,
              'name' => 'Wholesale Coffee',
              'description' => 'Suplai biji kopi sangrai untuk cafe, resto, dan kantor',
              'url' => 'https://tokokopisembilan.com/wholesale'
            ],
            [
              '@type' => 'SiteNavigationElement',
              'position' => 3,
              'name' => 'About Us',
              'description' => 'Cerita dan filosofi sangrai Toko Kopi Sembilan di Tuban',
              'url' => 'https://tokokopisembilan.com/about'
            ],
            [
              '@type' => 'SiteNavigationElement',
              'position' => 4,
              'name' => 'FAQ',
              'description' => 'Pertanyaan yang sering diajukan seputar produk dan pengiriman',
              'url' => 'https://tokokopisembilan.com/faq'
            ],
            [
              '@type' => 'SiteNavigationElement',
              'position' => 5,
              'name' => 'Reviews',
              'description' => 'Ulasan pengalaman dari pelanggan Toko Kopi Sembilan',
              'url' => 'https://tokokopisembilan.com/reviews'
            ]
          ]
        ]
      ]
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>
    
    <!-- DNS Preconnect -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://cdn.jsdelivr.net">
    <link rel="preconnect" href="https://cdnjs.cloudflare.com">

    <!-- Compiled CSS & JS via Vite (production-ready, replaces Tailwind Play CDN) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Preload font latin utama (Outfit) agar teks LCP tidak tertunda -->
    <link rel="preload" href="https://fonts.gstatic.com/s/outfit/v15/QGYvz_MVcBeNP4NJtEtq.woff2"
          as="font" type="font/woff2" crossorigin>

    <!-- Google Fonts: non-blocking load, font-display=swap mencegah FOIT -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap"
          rel="stylesheet" media="print" onload="this.media='all'"/>
    <noscript>
        <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet"/>
    </noscript>
    <!-- Material Symbols: load async (display=swap, bukan display=block yang tidak valid) -->
    <link rel="preload" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"></noscript>
    
    <!-- Lenis & GSAP: defer agar tidak blokir rendering awal halaman -->
    <script src="https://cdn.jsdelivr.net/npm/lenis@1.1.18/dist/lenis.min.js" defer></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js" defer></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js" defer></script>
    

    <!-- Early WebGL GPU Detector (Runs BEFORE render to prevent CPU 60 FPS video paint loop) -->
    <script>
    (function() {
        var hasGPU = true;
        try {
            var canvas = document.createElement('canvas');
            var gl = canvas.getContext('webgl') || canvas.getContext('experimental-webgl');
            if (!gl) {
                hasGPU = false;
            } else {
                var dbg = gl.getExtension('WEBGL_debug_renderer_info');
                if (dbg) {
                    var renderer = gl.getParameter(dbg.UNMASKED_RENDERER_WEBGL) || '';
                    if (/swiftshader|llvmpipe|software|microsoft basic/i.test(renderer)) {
                        hasGPU = false;
                    }
                }
            }
        } catch(e) { hasGPU = false; }
        if (!hasGPU) {
            document.documentElement.classList.add('no-gpu');
        }
    })();
    </script>

    <style>
        /* Base Layout */
        html {
            scroll-behavior: smooth;
            -webkit-text-size-adjust: 100%;
        }
        html.lenis, html.lenis-scrolling {
            scroll-behavior: auto !important;
        }
        body {
            background-color: #FFFFFF;
            color: #121212;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            scrollbar-width: thin;
            scrollbar-color: #E5E7EB #FFFFFF;
            font-family: 'Outfit', sans-serif;
            font-weight: 300;
        }
        h1, h2, h3, h4, h5, h6, .font-display {
            font-family: 'Adelle Sans Ara', 'Outfit', sans-serif;
            font-weight: 600;
        }
        .scroll-container {
            width: 100%;
            overflow-x: hidden;
        }

        /* ══════════════════════════════════════════════════════════════
           NON-GPU ULTRA PERFORMANCE MODE (0% CPU OVERHEAD)
           ══════════════════════════════════════════════════════════════ */
        html.no-gpu video.hero-video-el {
            display: none !important;
        }
        html.no-gpu img.hero-fallback-img {
            display: block !important;
        }
        html.no-gpu * {
            backdrop-filter: none !important;
            -webkit-backdrop-filter: none !important;
            box-shadow: none !important;
            animation: none !important;
            transition: none !important;
            transition-delay: 0ms !important;
        }
        /* Pengecualian: Animasi teks berjalan (marquee) tetap diaktifkan karena sangat ringan (CSStransform translateX) */
        html.no-gpu .marquee-content {
            animation: marquee 25s linear infinite !important;
            will-change: transform;
        }
        html.no-gpu .reveal,
        html.no-gpu .reveal-item {
            opacity: 1 !important;
            transform: none !important;
        }
        html.no-gpu .img-zoom-parallax img {
            transform: none !important;
        }
        html.no-gpu .bg-black\/95,
        html.no-gpu #proof-modal,
        html.no-gpu #image-lightbox-modal {
            background-color: rgba(12, 12, 12, 0.98) !important;
        }

        /* ══════════════════════════════════════════════════════════════
           NON-GPU OVERRIDE ONLY: Solid Black Capsule (0% CPU Overhead)
           GPU Mode (`html:not(.no-gpu)`): Retains luxury glassmorphic blur, glow & smooth hover scale animations!
           ══════════════════════════════════════════════════════════════ */
        html.no-gpu #checkout-btn,
        html.no-gpu #add-to-bag-btn,
        html.no-gpu #upload-proof-btn,
        html.no-gpu #pay-button,
        html.no-gpu .btn-primary-action {
            background-color: #121212 !important;
            color: #FFFFFF !important;
            border-color: #121212 !important;
            backdrop-filter: none !important;
            box-shadow: none !important;
            transform: none !important;
            transition: none !important;
            opacity: 1 !important;
        }
        html.no-gpu #checkout-btn *,
        html.no-gpu #add-to-bag-btn *,
        html.no-gpu #upload-proof-btn *,
        html.no-gpu #pay-button *,
        html.no-gpu .btn-primary-action * {
            color: #FFFFFF !important;
            transform: none !important;
            transition: none !important;
            opacity: 1 !important;
        }

        /* Hardware Layer Isolation: Isolasi layer render agar tidak memicu Full Page Repaint */
        #main-nav {
            -webkit-transform: translate3d(0,0,0);
            transform: translate3d(0,0,0);
            contain: layout style;
        }
        #hero-img-target, video {
            -webkit-transform: translate3d(0,0,0);
            transform: translate3d(0,0,0);
        }

        /* GPU Compositing */
        .reveal, .reveal-item, .img-zoom-parallax {
            -webkit-backface-visibility: hidden;
            backface-visibility: hidden;
        }

        /* Reveal Scroll Animation */
        .reveal {
            opacity: 0;
            transform: translateY(28px);
            transition: opacity 0.9s ease-out, transform 0.9s ease-out;
        }
        .reveal.active {
            opacity: 1;
            transform: translateY(0);
        }
        .delay-100 { transition-delay: 80ms; }
        .delay-200 { transition-delay: 160ms; }
        .delay-300 { transition-delay: 240ms; }
        .delay-400 { transition-delay: 320ms; }

        /* Animasi Keranjang Belanja Goyang */
        @keyframes cart-shake {
            0%   { transform: scale(1); }
            15%  { transform: scale(1.15) rotate(-12deg); }
            30%  { transform: scale(1.15) rotate(14deg); }
            45%  { transform: scale(1.15) rotate(-12deg); }
            60%  { transform: scale(1.15) rotate(14deg); }
            75%  { transform: scale(1.05) rotate(-6deg); }
            90%  { transform: scale(1.05) rotate(6deg); }
            100% { transform: scale(1) rotate(0deg); }
        }
        .animate-cart-shake {
            animation: cart-shake 0.6s cubic-bezier(.36,.07,.19,.97) both;
            transform-origin: bottom center;
        }
    </style>
    @yield('styles')
</head>
<body class="overflow-x-clip">

    <!-- Cart Notification / Toast -->
    <div id="cart-toast" class="fixed bottom-8 right-8 bg-[#121212] text-[#FFFFFF] px-6 py-4 z-50 transform translate-y-20 opacity-0 transition-all duration-300 pointer-events-none flex items-center gap-4 shadow-2xl border border-black/10">
        <span class="material-symbols-outlined text-green-500">check_circle</span>
        <span class="label-tiny font-bold" id="toast-message">Item added to bag</span>
    </div>

    <!-- Navigation Bar -->
    @include('components.navbar')

    <!-- Main Content Area -->
    <div class="scroll-container">
        @yield('content')
        
        <!-- Footer -->
        @include('components.footer')
    </div>

    <!-- Global Layout Scripts -->
    <script>
        const AppLocale = "{{ App::getLocale() }}";
        // Toggle Mobile Navigation Drawer
        function toggleMobileMenu() {
            const menu = document.getElementById('mobile-menu');
            const overlay = document.getElementById('mobile-menu-overlay');
            if (menu) {
                if (menu.classList.contains('translate-x-full')) {
                    menu.classList.remove('translate-x-full');
                    menu.classList.add('translate-x-0');
                    if (overlay) {
                        overlay.classList.remove('hidden');
                        setTimeout(() => {
                            overlay.classList.remove('opacity-0');
                        }, 10);
                    }
                    document.body.classList.add('overflow-hidden');
                } else {
                    menu.classList.remove('translate-x-0');
                    menu.classList.add('translate-x-full');
                    if (overlay) {
                        overlay.classList.add('opacity-0');
                        setTimeout(() => {
                            overlay.classList.add('hidden');
                        }, 300);
                    }
                    document.body.classList.remove('overflow-hidden');
                }
            }
        }

        function openSearchOverlay() {
            const overlay = document.getElementById('search-overlay');
            if (overlay) {
                overlay.classList.remove('hidden');
                setTimeout(() => {
                    overlay.classList.remove('opacity-0');
                    const input = document.getElementById('search-overlay-input');
                    if (input) input.focus();
                }, 50);
                document.body.classList.add('overflow-hidden');
            }
        }

        function closeSearchOverlay() {
            const overlay = document.getElementById('search-overlay');
            if (overlay) {
                overlay.classList.add('opacity-0');
                setTimeout(() => {
                    overlay.classList.add('hidden');
                }, 300);
                document.body.classList.remove('overflow-hidden');
            }
        }

        // Throttled & State-Cached Dynamic Navbar styling on scroll (Zero unnecessary DOM mutations & zero repaints)
        let isNavScrolled = null;
        let navTicking = false;

        function updateNavbar() {
            const nav = document.getElementById('main-nav');
            if (!nav) return;
            
            const scrolled = window.scrollY > 10;
            if (scrolled === isNavScrolled) return; // Skip if state hasn't changed!
            isNavScrolled = scrolled;

            const logo = document.getElementById('nav-logo');
            const menuCenter = document.getElementById('nav-menu-center');
            const menuRight = document.getElementById('nav-menu-right');
            const isDarkDefault = nav.getAttribute('data-theme-default') === 'dark';
            
            if (scrolled) {
                nav.classList.remove('bg-transparent', 'border-transparent');
                nav.classList.add('bg-[#FFFFFF]', 'border-[#F2F2F2]', 'shadow-[0_1px_3px_rgba(0,0,0,0.02)]');
                
                if (isDarkDefault) {
                    if (menuCenter) {
                        menuCenter.classList.remove('text-white');
                        menuCenter.classList.add('text-[#111111]');
                    }
                    if (menuRight) {
                        menuRight.classList.remove('text-white');
                        menuRight.classList.add('text-[#111111]');
                    }
                    if (logo) {
                        logo.style.filter = 'none';
                    }
                }
            } else {
                nav.classList.remove('bg-[#FFFFFF]', 'border-[#F2F2F2]', 'shadow-[0_1px_3px_rgba(0,0,0,0.02)]');
                nav.classList.add('bg-transparent', 'border-transparent');
                
                if (isDarkDefault) {
                    if (menuCenter) {
                        menuCenter.classList.remove('text-[#111111]');
                        menuCenter.classList.add('text-white');
                    }
                    if (menuRight) {
                        menuRight.classList.remove('text-[#111111]');
                        menuRight.classList.add('text-white');
                    }
                    if (logo) {
                        logo.style.filter = 'invert(1) brightness(2)';
                    }
                }
            }
        }
        
        window.addEventListener('scroll', () => {
            if (!navTicking) {
                requestAnimationFrame(() => {
                    updateNavbar();
                    navTicking = false;
                });
                navTicking = true;
            }
        }, { passive: true });
        document.addEventListener('DOMContentLoaded', updateNavbar);

        function formatSizeJS(size) {
            if (!size) return '';
            const sizeStr = size.toString().trim().toLowerCase();
            if (sizeStr.includes('gr') || sizeStr.includes('kg') || sizeStr.endsWith('g')) {
                return size;
            }
            const num = parseFloat(sizeStr);
            if (!isNaN(num)) {
                if (num >= 1000) {
                    return (num / 1000) + 'kg';
                }
                return num + 'gr';
            }
            return size;
        }

        // Server-synced Cart Helper Functions
        window.serverCart = window.serverCart || [];

        function getCart() {
            return JSON.parse(localStorage.getItem('cart')) || [];
        }

        function saveCart(cart, triggerAnimation = true) {
            localStorage.setItem('cart', JSON.stringify(cart));
            window.serverCart = cart; // Sinkronkan state memori global agar tidak mem-backfill data lama
            if (triggerAnimation) {
                updateCartCount();
            }
            syncCartToServer(cart);
        }

        function syncCartToServer(cart) {
            fetch('{{ route('cart.sync') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ cart })
            })
            .then(response => {
                if (response.ok) {
                    return response.json();
                }
                throw new Error('Network response was not ok.');
            })
            .then(data => {
                if (data && data.cart) {
                    window.serverCart = data.cart;
                    // Mencegah delay visual pada ikon keranjang di navbar dengan tidak menimpa
                    // localStorage secara asinkron setelah response server tiba (sumber kebenaran tetap lokal).
                    if (typeof renderCart === 'function') {
                        renderCart();
                    }
                }
            })
            .catch(() => {});
        }

        let currentCartCount = null;

        function updateCartCount() {
            const cart = getCart();
            const totalItems = cart.reduce((sum, item) => sum + parseInt(item.quantity || 1), 0);
            const cartCountEl = document.getElementById('cart-count');
            const cartIconBtn = document.getElementById('cart-icon-btn');
            
            if (cartCountEl) {
                if (totalItems > 0) {
                    cartCountEl.textContent = totalItems;
                    cartCountEl.classList.remove('hidden');
                    cartCountEl.style.display = 'flex';
                } else {
                    cartCountEl.classList.add('hidden');
                    cartCountEl.style.display = 'none';
                }
            }

            // Trigger animasi goyang jika jumlah produk bertambah
            if (currentCartCount !== null && totalItems > currentCartCount) {
                if (cartIconBtn) {
                    cartIconBtn.classList.remove('animate-cart-shake');
                    void cartIconBtn.offsetWidth; // Force reflow untuk me-restart animasi
                    cartIconBtn.classList.add('animate-cart-shake');
                    
                    // Tambahkan juga animasi bounce/pulse kecil pada badge angka agar menarik
                    if (cartCountEl) {
                        cartCountEl.classList.remove('scale-100');
                        cartCountEl.classList.add('scale-125');
                        setTimeout(() => {
                            cartCountEl.classList.remove('scale-125');
                            cartCountEl.classList.add('scale-100');
                        }, 300);
                    }
                }
            }

            currentCartCount = totalItems;
        }

        function showToast(message) {
            const toast = document.getElementById('cart-toast');
            const msgEl = document.getElementById('toast-message');
            if (toast && msgEl) {
                msgEl.textContent = message;
                toast.classList.remove('translate-y-20', 'opacity-0');
                toast.classList.add('translate-y-0', 'opacity-100');
                
                setTimeout(() => {
                    toast.classList.remove('translate-y-0', 'opacity-100');
                    toast.classList.add('translate-y-20', 'opacity-0');
                }, 3000);
            }
        }

        function showCustomAlert(title, message, type = 'warning', redirectUrl = null) {
            // Remove existing alert if any
            const existing = document.getElementById('global-custom-alert-modal');
            if (existing) existing.remove();

            const modal = document.createElement('div');
            modal.id = 'global-custom-alert-modal';
            modal.className = 'fixed inset-0 z-[99999] flex items-center justify-center bg-black/60 backdrop-blur-[2px] transition-opacity duration-300 opacity-0';
            modal.style.zIndex = '99999';
            
            let icon = 'warning';
            let iconColor = 'text-neutral-900';
            if (type === 'error') {
                icon = 'error';
                iconColor = 'text-neutral-900';
            } else if (type === 'success') {
                icon = 'check_circle';
                iconColor = 'text-neutral-900';
            } else if (type === 'info') {
                icon = 'info';
                iconColor = 'text-neutral-900';
            }

            modal.innerHTML = `
                <div class="bg-white border-0 p-8 max-w-sm w-full mx-4 shadow-2xl transform scale-95 transition-transform duration-300 flex flex-col gap-6 text-[#121212] rounded-2xl sm:rounded-3xl overflow-hidden">
                    <div class="flex items-start gap-4">
                        <span class="material-symbols-outlined ${iconColor} text-[32px] mt-0.5" style="font-variation-settings: 'wght' 300; font-size: 32px;">${icon}</span>
                        <div class="flex-1">
                            <h4 class="font-display text-lg uppercase italic font-bold tracking-wider mb-2 text-[#121212]">${title}</h4>
                            <p class="font-sans text-xs text-neutral-500 leading-relaxed uppercase tracking-wider">${message}</p>
                        </div>
                    </div>
                    <button onclick="closeGlobalCustomAlert()" class="w-full bg-[#121212] text-white py-3.5 font-bold uppercase tracking-widest hover:bg-neutral-800 active:scale-[0.98] transition-all text-[10px] label-tiny text-center rounded-xl border-0 shadow-md">
                        Kembali
                    </button>
                </div>
            `;

            document.body.appendChild(modal);

            // Trigger animation
            setTimeout(() => {
                modal.classList.remove('opacity-0');
                const card = modal.querySelector('.transform');
                if (card) card.classList.remove('scale-95');
            }, 10);

            window.closeGlobalCustomAlert = function() {
                modal.classList.add('opacity-0');
                const card = modal.querySelector('.transform');
                if (card) card.classList.add('scale-95');
                setTimeout(() => {
                    modal.remove();
                    if (redirectUrl) {
                        window.location.href = redirectUrl;
                    }
                }, 300);
            };
        }
        window.showCustomAlert = showCustomAlert;

        @if ($errors->any())
        document.addEventListener('DOMContentLoaded', () => {
            showCustomAlert('{{ __trans('Perhatian', 'Attention') }}', '{{ $errors->first() }}', 'warning');
        });
        @endif
        @if (session('error'))
        document.addEventListener('DOMContentLoaded', () => {
            showCustomAlert('{{ __trans('Terjadi Kesalahan', 'Error Occurred') }}', '{{ session('error') }}', 'error');
        });
        @endif
        @if (session('success'))
        document.addEventListener('DOMContentLoaded', () => {
            showCustomAlert('{{ __trans('Berhasil', 'Success') }}', '{{ session('success') }}', 'success');
        });
        @endif

        // Global Add To Bag function for landing/catalog page
        function addToBag(id, name, price, size = '100gr', image = '', slug = '') {
            let cart = getCart();
            let existingItem = cart.find(item => item.id === id && item.grind_size === size);
            const cleanSlug = slug || (name ? name.toLowerCase().trim().replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '') : '');
            
            if (existingItem) {
                existingItem.quantity += 1;
                if (!existingItem.slug && cleanSlug) existingItem.slug = cleanSlug;
                if (image) existingItem.image = image;
            } else {
                cart.push({
                    id: id,
                    name: name,
                    slug: cleanSlug,
                    price: price,
                    grind_size: size,
                    quantity: 1,
                    image: image
                });
            }
            
            saveCart(cart);
            const toastMsg = AppLocale === 'en' ? `"${size} - ${name}" added.` : `"${size} - ${name}" ditambahkan.`;
            showToast(toastMsg);
        }

        // ─── Smooth Scroll & GSAP ScrollTrigger Integration ───
        document.addEventListener('DOMContentLoaded', () => {
            const ua = navigator.userAgent;
            const isSafari = /^((?!chrome|android).)*safari/i.test(ua);

            // Cek ketersediaan WebGL (GPU Hardware Acceleration)
            let hasGPU = true;
            try {
                const canvas = document.createElement('canvas');
                const gl = canvas.getContext('webgl') || canvas.getContext('experimental-webgl');
                if (!gl) {
                    hasGPU = false;
                } else {
                    const dbg = gl.getExtension('WEBGL_debug_renderer_info');
                    if (dbg) {
                        const renderer = gl.getParameter(dbg.UNMASKED_RENDERER_WEBGL) || '';
                        if (/swiftshader|llvmpipe|software|microsoft basic/i.test(renderer)) {
                            hasGPU = false;
                        }
                    }
                }
            } catch(e) {
                hasGPU = false;
            }

            // Jika GPU aktif dan bukan Safari -> Jalankan Lenis & GSAP
            if (hasGPU && typeof Lenis !== 'undefined' && !isSafari) {
                const lenis = new Lenis({
                    duration: 0.65,
                    easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
                    smoothWheel: true,
                    wheelMultiplier: 1.0,
                    touchMultiplier: 1.2,
                    infinite: false,
                });

                if (typeof gsap !== 'undefined') {
                    if (typeof ScrollTrigger !== 'undefined') {
                        gsap.registerPlugin(ScrollTrigger);
                        lenis.on('scroll', ScrollTrigger.update);
                    }
                    gsap.ticker.add((time) => {
                        lenis.raf(time * 1000);
                    });
                    gsap.ticker.lagSmoothing(0);
                } else {
                    function raf(time) {
                        lenis.raf(time);
                        requestAnimationFrame(raf);
                    }
                    requestAnimationFrame(raf);
                }
            } else {
                // Jika GPU dimatikan -> Gunakan Native Browser Scroll (0% JS CPU Overhead)
                document.documentElement.style.scrollBehavior = 'smooth';
            }

            const checkoutSuccess = {{ session('checkout_success') ? 'true' : 'false' }};
            if (checkoutSuccess) {
                localStorage.removeItem('cart');
                localStorage.removeItem('order_notes');
                window.serverCart = [];
            }

            let localCart = JSON.parse(localStorage.getItem('cart')) || [];
            
            if (localCart.length === 0 && Array.isArray(window.serverCart) && window.serverCart.length > 0) {
                localStorage.setItem('cart', JSON.stringify(window.serverCart));
                localCart = window.serverCart;
            }

            if (localCart.length > 0 && !checkoutSuccess) {
                syncCartToServer(localCart);
            }
            updateCartCount();

            const revealElements = document.querySelectorAll('.reveal');
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('active');
                        observer.unobserve(entry.target);
                    }
                });
            }, {
                threshold: 0.12,
                rootMargin: "0px 0px -40px 0px"
            });

            // Hapus attribute 'title' pada gambar, canvas & SVG agar tidak memicu popup teks tooltip mentah bawaan browser saat kursor diarahkan
            document.querySelectorAll('img[title], canvas[title], svg[title]').forEach(el => el.removeAttribute('title'));
            document.addEventListener('mouseover', (e) => {
                const target = e.target;
                if (target && target.hasAttribute('title')) {
                    const tag = target.tagName;
                    if (tag === 'IMG' || tag === 'CANVAS' || tag === 'SVG' || target.closest('#qris-code-target')) {
                        target.removeAttribute('title');
                    }
                }
            });

            revealElements.forEach(el => observer.observe(el));
        });
    </script>
    @yield('scripts')
</body>
</html>
