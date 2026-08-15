@extends('layouts.app')

@section('title', __trans('Pertanyaan Umum (FAQ) | Toko Kopi Sembilan', 'Frequently Asked Questions (FAQ) | Toko Kopi Sembilan'))

@section('styles')
<style>
    .label-tiny {
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 0.2em;
        text-transform: uppercase;
    }
    
    /* FAQ Accordion Styling */
    .faq-item {
        border-bottom: 1px solid #E5E7EB;
    }
    .faq-trigger {
        width: 100%;
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 24px 0;
        background: transparent;
        border: none;
        text-align: left;
        cursor: pointer;
        transition: color 0.2s ease;
    }
    .faq-trigger:hover {
        color: #d97706;
    }
    .faq-content {
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.3s cubic-bezier(0.16, 1, 0.3, 1), padding 0.3s ease;
        padding-bottom: 0;
    }
    .faq-item.active .faq-content {
        max-height: 500px;
        padding-bottom: 24px;
    }
    .faq-icon {
        transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .faq-item.active .faq-icon {
        transform: rotate(45deg);
    }
</style>
@endsection

@section('content')
<main class="mt-32 min-h-screen pb-24 bg-white">
    
    {{-- Header --}}
    <section class="px-margin-mobile md:px-margin-desktop py-16 text-center max-w-container-max mx-auto border-b border-[#E5E7EB] mb-16 reveal">
        <span class="label-tiny text-[#5B5B5B] block mb-3">FAQ</span>
        <h1 class="font-display text-4xl md:text-6xl uppercase italic text-brand-dark leading-tight">{{ __trans('Pertanyaan Umum', 'Frequently Asked Questions') }}</h1>
        <p class="font-sans text-sm text-neutral-500 max-w-md mx-auto mt-4 leading-relaxed">
            {{ __trans('Seputar pemesanan, pengiriman kurir, dan biji kopi kami.', 'About ordering, courier shipping, and our coffee beans.') }}
        </p>
    </section>

    {{-- FAQ Content Section --}}
    <section class="px-margin-mobile md:px-margin-desktop max-w-3xl mx-auto space-y-2 reveal">
        
        @php
            $faqs = [
                [
                    'q' => __trans('Bagaimana cara melakukan pemesanan di Toko Kopi Sembilan?', 'How do I place an order at Toko Kopi Sembilan?'),
                    'a' => __trans('Pilih biji kopi pilihan Anda di menu Shop, tentukan varian ukuran kemasan dan profil gilingan, masukkan ke keranjang belanja, lalu klik checkout. Setelah mengisi alamat lengkap, Anda dapat memilih metode pembayaran Bank Transfer (BCA/BRI) atau QRIS.', 'Select your preferred coffee beans in the Shop menu, choose the bag size variant and grind profile, add to bag, then click checkout. After filling out your shipping address, you can choose Bank Transfer (BCA/BRI) or QRIS payment method.')
                ],
                [
                    'q' => __trans('Apakah biji kopi di sini fresh roasted?', 'Are the coffee beans freshly roasted?'),
                    'a' => __trans('Ya, kami menyangrai (roasting) biji kopi secara berkala setiap minggunya di roastery kami. Setiap pesanan dikemas khusus setelah pembayaran terverifikasi untuk memastikan aroma dan tingkat kesegaran rasa terbaik tetap terjaga saat sampai di tangan Anda.', 'Yes, we roast our coffee beans weekly in small batches at our roastery. Each order is specially packaged after payment verification to ensure peak aroma and flavor freshness when it arrives at your doorstep.')
                ],
                [
                    'q' => __trans('Apakah Toko Kopi Sembilan melayani pengiriman luar negeri (International Shipping)?', 'Does Toko Kopi Sembilan offer international shipping?'),
                    'a' => __trans('Pemesanan otomatis melalui website saat ini khusus untuk wilayah Indonesia. Jika Anda berada di luar negeri dan ingin memesan, silakan klik tombol di bawah untuk bertanya langsung kepada admin kami via WhatsApp.', 'Automated ordering via our website currently supports destinations within Indonesia. If you are located overseas and wish to place an order, please click the button below to contact our admin directly via WhatsApp.'),
                    'wa_link' => 'https://wa.me/628132869806?text=Halo%20Toko%20Kopi%20Sembilan%2C%20saya%20ingin%20bertanya%20mengenai%20pengiriman%20kopi%20ke%20luar%20negeri'
                ],
                [
                    'q' => __trans('Berapa lama proses verifikasi pembayaran & pengemasan?', 'How long does payment verification & packing take?'),
                    'a' => __trans('Verifikasi pembayaran dan pengemasan memakan waktu maksimal 1x24 jam setelah Anda melakukan konfirmasi pembayaran.', 'Payment verification and packing takes a maximum of 1x24 hours after you confirm payment.')
                ],
                [
                    'q' => __trans('Bagaimana cara mengonfirmasi pembayaran saya?', 'How do I confirm my payment?'),
                    'a' => __trans('Setelah melakukan transfer bank atau scan QRIS, silakan masuk ke halaman pelacakan pesanan atau pembayaran Anda, lalu klik tombol "Kirim Bukti via WhatsApp". Anda akan diarahkan langsung ke WhatsApp admin kami untuk mengirimkan foto bukti transfer Anda.', 'After transferring or scanning QRIS, go to your order tracking or payment page, then click "Send Proof via WhatsApp". You will be redirected to our admin WhatsApp to send your transfer receipt image.')
                ],
                [
                    'q' => __trans('Apakah pesanan saya bisa diambil langsung di toko (Local Pickup)?', 'Can I pick up my order directly at the store (Local Pickup)?'),
                    'a' => __trans('Pilih opsi Ambil di Toko saat checkout. Gratis ongkos kirim, tersedia di Roastery Kutorejo, Tuban setelah status pesanan terverifikasi.', 'Select Store Pickup at checkout. No shipping fee. Available at our Roastery in Kutorejo, Tuban once the order status is verified.')
                ],
                [
                    'q' => __trans('Kurir pengiriman apa saja yang didukung?', 'Which delivery couriers are supported?'),
                    'a' => __trans('Kami mengirimkan pesanan Anda menggunakan jasa ekspedisi terpercaya yang umum digunakan di Indonesia. Pilihan kurir terbaik dan estimasi ongkos kirim ke alamat Anda dapat dicek secara langsung saat melakukan checkout.', 'We ship your orders using trusted couriers widely used across Indonesia. Available courier options and estimated shipping rates to your address can be checked directly during checkout.')
                ]
            ];
        @endphp

        <div class="border-t border-[#E5E7EB]">
            @foreach($faqs as $index => $faq)
                <div class="faq-item">
                    <button class="faq-trigger" onclick="toggleFaq(this)">
                        <span class="font-display text-base md:text-lg italic text-[#121212] pr-4 font-bold">{{ $faq['q'] }}</span>
                        <span class="material-symbols-outlined text-neutral-400 faq-icon">add</span>
                    </button>
                    <div class="faq-content space-y-3">
                        <p class="font-sans text-sm text-neutral-600 leading-relaxed pr-6">
                            {{ $faq['a'] }}
                        </p>
                        @if(!empty($faq['wa_link']))
                            <div class="pt-1">
                                <a href="{{ $faq['wa_link'] }}" target="_blank" rel="noopener noreferrer" 
                                   class="inline-flex items-center gap-2 px-4 py-2 bg-[#25D366] text-white hover:bg-[#128C7E] text-xs font-bold uppercase tracking-wider rounded transition-colors shadow-sm">
                                    <svg class="fill-current" style="width:14px;height:14px;" viewBox="0 0 24 24">
                                        <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.06 5.348 5.397.01 12.008.01c3.202.001 6.212 1.246 8.477 3.514 2.266 2.268 3.507 5.28 3.505 8.484-.004 6.657-5.34 11.997-11.953 11.997-2.005-.001-3.973-.502-5.724-1.455L0 24zm6.59-4.846c1.6.95 3.498 1.452 5.43 1.453 5.414 0 9.82-4.402 9.823-9.817.002-2.624-1.02-5.09-2.88-6.953-1.862-1.863-4.33-2.887-6.954-2.889-5.422 0-9.827 4.404-9.831 9.82-.001 1.943.506 3.841 1.47 5.509l-.965 3.526 3.61-.947zm11.231-6.793c-.302-.152-1.791-.883-2.073-.985-.282-.102-.489-.152-.696.152-.207.304-.799.985-.979 1.187-.18.203-.361.228-.663.077-1.127-.565-1.928-1.01-2.697-2.327-.2-.343.2-.319.574-1.066.06-.122.03-.228-.015-.319-.045-.091-.489-1.18-.671-1.616-.177-.428-.356-.369-.489-.376-.127-.007-.272-.008-.418-.008-.145 0-.382.054-.582.273-.2.22-.763.746-.763 1.82 0 1.073.782 2.107.891 2.254.11.147 1.54 2.349 3.729 3.291.52.224.926.358 1.242.459.522.167 1.002.143 1.379.087.42-.063 1.291-.527 1.472-1.034.18-.506.18-.94.127-1.034-.053-.09-.203-.152-.505-.304z"/>
                                    </svg>
                                    <span>{{ __trans('Tanya Pengiriman Luar Negeri via WA', 'Inquire Overseas Shipping via WA') }}</span>
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

    </section>

    {{-- WhatsApp Call to Action Banner --}}
    <section class="px-margin-mobile md:px-margin-desktop max-w-3xl mx-auto mt-20 reveal">
        <div class="bg-brand-cream border border-[#E5E7EB] p-8 md:p-12 text-center space-y-6">
            <span class="material-symbols-outlined text-[#000000] text-4xl">help_outline</span>
            <div class="space-y-2">
                <h3 class="font-display text-2xl md:text-3xl italic text-[#121212] font-bold">{{ __trans('Punya Pertanyaan Lain?', 'Have Other Questions?') }}</h3>
                <p class="font-sans text-xs md:text-sm text-neutral-500 max-w-md mx-auto leading-relaxed">
                    {{ __trans('Ada pertanyaan lain soal produk atau pesanan? Kirim pesan ke admin kami via WhatsApp.', 'Have other questions about products or orders? Send a message to our admin via WhatsApp.') }}
                </p>
            </div>
            <div>
                <a href="https://wa.me/628132869806?text=Halo%20Toko%20Kopi%20Sembilan%2C%20saya%20ingin%20bertanya%20mengenai..." 
                   target="_blank" rel="noopener noreferrer"
                   class="inline-flex items-center gap-3 bg-[#25D366] text-white hover:bg-[#128C7E] font-bold text-xs uppercase tracking-widest px-8 py-4 transition-all duration-300 active:scale-[0.98]">
                    <svg class="fill-current" style="width:16px;height:16px;" viewBox="0 0 24 24">
                        <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.06 5.348 5.397.01 12.008.01c3.202.001 6.212 1.246 8.477 3.514 2.266 2.268 3.507 5.28 3.505 8.484-.004 6.657-5.34 11.997-11.953 11.997-2.005-.001-3.973-.502-5.724-1.455L0 24zm6.59-4.846c1.6.95 3.498 1.452 5.43 1.453 5.414 0 9.82-4.402 9.823-9.817.002-2.624-1.02-5.09-2.88-6.953-1.862-1.863-4.33-2.887-6.954-2.889-5.422 0-9.827 4.404-9.831 9.82-.001 1.943.506 3.841 1.47 5.509l-.965 3.526 3.61-.947zm11.231-6.793c-.302-.152-1.791-.883-2.073-.985-.282-.102-.489-.152-.696.152-.207.304-.799.985-.979 1.187-.18.203-.361.228-.663.077-1.127-.565-1.928-1.01-2.697-2.327-.2-.343.2-.319.574-1.066.06-.122.03-.228-.015-.319-.045-.091-.489-1.18-.671-1.616-.177-.428-.356-.369-.489-.376-.127-.007-.272-.008-.418-.008-.145 0-.382.054-.582.273-.2.22-.763.746-.763 1.82 0 1.073.782 2.107.891 2.254.11.147 1.54 2.349 3.729 3.291.52.224.926.358 1.242.459.522.167 1.002.143 1.379.087.42-.063 1.291-.527 1.472-1.034.18-.506.18-.94.127-1.034-.053-.09-.203-.152-.505-.304z"/>
                    </svg>
                    {{ __trans('Tanya Via WhatsApp', 'Ask via WhatsApp') }}
                </a>
            </div>
        </div>
    </section>

</main>
@endsection

@section('scripts')
<script>
    function toggleFaq(button) {
        const item = button.parentElement;
        const isActive = item.classList.contains('active');
        
        // Tutup semua FAQ item lainnya
        document.querySelectorAll('.faq-item').forEach(el => {
            el.classList.remove('active');
        });
        
        // Toggle item yang diklik
        if (!isActive) {
            item.classList.add('active');
        }
    }
</script>
@endsection
