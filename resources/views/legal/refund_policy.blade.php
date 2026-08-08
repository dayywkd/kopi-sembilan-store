@extends('layouts.app')

@section('title', __trans('Kebijakan Pengembalian | Toko Kopi Sembilan', 'Refund Policy | Toko Kopi Sembilan'))
@section('meta_description', __trans('Kebijakan pengembalian produk biji kopi Toko Kopi Sembilan. Pahami garansi kesegaran produk dan ketentuan klaim komplain Anda.', 'Refund policy for Toko Kopi Sembilan coffee products. Learn about freshness guarantees and claim procedures.'))

@section('content')
<main class="mt-32 min-h-screen px-margin-mobile md:px-margin-desktop py-stack-xl max-w-container-max mx-auto text-[#121212]">
    <div class="max-w-3xl mx-auto space-y-12">
        <div class="border-b border-[#E5E7EB] pb-6 reveal">
            <h1 class="font-display text-5xl md:text-7xl uppercase italic mb-2">{{ __trans('Kebijakan Pengembalian', 'Refund Policy') }}</h1>
        </div>

        <section class="space-y-6 font-sans text-sm leading-relaxed text-neutral-600 reveal">
            <h2 class="label-tiny text-neutral-800 font-bold border-b border-neutral-200 pb-2">{{ __trans('01 / Komitmen Kesegaran Produk', '01 / Product Freshness Commitment') }}</h2>
            <p>
                {{ __trans('Di Toko Kopi Sembilan, kami berkomitmen menyajikan biji kopi pilihan terbaik yang selalu segar (freshly roasted). Karena sifat produk kopi sebagai komoditas konsumsi yang mudah berubah rasa tergantung penyimpanan, seluruh pesanan biji kopi yang telah disangrai tidak dapat ditukar atau dikembalikan kecuali terjadi kesalahan dari pihak kami.', 'At Toko Kopi Sembilan, we are committed to providing the finest freshly roasted coffee beans. Due to the consumable nature of coffee products, all orders are non-refundable unless an error occurs on our end.') }}
            </p>

            <h2 class="label-tiny text-neutral-800 font-bold border-b border-neutral-200 pb-2">{{ __trans('02 / Syarat Klaim Kesalahan / Kerusakan', '02 / Damage & Error Claim Requirements') }}</h2>
            <p>
                {{ __trans('Anda berhak mendapatkan pengiriman ulang produk atau pengembalian dana (refund) penuh jika:', 'You are eligible for a replacement or full refund if:') }}
            </p>
            <ul class="list-disc pl-6 space-y-2">
                <li>{{ __trans('Jenis kopi atau varietas produk yang dikirimkan tidak sesuai dengan bukti pesanan Anda.', 'The coffee type or variety sent does not match your order confirmation.') }}</li>
                <li>{{ __trans('Profil gilingan (grind size) yang diterima salah (misal: memesan Whole Bean namun menerima Fine Grind).', 'The received grind size is incorrect (e.g. ordered Whole Bean but received Fine Grind).') }}</li>
                <li>{{ __trans('Kemasan produk robek/rusak parah sebelum diserahkan ke kurir pengiriman.', 'The product packaging is torn or severely damaged prior to courier dispatch.') }}</li>
            </ul>

            <h2 class="label-tiny text-neutral-800 font-bold border-b border-neutral-200 pb-2">{{ __trans('03 / Prosedur Pengajuan Komplain', '03 / Complaint Claim Procedure') }}</h2>
            <p>
                {!! __trans('Untuk mengajukan pengembalian, silakan ikuti langkah berikut maksimal <strong>2x24 jam</strong> setelah paket diterima (berdasarkan tracking log kurir):', 'To submit a claim, please follow these steps within <strong>48 hours</strong> after package receipt:') !!}
            </p>
            <ul class="list-decimal pl-6 space-y-2">
                <li>{{ __trans('Hubungi customer service kami melalui WhatsApp di +62 813-2869-806.', 'Contact our customer service via WhatsApp at +62 813-2869-806.') }}</li>
                <li>{{ __trans('Cantumkan Kode Pesanan Anda (contoh: KS9-XXXXXX).', 'Provide your Order Reference Code (e.g. KS9-XXXXXX).') }}</li>
                <li>{{ __trans('Sertakan foto/video unboxing paket sebagai bukti kondisi produk saat pertama kali dibuka.', 'Attach unboxing photos/videos as evidence of product condition upon receipt.') }}</li>
            </ul>

            <h2 class="label-tiny text-neutral-800 font-bold border-b border-neutral-200 pb-2">{{ __trans('04 / Pengembalian Dana (Refund)', '04 / Refund Processing') }}</h2>
            <p>
                {!! __trans('Setelah pengajuan disetujui, kami akan memproses pengembalian dana ke rekening bank Anda dalam waktu maksimal <strong>1-3 hari kerja</strong>. Jika disetujui untuk penggantian barang, kami akan menanggung ongkos kirim produk pengganti tersebut ke alamat Anda.', 'Once approved, refunds will be processed to your account within <strong>1-3 business days</strong>. For replacements, we will cover the shipping fee for the replacement item.') !!}
            </p>
        </section>
    </div>
</main>
@endsection
