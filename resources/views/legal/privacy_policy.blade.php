@extends('layouts.app')

@section('title', __trans('Kebijakan Privasi | Toko Kopi Sembilan', 'Privacy Policy | Toko Kopi Sembilan'))
@section('meta_description', __trans('Kebijakan privasi Toko Kopi Sembilan. Ketahui bagaimana kami mengumpulkan, melindungi, dan memperlakukan data pribadi Anda selama transaksi.', 'Privacy policy of Toko Kopi Sembilan. Learn how we protect and manage your personal data.'))

@section('content')
<main class="mt-32 min-h-screen px-margin-mobile md:px-margin-desktop py-stack-xl max-w-container-max mx-auto text-[#121212]">
    <div class="max-w-3xl mx-auto space-y-12">
        <div class="border-b border-[#E5E7EB] pb-6 reveal">
            <h1 class="font-display text-5xl md:text-7xl uppercase italic mb-2">{{ __trans('Kebijakan Privasi', 'Privacy Policy') }}</h1>
        </div>

        <section class="space-y-6 font-sans text-sm leading-relaxed text-neutral-600 reveal">
            <h2 class="label-tiny text-neutral-800 font-bold border-b border-neutral-200 pb-2">{{ __trans('01 / Informasi yang Kami Kumpulkan', '01 / Information We Collect') }}</h2>
            <p>
                {{ __trans('Toko Kopi Sembilan mengumpulkan informasi yang Anda berikan secara langsung saat melakukan checkout pesanan. Informasi ini meliputi:', 'Toko Kopi Sembilan collects information directly provided during checkout, including:') }}
            </p>
            <ul class="list-disc pl-6 space-y-2">
                <li>{{ __trans('Identitas pribadi: Nama depan dan belakang.', 'Personal identity: Full name.') }}</li>
                <li>{{ __trans('Kontak pengiriman: Alamat surel (email), nomor telepon/WhatsApp, dan alamat pengiriman fisik.', 'Shipping contact: Email address, phone/WhatsApp number, and physical shipping address.') }}</li>
                <li>{{ __trans('Detail pesanan: Jenis produk kopi, grind size, kuantitas, dan pilihan pengiriman.', 'Order details: Coffee products, grind size, quantity, and delivery options.') }}</li>
            </ul>
            <p>
                {{ __trans('Kami tidak menyimpan informasi kartu kredit atau detail perbankan di server kami untuk menjamin keamanan penuh transaksi Anda.', 'We do not store credit card or banking details on our servers to ensure full security of your transactions.') }}
            </p>

            <h2 class="label-tiny text-neutral-800 font-bold border-b border-neutral-200 pb-2">{{ __trans('02 / Penggunaan Informasi', '02 / Use of Information') }}</h2>
            <p>
                {{ __trans('Informasi yang dikumpulkan digunakan semata-mata untuk:', 'Collected information is used exclusively to:') }}
            </p>
            <ul class="list-disc pl-6 space-y-2">
                <li>{{ __trans('Memproses transaksi pembelian Anda.', 'Process your purchase transactions.') }}</li>
                <li>{{ __trans('Mengatur pengiriman paket kopi Anda melalui kurir rekanan atau mempersiapkan pengambilan mandiri di roastery kami.', 'Arrange coffee parcel delivery via logistics partners or prepare local pickup.') }}</li>
                <li>{{ __trans('Kebutuhan komunikasi konfirmasi pembayaran dan update status pesanan via WhatsApp atau email otomatis.', 'Communicate payment confirmations and status updates via automated channels.') }}</li>
            </ul>

            <h2 class="label-tiny text-neutral-800 font-bold border-b border-neutral-200 pb-2">{{ __trans('03 / Perlindungan Data', '03 / Data Protection') }}</h2>
            <p>
                {{ __trans('Kami menerapkan langkah-langkah keamanan teknis untuk menjaga kerahasiaan informasi pribadi Anda. Data Anda disimpan secara aman dalam database kami dan tidak akan pernah dijual, disewakan, atau dibagikan kepada pihak ketiga di luar kebutuhan pemenuhan operasional pengiriman (kurir).', 'We implement technical security measures to safeguard your personal data. Your information will never be sold, rented, or shared with third parties outside of delivery fulfillment.') }}
            </p>

            <h2 class="label-tiny text-neutral-800 font-bold border-b border-neutral-200 pb-2">{{ __trans('04 / Perubahan Kebijakan', '04 / Policy Updates') }}</h2>
            <p>
                {{ __trans('Kami dapat memperbarui kebijakan privasi ini dari waktu ke waktu. Setiap perubahan akan segera dipublikasikan di halaman ini dengan memperbarui tanggal revisi di bagian atas.', 'We may update this policy periodically. Revisions will be posted directly on this page with updated dates.') }}
            </p>

            <h2 class="label-tiny text-neutral-800 font-bold border-b border-neutral-200 pb-2">{{ __trans('05 / Hubungi Kami', '05 / Contact Us') }}</h2>
            <p>
                {{ __trans('Jika Anda memiliki pertanyaan mengenai perlindungan data pribadi Anda, silakan hubungi kami melalui alamat email owner@kopisembilan.com atau melalui WhatsApp resmi kami.', 'If you have questions regarding data privacy, please reach us via email at owner@kopisembilan.com or our official WhatsApp.') }}
            </p>
        </section>
    </div>
</main>
@endsection
