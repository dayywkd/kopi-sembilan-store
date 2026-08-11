@extends('layouts.app')

@section('title', __trans('Keranjang Belanja | Toko Kopi Sembilan', 'Your Bag | Toko Kopi Sembilan'))

@section('styles')
<style>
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

    /* Animations */
    @keyframes qty-bounce {
        0% { transform: scale(1); }
        50% { transform: scale(1.35); }
        100% { transform: scale(1); }
    }
    .animate-qty-bounce {
        animation: qty-bounce 0.25s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        display: inline-block;
    }

    @keyframes price-pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.08); }
        100% { transform: scale(1); }
    }
    .animate-price-pulse {
        animation: price-pulse 0.3s ease-out;
        display: inline-block;
    }
</style>
@endsection

@section('content')
<main class="mt-32 min-h-screen px-margin-mobile md:px-margin-desktop py-stack-xl max-w-container-max mx-auto bg-white text-[#121212]">
    <!-- Tautan Kembali ke Katalog -->
    <div class="mb-8">
        <a href="{{ route('shop') }}" class="inline-flex items-center gap-2 text-neutral-400 hover:text-[#121212] transition-colors text-[10px] sm:text-xs font-sans font-bold tracking-widest uppercase">
            <span class="material-symbols-outlined text-[16px] sm:text-[18px]">arrow_back</span>
            {{ __trans('Kembali ke Katalog', 'Back to Catalog') }}
        </a>
    </div>

    <header class="mb-stack-lg">
        <h1 class="font-display text-5xl md:text-7xl uppercase italic mb-4">{{ __trans('Keranjang Belanja', 'Your Bag') }}</h1>
        <p class="label-tiny text-neutral-500">{{ __trans('ONGKOS KIRIM DIHITUNG SAAT CHECKOUT', 'SHIPPING CALCULATED AT CHECKOUT') }}</p>
    </header>

    @if ($errors->has('cart_error') || session('cart_error'))
        <div class="mb-8 bg-red-50 border border-red-200 text-red-700 p-4 text-xs font-bold uppercase tracking-wider flex items-center gap-3">
            <span class="material-symbols-outlined text-lg flex-shrink-0">error</span>
            <span>{{ $errors->first('cart_error') ?? session('cart_error') }}</span>
        </div>
    @endif
    
    <div class="grid grid-cols-12 gap-gutter items-start">
        <!-- Cart Items Table -->
        <div class="col-span-12 lg:col-span-8">
            <div class="w-full border-t border-[#E5E7EB]">
                <!-- Table Header -->
                <div class="hidden md:grid grid-cols-12 py-4 border-b border-[#E5E7EB] label-tiny text-neutral-500">
                    <div class="col-span-6">{{ __trans('Produk', 'Product') }}</div>
                    <div class="col-span-3 text-center">{{ __trans('Jumlah', 'Quantity') }}</div>
                    <div class="col-span-3 text-right">{{ __trans('Harga', 'Price') }}</div>
                </div>
                
                <!-- Dynamic Cart Items Container -->
                <div id="cart-items-container">
                    <!-- Dynamic items injected here -->
                </div>
            </div>
            
            <div class="mt-stack-md">
                <label class="label-tiny block mb-2 text-neutral-500 font-semibold">{{ __trans('Permintaan Khusus (opsional)', 'Special Requests (optional)') }}</label>
                <textarea id="order-notes" class="w-full bg-[#FFFFFF] border border-[#E5E7EB] p-4 font-sans focus:ring-1 focus:ring-brand-accent focus:border-brand-accent min-h-[100px] outline-none placeholder:opacity-30 text-sm text-[#121212] resize-none" placeholder="{{ __trans('TAMBAHKAN PERMINTAAN KHUSUS...', 'ADD SPECIAL REQUESTS...') }}"></textarea>
            </div>
        </div>
        
        <!-- Order Summary -->
        <div class="col-span-12 lg:col-span-4 lg:sticky lg:top-28">
            <div class="border border-[#E5E7EB] p-8 bg-brand-cream shadow-sm">
                <h2 class="font-display text-3xl uppercase italic mb-stack-md">{{ __trans('Ringkasan', 'Summary') }}</h2>
                <div class="space-y-4 font-sans border-b border-[#E5E7EB] pb-stack-md mb-stack-md text-sm text-neutral-700">
                    <div class="flex justify-between">
                        <span class="text-neutral-500">Subtotal</span>
                        <span id="cart-subtotal" class="font-semibold text-neutral-800">Rp. 0</span>
                    </div>
                    <div class="flex justify-between text-neutral-400">
                        <span>{{ __trans('Pengiriman', 'Shipping') }}</span>
                        <span>{{ __trans('Dihitung nanti', 'Calculated later') }}</span>
                    </div>
                    <div class="flex justify-between text-neutral-400">
                        <span>{{ __trans('Pajak', 'Tax') }}</span>
                        <span>{{ __trans('Sudah termasuk', 'Included') }}</span>
                    </div>
                </div>
                <div class="flex justify-between font-display text-2xl uppercase mb-stack-lg text-[#121212]">
                    <span>Total</span>
                    <span id="cart-total">Rp. 0</span>
                </div>
                
                <div id="cart-stock-warning-banner" class="hidden mb-4 p-4 bg-red-50 border border-red-200 text-red-700 text-xs font-bold uppercase tracking-wider rounded-lg flex items-center gap-2">
                    <span class="material-symbols-outlined text-lg flex-shrink-0">warning</span>
                    <span>{{ __trans('Harap hapus atau simpan untuk nanti produk yang stoknya habis terlebih dahulu.', 'Please remove or save out-of-stock products before checkout.') }}</span>
                </div>

                <a id="checkout-btn" class="btn-primary-action group flex w-full items-center justify-center gap-2.5 bg-white/90 backdrop-blur-md border border-neutral-300/80 text-[#121212] px-5 py-4 rounded-full text-xs font-bold uppercase tracking-widest shadow-sm transition-all duration-300 hover:bg-[#121212] hover:text-white hover:border-[#121212] hover:shadow-[0_0_30px_rgba(18,18,18,0.45)] hover:scale-[1.01] active:scale-95 cursor-pointer" href="{{ route('checkout') }}">
                    <span class="material-symbols-outlined text-[18px] text-neutral-700 transition-colors duration-300 group-hover:text-white group-hover:scale-110">shopping_bag</span>
                    <span>{{ __trans('Lanjutkan ke Pembayaran', 'Proceed to Checkout') }}</span>
                </a>
                
                <div class="mt-stack-md flex items-center justify-center space-x-2 text-neutral-400">
                    <span class="material-symbols-outlined text-base">verified_user</span>
                    <span class="label-tiny text-[10px]">{{ __trans('Transaksi Aman & Terenkripsi', 'Secure Transaction Encrypted') }}</span>
                </div>
            </div>
            
            <div class="mt-stack-md border border-[#E5E7EB] p-4 bg-brand-cream text-[#121212]">
                <div class="flex items-center space-x-3">
                    <span class="material-symbols-outlined text-xl text-neutral-700 flex-shrink-0" style="font-variation-settings: 'wght' 300;">coffee</span>
                    <span class="label-tiny text-[10px] md:text-[11px] text-neutral-700 leading-normal">{{ __trans('DISANGRAI SETIAP MINGGU. DIKIRIM SEGAR.', 'ROASTED EVERY WEEK. SHIPPED FRESH.') }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Your Items Section (Saved for Later & Buy it Again) -->
    <section class="mt-20 pt-12 border-t border-[#E5E7EB] font-sans">
        <h2 class="font-display text-3xl uppercase italic mb-6 text-[#121212]">{{ __trans('Item Anda', 'Your Items') }}</h2>
        
        <!-- Tabs Header -->
        <div class="flex items-center gap-8 border-b border-[#E5E7EB] mb-8">
            <button onclick="switchYourItemsTab('saved')" id="tab-btn-saved" class="py-3 font-sans text-xs md:text-sm font-bold tracking-wider uppercase border-b-2 border-[#121212] text-[#121212] transition-all flex items-center gap-2 cursor-pointer">
                <span class="material-symbols-outlined text-base">bookmark</span>
                <span>{{ __trans('Disimpan Nanti', 'Saved for later') }}</span>
                <span id="saved-items-count" class="bg-neutral-100 text-neutral-600 text-[10px] px-2 py-0.5 rounded-full font-bold">0</span>
            </button>
            <button onclick="switchYourItemsTab('reorder')" id="tab-btn-reorder" class="py-3 font-sans text-xs md:text-sm font-bold tracking-wider uppercase border-b-2 border-transparent text-neutral-400 hover:text-[#121212] transition-all flex items-center gap-2 cursor-pointer">
                <span class="material-symbols-outlined text-base">autorenew</span>
                <span>{{ __trans('Beli Lagi', 'Buy it again') }}</span>
                <span id="reorder-items-count" class="bg-neutral-100 text-neutral-600 text-[10px] px-2 py-0.5 rounded-full font-bold">0</span>
            </button>
        </div>

        <!-- Tab Content: Saved for Later -->
        <div id="tab-content-saved" class="block">
            <div id="saved-items-container" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Dynamically populated -->
            </div>
        </div>

        <!-- Tab Content: Buy it Again -->
        <div id="tab-content-reorder" class="hidden">
            <div id="reorder-items-container" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Dynamically populated from user order history -->
            </div>
        </div>
    </section>
</main>
@endsection

@section('scripts')
<script>
    window.serverCart = @json($serverCart ?? []);
    window.pastOrderItems = @json($pastOrderItems ?? []);

    function saveCart(cart) {
        localStorage.setItem('cart', JSON.stringify(cart));
        window.serverCart = cart; // Sinkronkan state memori global agar tidak mem-backfill data lama
        updateCartCount();
        syncCartToServer(cart);
        renderCart();
    }

    function formatRupiah(num) {
        return 'Rp. ' + num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    }

    function updatePriceWithPulse(elementId, newText) {
        const el = document.getElementById(elementId);
        if (el) {
            if (el.textContent !== newText) {
                el.textContent = newText;
                el.classList.remove('animate-price-pulse');
                void el.offsetWidth; // Force reflow
                el.classList.add('animate-price-pulse');
            }
        }
    }

    function getSavedItems() {
        return JSON.parse(localStorage.getItem('saved_items')) || [];
    }

    function saveForLater(id, grindSize) {
        let cart = getCart();
        const targetSize = grindSize ? grindSize.toString().trim().toLowerCase() : '';
        let itemIndex = cart.findIndex(i => i.id === parseInt(id) && (i.grind_size ? i.grind_size.toString().trim().toLowerCase() : '') === targetSize);
        
        if (itemIndex !== -1) {
            const item = cart[itemIndex];
            cart.splice(itemIndex, 1);
            saveCart(cart);

            let savedItems = getSavedItems();
            let existingSaved = savedItems.find(i => i.id === item.id && (i.grind_size || 'WHOLE BEAN') === (item.grind_size || 'WHOLE BEAN'));
            if (!existingSaved) {
                savedItems.push(item);
            }
            localStorage.setItem('saved_items', JSON.stringify(savedItems));
            renderYourItems();
        }
    }

    function moveToBag(id, grindSize) {
        let savedItems = getSavedItems();
        const targetSize = grindSize ? grindSize.toString().trim().toLowerCase() : '';
        let itemIndex = savedItems.findIndex(i => i.id === parseInt(id) && (i.grind_size ? i.grind_size.toString().trim().toLowerCase() : '') === targetSize);
        
        if (itemIndex !== -1) {
            const item = savedItems[itemIndex];
            savedItems.splice(itemIndex, 1);
            localStorage.setItem('saved_items', JSON.stringify(savedItems));

            let cart = getCart();
            let existingCartItem = cart.find(i => i.id === item.id && (i.grind_size || 'WHOLE BEAN') === (item.grind_size || 'WHOLE BEAN'));
            if (existingCartItem) {
                existingCartItem.quantity += (item.quantity || 1);
            } else {
                cart.push(item);
            }
            saveCart(cart);
            renderYourItems();
        }
    }

    function removeSavedItem(id, grindSize) {
        let savedItems = getSavedItems();
        const targetSize = grindSize ? grindSize.toString().trim().toLowerCase() : '';
        savedItems = savedItems.filter(i => !(i.id === parseInt(id) && (i.grind_size ? i.grind_size.toString().trim().toLowerCase() : '') === targetSize));
        localStorage.setItem('saved_items', JSON.stringify(savedItems));
        renderYourItems();
    }

    function buyItAgain(itemData) {
        let cart = getCart();
        let existing = cart.find(i => i.id === itemData.id && (i.grind_size || '100gr') === (itemData.grind_size || '100gr'));
        if (existing) {
            existing.quantity += 1;
        } else {
            cart.push({
                id: itemData.id,
                name: itemData.name,
                slug: itemData.slug || '',
                price: itemData.price,
                grind_size: itemData.grind_size || '100gr',
                quantity: 1,
                image: itemData.image
            });
        }
        saveCart(cart);
    }

    function switchYourItemsTab(tabName) {
        const btnSaved = document.getElementById('tab-btn-saved');
        const btnReorder = document.getElementById('tab-btn-reorder');
        const contentSaved = document.getElementById('tab-content-saved');
        const contentReorder = document.getElementById('tab-content-reorder');

        if (!btnSaved || !btnReorder) return;

        if (tabName === 'saved') {
            btnSaved.className = 'py-3 font-sans text-xs md:text-sm font-bold tracking-wider uppercase border-b-2 border-[#121212] text-[#121212] transition-all flex items-center gap-2 cursor-pointer';
            btnReorder.className = 'py-3 font-sans text-xs md:text-sm font-bold tracking-wider uppercase border-b-2 border-transparent text-neutral-400 hover:text-[#121212] transition-all flex items-center gap-2 cursor-pointer';
            if (contentSaved) contentSaved.classList.remove('hidden');
            if (contentReorder) contentReorder.classList.add('hidden');
        } else {
            btnReorder.className = 'py-3 font-sans text-xs md:text-sm font-bold tracking-wider uppercase border-b-2 border-[#121212] text-[#121212] transition-all flex items-center gap-2 cursor-pointer';
            btnSaved.className = 'py-3 font-sans text-xs md:text-sm font-bold tracking-wider uppercase border-b-2 border-transparent text-neutral-400 hover:text-[#121212] transition-all flex items-center gap-2 cursor-pointer';
            if (contentReorder) contentReorder.classList.remove('hidden');
            if (contentSaved) contentSaved.classList.add('hidden');
        }
    }

    function renderYourItems() {
        const savedItems = getSavedItems();
        const savedContainer = document.getElementById('saved-items-container');
        const savedCountEl = document.getElementById('saved-items-count');

        if (savedCountEl) savedCountEl.textContent = savedItems.length;

        if (savedContainer) {
            if (savedItems.length === 0) {
                const noSavedText = AppLocale === 'en' ? 'No items saved for later.' : 'Belum ada produk yang disimpan untuk nanti.';
                savedContainer.innerHTML = `
                    <div class="col-span-full py-10 border border-dashed border-[#E5E7EB] text-center bg-neutral-50/50">
                        <span class="material-symbols-outlined text-neutral-300 text-4xl mb-2">bookmark_border</span>
                        <p class="text-xs text-neutral-400 font-sans">${noSavedText}</p>
                    </div>
                `;
            } else {
                let html = '';
                savedItems.forEach(item => {
                    const productUrl = item.slug ? `/product/${item.slug}` : `{{ route('shop') }}`;
                    const moveBagLabel = AppLocale === 'en' ? 'Move to Bag' : 'Pindahkan ke Keranjang';
                    const removeLabel = AppLocale === 'en' ? 'Remove' : 'Hapus';
                    const displaySize = item.grind_size ? formatSizeJS(item.grind_size) : 'WHOLE BEAN';

                    html += `
                        <div class="border border-[#E5E7EB] p-5 bg-white flex flex-col justify-between hover:border-[#121212] transition-colors shadow-sm">
                            <div class="flex items-center gap-4 mb-4">
                                <a href="${productUrl}" class="w-16 h-20 bg-white border border-[#E5E7EB] flex-shrink-0 flex items-center justify-center p-1">
                                    <img src="${item.image}" alt="${item.name}" class="w-full h-full object-contain">
                                </a>
                                <div class="min-w-0">
                                    <a href="${productUrl}" class="font-display text-base font-bold uppercase italic text-[#121212] truncate block hover:text-brand-accent transition-colors">
                                        ${item.name}
                                    </a>
                                    <p class="label-tiny text-[9px] text-neutral-400 mt-0.5">${displaySize}</p>
                                    <p class="font-sans font-bold text-sm text-neutral-800 mt-1">${formatRupiah(item.price)}</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-2 pt-3 border-t border-[#E5E7EB]">
                                <button onclick="moveToBag(${item.id}, '${item.grind_size || 'WHOLE BEAN'}')" class="flex-1 bg-[#121212] text-white hover:bg-neutral-800 text-[10px] font-bold uppercase tracking-wider py-2.5 px-3 transition-colors flex items-center justify-center gap-1.5 cursor-pointer">
                                    <span class="material-symbols-outlined text-sm">shopping_bag</span>
                                    <span>${moveBagLabel}</span>
                                </button>
                                <button onclick="removeSavedItem(${item.id}, '${item.grind_size || 'WHOLE BEAN'}')" class="text-red-500 hover:text-red-700 p-2 transition-colors cursor-pointer" title="${removeLabel}">
                                    <span class="material-symbols-outlined text-lg">delete</span>
                                </button>
                            </div>
                        </div>
                    `;
                });
                savedContainer.innerHTML = html;
            }
        }

        const reorderContainer = document.getElementById('reorder-items-container');
        const reorderCountEl = document.getElementById('reorder-items-count');
        const pastOrderItems = window.pastOrderItems || [];

        if (reorderCountEl) reorderCountEl.textContent = pastOrderItems.length;

        if (reorderContainer) {
            if (pastOrderItems.length === 0) {
                const noOrdersText = AppLocale === 'en' ? 'No past order items found.' : 'Belum ada produk dari riwayat pesanan sebelumnya.';
                reorderContainer.innerHTML = `
                    <div class="col-span-full py-10 border border-dashed border-[#E5E7EB] text-center bg-neutral-50/50">
                        <span class="material-symbols-outlined text-neutral-300 text-4xl mb-2">history</span>
                        <p class="text-xs text-neutral-400 font-sans">${noOrdersText}</p>
                    </div>
                `;
            } else {
                let html = '';
                pastOrderItems.forEach(item => {
                    const productUrl = item.slug ? `/product/${item.slug}` : `{{ route('shop') }}`;
                    const buyAgainLabel = AppLocale === 'en' ? 'Buy It Again' : 'Beli Lagi';
                    const displaySize = item.grind_size ? formatSizeJS(item.grind_size) : 'WHOLE BEAN';
                    const safeJson = JSON.stringify(item).replace(/'/g, "&apos;");

                    html += `
                        <div class="border border-[#E5E7EB] p-5 bg-white flex flex-col justify-between hover:border-[#121212] transition-colors shadow-sm">
                            <div class="flex items-center gap-4 mb-4">
                                <a href="${productUrl}" class="w-16 h-20 bg-white border border-[#E5E7EB] flex-shrink-0 flex items-center justify-center p-1">
                                    <img src="${item.image}" alt="${item.name}" class="w-full h-full object-contain">
                                </a>
                                <div class="min-w-0">
                                    <a href="${productUrl}" class="font-display text-base font-bold uppercase italic text-[#121212] truncate block hover:text-brand-accent transition-colors">
                                        ${item.name}
                                    </a>
                                    <p class="label-tiny text-[9px] text-neutral-400 mt-0.5">${displaySize}</p>
                                    <p class="font-sans font-bold text-sm text-neutral-800 mt-1">${formatRupiah(item.price)}</p>
                                </div>
                            </div>
                            <button onclick='buyItAgain(${safeJson})' class="w-full bg-white border border-[#121212] text-[#121212] hover:bg-[#121212] hover:text-white text-[10px] font-bold uppercase tracking-wider py-2.5 px-3 transition-all flex items-center justify-center gap-1.5 cursor-pointer">
                                <span class="material-symbols-outlined text-sm">refresh</span>
                                <span>${buyAgainLabel}</span>
                            </button>
                        </div>
                    `;
                });
                reorderContainer.innerHTML = html;
            }
        }
    }

    function renderCart() {
        const cart = getCart();
        const container = document.getElementById('cart-items-container');
        const checkoutBtn = document.getElementById('checkout-btn');
        const warningBanner = document.getElementById('cart-stock-warning-banner');
        
        if (!container) return;

        if (cart.length === 0) {
            const emptyBagText = AppLocale === 'en' ? 'Your bag is empty.' : 'Keranjang belanja Anda kosong.';
            const exploreText = AppLocale === 'en' ? 'Explore Beans' : 'Cari Biji Kopi';
            container.innerHTML = `
                <div class="py-16 text-center">
                    <p class="font-sans text-neutral-500 mb-8 text-lg">${emptyBagText}</p>
                    <a href="{{ route('shop') }}" class="group inline-flex items-center justify-center gap-2 bg-white/90 backdrop-blur-md border border-neutral-300/80 text-[#121212] px-8 py-4 rounded-full text-xs font-bold uppercase tracking-widest shadow-sm transition-all duration-300 hover:bg-[#121212] hover:text-white hover:border-[#121212] hover:shadow-[0_0_25px_rgba(18,18,18,0.45)] hover:scale-105 active:scale-95 cursor-pointer">${exploreText}</a>
                </div>
            `;
            if (checkoutBtn) {
                checkoutBtn.classList.add('pointer-events-none', 'opacity-30');
            }
            if (warningBanner) {
                warningBanner.classList.add('hidden');
            }
            document.getElementById('cart-subtotal').textContent = formatRupiah(0);
            document.getElementById('cart-total').textContent = formatRupiah(0);
            
            if (typeof updateCartCount === 'function') {
                updateCartCount();
            }
            renderYourItems();
            return;
        }

        // Map server cart stock info
        const serverCartMap = {};
        (window.serverCart || []).forEach(sItem => {
            serverCartMap[sItem.id] = sItem;
        });

        let html = '';
        let subtotal = 0;
        let hasInvalidStock = false;

        cart.forEach(item => {
            const serverItem = serverCartMap[item.id];
            const currentStock = serverItem ? serverItem.stock : (item.stock !== undefined ? item.stock : 99);
            const currentStatus = serverItem ? serverItem.status : (item.status || 'AVAILABLE');

            const isSoldOut = currentStatus === 'SOLD OUT' || currentStock <= 0;
            const isOverStock = !isSoldOut && item.quantity > currentStock;

            if (isSoldOut || isOverStock) {
                hasInvalidStock = true;
            }

            const itemTotal = item.price * item.quantity;
            subtotal += itemTotal;
            const rawSize = item.grind_size ? item.grind_size : 'WHOLE BEAN';
            const displaySize = item.grind_size ? formatSizeJS(item.grind_size) : 'WHOLE BEAN';
            const sizeKey = rawSize.replace(/\s+/g, '-');
            const removeLabel = AppLocale === 'en' ? 'Remove' : 'Hapus';
            const saveLaterLabel = AppLocale === 'en' ? 'Save for later' : 'Simpan nanti';
            
            const itemSlug = item.slug || (item.name ? item.name.toLowerCase().trim().replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '') : '');
            const productUrl = itemSlug ? `/product/${itemSlug}` : `{{ route('shop') }}`;
            const viewProductLabel = AppLocale === 'en' ? 'View Product' : 'Lihat Produk';

            let stockBadge = '';
            if (isSoldOut) {
                stockBadge = `
                    <span class="inline-flex items-center gap-1 bg-red-100 border border-red-200 text-red-700 text-[9px] font-bold px-2 py-0.5 uppercase tracking-wider ml-2">
                        <span class="material-symbols-outlined text-[12px]">error</span>
                        ${AppLocale === 'en' ? 'OUT OF STOCK' : 'STOK HABIS'}
                    </span>
                `;
            } else if (isOverStock) {
                stockBadge = `
                    <span class="inline-flex items-center gap-1 bg-amber-100 border border-amber-200 text-amber-800 text-[9px] font-bold px-2 py-0.5 uppercase tracking-wider ml-2">
                        <span class="material-symbols-outlined text-[12px]">warning</span>
                        ${AppLocale === 'en' ? `MAX STOCK: ${currentStock}` : `SISA STOK: ${currentStock}`}
                    </span>
                `;
            }

            html += `
                <div id="cart-row-${item.id}-${sizeKey}" class="grid grid-cols-12 py-6 border-b border-[#E5E7EB] items-center ${isSoldOut ? 'bg-red-50/40' : 'hover:bg-brand-cream'} transition-colors duration-75">
                    <div class="col-span-12 md:col-span-6 flex items-center space-x-6 mb-4 md:mb-0">
                        <a href="${productUrl}" class="w-24 h-32 bg-white border border-[#E5E7EB] overflow-hidden flex-shrink-0 flex items-center justify-center p-2 group hover:border-[#121212] transition-colors relative">
                            <img class="w-full h-full object-contain group-hover:scale-105 transition-transform duration-300 ${isSoldOut ? 'opacity-40 grayscale' : ''}" src="${item.image}" alt="${item.name}">
                            ${isSoldOut ? `<span class="absolute inset-0 flex items-center justify-center bg-black/60 text-white text-[9px] font-bold uppercase tracking-wider text-center p-1">SOLD OUT</span>` : ''}
                        </a>
                        <div>
                            <div class="flex items-center flex-wrap gap-1">
                                <a href="${productUrl}" class="font-display text-xl uppercase italic text-[#121212] hover:text-brand-accent transition-colors">
                                    ${item.name}
                                </a>
                                ${stockBadge}
                            </div>
                            <p class="label-tiny text-[10px] mt-1 text-neutral-400">${displaySize}</p>
                            ${isSoldOut ? `<p class="text-xs text-red-600 font-bold mt-1">${AppLocale === 'en' ? 'Product is out of stock. Please remove or save for later.' : 'Produk ini sedang habis. Harap hapus atau simpan untuk nanti.'}</p>` : ''}
                            ${isOverStock ? `<p class="text-xs text-amber-700 font-bold mt-1">${AppLocale === 'en' ? `Requested quantity (${item.quantity}) exceeds available stock (${currentStock}).` : `Jumlah dipesan (${item.quantity}) melebihi sisa stok (${currentStock}).`}</p>` : ''}
                            <div class="flex flex-wrap items-center gap-4 mt-3">
                                <a href="${productUrl}" class="label-tiny text-[10px] text-neutral-500 hover:text-[#121212] font-semibold transition-colors">
                                    ${viewProductLabel}
                                </a>
                                <button onclick="saveForLater(${item.id}, '${rawSize}')" class="flex items-center gap-1 text-neutral-500 hover:text-[#121212] transition-colors duration-150 cursor-pointer" title="${saveLaterLabel}">
                                    <span class="material-symbols-outlined text-[16px]" style="font-variation-settings: 'wght' 400;">bookmark</span>
                                    <span class="label-tiny text-[10px] tracking-wider font-semibold">${saveLaterLabel}</span>
                                </button>
                                <button onclick="animateRemoveItem(this, ${item.id}, '${rawSize}')" class="flex items-center gap-1.5 text-red-600 hover:text-red-800 transition-colors duration-150 cursor-pointer" title="${removeLabel}">
                                    <span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'wght' 300;">delete</span>
                                    <span class="label-tiny text-[10px] tracking-wider font-semibold">${removeLabel}</span>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="col-span-6 md:col-span-3 flex justify-start md:justify-center">
                        <div class="flex border border-[#E5E7EB] h-10 w-28 bg-[#FFFFFF] text-[#121212]">
                            <button class="flex-1 hover:bg-brand-accent hover:text-white transition-colors font-bold cursor-pointer" onclick="changeQuantity(${item.id}, '${rawSize}', -1)">-</button>
                            <span id="qty-${item.id}-${sizeKey}" class="w-8 flex items-center justify-center font-sans text-sm font-semibold">${item.quantity}</span>
                            <button class="flex-1 hover:bg-brand-accent hover:text-white transition-colors font-bold cursor-pointer ${isSoldOut || (item.quantity >= currentStock) ? 'opacity-30 pointer-events-none' : ''}" onclick="changeQuantity(${item.id}, '${rawSize}', 1)">+</button>
                        </div>
                    </div>
                    <div class="col-span-6 md:col-span-3 text-right">
                        <span id="total-${item.id}-${sizeKey}" class="font-sans font-semibold text-neutral-800">${formatRupiah(itemTotal)}</span>
                    </div>
                </div>
            `;
        });

        container.innerHTML = html;
        updatePriceWithPulse('cart-subtotal', formatRupiah(subtotal));
        updatePriceWithPulse('cart-total', formatRupiah(subtotal));

        if (hasInvalidStock) {
            if (checkoutBtn) {
                checkoutBtn.classList.add('pointer-events-none', 'opacity-30');
            }
            if (warningBanner) {
                warningBanner.classList.remove('hidden');
            }
        } else {
            if (checkoutBtn) {
                checkoutBtn.classList.remove('pointer-events-none', 'opacity-30');
            }
            if (warningBanner) {
                warningBanner.classList.add('hidden');
            }
        }

        if (typeof updateCartCount === 'function') {
            updateCartCount();
        }
        renderYourItems();
    }

    function changeQuantity(id, grindSize, change) {
        let cart = getCart();
        let item = cart.find(item => item.id === id && item.grind_size === grindSize);
        if (item) {
            if (item.quantity === 1 && change === -1) {
                return;
            }
            item.quantity += change;
            
            localStorage.setItem('cart', JSON.stringify(cart));
            window.serverCart = cart;
            updateCartCount();
            syncCartToServer(cart);

            const sizeKey = grindSize.replace(/\s+/g, '-');
            const qtySpan = document.getElementById(`qty-${id}-${sizeKey}`);
            const totalSpan = document.getElementById(`total-${id}-${sizeKey}`);
            
            if (qtySpan) {
                qtySpan.textContent = item.quantity;
                qtySpan.classList.remove('animate-qty-bounce');
                void qtySpan.offsetWidth;
                qtySpan.classList.add('animate-qty-bounce');
            }

            if (totalSpan) {
                const itemTotal = item.price * item.quantity;
                updatePriceWithPulse(`total-${id}-${sizeKey}`, formatRupiah(itemTotal));
            }

            let subtotal = cart.reduce((sum, i) => sum + (i.price * i.quantity), 0);
            updatePriceWithPulse('cart-subtotal', formatRupiah(subtotal));
            updatePriceWithPulse('cart-total', formatRupiah(subtotal));
        }
    }

    function animateRemoveItem(button, id, grindSize) {
        const sizeKey = grindSize ? grindSize.toString().replace(/\s+/g, '-') : '';
        const row = document.getElementById(`cart-row-${id}-${sizeKey}`) || button.closest('.grid.grid-cols-12');
        if (row) {
            row.style.transition = 'all 400ms cubic-bezier(0.4, 0, 0.2, 1)';
            row.style.transform = 'translateX(50px)';
            row.style.opacity = '0';
            
            const height = row.offsetHeight;
            row.style.height = height + 'px';
            
            setTimeout(() => {
                row.style.height = '0px';
                row.style.paddingTop = '0px';
                row.style.paddingBottom = '0px';
                row.style.borderBottomWidth = '0px';
                row.style.marginTop = '0px';
                row.style.marginBottom = '0px';
                row.style.overflow = 'hidden';
            }, 100);

            setTimeout(() => {
                removeItem(id, grindSize);
            }, 500);
        } else {
            removeItem(id, grindSize);
        }
    }

    function removeItem(id, grindSize) {
        let cart = getCart();
        const targetSize = grindSize ? grindSize.toString().trim().toLowerCase() : '';
        cart = cart.filter(item => {
            const itemSize = item.grind_size ? item.grind_size.toString().trim().toLowerCase() : '';
            return !(item.id === parseInt(id) && itemSize === targetSize);
        });
        saveCart(cart);
    }

    document.addEventListener('DOMContentLoaded', () => {
        const notesArea = document.getElementById('order-notes');
        if (notesArea) {
            notesArea.value = localStorage.getItem('order_notes') || '';
            
            notesArea.addEventListener('input', function() {
                localStorage.setItem('order_notes', notesArea.value);
            });
        }
        
        renderCart();
        renderYourItems();
    });

    // ── Smart Cart Stock Polling (10s + Page Visibility API) ──
    let cartPollInterval = null;

    function pollCartStock() {
        if (document.hidden) return;

        const cart = getCart();
        if (!cart || cart.length === 0) return;

        const productIds = cart.map(i => i.id).filter((v, i, a) => a.indexOf(v) === i);

        fetch('{{ route('cart.check_stock') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ product_ids: productIds })
        })
        .then(res => res.json())
        .then(data => {
            if (data && Array.isArray(data.stocks)) {
                window.serverCart = data.stocks;
                renderCart();
            }
        })
        .catch(() => {});
    }

    function startCartStockPolling() {
        if (!cartPollInterval) {
            cartPollInterval = setInterval(pollCartStock, 10000);
        }
    }

    function stopCartStockPolling() {
        if (cartPollInterval) {
            clearInterval(cartPollInterval);
            cartPollInterval = null;
        }
    }

    document.addEventListener('visibilitychange', () => {
        if (document.hidden) {
            stopCartStockPolling();
        } else {
            pollCartStock();
            startCartStockPolling();
        }
    });

    startCartStockPolling();
</script>
@endsection
