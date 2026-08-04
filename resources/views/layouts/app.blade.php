<!DOCTYPE html>
<html class="light" lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Toko Kopi Sembilan | Specialty Coffee | SCA Certified | Roastery')</title>
    <meta name="description" content="@yield('meta_description', 'Toko Kopi Sembilan menyediakan biji kopi pilihan (specialty coffee) berkualitas tinggi yang dipanggang dengan standar SCA Certified Roastery.')">
    <meta name="keywords" content="toko kopi, biji kopi, specialty coffee, roastery, kopi tuban, kopi sembilan, kopi indonesia">
    <meta name="author" content="Toko Kopi Sembilan">
    
    <!-- OpenGraph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="@yield('title', 'Toko Kopi Sembilan | Specialty Coffee | SCA Certified | Roastery')">
    <meta property="og:description" content="@yield('meta_description', 'Toko Kopi Sembilan menyediakan biji kopi pilihan (specialty coffee) berkualitas tinggi yang dipanggang dengan standar SCA Certified Roastery.')">
    <meta property="og:image" content="@yield('meta_image', asset('images/hero_default.jpg'))">
    <meta property="og:url" content="{{ request()->url() }}">
    <meta property="og:site_name" content="Toko Kopi Sembilan">
    
    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('title', 'Toko Kopi Sembilan | Specialty Coffee | SCA Certified | Roastery')">
    <meta name="twitter:description" content="@yield('meta_description', 'Toko Kopi Sembilan menyediakan biji kopi pilihan (specialty coffee) berkualitas tinggi.')">
    <meta name="twitter:image" content="@yield('meta_image', asset('images/hero_default.jpg'))">
    
    <!-- DNS Preconnect (percepat koneksi ke CDN eksternal) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://cdn.tailwindcss.com">
    <link rel="preconnect" href="https://cdn.jsdelivr.net">
    <link rel="preconnect" href="https://cdnjs.cloudflare.com">

    <!-- Tailwind CSS & Plugins (CDN) -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    
    <!-- Google Fonts: font-display=swap agar teks langsung tampil tanpa FOIT -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:ital,wght@0,300;0,400;0,500;0,600;0,700&display=swap" rel="stylesheet"/>
    <!-- Material Symbols: load async agar tidak blokir render -->
    <link rel="preload" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet"></noscript>
    
    <!-- Lenis & GSAP: defer agar tidak blokir rendering awal halaman -->
    <script src="https://cdn.jsdelivr.net/npm/lenis@1.1.18/dist/lenis.min.js" defer></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js" defer></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js" defer></script>
    
    <!-- Tailwind Configuration -->
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "secondary-container": "#F9F9F9",
                        "on-background": "#121212",
                        "inverse-surface": "#121212",
                        "surface-tint": "#121212",
                        "background": "#FFFFFF",
                        "surface": "#FFFFFF",
                        "primary": "#121212",
                        "on-primary": "#FFFFFF",
                        "outline": "#E5E7EB",
                        "brand-dark": "#121212",
                        "brand-accent": "#121212",
                        "brand-cream": "#F9F9F9",
                        "brand-light": "#FFFFFF",
                        "brand-gray": "#F9F9F9",
                        "brand-outline": "#E5E7EB"
                    },
                    "borderRadius": {
                        "DEFAULT": "0px",
                        "lg": "0px",
                        "xl": "0px",
                        "full": "9999px"
                    },
                    "spacing": {
                        "margin-mobile": "24px",
                        "container-max": "1440px",
                        "stack-xl": "120px",
                        "gutter": "32px",
                        "stack-sm": "8px",
                        "margin-desktop": "80px",
                        "stack-md": "24px",
                        "unit": "4px",
                        "stack-lg": "64px"
                    },
                    "fontFamily": {
                        "display": ["Adelle Sans Ara", "Outfit", "sans-serif"],
                        "sans": ["Outfit", "sans-serif"],
                        "headline-lg": ["Adelle Sans Ara", "Outfit", "sans-serif"],
                        "button": ["Outfit", "sans-serif"],
                        "display-lg-mobile": ["Adelle Sans Ara", "Outfit", "sans-serif"],
                        "display-lg": ["Adelle Sans Ara", "Outfit", "sans-serif"],
                        "headline-md": ["Adelle Sans Ara", "Outfit", "sans-serif"],
                        "body-lg": ["Outfit", "sans-serif"],
                        "body-md": ["Outfit", "sans-serif"],
                    }
                }
            }
        };
    </script>

    <!-- Deteksi GPU / Hardware Acceleration — jalankan SEBELUM render -->
    <script>
    (function() {
        var lite = false;

        // 1. Cek prefers-reduced-motion (low-power mode / aksesibilitas)
        if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            lite = true;
        }

        // 2. WebGL check — jika GPU tidak tersedia atau pakai software renderer
        try {
            var canvas = document.createElement('canvas');
            var gl = canvas.getContext('webgl') || canvas.getContext('experimental-webgl');
            if (!gl) {
                lite = true;
            } else {
                var dbg = gl.getExtension('WEBGL_debug_renderer_info');
                if (dbg) {
                    var renderer = gl.getParameter(dbg.UNMASKED_RENDERER_WEBGL) || '';
                    if (/swiftshader|llvmpipe|software|microsoft basic/i.test(renderer)) {
                        lite = true;
                    }
                }
            }
        } catch(e) { lite = true; }

        if (lite) {
            document.documentElement.classList.add('perf-lite');
        }
    })();
    </script>

    <style>
        /* Base Layout */
        html {
            -webkit-text-size-adjust: 100%;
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

        /* GPU Compositing hanya pada elemen yang benar-benar beranimasi */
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

        /* ═══════════════════════════════════════════════════
           PERF-LITE MODE — Aktif otomatis jika GPU mati
           Prinsip: TIDAK ADA transform, TIDAK ADA animasi berat.
           Hanya opacity fade tipis saja. Website tetap terlihat
           bagus dan berfungsi 100% di CPU-only rendering.
           ═══════════════════════════════════════════════════ */

        /* 1. Matikan SEMUA transition & animasi secara global */
        html.perf-lite *,
        html.perf-lite *::before,
        html.perf-lite *::after {
            animation-duration: 0.001ms !important;
            animation-iteration-count: 1 !important;
            transition-duration: 0.001ms !important;
            transition-delay: 0ms !important;
            will-change: auto !important;
            transform: none !important;
            -webkit-transform: none !important;
            backface-visibility: unset !important;
            -webkit-backface-visibility: unset !important;
        }

        /* 2. Semua reveal item — langsung terlihat tanpa delay */
        html.perf-lite .reveal,
        html.perf-lite .reveal-item,
        html.perf-lite .img-zoom-parallax img {
            opacity: 1 !important;
            transform: none !important;
        }

        /* 3. Fade tipis khusus elemen yang masuk viewport (tetap ada efek, tapi super ringan) */
        html.perf-lite .reveal-item:not(.is-visible),
        html.perf-lite .reveal:not(.active) {
            opacity: 0 !important;
            transition: opacity 0.25s ease !important;
        }
        html.perf-lite .reveal-item.is-visible,
        html.perf-lite .reveal.active {
            opacity: 1 !important;
            transition: opacity 0.25s ease !important;
        }

        /* 4. Hover hanya boleh opacity/warna — TIDAK ada transform */
        html.perf-lite a,
        html.perf-lite button,
        html.perf-lite .btn-lasolana-dark,
        html.perf-lite .btn-lasolana-outline,
        html.perf-lite .product-card-lasolana,
        html.perf-lite .product-card-lasolana img {
            transform: none !important;
            transition: opacity 0.15s ease, background-color 0.15s ease, color 0.15s ease !important;
            box-shadow: none !important;
        }

        /* 5. Matikan marquee — tampilkan teks statis */
        html.perf-lite .marquee-content {
            animation: none !important;
            transform: none !important;
            white-space: normal !important;
            display: block !important;
        }

        /* 6. Pastikan scroll lancar tanpa JS scroll library */
        html.perf-lite {
            scroll-behavior: auto !important;
        }
    </style>
    @yield('styles')
</head>
<body class="overflow-x-hidden">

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

        // Dynamic Navbar styling on scroll
        function updateNavbar() {
            const nav = document.getElementById('main-nav');
            const logo = document.getElementById('nav-logo');
            const menuCenter = document.getElementById('nav-menu-center');
            const menuRight = document.getElementById('nav-menu-right');
            
            if (!nav) return;
            
            const isDarkDefault = nav.getAttribute('data-theme-default') === 'dark';
            
            if (window.scrollY > 10) {
                nav.classList.remove('bg-transparent', 'border-transparent');
                nav.classList.add('bg-[#FFFFFF]/95', 'backdrop-blur-md', 'border-[#F2F2F2]', 'shadow-[0_1px_3px_rgba(0,0,0,0.02)]');
                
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
                nav.classList.remove('bg-[#FFFFFF]/95', 'backdrop-blur-md', 'border-[#F2F2F2]', 'shadow-[0_1px_3px_rgba(0,0,0,0.02)]');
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
        
        window.addEventListener('scroll', updateNavbar);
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

        function saveCart(cart) {
            localStorage.setItem('cart', JSON.stringify(cart));
            window.serverCart = cart; // Sinkronkan state memori global agar tidak mem-backfill data lama
            updateCartCount();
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
                <div class="bg-white border border-[#E5E7EB] p-8 max-w-sm w-full mx-4 shadow-2xl transform scale-95 transition-transform duration-300 flex flex-col gap-6 text-[#121212] rounded-none">
                    <div class="flex items-start gap-4">
                        <span class="material-symbols-outlined ${iconColor} text-[32px] mt-0.5" style="font-variation-settings: 'wght' 300; font-size: 32px;">${icon}</span>
                        <div class="flex-1">
                            <h4 class="font-display text-lg uppercase italic font-bold tracking-wider mb-2 text-[#121212]">${title}</h4>
                            <p class="font-sans text-xs text-neutral-500 leading-relaxed uppercase tracking-wider">${message}</p>
                        </div>
                    </div>
                    <button onclick="closeGlobalCustomAlert()" class="w-full bg-[#121212] text-white py-4 font-bold uppercase tracking-widest hover:bg-neutral-800 active:scale-[0.98] transition-all text-[10px] label-tiny text-center rounded-none border border-[#121212]">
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
        function addToBag(id, name, price, size = '100gr', image = '') {
            let cart = getCart();
            let existingItem = cart.find(item => item.id === id && item.grind_size === size);
            
            if (existingItem) {
                existingItem.quantity += 1;
            } else {
                cart.push({
                    id: id,
                    name: name,
                    price: price,
                    grind_size: size,
                    quantity: 1,
                    image: image || "https://lh3.googleusercontent.com/aida-public/AB6AXuDb1xpGK5YLtJgXI-Ej1XU8ac6A9zyZ3XMT2g1GnouDhIOXyC-Fh84tjYy6_XxxAxnRgIQNWAC7YknFDTODxK-LmO33YfLZkTikQ2NqiTIx13hRNaJ_l5JBC_6eXsTpsGE5SaZhf-jW8qhKaqWnrC6r0exbZgrfWGpxCAKsHrS3IGSDSs8d2qdXT1iynwNKSuA0ZasXNXXWld-R4vJZkRF5jPsQlHUonMDp1PeAJAQdY4q6g0xNazyE_dgGTy_s46dg1Fdd0H1og7w"
                });
            }
            
            saveCart(cart);
            const toastMsg = AppLocale === 'en' ? `"${size} - ${name}" added.` : `"${size} - ${name}" ditambahkan.`;
            showToast(toastMsg);
        }

        // ─── Smooth Scroll Setup (Cross-Browser Safe + GPU-Aware) ───
        document.addEventListener('DOMContentLoaded', () => {
            const ua = navigator.userAgent;
            const html = document.documentElement;

            // Cek apakah GPU lite mode aktif (diset oleh script deteksi di <head>)
            const isPerfLite = html.classList.contains('perf-lite');

            if (isPerfLite) {
                // ── PERF-LITE: mode super ringan ──
                // Tidak ada Lenis, tidak ada GSAP, tidak ada rAF loop berat.
                // Scroll = native browser. Animasi = opacity fade 0.25s via CSS saja.
                // IntersectionObserver ringan untuk trigger fade masuk.
                const obs = new IntersectionObserver((entries) => {
                    entries.forEach(e => {
                        if (e.isIntersecting) {
                            e.target.classList.add('is-visible', 'active');
                            obs.unobserve(e.target);
                        }
                    });
                }, { threshold: 0.05 });
                document.querySelectorAll('.reveal, .reveal-item').forEach(el => obs.observe(el));
                return; // Selesai. Tidak ada lagi yang perlu dijalankan.
            }

            // ── MODE NORMAL (GPU aktif) ──
            const isSafari = /^((?!chrome|android).)*safari/i.test(ua);
            const isEdgeLegacy = /Edge\/\d/.test(ua);
            const useNativeScroll = isSafari || isEdgeLegacy;

            if (typeof Lenis !== 'undefined' && !useNativeScroll) {
                // Chromium (Chrome, Brave, Firefox, Edge Chromium) → Lenis penuh
                const lenis = new Lenis({
                    duration: 0.85,
                    easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
                    smoothWheel: true,
                    wheelMultiplier: 1.0,
                    touchMultiplier: 1.0,
                    infinite: false,
                });

                function raf(time) {
                    lenis.raf(time);
                    requestAnimationFrame(raf);
                }
                requestAnimationFrame(raf);

                if (typeof gsap !== 'undefined' && typeof ScrollTrigger !== 'undefined') {
                    gsap.registerPlugin(ScrollTrigger);
                    lenis.on('scroll', ScrollTrigger.update);
                }
            } else {
                // Safari / Edge Legacy → native smooth scroll
                document.documentElement.style.scrollBehavior = 'smooth';
                if (typeof gsap !== 'undefined' && typeof ScrollTrigger !== 'undefined') {
                    gsap.registerPlugin(ScrollTrigger);
                }
            }

            // Runtime frame benchmark — deteksi slow rendering setelah load
            var frames = 0, slow = 0, last = performance.now();
            function checkFrame(now) {
                var dt = now - last; last = now; frames++;
                if (dt > 50) slow++;
                if (frames < 10) {
                    requestAnimationFrame(checkFrame);
                } else if (slow >= 5) {
                    // Lebih dari 50% frame lambat → aktifkan mode ringan
                    html.classList.add('perf-lite');
                }
            }
            requestAnimationFrame(checkFrame);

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

            revealElements.forEach(el => observer.observe(el));
        });
    </script>
    @yield('scripts')
</body>
</html>
