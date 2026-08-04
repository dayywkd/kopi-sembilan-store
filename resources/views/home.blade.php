@extends('layouts.app')

@section('title', __trans('Toko Kopi Sembilan | Specialty Coffee | SCA Certified | Roastery', 'Sembilan Coffee Shop | Specialty Coffee | SCA Certified | Roastery'))
@section('meta_description', __trans('Toko Kopi Sembilan adalah roastery kopi lokal di Tuban yang menyediakan biji kopi pilihan (specialty coffee) berkualitas tinggi dengan standar SCA Certified Roastery.', 'Toko Kopi Sembilan is a local specialty coffee roastery in Tuban offering premium coffee beans with SCA Certified standards.'))

@section('styles')
<style>
    /* La Solana Architectural Editorial Aesthetic */
    .hero-title {
        font-size: clamp(2.75rem, 7.5vw, 6.25rem);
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
        transform: translateY(-6px);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.06);
    }
    .product-card-lasolana img {
        transition: transform 0.7s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .product-card-lasolana:hover img {
        transform: scale(1.04);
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
</style>
@endsection

@section('content')
<!-- Hero Section (La Solana Dual-Split Editorial) -->
<section class="min-h-screen bg-white pt-24 border-b border-neutral-200 flex flex-col lg:grid lg:grid-cols-12 reveal">
    <!-- Left Column: Editorial Typography & Brand Narrative -->
    <div class="lg:col-span-7 flex flex-col justify-between px-6 sm:px-12 lg:px-20 py-12 lg:py-20 bg-white">
        <div>
            <!-- Top Tagline & Badges -->
            <div class="flex flex-wrap items-center gap-3 mb-8">
                <span class="badge-outline bg-neutral-900 text-white border-neutral-900">SCA CERTIFIED</span>
                <span class="badge-outline">TUBAN ROASTERY</span>
                <span class="label-tiny text-neutral-400">EST. 2026</span>
            </div>
            
            <!-- Headline -->
            <h1 class="hero-title font-display font-bold text-[#121212] mb-8">
                {!! __trans('Dedikasi Rasa<br/><span class="italic font-normal">Kopi Specialty.</span>', 'Dedicated to<br/><span class="italic font-normal">Specialty Coffee.</span>') !!}
            </h1>
            
            <p class="font-sans text-neutral-600 text-base md:text-lg leading-relaxed mb-10 max-w-xl font-light">
                {{ __trans('Menyajikan biji kopi pilihan dari berbagai sudut Nusantara. Setiap batch dipanggang secara terukur untuk mengeluarkan profil aroma dan cita rasa paling autentik.', 'Presenting curated coffee beans from across the Indonesian archipelago. Each batch is roasted with precision to extract authentic profiles and taste notes.') }}
            </p>
            
            <!-- CTAs -->
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-4 mb-12">
                <a href="{{ route('shop') }}" class="btn-lasolana-dark text-center py-4 px-10 rounded-full text-xs label-tiny font-bold block">
                    {{ __trans('JELAJAHI KOLEKSI', 'EXPLORE COLLECTION') }} &rarr;
                </a>
                <a href="#about-story" class="btn-lasolana-outline text-center py-4 px-10 rounded-full text-xs label-tiny font-bold block">
                    {{ __trans('Kisah Roastery', 'Our Story') }}
                </a>
            </div>
        </div>
        
        <!-- Bottom Review & Accreditation Indicator -->
        <div class="pt-8 border-t border-neutral-200 flex flex-col sm:flex-row sm:items-center justify-between gap-4 text-xs font-sans text-neutral-500">
            <div class="flex items-center gap-3">
                <div class="flex text-[#121212]">
                    <span class="material-symbols-outlined text-sm" style="font-variation-settings: 'FILL' 1, 'wght' 400; font-size: 16px;">star</span>
                    <span class="material-symbols-outlined text-sm" style="font-variation-settings: 'FILL' 1, 'wght' 400; font-size: 16px;">star</span>
                    <span class="material-symbols-outlined text-sm" style="font-variation-settings: 'FILL' 1, 'wght' 400; font-size: 16px;">star</span>
                    <span class="material-symbols-outlined text-sm" style="font-variation-settings: 'FILL' 1, 'wght' 400; font-size: 16px;">star</span>
                    <span class="material-symbols-outlined text-sm" style="font-variation-settings: 'FILL' 1, 'wght' 400; font-size: 16px;">star</span>
                </div>
                <span class="font-bold text-[#121212]">4.9 / 5.0</span>
                <span class="text-neutral-400">({{ __trans('10.000+ Ulasan Pelanggan', '10,000+ Customer Reviews') }})</span>
            </div>
            <div class="label-tiny text-neutral-400">FRESH ROASTED WEEKLY</div>
        </div>
    </div>
    
    <!-- Right Column: Hero Visual Feature Box -->
    <div class="lg:col-span-5 relative bg-neutral-900 overflow-hidden min-h-[450px] lg:min-h-full flex items-end p-8 sm:p-12">
        <img src="{{ asset('images/hero_gesha_release.png') }}" alt="Specialty Coffee Roastery" class="absolute inset-0 w-full h-full object-cover object-center opacity-85 transition-transform duration-1000 hover:scale-105">
        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
        
        <!-- Floating Edition Card Overlay -->
        <div class="relative z-10 bg-white/95 backdrop-blur-md p-6 border border-white/20 w-full">
            <div class="flex justify-between items-center mb-2">
                <span class="label-tiny text-neutral-500">RILISAN KHUSUS</span>
                <span class="text-xs font-mono font-bold text-[#121212]">01 / 2026</span>
            </div>
            <h3 class="font-display text-xl font-bold text-[#121212] mb-1">Double Gesha Signature Edition</h3>
            <p class="text-xs text-neutral-600 line-clamp-2 font-light">Sensory notes of Jasmine, Bergamot, White Peach & Floral Honey.</p>
        </div>
    </div>
</section>

<!-- La Solana Statement / Manifesto (Monochrome Full-Width Section) -->
<section class="bg-[#121212] text-white py-24 lg:py-32 reveal">
    <div class="max-w-6xl mx-auto px-6 sm:px-12 text-center space-y-12">
        <p class="label-tiny text-neutral-400">MANIFESTO TOKO KOPI SEMBILAN</p>
        
        <h2 class="editorial-quote font-display italic font-normal text-white max-w-4xl mx-auto leading-tight">
            "Kami percaya kopi terbaik lahir dari presisi pemanggangan, ketelitian memilih biji, dan penghormatan pada setiap proses."
        </h2>
        
        <!-- Stats Grid with Fine Borders -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 pt-12 border-t border-neutral-800 text-left">
            <div class="space-y-2 p-6 border-l border-neutral-800">
                <p class="text-3xl font-display font-bold text-white">88+ SCA</p>
                <p class="label-tiny text-neutral-400">STANDAR SKOR SPESIALTI</p>
                <p class="text-xs text-neutral-500 leading-relaxed font-light">Seluruh biji kopi kami dikurasi dengan kriteria penilaian SCA di atas 88 poin.</p>
            </div>
            <div class="space-y-2 p-6 border-l border-neutral-800">
                <p class="text-3xl font-display font-bold text-white">100% FRESH</p>
                <p class="label-tiny text-neutral-400">DIPANGGANG SETIAP MINGGU</p>
                <p class="text-xs text-neutral-500 leading-relaxed font-light">Biji kopi dipanggang berkala untuk menjaga rasa dan kesegaran terbaik.</p>
            </div>
            <div class="space-y-2 p-6 border-l border-neutral-800">
                <p class="text-3xl font-display font-bold text-white">0% ARTIFISIAL</p>
                <p class="label-tiny text-neutral-400">KARAKTER RASA ALAMI</p>
                <p class="text-xs text-neutral-500 leading-relaxed font-light">Tanpa tambahan perasa sintesis, murni profil alami terroir kopi Nusantara.</p>
            </div>
        </div>
    </div>
</section>

<!-- Featured Product Exhibition Section (La Solana Grid Layout) -->
<section class="bg-white py-24 lg:py-32 border-b border-neutral-200 reveal">
    <div class="max-w-7xl mx-auto px-6 sm:px-12">
        <!-- Section Header -->
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-16 pb-8 border-b border-neutral-200">
            <div>
                <span class="label-tiny text-neutral-400 mb-2 block">KOLEKSI PILIHAN</span>
                <h2 class="text-4xl md:text-5xl font-display font-bold text-[#121212] italic">Biji Kopi Terlaris.</h2>
            </div>
            <a href="{{ route('shop') }}" class="label-tiny border-b border-[#121212] pb-1 text-[#121212] font-bold hover:opacity-60 transition-opacity">
                LIHAT SEMUA KOLEKSI &rarr;
            </a>
        </div>
        
        <!-- Product Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            @forelse ($featuredProducts as $product)
                <div class="product-card-lasolana flex flex-col justify-between p-6">
                    <div>
                        <!-- Product Image Box -->
                        <a href="{{ route('product.show', $product->slug) }}" class="block aspect-square overflow-hidden bg-neutral-50 mb-6 border border-neutral-100 relative">
                            @if($product->image_path)
                                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-neutral-300 text-xs tracking-widest font-mono">NO IMAGE</div>
                            @endif
                            @if($product->is_best_seller)
                                <span class="absolute top-3 left-3 bg-[#121212] text-white text-[9px] font-bold px-2.5 py-1 tracking-widest uppercase">BEST SELLER</span>
                            @endif
                        </a>
                        
                        <!-- Category & Title -->
                        <span class="text-[10px] text-neutral-400 uppercase tracking-widest block font-mono mb-1">{{ $product->category->name }}</span>
                        <h3 class="text-lg font-bold text-[#121212] hover:text-neutral-600 transition-colors leading-tight mb-2">
                            <a href="{{ route('product.show', $product->slug) }}">{{ $product->name }}</a>
                        </h3>
                        
                        <!-- Price & Rating -->
                        <div class="flex items-center justify-between mb-4">
                            <p class="text-sm font-bold text-[#121212]">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                            <div class="flex items-center gap-1">
                                <span class="material-symbols-outlined text-xs text-[#121212]" style="font-variation-settings: 'FILL' 1;">star</span>
                                <span class="text-[10px] font-mono font-bold text-[#121212]">{{ number_format($product->average_rating, 1) }}</span>
                            </div>
                        </div>
                        
                        <!-- Sensory Notes preview -->
                        <p class="text-xs text-neutral-500 line-clamp-2 leading-relaxed italic border-t border-neutral-100 pt-3 mb-6">
                            "{{ $product->sensory_notes }}"
                        </p>
                    </div>
                    
                    <!-- Action Button -->
                    <div>
                        @if ($product->stock <= 0 || $product->status === 'SOLD OUT')
                            <button disabled class="w-full py-3.5 bg-neutral-200 text-neutral-400 label-tiny text-[10px] cursor-not-allowed border border-neutral-300">
                                HABIS
                            </button>
                        @else
                            <button onclick="addToBag({{ $product->id }}, '{{ $product->name }}', {{ $product->price }}, '{{ (is_array($product->sizes) && count($product->sizes) > 0) ? $product->sizes[0]['size'] : '100gr' }}', '{{ $product->image_url }}')" class="w-full py-3.5 btn-lasolana-dark label-tiny text-[10px] font-bold">
                                TAMBAH KE KERANJANG
                            </button>
                        @endif
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-16 bg-neutral-50 border border-dashed border-neutral-200">
                    <p class="label-tiny text-neutral-400">Belum ada produk unggulan yang ditampilkan.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>

<!-- About / Heritage Section (La Solana Architectural Split) -->
<section id="about-story" class="bg-white py-24 lg:py-32 reveal">
    <div class="max-w-7xl mx-auto px-6 sm:px-12">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            <!-- Left: Roastery Visual -->
            <div class="lg:col-span-6 relative h-[480px] lg:h-[580px] border border-neutral-200 overflow-hidden bg-neutral-100">
                <img src="{{ asset('images/about_1.jpg') }}" alt="Toko Kopi Sembilan Roastery Tuban" class="w-full h-full object-cover transition-transform duration-1000 hover:scale-105">
                <div class="absolute bottom-6 left-6 bg-white p-4 border border-neutral-200 shadow-md">
                    <p class="label-tiny text-[#121212]">TUBAN ROASTERY LAB</p>
                    <p class="text-xs text-neutral-500 font-mono">SCA Certified Roasting Facility</p>
                </div>
            </div>
            
            <!-- Right: Editorial Narrative -->
            <div class="lg:col-span-6 space-y-8 lg:pl-8">
                <span class="label-tiny text-neutral-400">TENTANG KAMI</span>
                
                <h2 class="text-3xl sm:text-4xl font-display font-bold text-[#121212] italic leading-tight">
                    Seni Pemanggangan Kopi Berkualitas Tinggi di Tuban.
                </h2>
                
                <p class="text-neutral-600 text-sm leading-relaxed font-light">
                    Berdiri di Kota Tuban, Toko Kopi Sembilan mendedikasikan diri untuk menyajikan varietas biji kopi pilihan dengan standar pemanggangan internasional. Kami memadukan seni manual dan teknologi roasting modern untuk menghasilkan karakter rasa yang presisi dan konsisten.
                </p>
                
                <!-- Specs Table -->
                <div class="space-y-3 pt-6 border-t border-neutral-200">
                    <div class="flex justify-between py-2 border-b border-neutral-100 text-xs">
                        <span class="label-tiny text-neutral-400">FASILITAS</span>
                        <span class="font-bold text-[#121212]">Roastery Lab & Tasting Room</span>
                    </div>
                    <div class="flex justify-between py-2 border-b border-neutral-100 text-xs">
                        <span class="label-tiny text-neutral-400">LOKASI</span>
                        <span class="font-bold text-[#121212]">Kutorejo, Tuban, Jawa Timur</span>
                    </div>
                    <div class="flex justify-between py-2 text-xs">
                        <span class="label-tiny text-neutral-400">KURASI</span>
                        <span class="font-bold text-[#121212]">Single Origin & Signature Blends</span>
                    </div>
                </div>
                
                <div class="pt-4">
                    <a href="{{ route('about') }}" class="btn-lasolana-dark inline-block py-4 px-10 text-xs label-tiny font-bold">
                        BACA KISAH SELENGKAPNYA &rarr;
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Location & Experience Section (Monochrome Showroom Grid) -->
<section class="bg-neutral-50 py-24 lg:py-32 border-t border-neutral-200 reveal">
    <div class="max-w-7xl mx-auto px-6 sm:px-12">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            <div class="lg:col-span-5 space-y-6">
                <span class="label-tiny text-neutral-400">KUNJUNGI KAMI</span>
                <h2 class="text-3xl md:text-4xl font-display font-bold text-[#121212] italic leading-tight">
                    Pengalaman Minum Kopi Langsung di Roastery.
                </h2>
                <p class="text-sm text-neutral-600 leading-relaxed font-light">
                    Datang dan cicipi sajian kopi musiman kami secara langsung. Barista kami siap membantu Anda memilih profil roasting yang paling sesuai dengan selera seduh Anda.
                </p>
                
                <div class="space-y-4 pt-4 border-t border-neutral-200 text-xs">
                    <div class="flex justify-between items-baseline gap-4">
                        <span class="label-tiny text-neutral-400">ALAMAT</span>
                        <span class="text-neutral-700 text-right leading-relaxed font-medium">
                            Jl. Pemuda Kutorejo Gg. II No.230,<br/>Kutorejo, Tuban, Jawa Timur 62311
                        </span>
                    </div>
                    <div class="flex justify-between items-baseline gap-4 border-t border-neutral-100 pt-3">
                        <span class="label-tiny text-neutral-400">JAM OPERASIONAL</span>
                        <span class="text-neutral-700 font-medium">Senin - Minggu (08.00 - 22.00 WIB)</span>
                    </div>
                    
                    <div class="pt-4">
                        <a href="https://www.google.com/maps/search/?api=1&query=Toko+Kopi+Sembilan+Kutorejo+Tuban" target="_blank" class="w-full inline-flex justify-center items-center gap-2 py-4 btn-lasolana-outline text-[11px] label-tiny font-bold">
                            PETUNJUK ARAH GOOGLE MAPS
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
