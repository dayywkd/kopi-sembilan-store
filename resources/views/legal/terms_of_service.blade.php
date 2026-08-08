@extends('layouts.app')

@section('title', __trans('Syarat & Ketentuan | Toko Kopi Sembilan', 'Terms of Service | Toko Kopi Sembilan'))
@section('meta_description', __trans('Syarat dan ketentuan penggunaan website serta pembelian produk di Toko Kopi Sembilan.', 'Terms and conditions for website usage and product purchases at Toko Kopi Sembilan.'))

@section('content')
<main class="mt-32 min-h-screen px-margin-mobile md:px-margin-desktop py-stack-xl max-w-4xl mx-auto text-[#121212]">
    <header class="border-b border-[#E5E7EB] pb-8 mb-10 reveal">
        <span class="label-tiny text-neutral-500 block mb-2">{{ __trans('Ketentuan Hukum', 'Legal Terms') }}</span>
        <h1 class="font-display text-5xl md:text-7xl uppercase italic leading-none">{{ __trans('Syarat & Ketentuan', 'Terms of Service') }}</h1>
    </header>

    <div class="space-y-8 font-sans text-sm leading-relaxed text-neutral-600 reveal">
        <section>
            <h2 class="label-tiny text-[#121212] font-bold mb-3">{{ __trans('01 / Ketentuan Umum', '01 / General Terms') }}</h2>
            <p>{{ __trans('Dengan menggunakan website Toko Kopi Sembilan, Anda menyetujui proses pembelian, pembayaran, pengiriman, dan kebijakan layanan yang berlaku.', 'By accessing Toko Kopi Sembilan, you agree to our purchasing, payment, delivery, and service policies.') }}</p>
        </section>

        <section>
            <h2 class="label-tiny text-[#121212] font-bold mb-3">{{ __trans('02 / Pesanan & Pembayaran', '02 / Orders & Payment') }}</h2>
            <p>{{ __trans('Semua pembayaran dilakukan melalui Transfer Bank, QRIS, atau Midtrans Gateway. Pesanan diproses setelah pembayaran terverifikasi.', 'All payments are completed via Bank Transfer, QRIS, or Midtrans Gateway. Orders are processed upon payment verification.') }}</p>
        </section>

        <section>
            <h2 class="label-tiny text-[#121212] font-bold mb-3">{{ __trans('03 / Pengiriman', '03 / Shipping & Logistics') }}</h2>
            <p>{{ __trans('Biaya dan estimasi pengiriman mengikuti layanan kurir yang tersedia. Nomor resi pelacakan dapat diakses secara langsung pada halaman Lacak Pesanan.', 'Shipping fees and estimated delivery times follow selected courier services. Tracking numbers are available on the Order Tracking page.') }}</p>
        </section>

        <section>
            <h2 class="label-tiny text-[#121212] font-bold mb-3">{{ __trans('04 / Profil Produk Kopi', '04 / Coffee Profile Disclaimer') }}</h2>
            <p>{{ __trans('Profil rasa, tingkat sangrai (roast level), dan informasi terroir disajikan sebagai panduan kurasi. Variasi aroma dapat dipengaruhi metode seduh dan penyimpanan.', 'Flavor profiles, roast levels, and terroir details are provided as curation guides. Taste nuances may vary based on brewing methods and storage.') }}</p>
        </section>

        <section>
            <h2 class="label-tiny text-[#121212] font-bold mb-3">{{ __trans('05 / Perubahan Ketentuan', '05 / Policy Changes') }}</h2>
            <p>{{ __trans('Toko Kopi Sembilan berhak memperbarui ketentuan ini sewaktu-waktu untuk menyesuaikan operasional toko dan kebutuhan pelanggan.', 'Toko Kopi Sembilan reserves the right to amend these terms at any time to adapt to store operations.') }}</p>
        </section>
    </div>
</main>
@endsection
