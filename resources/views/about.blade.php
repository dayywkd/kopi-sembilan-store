@extends('layouts.app')

@section('title', __trans('Tentang Kami | Toko Kopi Sembilan', 'About Us | Toko Kopi Sembilan'))
@section('meta_description', __trans('Ketahui lebih dalam mengenai sejarah perjalanan roastery Toko Kopi Sembilan, komitmen kualitas specialty coffee kami, dan dedikasi kami pada petani lokal.', 'Learn more about the history of Toko Kopi Sembilan roastery, our specialty coffee quality commitment, and our dedication to local farmers.'))

@section('styles')
<style>
    .text-display-hero {
        font-size: clamp(2.5rem, 8vw, 6rem);
        line-height: 1.0;
        font-weight: 700;
        letter-spacing: -0.04em;
    }
    .label-tiny {
        font-size: 11px;
        font-weight: 500;
        letter-spacing: 0.15em;
        text-transform: uppercase;
    }
    @media (min-width: 768px) {
        .label-tiny {
            font-size: 12px;
            letter-spacing: 0.25em;
        }
    }
    .btn-dark {
        background-color: #121212;
        color: #ffffff;
        border: 1px solid #121212;
        transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        font-weight: 700;
    }
    .btn-dark:hover {
        background-color: transparent;
        color: #121212;
        transform: translateY(-2px);
    }
    
    .gallery-img {
        transition: transform 0.5s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .gallery-card:hover .gallery-img {
        transform: scale(1.05);
    }
</style>
@endsection

@section('content')
<!-- Hero Section (Revealed - Video Loop Background) -->
<section class="relative min-h-[65vh] flex items-center justify-center bg-black pt-24 border-b border-neutral-800 reveal overflow-hidden">
    <!-- Video Loop Background (Aesthetic Slow Motion Coffee Roasting) -->
    <video autoplay loop muted playsinline preload="metadata" class="absolute inset-0 w-full h-full object-cover opacity-45 z-0">
        <source src="{{ asset('videos/roasting_loop.mp4') }}" type="video/mp4">
    </video>
    <!-- Dark Gradient Overlay -->
    <div class="absolute inset-0 bg-gradient-to-t from-black via-black/40 to-black/80 z-10"></div>
    
    <div class="relative px-margin-mobile md:px-margin-desktop max-w-4xl mx-auto text-center py-16 z-20">
        <p class="label-tiny mb-4 text-neutral-400">{{ __trans('Warisan & Cerita Kami', 'Our Heritage & Story') }}</p>
        <h1 class="text-display-hero font-display italic text-white mb-6">{!! __trans('Murni & Presisi.<br/>Perjalanan Kami.', 'Pure & Precise.<br/>Our Journey.') !!}</h1>
        <p class="font-sans font-light text-sm md:text-base text-neutral-300 max-w-xl mx-auto leading-relaxed">
            {{ __trans('Roastery kopi di Kutorejo, Tuban. Kami menyangrai biji kopi pilihan dengan standar kurasi SCA untuk penikmat kopi di seluruh Indonesia.', 'Coffee roastery in Kutorejo, Tuban. We roast selected coffee beans to SCA curation standards for coffee lovers across Indonesia.') }}
        </p>
    </div>
</section>

<!-- Our Story Section (Revealed - 01 / THE ORIGIN) -->
<section class="bg-white py-20 md:py-28 border-b border-neutral-100 reveal">
    <div class="px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto space-y-12">
        <!-- Section Header -->
        <div class="max-w-2xl space-y-3">
            <p class="label-tiny text-neutral-400">{{ __trans('01 / Asal Mula', '01 / The Origin') }}</p>
            <h2 class="text-3xl md:text-5xl font-display font-bold text-[#121212] italic leading-tight tracking-tight">
                {{ __trans('Kenapa "Sembilan"?', 'Why "Sembilan"?') }}
            </h2>
        </div>

        <!-- Comparison Photos Grid (Side-by-Side) -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 lg:gap-12">
            <!-- Left Photo: How It Started -->
            <div class="space-y-3">
                <div class="aspect-[4/3] w-full overflow-hidden bg-neutral-100 border border-neutral-200/80 shadow-sm group">
                    <img alt="Gerobak Seduh 9PM Street Coffee Tuban" 
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 ease-out" 
                         src="{{ asset('images/origin_9pm_cart.jpg') }}" 
                         loading="lazy" 
                         decoding="async"/>
                </div>
                <p class="text-xs font-mono text-neutral-500 uppercase tracking-wider">
                    {{ __trans('Awal mula: Kedai gerobak sederhana 9PM di Tuban', 'Where it began: A modest 9PM street cart in Tuban') }}
                </p>
            </div>

            <!-- Right Photo: How It's Going -->
            <div class="space-y-3">
                <div class="aspect-[4/3] w-full overflow-hidden bg-neutral-100 border border-neutral-200/80 shadow-sm group">
                    <img alt="Kedai & Roastery Toko Kopi Sembilan Kutorejo Tuban" 
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 ease-out" 
                         src="{{ asset('images/about_store_night.jpg') }}" 
                         loading="lazy" 
                         decoding="async"/>
                </div>
                <p class="text-xs font-mono text-neutral-500 uppercase tracking-wider">
                    {{ __trans('Saat ini: Fasilitas Roastery & Coffee Lab di Kutorejo, Tuban', 'Present day: Roastery & Coffee Lab facility in Kutorejo, Tuban') }}
                </p>
            </div>
        </div>

        <!-- Narrative Storytelling (Centered & Justified) -->
        <div class="max-w-3xl mx-auto pt-6 border-t border-neutral-100">
            <p class="text-sm md:text-[15px] text-neutral-600 font-light leading-relaxed text-justify">
                {!! __trans(
                    'Nama Toko Kopi Sembilan berasal dari jam operasional kedai pertama kami yang saat itu masih berupa gerobak di pinggir jalan dan baru mulai buka pukul 9 malam. Dari pengalaman menyeduh setiap malam itulah kami belajar banyak hal: mulai dari mengenali karakter rasa kopi, mengasah teknik seduh, hingga memahami apa yang benar-benar dicari oleh para penikmat kopi. Kini, langkah itu berkembang menjadi ruang sangrai (<em>roastery</em>) di Kutorejo, Tuban, dengan fokus menyangrai biji kopi pilihan berstandar SCA. Nama <strong>Toko Kopi Sembilan</strong> tetap kami pertahankan sebagai identitas sekaligus pengingat dari mana langkah pertama kami dimulai.',
                    'The name Toko Kopi Sembilan originates from the opening hours of our very first setup—a roadside coffee cart that started brewing at 9:00 PM. Brewing night after night became our hands-on learning ground: understanding coffee flavor profiles, honing brew precision, and connecting directly with what coffee enthusiasts enjoy. Today, that journey has evolved into a dedicated roastery in Kutorejo, Tuban, focused on roasting curated beans to SCA standards, while preserving the name <strong>Toko Kopi Sembilan</strong> as our core identity and a reminder of where our first step began.'
                ) !!}
            </p>
        </div>
    </div>
</section>

<!-- The Values Section (Revealed - Background Image with Frosted Cards) -->
<section class="relative py-24 border-b border-neutral-900 reveal overflow-hidden" style="background-image: url('{{ asset('images/pillars_bg.jpg') }}'); background-size: cover; background-position: center; background-attachment: fixed;">
    <!-- Dark/Warm Overlay -->
    <div class="absolute inset-0 bg-[#121212]/85 z-0"></div>
    
    <div class="relative px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto z-10 space-y-16">
        <div class="text-center max-w-2xl mx-auto space-y-3">
            <p class="label-tiny text-neutral-400">{{ __trans('02 / Pilar Mutu', '02 / Quality Pillars') }}</p>
            <h2 class="text-3xl md:text-4xl font-display font-bold text-white italic">{{ __trans('Pilar Toko Kopi Sembilan', 'Pillars of Sembilan Coffee') }}</h2>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="bg-white/5 backdrop-blur-md p-8 border border-white/10 space-y-4 hover:scale-[1.03] transition-transform duration-500 shadow-xl group">
                <h3 class="text-lg font-bold text-white group-hover:text-neutral-300 transition-colors">{{ __trans('Kurasi Biji Pilihan', 'Selected Beans') }}</h3>
                <p class="text-xs text-neutral-300 leading-relaxed font-light">
                    {{ __trans('Biji kopi disortir manual sebelum masuk mesin sangrai untuk memastikan hanya biji berkualitas baik yang diolah.', 'Green coffee beans are sorted by hand before roasting to ensure only clean and defect-free lots are processed.') }}
                </p>
            </div>
            <div class="bg-white/5 backdrop-blur-md p-8 border border-white/10 space-y-4 hover:scale-[1.03] transition-transform duration-500 shadow-xl group">
                <h3 class="text-lg font-bold text-white group-hover:text-neutral-300 transition-colors">{{ __trans('Standar Sangrai SCA', 'SCA Roasting Standards') }}</h3>
                <p class="text-xs text-neutral-300 leading-relaxed font-light">
                    {{ __trans('Profil sangrai dipantau dengan kontrol suhu ketat untuk memunculkan karakter rasa asli kopi sesuai acuan SCA.', 'Roast profiles are tracked with strict temperature control to unlock the natural flavor notes to SCA standards.') }}
                </p>
            </div>
            <div class="bg-white/5 backdrop-blur-md p-8 border border-white/10 space-y-4 hover:scale-[1.03] transition-transform duration-500 shadow-xl group">
                <h3 class="text-lg font-bold text-white group-hover:text-neutral-300 transition-colors">{{ __trans('Kemurnian Rasa', 'Natural Flavor') }}</h3>
                <p class="text-xs text-neutral-300 leading-relaxed font-light">
                    {{ __trans('Murni 100% kopi tanpa bahan perasa buatan atau campuran esens, menjaga rasa otentik dari daerah asalnya.', '100% pure coffee with zero artificial flavorings or additives, preserving the authentic taste of each origin.') }}
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Roastery Gallery Section (Revealed) -->
<section class="bg-white py-24 border-b border-neutral-100 reveal">
    <div class="px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto space-y-12">
        <div class="text-center space-y-3">
            <p class="label-tiny text-neutral-400">{{ __trans('03 / Galeri', '03 / Gallery') }}</p>
            <h2 class="text-3xl md:text-4xl font-display font-bold text-[#121212] italic">{{ __trans('Dokumentasi Roastery Kami', 'Our Roastery Gallery') }}</h2>
            <p class="font-sans text-xs text-neutral-400 max-w-sm mx-auto leading-relaxed">
                {{ __trans('Potret sudut ruangan pemanggangan, bar penyajian, sertifikat kualitas, dan area bersantai outdoor kami di Tuban.', 'Snapshots of our roasting room, serving bar, quality certificates, and outdoor relaxation area in Tuban.') }}
            </p>
        </div>
        
        <div class="grid grid-cols-2 lg:grid-cols-5 gap-4">
            {{-- Foto 1: Mesin Sangrai Kopi & Cooling Tray --}}
            <div class="gallery-card overflow-hidden border border-neutral-200 aspect-[3/4] group bg-neutral-50">
                <img src="{{ asset('images/roaster_machine_cooling.jpg') }}" alt="{{ __trans('Mesin Sangrai Kopi & Cooling Bin', 'Coffee Roaster Machine & Cooling Bin') }}" class="gallery-img w-full h-full object-cover" loading="lazy" decoding="async">
            </div>
            {{-- Foto 2: Suasana Ambience Kedai --}}
            <div class="gallery-card overflow-hidden border border-neutral-200 aspect-[3/4] group bg-neutral-50">
                <img src="{{ asset('images/ambience.webp') }}" alt="{{ __trans('Suasana Kedai & Bar Seduh', 'Store & Brew Bar Ambience') }}" class="gallery-img w-full h-full object-cover" loading="lazy" decoding="async">
            </div>
            {{-- Foto 3: Sertifikat SCA --}}
            <div class="gallery-card overflow-hidden border border-neutral-200 aspect-[3/4] group bg-neutral-50">
                <img src="{{ asset('images/certif.webp') }}" alt="{{ __trans('Sertifikat Standar Mutu SCA', 'SCA Quality Standard Certificate') }}" class="gallery-img w-full h-full object-cover" loading="lazy" decoding="async">
            </div>
            {{-- Foto 4: Bar Seduh & Ruang Sangrai --}}
            <div class="gallery-card overflow-hidden border border-neutral-200 aspect-[3/4] group bg-neutral-50">
                <img src="{{ asset('images/bar_roastery_corner.jpg') }}" alt="{{ __trans('Bar Kopi & Sudut Roastery Kutorejo', 'Coffee Bar & Roastery Corner') }}" class="gallery-img w-full h-full object-cover" loading="lazy" decoding="async">
            </div>
            {{-- Foto 5: Tampak Depan Kedai --}}
            <div class="gallery-card overflow-hidden border border-neutral-200 aspect-[16/9] lg:aspect-[3/4] col-span-2 lg:col-span-1 group bg-neutral-50">
                <img src="{{ asset('images/storefront.jpg') }}" alt="{{ __trans('Tampak Depan Kedai Toko Kopi Sembilan', 'Store Front View of Toko Kopi Sembilan') }}" class="gallery-img w-full h-full object-cover" loading="lazy" decoding="async">
            </div>
        </div>
    </div>
</section>

<!-- Location & Contact Info Section (Revealed) -->
<section class="bg-white py-24 reveal">
    <div class="px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
            <div class="lg:col-span-5 space-y-6">
                <p class="label-tiny text-neutral-400">{{ __trans('04 / Informasi', '04 / Information') }}</p>
                <h2 class="text-3xl md:text-4xl font-display font-bold text-[#121212] italic leading-tight">{{ __trans('Kontak & Lokasi Kami', 'Our Contact & Location') }}</h2>
                <p class="text-sm text-neutral-500 leading-relaxed font-light">
                    {{ __trans('Untuk pertanyaan produk, pemesanan grosir, atau kunjungan ke roastery — hubungi kami di sini.', 'For product questions, wholesale orders, or roastery visits — contact us here.') }}
                </p>
                
                <div class="space-y-4 pt-6 border-t border-neutral-200 text-xs">
                    <div class="flex justify-between items-baseline py-1">
                        <span class="label-tiny text-neutral-400">{{ __trans('Telepon', 'Phone') }}</span>
                        <a href="tel:+628132869806" class="font-medium text-neutral-700 hover:text-black transition-colors">+62 813-2869-806</a>
                    </div>
                    <div class="flex justify-between items-baseline py-1">
                        <span class="label-tiny text-neutral-400">{{ __trans('Email', 'Email') }}</span>
                        <a href="mailto:tokokopisembilan.tuban@gmail.com" class="font-medium text-neutral-700 hover:text-black transition-colors">tokokopisembilan.tuban@gmail.com</a>
                    </div>
                    <div class="flex justify-between items-baseline py-1">
                        <span class="label-tiny text-neutral-400">{{ __trans('Instagram', 'Instagram') }}</span>
                        <a href="https://www.instagram.com/tokokopisembilan" target="_blank" class="font-medium text-neutral-700 hover:text-black transition-colors">@tokokopisembilan</a>
                    </div>
                    <div class="flex justify-between items-baseline py-1">
                        <span class="label-tiny text-neutral-400">{{ __trans('Alamat', 'Address') }}</span>
                        <span class="text-neutral-700 text-right font-medium leading-relaxed">
                            Jl. Pemuda Kutorejo Gg. II No.230,<br>Kutorejo, Kec. Tuban, Kabupaten Tuban,<br>{!! __trans('Jawa Timur', 'East Java') !!} 62311
                        </span>
                    </div>
                </div>
            </div>
            
            <div class="lg:col-span-7 h-[350px] border border-neutral-200 overflow-hidden shadow-sm">
                <iframe 
                    src="https://maps.google.com/maps?q=Toko%20Kopi%20Sembilan%20Kutorejo%20Tuban&t=&z=15&ie=UTF8&iwloc=&output=embed" 
                    class="w-full h-full border-0" 
                    allowfullscreen="" 
                    loading="lazy" 
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action (Video Loop Background - Revealed) -->
<section class="relative py-28 text-center reveal overflow-hidden bg-black">
    <!-- Video Loop Background (Aesthetic Slow Motion Coffee Brewing) -->
    <video autoplay loop muted playsinline class="absolute inset-0 w-full h-full object-cover opacity-35 z-0">
        <source src="{{ asset('videos/brewing_loop.mp4') }}" type="video/mp4">
    </video>
    <!-- Dark Gradient Overlay -->
    <div class="absolute inset-0 bg-black/60 z-10"></div>
    
    <div class="relative max-w-2xl mx-auto px-margin-mobile space-y-6 z-20">
        <h2 class="text-3xl md:text-4xl font-display font-bold text-white italic">{{ __trans('Nikmati Kopi Terbaik Hari Ini', 'Enjoy the Finest Coffee Today') }}</h2>
        <p class="text-xs text-neutral-300 leading-relaxed font-light">
            {{ __trans('Pilih biji kopi single origin atau signature blend kami. Disangrai mingguan di Tuban.', 'Choose from our single origin or signature blend coffee beans. Roasted weekly in Tuban.') }}
        </p>
        <a href="{{ route('shop') }}" class="inline-block bg-white text-black hover:bg-neutral-200 transition-all px-12 py-5 label-tiny tracking-wider font-bold">
            {{ __trans('MULAI BELANJA', 'SHOP NOW') }}
        </a>
    </div>
</section>
@endsection
