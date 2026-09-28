@extends('layouts.app')

@section('title', __trans('Toko Kopi Sembilan | Specialty Coffee | SCA Certified | Roastery', 'Toko Kopi Sembilan | Specialty Coffee | SCA Certified | Roastery'))
@section('meta_description', __trans('Toko Kopi Sembilan adalah roastery kopi lokal di Tuban yang menyediakan biji kopi pilihan (specialty coffee) berkualitas tinggi dengan standar SCA Certified Roastery.', 'Toko Kopi Sembilan is a specialty coffee roastery in Tuban offering premium coffee beans roasted to SCA Certified Roastery standards.'))

@section('styles')
<style>
    /* La Solana Architectural Editorial & Scroll Animation System */
    .hero-title-lasolana {
        font-size: clamp(2.75rem, 7vw, 6rem);
        line-height: 0.95;
        letter-spacing: -0.04em;
    }
    .editorial-quote {
        font-size: clamp(1.75rem, 4.5vw, 3.75rem);
        line-height: 1.1;
        letter-spacing: -0.03em;
    }
    .label-tiny {
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 0.22em;
        text-transform: uppercase;
    }
    .badge-outline {
        border: 1px solid #121212;
        padding: 4px 12px;
        font-size: 10px;
        letter-spacing: 0.2em;
        text-transform: uppercase;
        font-weight: 600;
    }
    .product-card-lasolana {
        border: 1px solid #E5E7EB;
        background-color: #FFFFFF;
        transition: all 0.5s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .product-card-lasolana:hover {
        border-color: #121212;
        transform: translateY(-8px);
        box-shadow: 0 24px 48px rgba(0, 0, 0, 0.08);
    }
    .product-card-lasolana img {
        transition: transform 0.8s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .product-card-lasolana:hover img {
        transform: scale(1.06);
    }
    .btn-lasolana-dark {
        background-color: #121212;
        color: #FFFFFF;
        border: 1px solid #121212;
        transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .btn-lasolana-dark:hover {
        background-color: transparent;
        color: #121212;
    }
    .btn-lasolana-outline {
        background-color: transparent;
        color: #121212;
        border: 1px solid #121212;
        transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .btn-lasolana-outline:hover {
        background-color: #121212;
        color: #FFFFFF;
    }

    /* Infinite Marquee Banner (Pure Hardware-Accelerated Continuous Loop) */
    .marquee-container {
        overflow: hidden;
        white-space: nowrap;
        user-select: none;
    }
    .marquee-content {
        display: flex;
        flex-wrap: nowrap;
        width: max-content;
        will-change: transform;
        animation: marquee 30s linear infinite !important;
    }
    @keyframes marquee {
        0% { transform: translate3d(0, 0, 0); }
        100% { transform: translate3d(-50%, 0, 0); }
    }

    /* Scroll Reveal & Line Masking Effects (GPU & Non-GPU Balanced) */
    .reveal-item {
        opacity: 0;
        transform: translateY(20px);
        transition: opacity 0.6s cubic-bezier(0.16, 1, 0.3, 1), transform 0.6s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .reveal-item.is-visible {
        opacity: 1;
        transform: translateY(0);
    }

    /* Non-GPU Mode: 100% Statis untuk elemen umum, namun Teks Berjalan Marquee tetap dinyalakan (ringan & ramah CPU) */
    html.no-gpu .reveal-item {
        opacity: 1 !important;
        transform: none !important;
        transition: none !important;
        transition-delay: 0ms !important;
    }
    html.no-gpu .marquee-content {
        animation: marquee 25s linear infinite !important;
    }
    .delay-1 { transition-delay: 60ms; }
    .delay-2 { transition-delay: 120ms; }
    .delay-3 { transition-delay: 180ms; }
    .delay-4 { transition-delay: 240ms; }

    /* Parallax Zoom Container */
    .img-zoom-parallax {
        overflow: hidden;
    }
    .img-zoom-parallax img {
        transition: transform 0.9s ease-out;
        transform: scale(1.08);
    }
    .img-zoom-parallax.is-visible img {
        transform: scale(1);
    }
</style>
@endsection

@section('content')
<!-- Hero Section (La Solana Dual-Split Architectural Layout) -->
<section class="min-h-screen bg-white pt-24 border-b border-neutral-200 flex flex-col lg:grid lg:grid-cols-12 reveal-item">
    <!-- Left Column: Editorial Typography & Brand Narrative -->
    <div class="lg:col-span-7 flex flex-col justify-between px-6 sm:px-12 lg:px-20 py-12 lg:py-24 bg-white">
        <div>
            <!-- Top Tagline & Badges -->
            <div class="flex flex-wrap items-center gap-3 mb-8 reveal-item delay-1">
                <span class="badge-outline bg-[#121212] text-white border-[#121212]">SCA CERTIFIED</span>
                <span class="badge-outline">TUBAN ROASTERY</span>
                <span class="label-tiny text-neutral-400">EST. 2024</span>
            </div>
            
            <!-- Headline -->
            <h1 class="hero-title-lasolana font-display font-bold text-[#121212] mb-8 reveal-item delay-2">
                {!! __trans('Dedikasi Rasa<br/><span class="italic font-normal">Kopi Specialty.</span>', 'Dedicated to<br/>the Art of<br/><span class="italic font-normal">Specialty<br/>Coffee.</span>') !!}
            </h1>
            
            <p class="font-sans text-neutral-600 text-base md:text-lg leading-relaxed mb-10 max-w-xl font-light reveal-item delay-3">
                {{ __trans('Biji kopi Nusantara dari petani lokal, disangrai mingguan di Tuban untuk menjaga kesegaran dan karakter rasa alaminya.', 'Indonesian coffee beans from local farmers, roasted weekly in Tuban to preserve freshness and natural flavor character.') }}
            </p>
            
            <!-- CTAs -->
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-4 mb-12 reveal-item delay-4">
                <a href="{{ route('shop') }}" class="btn-lasolana-dark text-center py-4 px-10 rounded-full text-xs label-tiny font-bold block">
                    {{ __trans('JELAJAHI KOLEKSI', 'EXPLORE COLLECTION') }}
                </a>
                <a href="{{ route('about') }}" class="btn-lasolana-outline text-center py-4 px-10 rounded-full text-xs label-tiny font-bold block">
                    {{ __trans('Kisah Roastery', 'Roastery Story') }}
                </a>
            </div>
        </div>
        
        <!-- Bottom Review & Accreditation Indicator -->
        <div class="pt-8 border-t border-neutral-200 flex flex-col sm:flex-row sm:items-center justify-between gap-4 text-xs font-sans text-neutral-500">
            <div class="flex items-center gap-2.5 sm:gap-3 flex-wrap sm:flex-nowrap">
                <div class="flex text-[#121212] flex-shrink-0">
                    <span class="material-symbols-outlined text-sm" style="font-variation-settings: 'FILL' 1, 'wght' 400; font-size: 16px;">star</span>
                    <span class="material-symbols-outlined text-sm" style="font-variation-settings: 'FILL' 1, 'wght' 400; font-size: 16px;">star</span>
                    <span class="material-symbols-outlined text-sm" style="font-variation-settings: 'FILL' 1, 'wght' 400; font-size: 16px;">star</span>
                    <span class="material-symbols-outlined text-sm" style="font-variation-settings: 'FILL' 1, 'wght' 400; font-size: 16px;">star</span>
                    <span class="material-symbols-outlined text-sm" style="font-variation-settings: 'FILL' 1, 'wght' 400; font-size: 16px;">star</span>
                </div>
                <span class="font-bold text-[#121212] whitespace-nowrap">4.9 / 5.0</span>
                <span class="text-neutral-400">({{ __trans('100+ Ulasan Pelanggan di Google Maps', '100+ Customer Reviews on Google Maps') }})</span>
            </div>
            <div class="label-tiny text-neutral-400 whitespace-nowrap">{{ __trans('DISANGRAI SEGAR SETIAP MINGGU', 'FRESH ROASTED WEEKLY') }}</div>
        </div>
    </div>
    
    <div class="lg:col-span-5 relative bg-neutral-900 overflow-hidden min-h-[480px] lg:min-h-full flex items-end img-zoom-parallax border-l border-neutral-200">
        <!-- Static High-Res Image Fallback for Non-GPU mode (Prevents 60 FPS CPU paint invalidations) -->
        <img
            src="{{ asset('images/hero_default.webp') }}"
            alt="Toko Kopi Sembilan Specialty Espresso Extraction"
            fetchpriority="high"
            loading="eager"
            class="hero-fallback-img hidden absolute inset-0 w-full h-full object-cover object-center"
        />
        <!-- HTML5 Video Loop (Active when GPU Hardware Acceleration is ON) -->
        <video
            id="hero-img-target"
            autoplay loop muted playsinline preload="metadata"
            fetchpriority="high"
            poster="{{ asset('images/hero_default.webp') }}"
            class="hero-video-el absolute inset-0 w-full h-full object-cover object-center opacity-95 transition-transform duration-700"
        >
            <source src="{{ asset('videos/roasting(home).mp4') }}" type="video/mp4">
        </video>
        <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-black/20 pointer-events-none"></div>
    </div>
</section>

<!-- Continuous Running Marquee Banner (Monochrome Architectural Line) -->
<div class="border-b border-neutral-200 bg-white py-4 marquee-container overflow-hidden">
    <div class="marquee-content text-xs font-mono tracking-widest text-[#121212] uppercase font-bold">
        <div class="flex shrink-0 items-center gap-12 pr-12">
            <span>TOKO KOPI SEMBILAN &middot; SPECIALTY ROASTERY &middot; TUBAN, JAWA TIMUR &middot; SINGLE ORIGIN & SIGNATURE BLENDS &middot; SCA CERTIFIED &middot; FRESH ROASTED WEEKLY &middot;</span>
            <span>TOKO KOPI SEMBILAN &middot; SPECIALTY ROASTERY &middot; TUBAN, JAWA TIMUR &middot; SINGLE ORIGIN & SIGNATURE BLENDS &middot; SCA CERTIFIED &middot; FRESH ROASTED WEEKLY &middot;</span>
        </div>
        <div class="flex shrink-0 items-center gap-12 pr-12" aria-hidden="true">
            <span>TOKO KOPI SEMBILAN &middot; SPECIALTY ROASTERY &middot; TUBAN, JAWA TIMUR &middot; SINGLE ORIGIN & SIGNATURE BLENDS &middot; SCA CERTIFIED &middot; FRESH ROASTED WEEKLY &middot;</span>
            <span>TOKO KOPI SEMBILAN &middot; SPECIALTY ROASTERY &middot; TUBAN, JAWA TIMUR &middot; SINGLE ORIGIN & SIGNATURE BLENDS &middot; SCA CERTIFIED &middot; FRESH ROASTED WEEKLY &middot;</span>
        </div>
    </div>
</div>

<!-- La Solana Statement / Manifesto (Pure Black Monochrome Section) -->
<section class="bg-[#121212] text-white py-28 lg:py-36 reveal-item">
    <div class="max-w-6xl mx-auto px-6 sm:px-12 text-center space-y-12">
        <p class="label-tiny text-neutral-400">{{ __trans('MANIFESTO TOKO KOPI SEMBILAN', 'TOKO KOPI SEMBILAN MANIFESTO') }}</p>
        
        <h2 class="editorial-quote font-display italic font-normal text-white max-w-4xl mx-auto leading-tight reveal-item delay-1">
            "{{ __trans('Disangrai di Tuban oleh roaster bersertifikasi SCA. 100% kopi murni tanpa perasa buatan.', 'Roasted in Tuban by an SCA certified roaster. 100% pure coffee with no artificial flavoring.') }}"
        </h2>
        
        <!-- Stats Grid with Fine Borders & Staggered Scroll Animation -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 pt-12 border-t border-neutral-800 text-left">
            <div class="space-y-2 p-6 border-l border-neutral-800 reveal-item delay-2">
                <p class="text-3xl lg:text-4xl font-display font-bold text-white">SCA CERTIFIED</p>
                <p class="label-tiny text-neutral-400">{{ __trans('STANDAR SANGRAI RESMI', 'OFFICIAL ROASTING STANDARD') }}</p>
                <p class="text-xs text-neutral-400 leading-relaxed font-light">{{ __trans('Disangrai dengan kompetensi resmi Specialty Coffee Association (CSP Roasting).', 'Roasted under official Specialty Coffee Association certification (CSP Roasting).') }}</p>
            </div>
            <div class="space-y-2 p-6 border-l border-neutral-800 reveal-item delay-3">
                <p class="text-3xl lg:text-4xl font-display font-bold text-white">100% FRESH</p>
                <p class="label-tiny text-neutral-400">{{ __trans('DISANGRAI BERKALA', 'SMALL-BATCH ROASTED') }}</p>
                <p class="text-xs text-neutral-400 leading-relaxed font-light">{{ __trans('Biji kopi disangrai dalam jumlah terbatas agar selalu segar saat diseduh.', 'Coffee beans are roasted in small batches to ensure fresh flavor in every brew.') }}</p>
            </div>
            <div class="space-y-2 p-6 border-l border-neutral-800 reveal-item delay-4">
                <p class="text-3xl lg:text-4xl font-display font-bold text-white">{{ __trans('0% ARTIFISIAL', '0% ARTIFICIAL') }}</p>
                <p class="label-tiny text-neutral-400">{{ __trans('100% KOPI MURNI', '100% PURE COFFEE') }}</p>
                <p class="text-xs text-neutral-400 leading-relaxed font-light">{{ __trans('Murni biji kopi tanpa bahan kimia, pewarna, atau campuran perasa buatan.', 'Pure coffee beans with no chemicals, colorings, or artificial additives.') }}</p>
            </div>
        </div>
    </div>
</section>

<!-- Featured Product Exhibition Section (La Solana Exhibition Grid) -->
<section class="bg-white py-28 lg:py-36 border-b border-neutral-200 reveal-item">
    <div class="max-w-7xl mx-auto px-6 sm:px-12">
        <!-- Section Header -->
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-16 pb-8 border-b border-neutral-200">
            <div>
                <span class="label-tiny text-neutral-400 mb-2 block">{{ __trans('KOLEKSI PILIHAN', 'CURATED COLLECTION') }}</span>
                <h2 class="text-4xl md:text-5xl font-display font-bold text-[#121212] italic">{{ __trans('Biji Kopi Terlaris.', 'Best Selling Coffee Beans.') }}</h2>
            </div>
            <a href="{{ route('shop') }}" class="label-tiny border-b border-[#121212] pb-1 text-[#121212] font-bold hover:opacity-60 transition-opacity">
                {{ __trans('LIHAT SEMUA KOLEKSI →', 'VIEW ALL COLLECTIONS →') }}
            </a>
        </div>
        
        <!-- Product Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            @forelse ($featuredProducts as $index => $product)
                @php
                    $isSoldOut = ($product->stock <= 0 || $product->status === 'SOLD OUT');
                @endphp
                <div class="product-card-lasolana flex flex-col justify-between p-6 reveal-item delay-{{ ($index % 4) + 1 }} {{ $isSoldOut ? 'opacity-85' : '' }}">
                    <div>
                        <!-- Product Image Box -->
                        <a href="{{ route('product.show', $product->slug) }}" class="block aspect-square overflow-hidden bg-neutral-50 mb-6 border border-neutral-100 relative group">
                            @if($product->image_path)
                                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover transition-transform duration-300 {{ $isSoldOut ? 'blur-[2px] opacity-70' : 'group-hover:scale-105' }}" loading="lazy" decoding="async">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-neutral-300 text-xs tracking-widest font-mono {{ $isSoldOut ? 'blur-[2px] opacity-70' : '' }}">NO IMAGE</div>
                            @endif

                            @if($isSoldOut)
                                <div class="absolute inset-0 flex items-center justify-center pointer-events-none z-10">
                                    <span class="bg-[#121212] text-white text-[10px] font-bold uppercase tracking-widest px-4 py-1.5 rounded-full shadow-md">SOLD OUT</span>
                                </div>
                            @elseif($product->is_best_seller)
                                <span class="absolute top-3 left-3 bg-[#121212] text-white text-[9px] font-bold px-2.5 py-1 tracking-widest uppercase">BEST SELLER</span>
                            @endif
                        </a>
                        
                        <!-- Category & Title -->
                        <span class="text-[10px] text-neutral-400 uppercase tracking-widest block font-mono mb-1">{{ $product->category->name }}</span>
                        <h3 class="text-lg font-bold text-[#121212] hover:text-neutral-600 transition-colors leading-tight mb-2">
                            <a href="{{ route('product.show', $product->slug) }}">{{ $product->name }}</a>
                        </h3>
                        
                        <!-- Price & Rating / Sold Out -->
                        @if($isSoldOut)
                            <div class="flex items-center justify-between mb-4">
                                <p class="text-sm font-bold text-neutral-400">Sold out</p>
                            </div>
                        @else
                            <div class="flex items-center justify-between mb-4">
                                <p class="text-sm font-bold text-[#121212]">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                                @if($product->reviews_count > 0 && $product->average_rating > 0)
                                    <div class="flex items-center gap-1">
                                        <span class="material-symbols-outlined text-[#121212]" style="font-variation-settings: 'FILL' 1; font-size: 11px;">star</span>
                                        <span class="text-[10px] font-mono font-bold text-[#121212]">{{ number_format($product->average_rating, 1) }}</span>
                                    </div>
                                @endif
                            </div>
                        @endif
                        
                        <!-- Sensory Notes preview -->
                        <p class="text-xs text-neutral-500 line-clamp-2 leading-relaxed italic border-t border-neutral-100 pt-3 mb-6">
                            "{{ $product->sensory_notes }}"
                        </p>
                    </div>
                    
                    <!-- Action Button -->
                    <div>
                        @if ($product->stock <= 0 || $product->status === 'SOLD OUT')
                            <button disabled class="w-full py-3.5 bg-neutral-200 text-neutral-400 label-tiny text-[10px] font-bold cursor-not-allowed border border-neutral-300">
                                {{ __trans('HABIS', 'SOLD OUT') }}
                            </button>
                        @else
                            <button onclick="addToBag({{ $product->id }}, '{{ $product->name }}', {{ $product->price }}, '{{ (is_array($product->sizes) && count($product->sizes) > 0) ? $product->sizes[0]['size'] : '100gr' }}', '{{ $product->image_url }}', '{{ $product->slug }}')" class="w-full py-3.5 btn-lasolana-dark label-tiny text-[10px] font-bold">
                                {{ __trans('TAMBAH KE KERANJANG', 'ADD TO BAG') }}
                            </button>
                        @endif
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-16 bg-neutral-50 border border-dashed border-neutral-200">
                    <p class="label-tiny text-neutral-400">{{ __trans('Belum ada produk unggulan yang ditandai sebagai Best Seller.', 'No featured products marked as Best Seller yet.') }}</p>
                </div>
            @endforelse
        </div>
    </div>
</section>

<!-- Craft & Roasting Process (Vertical Staggered Timeline Section) -->
<section class="bg-neutral-50 py-28 lg:py-36 border-b border-neutral-200 reveal-item">
    <div class="max-w-7xl mx-auto px-6 sm:px-12">
        <div class="text-center max-w-2xl mx-auto mb-20">
            <span class="label-tiny text-neutral-400 block mb-2">{{ __trans('METODE & TAHAPAN', 'ROASTING PROCESS') }}</span>
            <h2 class="text-3xl sm:text-4xl font-display font-bold text-[#121212] italic">
                {{ __trans('Tahapan Sangrai Kopi Kami.', 'Our Roasting Process.') }}
            </h2>
            <p class="text-xs text-neutral-500 font-light mt-3 leading-relaxed">
                {{ __trans('3 langkah kendali mutu: sortir biji mentah, kontrol suhu sangrai, dan uji seduh cupping.', '3 quality control steps: green bean sorting, roast profile monitoring, and cupping evaluation.') }}
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Step 1 -->
            <div class="bg-white p-8 border border-neutral-200 space-y-4 reveal-item delay-1">
                <span class="text-xs font-mono font-bold text-neutral-400">01 / {{ __trans('SORTASI BIJI', 'BEAN SORTING') }}</span>
                <h3 class="text-xl font-bold text-[#121212]">{{ __trans('Pemilahan Biji Mentah', 'Green Bean Hand-Sorting') }}</h3>
                <p class="text-xs text-neutral-600 leading-relaxed font-light">
                    {{ __trans('Biji kopi mentah dipilah manual dengan tangan untuk membuang biji cacat, pecah, atau berlubang sebelum masuk mesin sangrai.', 'Green coffee beans are sorted by hand to remove defects, broken beans, and impurities before entering the roaster.') }}
                </p>
            </div>

            <!-- Step 2 -->
            <div class="bg-white p-8 border border-neutral-200 space-y-4 reveal-item delay-2">
                <span class="text-xs font-mono font-bold text-neutral-400">02 / {{ __trans('PROSES SANGRAI', 'ROASTING PROCESS') }}</span>
                <h3 class="text-xl font-bold text-[#121212]">{{ __trans('Kontrol Profil Sangrai', 'Roast Profile Control') }}</h3>
                <p class="text-xs text-neutral-600 leading-relaxed font-light">
                    {{ __trans('Suhu dan waktu pemanggangan dipantau ketat untuk mengeluarkan karakter rasa alami, aroma manis, dan tingkat kematangan yang merata.', 'Temperature and roast time are monitored to develop balanced sweetness, natural aromas, and even bean development.') }}
                </p>
            </div>

            <!-- Step 3 -->
            <div class="bg-white p-8 border border-neutral-200 space-y-4 reveal-item delay-3">
                <span class="text-xs font-mono font-bold text-neutral-400">03 / {{ __trans('KENDALI MUTU', 'QUALITY CONTROL') }}</span>
                <h3 class="text-xl font-bold text-[#121212]">{{ __trans('Uji Cita Rasa Cupping', 'In-House Flavor Cupping') }}</h3>
                <p class="text-xs text-neutral-600 leading-relaxed font-light">
                    {{ __trans('Setiap batch sangrai diseduh dan diuji rasa (cupping) dengan standar SCA sebelum dikemas atau disajikan di bar kopi.', 'Every roast batch is cupped and tasted to SCA standards before packaging and serving at the coffee bar.') }}
                </p>
            </div>
        </div>
    </div>
</section>

<!-- About / Heritage Section (La Solana Architectural Split) -->
<section id="about-story" class="bg-white py-28 lg:py-36 reveal-item">
    <div class="max-w-7xl mx-auto px-6 sm:px-12">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            <!-- Left: Roastery Visual with Zoom Effect -->
            <div class="lg:col-span-6 relative h-[480px] lg:h-[580px] border border-neutral-200 overflow-hidden bg-neutral-100 img-zoom-parallax">
                <img src="{{ asset('images/owner_muhammad_fahad_sembilan.jpg') }}" alt="Muhammad Fahad - Founder & Lead Roaster Toko Kopi Sembilan" class="w-full h-full object-cover" loading="lazy" decoding="async">
                <div class="absolute bottom-6 left-6 bg-white p-4 border border-neutral-200 shadow-md">
                    <p class="label-tiny text-[#121212] font-bold">MUHAMMAD FAHAD</p>
                    <p class="text-xs text-neutral-500 font-mono">Founder & Lead Roaster · SCA CSP Certified</p>
                </div>
            </div>
            
            <!-- Right: Editorial Narrative -->
            <div class="lg:col-span-6 space-y-8 lg:pl-8">
                <span class="label-tiny text-neutral-400">{{ __trans('TENTANG KAMI', 'ABOUT US') }}</span>
                
                <h2 class="text-3xl sm:text-4xl font-display font-bold text-[#121212] italic leading-tight">
                    {{ __trans('Disangrai Presisi oleh Muhammad Fahad di Tuban.', 'Crafted in Tuban by Muhammad Fahad.') }}
                </h2>
                
                <p class="text-neutral-600 text-sm leading-relaxed font-light">
                    {{ __trans('Muhammad Fahad memulai Toko Kopi Sembilan dari kedai gerobak sederhana di Tuban pada 2021 yang buka mulai pukul 9 malam. Kini, ia mengelola fasilitas sangrai di Kutorejo dengan sertifikasi resmi SCA CSP Intermediate Barista & Roasting. Kualitas kurasi dan teknik sangrainya teruji lewat raihan Juara 2 di Jogja Coffee Roasting FRCC 2026 serta Juara 2 Future of Milk Competition 2025.', 'Muhammad Fahad started Toko Kopi Sembilan from a roadside coffee cart in Tuban in 2021, brewing from 9 PM. Today, he runs the roasting facility in Kutorejo backed by official SCA CSP Intermediate Barista & Roasting credentials. His roast profiles and curation are backed by 2nd Place at Jogja Coffee Roasting FRCC 2026 and 2nd Place at Future of Milk Competition 2025.') }}
                </p>
                
                <!-- Specs Table -->
                <div class="space-y-3 pt-6 border-t border-neutral-200">
                    <div class="flex justify-between py-2 border-b border-neutral-100 text-xs">
                        <span class="label-tiny text-neutral-400">{{ __trans('FOUNDER / ROASTER', 'FOUNDER / ROASTER') }}</span>
                        <span class="font-bold text-[#121212]">Muhammad Fahad</span>
                    </div>
                    <div class="flex justify-between py-2 border-b border-neutral-100 text-xs">
                        <span class="label-tiny text-neutral-400">{{ __trans('SERTIFIKASI', 'CERTIFICATION') }}</span>
                        <span class="font-bold text-[#121212]">SCA CSP Intermediate Barista & Roasting</span>
                    </div>
                    <div class="flex justify-between py-2 border-b border-neutral-100 text-xs">
                        <span class="label-tiny text-neutral-400">{{ __trans('PRESTASI', 'ACHIEVEMENTS') }}</span>
                        <span class="font-bold text-[#121212]">2nd Jogja Roasting FRCC '26 · 2nd Future of Milk Competition '25</span>
                    </div>
                    <div class="flex justify-between py-2 text-xs">
                        <span class="label-tiny text-neutral-400">{{ __trans('LOKASI', 'LOCATION') }}</span>
                        <span class="font-bold text-[#121212]">{{ __trans('Kutorejo, Tuban, Jawa Timur', 'Kutorejo, Tuban, East Java') }}</span>
                    </div>
                </div>
                
                <div class="pt-4 text-center sm:text-left">
                    <a href="{{ route('about') }}" class="btn-lasolana-dark inline-block w-full sm:w-auto text-center py-4 px-10 text-xs label-tiny font-bold max-w-sm mx-auto sm:mx-0">
                        {{ __trans('BACA KISAH SELENGKAPNYA →', 'READ OUR FULL STORY →') }}
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Location & Experience Section (Monochrome Showroom Grid) -->
<section class="bg-neutral-50 py-28 lg:py-36 border-t border-neutral-200 reveal-item">
    <div class="max-w-7xl mx-auto px-6 sm:px-12">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            <div class="lg:col-span-5 space-y-6">
                <span class="label-tiny text-neutral-400">{{ __trans('KUNJUNGI KAMI', 'VISIT US') }}</span>
                <h2 class="text-3xl md:text-4xl font-display font-bold text-[#121212] italic leading-tight">
                    {{ __trans('Pengalaman Minum Kopi Langsung di Roastery.', 'Experience Coffee Straight at the Roastery.') }}
                </h2>
                <p class="text-sm text-neutral-600 leading-relaxed font-light">
                    {{ __trans('Datang dan cicipi sajian kopi musiman kami secara langsung. Barista kami siap membantu Anda memilih profil roasting yang paling sesuai dengan selera seduh Anda.', 'Visit and taste our seasonal coffee offerings in person. Our baristas are ready to help you select roasting profiles that suit your brewing style.') }}
                </p>
                
                <div class="space-y-4 pt-4 border-top border-neutral-200 text-xs">
                    <div class="flex justify-between items-baseline gap-4">
                        <span class="label-tiny text-neutral-400">{{ __trans('ALAMAT', 'ADDRESS') }}</span>
                        <span class="text-neutral-700 text-right leading-relaxed font-medium">
                            Jl. Pemuda Kutorejo Gg. II No.230,<br/>Kutorejo, Tuban, Jawa Timur 62311
                        </span>
                    </div>
                    <div class="flex flex-col sm:flex-row justify-between sm:items-baseline gap-2 border-t border-neutral-100 pt-3">
                        <span class="label-tiny text-neutral-400">{{ __trans('JAM OPERASIONAL', 'OPERATING HOURS') }}</span>
                        <div class="text-neutral-700 font-medium text-right space-y-0.5">
                            <p>{{ __trans('Sel - Kam: 10.00 - 23.00 WIB', 'Tue - Thu: 10.00 - 23.00 WIB') }}</p>
                            <p>{{ __trans('Jum: 14.00 - 23.00 WIB | Sen: Tutup', 'Fri: 14.00 - 23.00 WIB | Mon: Closed') }}</p>
                            <p>{{ __trans('Sab - Min: 07.00 - 23.00 WIB', 'Sat - Sun: 07.00 - 23.00 WIB') }}</p>
                        </div>
                    </div>
                    
                    <div class="pt-4">
                        <a href="https://www.google.com/maps/search/?api=1&query=Toko+Kopi+Sembilan+Kutorejo+Tuban" target="_blank" class="w-full inline-flex justify-center items-center gap-2 py-4 btn-lasolana-outline text-[11px] label-tiny font-bold">
                            {{ __trans('PETUNJUK ARAH GOOGLE MAPS', 'GOOGLE MAPS DIRECTIONS') }}
                            <span class="material-symbols-outlined text-xs">open_in_new</span>
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="lg:col-span-7 h-[380px] border border-neutral-300 overflow-hidden shadow-sm">
                <iframe 
                    src="https://maps.google.com/maps?q=Toko%20Kopi%20Sembilan%20Kutorejo%20Tuban&t=&z=15&ie=UTF8&iwloc=&output=embed" 
                    class="w-full h-full border-0 grayscale hover:grayscale-0 transition-all duration-700" 
                    allowfullscreen="" 
                    loading="lazy">
                </iframe>
            </div>
        </div>
    </div>
</section>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        // Scroll Reveal Observer
        const scrollObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    // Lepas observer setelah visible agar tidak ada overhead
                    scrollObserver.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.1,
            rootMargin: "0px 0px -40px 0px"
        });

        document.querySelectorAll('.reveal-item, .img-zoom-parallax').forEach(el => {
            scrollObserver.observe(el);
        });

        // GSAP ScrollTrigger — hanya aktif jika GSAP sudah ter-load
        if (typeof gsap !== 'undefined' && typeof ScrollTrigger !== 'undefined') {
            gsap.registerPlugin(ScrollTrigger);
            gsap.to("#hero-img-target", {
                scale: 1,
                ease: "none",
                scrollTrigger: {
                    trigger: ".img-zoom-parallax",
                    start: "top bottom",
                    end: "bottom top",
                    scrub: true
                }
            });
        }
    });
</script>
@endsection
