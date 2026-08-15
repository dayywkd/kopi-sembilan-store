

<?php $__env->startSection('title', 'Checkout | Toko Kopi Sembilan'); ?>

<?php $__env->startSection('styles'); ?>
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
    input[type="text"], input[type="email"], select, textarea {
        background: transparent !important;
        border: 1px solid #d1d5db !important;
        color: #121212 !important;
        border-radius: 0px !important;
    }
    input[type="text"]:focus, input[type="email"]:focus, select:focus, textarea:focus {
        outline: none !important;
        box-shadow: none !important;
        border-color: #121212 !important;
    }
    /* Style for dropdown options to make sure text is readable in select */
    select option {
        background-color: #ffffff !important;
        color: #121212 !important;
    }
    /* Reset and force immediate style changes on radio cards without transitions or repaint glitches */
    input[type="radio"] + div {
        background-color: #ffffff !important;
        color: #121212 !important;
        border-color: #e5e7eb !important;
        transition: none !important;
    }
    input[type="radio"] + div * {
        color: #121212 !important;
        transition: none !important;
    }

    input[type="radio"]:checked + div {
        background-color: #121212 !important;
        color: #ffffff !important;
        border-color: transparent !important;
        transition: none !important;
    }
    input[type="radio"]:checked + div * {
        color: #ffffff !important;
        transition: none !important;
    }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<main class="mt-32 min-h-screen px-margin-mobile md:px-margin-desktop py-stack-xl max-w-container-max mx-auto">
    <div class="grid grid-cols-12 gap-gutter items-start">
        <!-- Left Side: Shipping & Payment -->
        <div class="col-span-12 lg:col-span-8">
            <div class="mb-stack-lg border-b border-[#E5E7EB] pb-6">
                <h1 class="font-display text-5xl md:text-7xl uppercase italic mb-2 text-[#121212]">Checkout</h1>
                <p class="label-tiny text-neutral-500 font-semibold"><?php echo e(__trans('Isi data pengiriman dan pilih metode pembayaran.', 'Fill in your shipping details and choose a payment method.')); ?></p>
            </div>
            
            <!-- Tampilkan error umum jika ada -->
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($errors->has('error')): ?>
                <div class="bg-red-900/40 border border-red-500 text-red-200 px-6 py-4 mb-8 text-sm uppercase tracking-wide">
                    <?php echo e($errors->first('error')); ?>

                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <form id="checkout-form" action="<?php echo e(route('order.process')); ?>" method="POST" class="space-y-12">
                <?php echo csrf_field(); ?>
                
                <!-- Hidden inputs untuk mentransfer data client-side ke server -->
                <input type="hidden" name="cart_data" id="cart-data-input">
                <input type="hidden" name="order_notes" id="order-notes-input">

                <!-- Section 1: Shipping Details -->
                <section class="space-y-6">
                    <div class="border-b border-[#E5E7EB] pb-2 flex items-center justify-between text-[#121212]">
                        <h2 class="label-tiny text-neutral-500 font-semibold">01 / <?php echo e(__trans('Rincian Pengiriman', 'Shipping Details')); ?></h2>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->guard()->check()): ?>
                            <?php
                                $names = explode(' ', auth()->user()->name, 2);
                                $firstName = $names[0] ?? '';
                                $lastName = $names[1] ?? 'Customer';
                            ?>
                            <input type="hidden" name="first_name" id="first-name" value="<?php echo e($firstName); ?>">
                            <input type="hidden" name="last_name" id="last-name" value="<?php echo e($lastName); ?>">
                            <input type="hidden" name="email" id="email" value="<?php echo e(auth()->user()->email); ?>">
                        <?php else: ?>
                            <!-- Guest Choice Banner -->
                            <div class="col-span-full bg-brand-cream border border-neutral-200 p-6 mb-2 flex flex-col md:flex-row md:items-center justify-between gap-4 font-sans text-[#121212]">
                                <div>
                                    <h4 class="font-display text-sm uppercase italic font-bold"><?php echo e(__trans('Checkout sebagai Tamu', 'Checkout as Guest')); ?></h4>
                                    <p class="text-xs text-neutral-500 mt-1"><?php echo e(__trans('Anda bisa order langsung tanpa akun, atau login untuk alamat terisi otomatis.', 'You can order without an account, or log in to have your address filled automatically.')); ?></p>
                                </div>
                                <a href="<?php echo e(route('login')); ?>?redirect=<?php echo e(urlencode(route('checkout'))); ?>" class="px-5 py-2.5 bg-[#121212] text-white font-semibold text-xs uppercase tracking-wider hover:bg-brand-accent hover:border-brand-accent hover:text-white border border-transparent transition-all text-center duration-300">
                                    <?php echo e(__trans('Masuk Log / Login', 'Log In / Sign In')); ?>

                                </a>
                            </div>

                            <!-- Visible Name & Email Inputs for Guests -->
                            <div class="flex flex-col gap-2">
                                <label class="label-tiny text-[10px] opacity-60"><?php echo e(__trans('Nama Depan', 'First Name')); ?></label>
                                <input id="first-name" name="first_name" value="<?php echo e(old('first_name')); ?>" class="w-full py-3 px-4 outline-none text-sm placeholder:opacity-20" placeholder="ENTER FIRST NAME" required type="text">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['first_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <span class="text-xs text-red-500 uppercase tracking-widest"><?php echo e($message); ?></span>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                            
                            <div class="flex flex-col gap-2">
                                <label class="label-tiny text-[10px] opacity-60"><?php echo e(__trans('Nama Belakang', 'Last Name')); ?></label>
                                <input id="last-name" name="last_name" value="<?php echo e(old('last_name')); ?>" class="w-full py-3 px-4 outline-none text-sm placeholder:opacity-20" placeholder="ENTER LAST NAME" required type="text">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['last_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <span class="text-xs text-red-500 uppercase tracking-widest"><?php echo e($message); ?></span>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>

                            <div class="col-span-full flex flex-col gap-2">
                                <label class="label-tiny text-[10px] opacity-60"><?php echo e(__trans('Alamat Email', 'Email Address')); ?></label>
                                <input id="email" name="email" value="<?php echo e(old('email')); ?>" class="w-full py-3 px-4 outline-none text-sm placeholder:opacity-20" placeholder="EMAIL@DOMAIN.COM" required type="email">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <span class="text-xs text-red-500 uppercase tracking-widest"><?php echo e($message); ?></span>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        
                        <div class="col-span-full flex flex-col gap-2">
                            <label class="label-tiny text-[10px] opacity-60"><?php echo e(__trans('Nomor HP / Telepon', 'Phone Number')); ?></label>
                            <input id="phone" name="phone" value="<?php echo e(old('phone') ?? (auth()->check() ? auth()->user()->phone : '')); ?>" class="w-full py-3 px-4 outline-none text-sm placeholder:opacity-40 font-sans border border-neutral-300 transition-colors focus:border-[#121212]" placeholder="08XXXXXXXXXX" required type="text">
                            <span id="phone-error-msg" class="hidden text-xs text-red-600 font-sans font-semibold mt-1"></span>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <span class="text-xs text-red-500 uppercase tracking-widest mt-1"><?php echo e($message); ?></span>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>

                        <!-- Delivery Method Selector -->
                        <div class="col-span-full flex flex-col gap-3 mb-4">
                            <label class="label-tiny text-[10px] text-neutral-500 font-semibold"><?php echo e(__trans('Metode Penerimaan', 'Delivery Method')); ?></label>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <label class="cursor-pointer relative">
                                    <input class="sr-only peer" name="delivery_method" type="radio" value="shipping" checked onchange="toggleDeliveryMethod('shipping')">
                                    <div class="border border-neutral-300 p-5 flex flex-col gap-1 peer-checked:bg-[#121212] peer-checked:text-white peer-checked:border-transparent">
                                        <div class="flex justify-between items-start">
                                            <span class="label-tiny font-bold text-xs"><?php echo e(__trans('Kirim via Kurir', 'Ship via Courier')); ?></span>
                                            <span class="material-symbols-outlined text-[20px]">local_shipping</span>
                                        </div>
                                        <p class="text-[10px] opacity-70"><?php echo e(__trans('Pengiriman JNE / J&T ke alamat Anda', 'Regular JNE / J&T delivery to your address')); ?></p>
                                    </div>
                                </label>
                                <label class="cursor-pointer relative">
                                    <input class="sr-only peer" name="delivery_method" type="radio" value="pickup" onchange="toggleDeliveryMethod('pickup')">
                                    <div class="border border-neutral-300 p-5 flex flex-col gap-1 peer-checked:bg-[#121212] peer-checked:text-white peer-checked:border-transparent">
                                        <div class="flex justify-between items-start">
                                            <span class="label-tiny font-bold text-xs"><?php echo e(__trans('Ambil di Toko (Local Pickup)', 'Store Pickup (Local Pickup)')); ?></span>
                                            <span class="material-symbols-outlined text-[20px]">store</span>
                                        </div>
                                        <p class="text-[10px] opacity-70"><?php echo e(__trans('Ambil langsung di Roastery (Tuban, Jawa Timur)', 'Pick up at Roastery (Tuban, East Java)')); ?></p>
                                    </div>
                                </label>
                            </div>

                            <!-- International Shipping Notice Banner -->
                            <div class="mt-2 bg-brand-cream/80 border border-neutral-200 p-4 font-sans text-[#121212] text-xs flex items-start gap-3">
                                <span class="material-symbols-outlined text-neutral-600 text-lg flex-shrink-0 mt-0.5">language</span>
                                <div class="leading-relaxed text-[11px] text-neutral-600">
                                    <span class="font-bold uppercase tracking-wider text-[10px] text-neutral-500 block mb-0.5"><?php echo e(__trans('Pengiriman Luar Negeri / International Shipping', 'International Shipping')); ?></span>
                                    <span><?php echo e(__trans('Pengiriman website hanya untuk Indonesia. Pesan dari luar negeri? ', 'Website checkout is only for Indonesia. Ordering from overseas? ')); ?></span>
                                    <a href="https://wa.me/628132869806?text=Halo%20Toko%20Kopi%20Sembilan%2C%20saya%20berada%20di%20luar%20negeri%20dan%20ingin%20berdiskusi%20mengenai%20pemesanan%20kopi..." target="_blank" rel="noopener noreferrer" class="text-[#121212] underline hover:text-brand-accent transition-colors">
                                        <?php echo e(__trans('Hubungi admin via WhatsApp.', 'Contact admin via WhatsApp.')); ?>

                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Autofill Current Location Banner (Courier Delivery Only) -->
                        <div id="autofill-location-banner" class="col-span-full mb-2 bg-[#E6F8FF] border border-[#B3EEFF] text-[#0A5666] p-4 rounded-xl flex items-center justify-between gap-4 font-sans shadow-sm transition-all duration-300">
                            <div class="flex items-center gap-3">
                                <span class="material-symbols-outlined text-[#0284C7] text-2xl flex-shrink-0">my_location</span>
                                <span class="text-xs font-semibold tracking-wide text-[#0369A1]">
                                    <?php echo e(__trans('Isi alamat pengiriman dari lokasi Anda sekarang.', 'Fill your shipping address from your current location.')); ?>

                                </span>
                            </div>
                            <button type="button" onclick="autofillCurrentLocation()" id="autofill-btn" class="flex-shrink-0 bg-white border border-[#0284C7] text-[#0284C7] hover:bg-[#0284C7] hover:text-white font-bold text-xs px-4 py-2 rounded-full transition-all duration-200 shadow-sm active:scale-95 flex items-center gap-1.5 cursor-pointer">
                                <span class="material-symbols-outlined text-base">near_me</span>
                                <span>Autofill</span>
                            </button>
                        </div>

                        <!-- Address field container -->
                        <div id="address-field-container" class="col-span-full flex flex-col gap-2">
                            <label class="label-tiny text-[10px] opacity-60"><?php echo e(__trans('Alamat Pengiriman', 'Shipping Address')); ?></label>
                            <textarea id="address" name="address" class="w-full py-3 px-4 outline-none text-sm placeholder:opacity-20 resize-none min-h-[80px]" placeholder="STREET, BUILDING, UNIT" required><?php echo e(old('address') ?? (auth()->check() ? auth()->user()->address : '')); ?></textarea>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['address'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <span class="text-xs text-red-500 uppercase tracking-widest"><?php echo e($message); ?></span>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                        
                        <!-- Area search field container -->
                        <div id="area-search-field-container" class="col-span-full flex flex-col gap-2 relative text-[#121212]">
                            <label class="label-tiny text-[10px] text-neutral-500 font-semibold"><?php echo e(__trans('Cari Wilayah (Kecamatan, Kota, atau Kode Pos)', 'Search Region (District, City, or Postal Code)')); ?></label>
                            <input id="area-search" type="text" class="w-full py-3 px-4 outline-none text-sm placeholder:opacity-40 bg-[#FFFFFF] border border-[#E5E7EB] text-[#121212] focus:border-brand-accent transition-all font-sans" placeholder="Ketik minimal 3 karakter untuk mencari wilayah..." autocomplete="off" value="<?php echo e(old('biteship_area_name') ?? (auth()->check() ? auth()->user()->biteship_area_name : '')); ?>" required>
                            <div id="area-suggestions" class="absolute left-0 right-0 top-[100%] z-50 bg-[#FFFFFF] border border-[#E5E7EB] divide-y divide-[#E5E7EB] max-h-60 overflow-y-auto hidden shadow-lg">
                                <!-- suggestions populated dynamically -->
                            </div>
                            <input type="hidden" name="biteship_area_id" id="biteship-area-id" value="<?php echo e(old('biteship_area_id') ?? (auth()->check() ? auth()->user()->biteship_area_id : '')); ?>">
                            <input type="hidden" name="biteship_area_name" id="biteship-area-name" value="<?php echo e(old('biteship_area_name') ?? (auth()->check() ? auth()->user()->biteship_area_name : '')); ?>">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['biteship_area_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <span class="text-xs text-red-500 uppercase tracking-widest"><?php echo e($message); ?></span>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>

                        <!-- Hidden inputs for city and postal code, populated automatically by Biteship area selection -->
                        <input id="city" name="city" value="<?php echo e(old('city') ?? (auth()->check() ? auth()->user()->city : '')); ?>" type="hidden">
                        <input id="postal-code" name="postal_code" value="<?php echo e(old('postal_code') ?? (auth()->check() ? auth()->user()->postal_code : '')); ?>" type="hidden">

                        <!-- Hidden input for courier (selected courier code) -->
                        <input type="hidden" name="courier" id="courier" value="<?php echo e(old('courier')); ?>">

                         <div class="col-span-full flex flex-col gap-3 text-[#121212]" id="shipping-service-container" style="display: none;">
                            <label class="label-tiny text-[10px] text-neutral-500 font-semibold"><?php echo e(__trans('Pilih Layanan Pengiriman', 'Select Shipping Option')); ?></label>
                            <div id="shipping-service-options">
                                <div class="relative w-full" id="shipping_rate_select_wrapper" style="display: none;">
                                    <select id="shipping_rate_select" onchange="handleSelectShippingRate(this.value)"
                                            class="w-full py-3.5 px-4 pr-10 outline-none text-sm bg-white border border-[#E5E7EB] text-[#121212] focus:border-brand-accent transition-all font-sans appearance-none cursor-pointer">
                                        <!-- options populated dynamically -->
                                    </select>
                                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-[#121212]/60">
                                        <span class="material-symbols-outlined text-[20px]">keyboard_arrow_down</span>
                                    </div>
                                </div>
                                <div id="shipping-service-status"></div>
                            </div>
                            <input type="hidden" name="shipping_service" id="shipping_service" value="<?php echo e(old('shipping_service')); ?>">
                            <input type="hidden" name="shipping_cost" id="shipping_cost" value="<?php echo e(old('shipping_cost')); ?>">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['shipping_service'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <span class="text-xs text-red-500 uppercase tracking-widest"><?php echo e($message); ?></span>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['shipping_cost'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <span class="text-xs text-red-500 uppercase tracking-widest"><?php echo e($message); ?></span>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    </div>
                </section>

                <!-- Section 2: Promo Code -->
                <section class="space-y-4">
                    <div class="border-b border-neutral-200 pb-2">
                        <h2 class="label-tiny opacity-60">02 / <?php echo e(__trans('Kode Promo', 'Promo Code')); ?></h2>
                    </div>
                    <div class="flex flex-col gap-2">
                        <label class="label-tiny text-[10px] opacity-60"><?php echo e(__trans('Kode Promo / Kupon', 'Promo / Coupon Code')); ?></label>
                        <input id="coupon-code" name="coupon_code" value="<?php echo e(old('coupon_code')); ?>" class="w-full py-3 px-4 outline-none text-sm placeholder:opacity-30 uppercase" placeholder="CONTOH: KOPI9HEMAT" type="text">
                        <p id="coupon-feedback" class="text-[10px] text-neutral-400 uppercase tracking-wider"><?php echo e(__trans('Diskon diverifikasi ulang di server saat pesanan dibuat.', 'Discount re-verified on server during order creation.')); ?></p>
                    </div>
                </section>

                <!-- Section 3: Payment Method -->
                <section class="space-y-6">
                    <div class="border-b border-neutral-200 pb-2">
                        <h2 class="label-tiny opacity-60">03 / <?php echo e(__trans('Metode Pembayaran', 'Payment Method')); ?></h2>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-[#121212]">
                        <label class="cursor-pointer relative">
                            <input class="sr-only peer" name="payment" type="radio" value="QRIS" <?php echo e(old('payment', 'QRIS') === 'QRIS' ? 'checked' : ''); ?>>
                            <div class="border border-neutral-300 p-6 flex flex-col gap-2 h-full peer-checked:bg-[#121212] peer-checked:text-white peer-checked:border-transparent transition-colors">
                                <div class="flex justify-between items-start">
                                    <span class="label-tiny font-bold">QRIS</span>
                                    <span class="material-symbols-outlined text-[20px]">qr_code_2</span>
                                </div>
                                <p class="text-[11px] opacity-70 mt-auto"><?php echo e(__trans('Pembayaran melalui QRIS Toko Kopi Sembilan', 'Payment via QRIS of Toko Kopi Sembilan')); ?></p>
                            </div>
                        </label>
                        <label class="cursor-pointer relative">
                            <input class="sr-only peer" name="payment" type="radio" value="Transfer BCA" <?php echo e(old('payment') === 'Transfer BCA' ? 'checked' : ''); ?>>
                            <div class="border border-neutral-300 p-6 flex flex-col gap-2 h-full peer-checked:bg-[#121212] peer-checked:text-white peer-checked:border-transparent transition-colors">
                                <div class="flex justify-between items-start">
                                    <span class="label-tiny font-bold">BCA</span>
                                    <span class="material-symbols-outlined text-[20px]">account_balance</span>
                                </div>
                                <p class="text-[11px] opacity-70 mt-auto"><?php echo e(__trans('Transfer ke Rekening BCA Toko Kopi Sembilan', 'Transfer to BCA Account of Toko Kopi Sembilan')); ?></p>
                            </div>
                        </label>
                        <label class="cursor-pointer relative">
                            <input class="sr-only peer" name="payment" type="radio" value="Transfer BRI" <?php echo e(old('payment') === 'Transfer BRI' ? 'checked' : ''); ?>>
                            <div class="border border-neutral-300 p-6 flex flex-col gap-2 h-full peer-checked:bg-[#121212] peer-checked:text-white peer-checked:border-transparent transition-colors">
                                <div class="flex justify-between items-start">
                                    <span class="label-tiny font-bold">BRI</span>
                                    <span class="material-symbols-outlined text-[20px]">account_balance</span>
                                </div>
                                <p class="text-[11px] opacity-70 mt-auto"><?php echo e(__trans('Transfer ke Rekening BRI Toko Kopi Sembilan', 'Transfer to BRI Account of Toko Kopi Sembilan')); ?></p>
                            </div>
                        </label>
                    </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['payment'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <span class="text-xs text-red-500 uppercase tracking-widest"><?php echo e($message); ?></span>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </section>
            </form>
        </div>

        <!-- Right Side: Order Summary (Dynamic Floating Sticky Box) -->
        <div class="col-span-12 lg:col-span-4 lg:sticky lg:top-28 self-start">
            <div class="border border-neutral-200 p-8 bg-brand-cream shadow-md text-[#121212] rounded-none">
                    <h3 class="label-tiny opacity-60 border-b border-neutral-200 pb-4 mb-6 font-bold tracking-widest"><?php echo e(__trans('Ringkasan Pesanan', 'Order Summary')); ?></h3>
                    
                    <!-- Dynamic Items List -->
                    <div id="summary-items" class="space-y-6 mb-6 max-h-[320px] overflow-y-auto pr-1">
                        <!-- Injected dynamically -->
                    </div>

                    <div class="pt-6 border-t border-neutral-200 space-y-4 text-sm font-sans text-neutral-600">
                        <div class="flex justify-between">
                            <span class="opacity-60">Subtotal</span>
                            <span id="summary-subtotal" class="font-semibold text-[#121212]">Rp 0</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="opacity-60"><?php echo e(__trans('Pengiriman / Ongkir', 'Shipping')); ?></span>
                            <span id="summary-shipping" class="font-semibold text-[#121212]">Rp 0</span>
                        </div>
                        <div class="flex justify-between items-center text-neutral-400 gap-2 text-xs">
                            <span>Promo</span>
                            <span id="summary-coupon-note" class="text-right"><?php echo e(__trans('Dihitung saat konfirmasi', 'Calculated upon confirmation')); ?></span>
                        </div>

                        <!-- Total Row -->
                        <div class="flex justify-between items-baseline border-t-2 border-[#121212] pt-6 pb-4 my-6 uppercase text-[#121212] gap-2">
                            <span class="font-display text-lg md:text-xl font-bold tracking-wider flex-shrink-0">Total</span>
                            <span id="summary-total" class="font-sans text-xl md:text-2xl xl:text-3xl font-extrabold text-[#121212] whitespace-nowrap text-right">Rp 0</span>
                        </div>
                    </div>

                    <div id="api-error-alert" class="bg-brand-cream border border-brand-accent/20 text-brand-accent px-4 py-3 my-4 text-[11px] uppercase tracking-wide hidden">
                        <?php echo e(__trans('Layanan pengiriman otomatis sedang tidak tersedia. Silakan klik tombol "Pesan via WhatsApp" untuk menyelesaikan pesanan Anda.', 'Automated shipping service is currently unavailable. Please click "Order via WhatsApp" to complete your order.')); ?>

                    </div>

                    <div id="checkout-actions-container" class="pt-4 border-t border-neutral-200">
                        <button id="pay-button" form="checkout-form" type="submit" class="btn-primary-action group flex w-full items-center justify-center gap-2.5 bg-white/90 backdrop-blur-md border border-neutral-300/80 text-[#121212] px-5 py-4 rounded-full text-xs font-bold uppercase tracking-widest shadow-sm transition-all duration-300 hover:bg-[#121212] hover:text-white hover:border-[#121212] hover:shadow-[0_0_30px_rgba(18,18,18,0.45)] hover:scale-[1.01] active:scale-95 cursor-pointer">
                            <span class="material-symbols-outlined text-[18px] text-neutral-700 transition-colors duration-300 group-hover:text-white group-hover:scale-110">lock</span>
                            <span><?php echo e(__trans('Buat Pesanan & Bayar', 'Confirm & Pay')); ?></span>
                        </button>

                        <a id="whatsapp-fallback-button" href="#" target="_blank" class="group flex w-full items-center justify-center gap-2.5 bg-white/90 backdrop-blur-md border border-emerald-500/80 text-[#121212] px-5 py-4 rounded-full text-xs font-bold uppercase tracking-widest shadow-sm transition-all duration-300 hover:bg-[#121212] hover:text-white hover:border-[#121212] hover:shadow-[0_0_30px_rgba(37,211,102,0.5)] hover:scale-[1.01] active:scale-95 cursor-pointer hidden mt-3">
                            <svg class="fill-current text-[#25D366] transition-colors duration-300 group-hover:text-white group-hover:scale-110" style="width:20px; height:20px;" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.06 5.348 5.397.01 12.008.01c3.202.001 6.212 1.246 8.477 3.514 2.266 2.268 3.507 5.28 3.505 8.484-.004 6.657-5.34 11.997-11.953 11.997-2.005-.001-3.973-.502-5.724-1.455L0 24zm6.59-4.846c1.6.95 3.498 1.452 5.43 1.453 5.414 0 9.82-4.402 9.823-9.817.002-2.624-1.02-5.09-2.88-6.953-1.862-1.863-4.33-2.887-6.954-2.889-5.422 0-9.827 4.404-9.831 9.82-.001 1.943.506 3.841 1.47 5.509l-.965 3.526 3.61-.947zm11.231-6.793c-.302-.152-1.791-.883-2.073-.985-.282-.102-.489-.152-.696.152-.207.304-.799.985-.979 1.187-.18.203-.361.228-.663.077-1.127-.565-1.928-1.01-2.697-2.327-.2-.343.2-.319.574-1.066.06-.122.03-.228-.015-.319-.045-.091-.489-1.18-.671-1.616-.177-.428-.356-.369-.489-.376-.127-.007-.272-.008-.418-.008-.145 0-.382.054-.582.273-.2.22-.763.746-.763 1.82 0 1.073.782 2.107.891 2.254.11.147 1.54 2.349 3.729 3.291.52.224.926.358 1.242.459.522.167 1.002.143 1.379.087.42-.063 1.291-.527 1.472-1.034.18-.506.18-.94.127-1.034-.053-.09-.203-.152-.505-.304z"/></svg>
                            <span><?php echo e(__trans('Pesan via WhatsApp', 'Order via WhatsApp')); ?></span>
                        </a>
                    </div>
                    <p class="text-[10px] text-center opacity-40 uppercase tracking-tighter px-4 mt-4 leading-normal">
                        <?php echo e(__trans('Dengan membuat pesanan, Anda menyetujui syarat & ketentuan roastery kami.', 'By confirming order, you agree to our roastery fulfillment timeline and shipping policy.')); ?>

                    </p>
                </div>
            </div>

    </div>

    <!-- Order Summary Confirmation Modal -->
    <div id="checkout-summary-modal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 backdrop-blur-md opacity-0 pointer-events-none transition-all duration-300 p-4">
        <div class="bg-white border border-neutral-300 w-full max-w-lg rounded-none shadow-2xl overflow-hidden transform scale-95 transition-all duration-300">
            
            <!-- Modal Header -->
            <div class="bg-[#121212] text-white p-6 flex justify-between items-center border-b border-neutral-800">
                <div>
                    <span class="label-tiny text-neutral-400 block text-[10px] tracking-widest uppercase"><?php echo e(__trans('Konfirmasi Pemesanan', 'Order Confirmation')); ?></span>
                    <h3 class="font-display text-xl font-bold italic tracking-wide"><?php echo e(__trans('Ringkasan Pesanan Anda', 'Your Order Summary')); ?></h3>
                </div>
                <button type="button" onclick="closeSummaryModal()" class="text-neutral-400 hover:text-white transition-colors cursor-pointer">
                    <span class="material-symbols-outlined text-xl">close</span>
                </button>
            </div>

            <!-- Modal Body (Scrollable) -->
            <div class="p-6 max-h-[60vh] overflow-y-auto space-y-5 text-xs text-[#121212]">
                
                <p class="text-neutral-500 font-medium leading-relaxed">
                    <?php echo e(__trans('Mohon periksa kembali rincian pemesanan Anda di bawah ini sebelum melanjutkan ke alur pembayaran.', 'Please review your order details below before proceeding to payment.')); ?>

                </p>

                <!-- Recipient & Shipping Info Box -->
                <div class="bg-brand-cream border border-neutral-200 p-4 space-y-2 text-xs">
                    <div class="flex justify-between items-start">
                        <span class="label-tiny text-neutral-400 text-[10px]"><?php echo e(__trans('PENERIMA', 'RECIPIENT')); ?></span>
                        <span id="modal-recipient" class="font-bold text-right text-neutral-800"></span>
                    </div>
                    <div class="flex justify-between items-start border-t border-neutral-200/60 pt-2">
                        <span class="label-tiny text-neutral-400 text-[10px]"><?php echo e(__trans('KONTAK', 'CONTACT')); ?></span>
                        <span id="modal-contact" class="font-medium text-right text-neutral-700"></span>
                    </div>
                    <div class="flex justify-between items-start border-t border-neutral-200/60 pt-2">
                        <span class="label-tiny text-neutral-400 text-[10px]"><?php echo e(__trans('PENGIRIMAN', 'SHIPPING')); ?></span>
                        <span id="modal-courier" class="font-bold text-right text-neutral-800"></span>
                    </div>
                    <div class="flex justify-between items-start border-t border-neutral-200/60 pt-2">
                        <span class="label-tiny text-neutral-400 text-[10px]"><?php echo e(__trans('ALAMAT TUJUAN', 'DELIVERY ADDRESS')); ?></span>
                        <span id="modal-address" class="font-medium text-right text-neutral-700 max-w-[220px]"></span>
                    </div>
                    <div class="flex justify-between items-start border-t border-neutral-200/60 pt-2">
                        <span class="label-tiny text-neutral-400 text-[10px]"><?php echo e(__trans('METODE PEMBAYARAN', 'PAYMENT METHOD')); ?></span>
                        <span id="modal-payment" class="font-bold text-right text-emerald-700"></span>
                    </div>
                </div>

                <!-- Items List -->
                <div>
                    <h4 class="label-tiny font-bold text-neutral-500 uppercase tracking-wider mb-2.5"><?php echo e(__trans('PRODUK YANG DIBELI', 'PURCHASED PRODUCTS')); ?></h4>
                    <div id="modal-items-list" class="space-y-2.5 border-t border-b border-neutral-200 py-3 max-h-[160px] overflow-y-auto">
                        <!-- Injected via JS -->
                    </div>
                </div>

                <!-- Price Breakdown -->
                <div class="space-y-2 pt-1 font-medium text-neutral-600">
                    <div class="flex justify-between">
                        <span><?php echo e(__trans('Subtotal Produk:', 'Product Subtotal:')); ?></span>
                        <span id="modal-subtotal" class="font-bold text-neutral-800">Rp 0</span>
                    </div>
                    <div id="modal-coupon-row" class="flex justify-between text-emerald-600 font-bold hidden">
                        <span><?php echo e(__trans('Diskon Kupon:', 'Coupon Discount:')); ?></span>
                        <span id="modal-coupon-discount">- Rp 0</span>
                    </div>
                    <div class="flex justify-between">
                        <span><?php echo e(__trans('Ongkos Kirim:', 'Shipping Fee:')); ?></span>
                        <span id="modal-shipping-cost" class="font-bold text-neutral-800">Rp 0</span>
                    </div>
                    <div class="flex justify-between items-center border-t-2 border-[#121212] pt-3 my-2 text-sm sm:text-base text-[#121212] font-black">
                        <span><?php echo e(__trans('TOTAL PEMBAYARAN:', 'TOTAL PAYMENT:')); ?></span>
                        <span id="modal-total-paid" class="text-base sm:text-lg font-black text-brand-dark">Rp 0</span>
                    </div>
                </div>

            </div>

            <!-- Modal Actions -->
            <div class="p-5 bg-neutral-50 border-t border-neutral-200 flex flex-col sm:flex-row gap-3">
                <button type="button" onclick="closeSummaryModal()" class="w-full sm:w-1/2 py-3.5 px-4 border border-neutral-300 text-neutral-700 hover:bg-neutral-200 hover:text-black font-bold text-xs uppercase tracking-widest transition-colors cursor-pointer text-center">
                    <?php echo e(__trans('Periksa Kembali', 'Review Order')); ?>

                </button>
                <button type="button" onclick="confirmSummaryAndSubmit()" class="w-full sm:w-1/2 py-3.5 px-4 bg-[#121212] text-white hover:bg-black font-bold text-xs uppercase tracking-widest transition-colors cursor-pointer text-center shadow-md">
                    <?php echo e(__trans('Lanjutkan ke Pembayaran', 'Proceed to Payment')); ?>

                </button>
            </div>
        </div>
    </div>

    <!-- Desktop Floating Hover Card Order Summary (Appears when scrolling past main summary) -->
    <div id="desktop-floating-hover-card" class="hidden lg:flex fixed bottom-8 right-8 z-40 flex-col bg-white/95 backdrop-blur-md border border-neutral-300 shadow-2xl p-5 w-80 transition-all duration-400 ease-out opacity-0 translate-y-6 pointer-events-none group rounded-none hover:shadow-[0_16px_40px_rgba(0,0,0,0.25)]">
        <!-- Compact Header View (Default when visible) -->
        <div class="flex items-center justify-between border-b border-neutral-200 pb-3 mb-3">
            <div>
                <span class="label-tiny text-neutral-400 text-[9px] uppercase tracking-widest block font-semibold"><?php echo e(__trans('RINGKASAN PESANAN', 'ORDER SUMMARY')); ?></span>
                <span id="desktop-hover-total" class="font-display font-black text-lg text-[#121212]">Rp 0</span>
            </div>
            <span class="label-tiny bg-brand-cream border border-neutral-300 text-neutral-600 px-2 py-1 text-[10px] uppercase tracking-wider font-bold group-hover:bg-[#121212] group-hover:text-white transition-colors duration-300">
                <?php echo e(__trans('Rincian', 'Details')); ?>

            </span>
        </div>

        <!-- Expanded Body (Reveals on Hover smoothly via CSS height / opacity) -->
        <div class="max-h-0 opacity-0 overflow-hidden group-hover:max-h-[300px] group-hover:opacity-100 transition-all duration-400 ease-in-out border-b border-neutral-200 pb-3 mb-3 space-y-3">
            <h4 class="label-tiny text-neutral-400 text-[9px] uppercase tracking-wider font-bold"><?php echo e(__trans('PRODUK YANG DIBELI', 'PURCHASED PRODUCTS')); ?></h4>
            <div id="desktop-hover-items" class="space-y-2.5 max-h-[160px] overflow-y-auto pr-1">
                <!-- Injected dynamically via JS -->
            </div>
            <div class="pt-2 border-t border-neutral-200 space-y-1.5 text-xs text-neutral-600">
                <div class="flex justify-between">
                    <span>Subtotal</span>
                    <span id="desktop-hover-subtotal" class="font-semibold text-[#121212]">Rp 0</span>
                </div>
                <div id="desktop-hover-promo-row" class="hidden justify-between text-green-600 font-medium">
                    <span><?php echo e(__trans('Diskon Promo', 'Promo Discount')); ?></span>
                    <span id="desktop-hover-promo-discount">-Rp 0</span>
                </div>
                <div class="flex justify-between">
                    <span><?php echo e(__trans('Pengiriman', 'Shipping')); ?></span>
                    <span id="desktop-hover-shipping" class="font-semibold text-[#121212]">Rp 0</span>
                </div>
            </div>
        </div>

        <!-- Confirm & Pay Action Button -->
        <button type="button" onclick="triggerCheckoutFormSubmit()" class="btn-primary-action group-button flex w-full items-center justify-center gap-2 bg-[#121212] text-white hover:bg-black py-3.5 px-4 font-bold text-xs uppercase tracking-widest shadow-md transition-all duration-300 active:scale-95 cursor-pointer">
            <span class="material-symbols-outlined text-sm">lock</span>
            <span><?php echo e(__trans('Buat Pesanan & Bayar', 'Confirm & Pay')); ?></span>
        </button>
    </div>

    <!-- Mobile Floating Bottom Summary Bar & Expandable Drawer -->
    <div id="mobile-floating-checkout-bar" class="lg:hidden fixed bottom-0 left-0 right-0 z-40 bg-white/95 backdrop-blur-md border-t border-neutral-200 p-4 shadow-[0_-4px_20px_rgba(0,0,0,0.15)] flex flex-col transition-all duration-300">
        
        <!-- Mobile Expandable Bottom Drawer (Hidden by default, slides up when arrow clicked) -->
        <div id="mobile-drawer-content" class="max-h-0 overflow-hidden transition-all duration-400 ease-in-out border-b border-neutral-200/60 mb-0 opacity-0">
            <div class="pb-4 pt-1 px-1 space-y-4">
                <h4 class="label-tiny text-neutral-400 text-[10px] uppercase tracking-wider font-bold"><?php echo e(__trans('PRODUK YANG DIBELI', 'PURCHASED PRODUCTS')); ?></h4>
                <div id="mobile-drawer-items" class="space-y-3 max-h-[220px] overflow-y-auto pr-1">
                    <!-- Injected dynamically via JS -->
                </div>
                <div class="pt-3 border-t border-neutral-200 space-y-2 text-xs text-neutral-600">
                    <div class="flex justify-between">
                        <span>Subtotal</span>
                        <span id="mobile-drawer-subtotal" class="font-semibold text-[#121212]">Rp 0</span>
                    </div>
                    <div id="mobile-drawer-promo-row" class="hidden justify-between text-green-600 font-medium">
                        <span><?php echo e(__trans('Diskon Promo', 'Promo Discount')); ?></span>
                        <span id="mobile-drawer-promo-discount">-Rp 0</span>
                    </div>
                    <div class="flex justify-between">
                        <span><?php echo e(__trans('Pengiriman / Ongkir', 'Shipping')); ?></span>
                        <span id="mobile-drawer-shipping" class="font-semibold text-[#121212]">Rp 0</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Mobile Action Row -->
        <div class="flex items-center justify-between gap-3 pt-1">
            <button type="button" onclick="toggleMobileDrawer()" class="flex items-center gap-2 text-[#121212] cursor-pointer group focus:outline-none select-none text-left">
                <div>
                    <span class="label-tiny text-neutral-400 block text-[9px] uppercase tracking-wider font-semibold"><?php echo e(__trans('TOTAL TAGIHAN', 'TOTAL AMOUNT')); ?></span>
                    <span id="mobile-summary-total" class="font-display font-extrabold text-base text-[#121212]">Rp 0</span>
                </div>
                <span id="mobile-drawer-arrow" class="material-symbols-outlined text-2xl text-neutral-800 transition-transform duration-300 group-hover:scale-125">keyboard_arrow_up</span>
            </button>
            <button type="button" onclick="triggerCheckoutFormSubmit()" class="py-3 px-5 bg-[#121212] text-white hover:bg-black font-bold text-xs uppercase tracking-widest transition-all shadow-md active:scale-95 cursor-pointer">
                <?php echo e(__trans('Buat Pesanan & Bayar', 'Place Order & Pay')); ?> &rarr;
            </button>
        </div>
    </div>
</main>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script>
    window.serverCart = <?php echo json_encode($serverCart ?? [], 15, 512) ?>;

    // Fallback sinkronisasi stok jika terjadi konflik checkout akibat stok habis/tidak mencukupi
    <?php if(session('sync_products_stock')): ?>
        (function() {
            const dbStock = <?php echo json_encode(session('sync_products_stock'), 15, 512) ?>;
            let localCart = JSON.parse(localStorage.getItem('cart')) || [];
            let updated = false;
            let messages = [];

            localCart = localCart.filter(item => {
                const stockData = dbStock[item.id];
                if (!stockData || stockData.stock <= 0 || stockData.status === 'SOLD OUT') {
                    messages.push(`Produk "${item.name}" telah habis dan dihapus dari keranjang.`);
                    updated = true;
                    return false;
                }
                if (item.quantity > stockData.stock) {
                    messages.push(`Stok "${item.name}" tidak mencukupi. Jumlah disesuaikan menjadi ${stockData.stock}.`);
                    item.quantity = stockData.stock;
                    updated = true;
                }
                return true;
            });

            if (updated) {
                localStorage.setItem('cart', JSON.stringify(localCart));
                window.serverCart = localCart;
                
                // Memicu sync ke database keranjang di server
                fetch('<?php echo e(route('cart.sync')); ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ cart: localCart })
                }).then(() => {
                    if (messages.length > 0) {
                        alert("Pemberitahuan Stok Keranjang:\n\n" + messages.join("\n"));
                    }
                    window.location.reload();
                }).catch(() => {
                    window.location.reload();
                });
            }
        })();
    <?php endif; ?>

    let globalSubtotal = 0;
    let globalDiscount = 0;
    let currentShippingCost = null;
    let isMobileDrawerOpen = false;

    function formatRupiah(num) {
        return 'Rp. ' + num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    }

    function toggleMobileDrawer() {
        const content = document.getElementById('mobile-drawer-content');
        const arrow = document.getElementById('mobile-drawer-arrow');
        if (!content || !arrow) return;

        isMobileDrawerOpen = !isMobileDrawerOpen;
        if (isMobileDrawerOpen) {
            content.classList.remove('max-h-0', 'opacity-0', 'mb-0');
            content.classList.add('max-h-[360px]', 'opacity-100', 'mb-4');
            arrow.classList.add('rotate-180');
        } else {
            content.classList.add('max-h-0', 'opacity-0', 'mb-0');
            content.classList.remove('max-h-[360px]', 'opacity-100', 'mb-4');
            arrow.classList.remove('rotate-180');
        }
    }

    function setupDesktopHoverCardObserver() {
        const mainSummary = document.querySelector('.lg\\:col-span-4');
        const hoverCard = document.getElementById('desktop-floating-hover-card');
        if (!mainSummary || !hoverCard) return;

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (window.innerWidth >= 1024) {
                    if (entry.isIntersecting) {
                        // Main summary in view: hide floating hover card
                        hoverCard.classList.add('opacity-0', 'translate-y-6', 'pointer-events-none');
                        hoverCard.classList.remove('opacity-100', 'translate-y-0', 'pointer-events-auto');
                    } else {
                        // Main summary scrolled out: show floating hover card
                        hoverCard.classList.remove('opacity-0', 'translate-y-6', 'pointer-events-none');
                        hoverCard.classList.add('opacity-100', 'translate-y-0', 'pointer-events-auto');
                    }
                }
            });
        }, {
            threshold: 0.05
        });

        observer.observe(mainSummary);
    }

    document.addEventListener('DOMContentLoaded', () => {
        setupDesktopHoverCardObserver();
    });

    function renderSummary(customShippingCost = null) {
        const cart = getCart();
        const container = document.getElementById('summary-items');
        if (!container) return;

        if (cart.length === 0) {
            container.innerHTML = `<p class="font-sans text-neutral-400 text-sm">No items in your bag.</p>`;
            document.getElementById('summary-subtotal').textContent = formatRupiah(0);
            document.getElementById('summary-shipping').textContent = formatRupiah(0);
            document.getElementById('summary-total').textContent = formatRupiah(0);

            const desktopHoverItemsEl = document.getElementById('desktop-hover-items');
            const mobileDrawerItemsEl = document.getElementById('mobile-drawer-items');
            if (desktopHoverItemsEl) desktopHoverItemsEl.innerHTML = `<p class="text-xs text-neutral-400">Kosong</p>`;
            if (mobileDrawerItemsEl) mobileDrawerItemsEl.innerHTML = `<p class="text-xs text-neutral-400">Kosong</p>`;
            return;
        }

        let html = '';
        let compactHtml = '';
        globalSubtotal = 0;

        cart.forEach(item => {
            const itemTotal = item.price * item.quantity;
            globalSubtotal += itemTotal;
            const displaySize = item.grind_size ? formatSizeJS(item.grind_size) : 'WHOLE BEAN';
            
            html += `
                <div class="flex gap-4 items-center text-[#121212]">
                    <div class="w-16 h-20 bg-white border border-[#E5E7EB] overflow-hidden flex-shrink-0 flex items-center justify-center p-0.5">
                        <img class="w-full h-full object-contain" src="${item.image}" alt="${item.name}">
                    </div>
                    <div class="flex-grow flex flex-col justify-between">
                        <div>
                            <h4 class="font-display text-sm uppercase italic leading-tight text-[#121212]">${item.name}</h4>
                            <p class="label-tiny text-[9px] text-neutral-400 mt-1">${displaySize} | QTY: ${item.quantity}</p>
                        </div>
                        <span class="font-sans text-xs font-semibold mt-2 text-neutral-800">${formatRupiah(itemTotal)}</span>
                    </div>
                </div>
            `;

            compactHtml += `
                <div class="flex gap-3 items-center text-[#121212] text-xs">
                    <div class="w-10 h-12 bg-white border border-[#E5E7EB] overflow-hidden flex-shrink-0 flex items-center justify-center p-0.5">
                        <img class="w-full h-full object-contain" src="${item.image}" alt="${item.name}">
                    </div>
                    <div class="flex-grow min-w-0">
                        <h5 class="font-display text-xs uppercase italic truncate text-[#121212]">${item.name}</h5>
                        <p class="text-[9px] text-neutral-400">${displaySize} x ${item.quantity}</p>
                    </div>
                    <span class="font-semibold text-xs text-neutral-800 flex-shrink-0">${formatRupiah(itemTotal)}</span>
                </div>
            `;
        });

        container.innerHTML = html;

        const desktopHoverItemsEl = document.getElementById('desktop-hover-items');
        const mobileDrawerItemsEl = document.getElementById('mobile-drawer-items');
        if (desktopHoverItemsEl) desktopHoverItemsEl.innerHTML = compactHtml;
        if (mobileDrawerItemsEl) mobileDrawerItemsEl.innerHTML = compactHtml;

        document.getElementById('summary-subtotal').textContent = formatRupiah(globalSubtotal);
        
        if (customShippingCost !== null) {
            currentShippingCost = customShippingCost;
        }
        
        let shipping = currentShippingCost !== null ? currentShippingCost : 0;
        const total = Math.max(0, globalSubtotal + shipping - globalDiscount);
        
        const shippingStr = currentShippingCost !== null ? (shipping === 0 ? "FREE" : formatRupiah(shipping)) : "Rp 0";
        document.getElementById('summary-shipping').textContent = shippingStr;
        
        // Render diskon kupon
        const couponNoteEl = document.getElementById('summary-coupon-note');
        if (couponNoteEl) {
            if (globalDiscount > 0) {
                couponNoteEl.textContent = '- ' + formatRupiah(globalDiscount);
                couponNoteEl.className = 'font-semibold text-green-600';
            } else {
                couponNoteEl.textContent = AppLocale === 'en' ? 'Calculated upon confirmation' : 'Dihitung saat konfirmasi';
                couponNoteEl.className = '';
            }
        }
        
        const formattedTotal = formatRupiah(total);
        const formattedSubtotal = formatRupiah(globalSubtotal);

        document.getElementById('summary-total').textContent = formattedTotal;
        
        const mobileTotalEl = document.getElementById('mobile-summary-total');
        if (mobileTotalEl) mobileTotalEl.textContent = formattedTotal;

        const desktopHoverTotal = document.getElementById('desktop-hover-total');
        const desktopHoverSubtotal = document.getElementById('desktop-hover-subtotal');
        const desktopHoverShipping = document.getElementById('desktop-hover-shipping');
        if (desktopHoverTotal) desktopHoverTotal.textContent = formattedTotal;
        if (desktopHoverSubtotal) desktopHoverSubtotal.textContent = formattedSubtotal;
        if (desktopHoverShipping) desktopHoverShipping.textContent = shippingStr;

        const mobileDrawerSubtotal = document.getElementById('mobile-drawer-subtotal');
        const mobileDrawerShipping = document.getElementById('mobile-drawer-shipping');
        if (mobileDrawerSubtotal) mobileDrawerSubtotal.textContent = formattedSubtotal;
        if (mobileDrawerShipping) mobileDrawerShipping.textContent = shippingStr;

        const desktopHoverPromoRow = document.getElementById('desktop-hover-promo-row');
        const desktopHoverPromoDiscount = document.getElementById('desktop-hover-promo-discount');
        const mobileDrawerPromoRow = document.getElementById('mobile-drawer-promo-row');
        const mobileDrawerPromoDiscount = document.getElementById('mobile-drawer-promo-discount');

        if (globalDiscount > 0) {
            const formattedDiscount = '- ' + formatRupiah(globalDiscount);
            if (desktopHoverPromoRow) {
                desktopHoverPromoRow.classList.remove('hidden');
                desktopHoverPromoRow.classList.add('flex');
            }
            if (desktopHoverPromoDiscount) desktopHoverPromoDiscount.textContent = formattedDiscount;

            if (mobileDrawerPromoRow) {
                mobileDrawerPromoRow.classList.remove('hidden');
                mobileDrawerPromoRow.classList.add('flex');
            }
            if (mobileDrawerPromoDiscount) mobileDrawerPromoDiscount.textContent = formattedDiscount;
        } else {
            if (desktopHoverPromoRow) {
                desktopHoverPromoRow.classList.add('hidden');
                desktopHoverPromoRow.classList.remove('flex');
            }
            if (mobileDrawerPromoRow) {
                mobileDrawerPromoRow.classList.add('hidden');
                mobileDrawerPromoRow.classList.remove('flex');
            }
        }
    }

    function updateWhatsappLink() {
        const firstName = document.getElementById('first-name')?.value || '';
        const lastName = document.getElementById('last-name')?.value || '';
        const email = document.getElementById('email')?.value || '';
        const phone = document.getElementById('phone')?.value || '';
        const address = document.getElementById('address')?.value || '';
        const cityName = document.getElementById('city')?.value || '';
        const postalCode = document.getElementById('postal-code')?.value || '';
        
        const methodRadios = document.getElementsByName('delivery_method');
        let deliveryMethod = 'shipping';
        for (let radio of methodRadios) {
            if (radio.checked) {
                deliveryMethod = radio.value;
                break;
            }
        }

        let courierCode = document.getElementById('courier')?.value || '';
        let courierName = courierCode ? courierCode.toUpperCase() : 'Cheapest Courier';
        if (deliveryMethod === 'pickup') {
            courierName = 'AMBIL DI TOKO (LOCAL PICKUP)';
        }
        
        const paymentRadios = document.getElementsByName('payment');
        let paymentMethod = 'Bank Transfer';
        for (let radio of paymentRadios) {
            if (radio.checked) {
                paymentMethod = radio.value;
                break;
            }
        }
        
        const orderNotes = localStorage.getItem('order_notes') || '';
        
        const cart = getCart();
        let cartText = '';
        let subtotal = 0;
        cart.forEach(item => {
            const itemTotal = item.price * item.quantity;
            subtotal += itemTotal;
            const displaySize = item.grind_size ? formatSizeJS(item.grind_size) : 'WHOLE BEAN';
            cartText += `- ${item.name} (${displaySize}) x ${item.quantity} = ${formatRupiah(itemTotal)}\n`;
        });
        
        let receiptInfoText = '';
        if (deliveryMethod === 'pickup') {
            receiptInfoText = `Penerimaan: Ambil Mandiri di Toko (Tuban, Jawa Timur)\n`;
        } else {
            receiptInfoText = `Alamat: ${address}\n` +
                              `Kota: ${cityName}\n` +
                              `Kode Pos: ${postalCode}\n` +
                              `Pilihan Kurir: ${courierName}\n`;
        }

        const footerText = deliveryMethod === 'pickup' 
            ? `Saya akan mengambil pesanan langsung di roastery. Terima kasih!`
            : `Mohon bantu hitungkan ongkos kirim ke alamat saya. Terima kasih!`;

        const message = `Halo Toko Kopi Sembilan, saya ingin memesan:\n` +
                        `${cartText}` +
                        `Subtotal: ${formatRupiah(subtotal)}\n\n` +
                        `Detail Penerima:\n` +
                        `Nama: ${firstName} ${lastName}\n` +
                        `Email: ${email}\n` +
                        `Nomor HP: ${phone}\n` +
                        receiptInfoText +
                        `Metode Pembayaran: ${paymentMethod}\n` +
                        `Catatan: ${orderNotes}\n\n` +
                        footerText;
                        
        const phoneNumber = '628132869806';
        const waUrl = `https://wa.me/${phoneNumber}?text=${encodeURIComponent(message)}`;
        
        const waButton = document.getElementById('whatsapp-fallback-button');
        if (waButton) {
            waButton.href = waUrl;
        }
    }

    function enableWhatsappFallback() {
        const alertBox = document.getElementById('api-error-alert');
        if (alertBox) alertBox.classList.remove('hidden');
        
        const payBtn = document.getElementById('pay-button');
        if (payBtn) payBtn.classList.add('hidden');
        
        const waBtn = document.getElementById('whatsapp-fallback-button');
        if (waBtn) waBtn.classList.remove('hidden');
        
        const serviceContainer = document.getElementById('shipping-service-container');
        if (serviceContainer) serviceContainer.style.display = 'none';

        updateWhatsappLink();
    }

    function disableWhatsappFallback() {
        const alertBox = document.getElementById('api-error-alert');
        if (alertBox) alertBox.classList.add('hidden');
        
        const payBtn = document.getElementById('pay-button');
        if (payBtn) payBtn.classList.remove('hidden');
        
        const waBtn = document.getElementById('whatsapp-fallback-button');
        if (waBtn) waBtn.classList.add('hidden');
    }

    function checkAndFetchShippingCost() {
        const methodRadios = document.getElementsByName('delivery_method');
        let deliveryMethod = 'shipping';
        for (let radio of methodRadios) {
            if (radio.checked) {
                deliveryMethod = radio.value;
                break;
            }
        }

        if (deliveryMethod === 'pickup') {
            document.getElementById('shipping-service-container').style.display = 'none';
            document.getElementById('courier').value = 'pickup';
            document.getElementById('shipping_service').value = 'pickup';
            document.getElementById('shipping_cost').value = '0';
            renderSummary(0);
            return;
        }

        const areaId = document.getElementById('biteship-area-id').value;
        const cart = getCart();

        if (!areaId || cart.length === 0) {
            document.getElementById('shipping-service-container').style.display = 'none';
            document.getElementById('courier').value = '';
            document.getElementById('shipping_service').value = '';
            document.getElementById('shipping_cost').value = '';
            renderSummary(0);
            return;
        }

        const statusDiv = document.getElementById('shipping-service-status');
        const wrapperDiv = document.getElementById('shipping_rate_select_wrapper');
        
        statusDiv.innerHTML = '<p class="text-xs opacity-60 uppercase tracking-widest animate-pulse">Menghitung tarif pengiriman...</p>';
        statusDiv.style.display = 'block';
        wrapperDiv.style.display = 'none';
        document.getElementById('shipping-service-container').style.display = 'block';

        fetch('/api/shipping-cost', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
            },
            body: JSON.stringify({
                biteship_area_id: areaId,
                destination_postal_code: document.getElementById('postal-code')?.value || '',
                cart_data: JSON.stringify(cart)
            })
        })
        .then(response => response.json())
        .then(res => {
            if (res.success && res.rates && res.rates.length > 0) {
                disableWhatsappFallback();

                // Filter to keep standard/regular services for active couriers (JNE, J&T, POS, SiCepat, etc.)
                const filteredRates = res.rates.filter(rate => {
                    const courier = rate.courier.toLowerCase();
                    const service = rate.service.toLowerCase();
                    
                    if (courier === 'jne') {
                        return service === 'reguler' || service === 'reg';
                    }
                    if (courier === 'jnt' || courier === 'j&t') {
                        return service === 'ez' || service === 'reguler' || service === 'regular' || service === 'standard';
                    }
                    if (courier === 'pos') {
                        return service.includes('reg') || service.includes('kilat') || service.includes('standard') || service.includes('standar');
                    }
                    if (courier === 'sicepat') {
                        return service === 'reg' || service === 'reguler' || service === 'siuntung' || service === 'halu';
                    }
                    // Untuk kurir aktif lain yang mungkin ditambahkan di masa depan:
                    return service.includes('reg') || service.includes('std') || service.includes('standard') || service.includes('standar') || service.includes('ez') || service.includes('siuntung') || service.includes('halu');
                });

                if (filteredRates.length === 0) {
                    statusDiv.innerHTML = '<p class="text-xs text-brand-accent uppercase tracking-widest">Tidak ada layanan pengiriman reguler yang menjangkau lokasi Anda.</p>';
                    statusDiv.style.display = 'block';
                    wrapperDiv.style.display = 'none';
                    enableWhatsappFallback();
                    return;
                }

                // Sort rates by cost ascending (cheapest first)
                const sortedRates = filteredRates.sort((a, b) => a.cost - b.cost);
                
                // Populate options
                let optionsHtml = '';
                sortedRates.forEach((rate) => {
                    let brandName = rate.courier.toUpperCase();
                    const courierLower = rate.courier.toLowerCase();
                    if (courierLower === 'jne') {
                        brandName = 'JNE';
                    } else if (courierLower === 'jnt' || courierLower === 'j&t') {
                        brandName = 'J&T';
                    } else if (courierLower === 'pos') {
                        brandName = 'POS Indonesia';
                    } else if (courierLower === 'sicepat') {
                        brandName = 'SiCepat';
                    }
                    
                    const serviceName = rate.service || '';
                    const courierName = `${brandName} ${serviceName}`.trim();
                    
                    // Parse and clean estimated delivery time
                    let etdText = '1-3 Hari';
                    if (rate.etd) {
                        let etdClean = rate.etd.toString().toLowerCase().replace(/days|day|hari/g, '').replace(/\s+/g, '');
                        if (etdClean) {
                            etdText = `${etdClean} Hari`;
                        }
                    }
                    
                    const valueStr = `${rate.courier}|${rate.service}|${rate.cost}`;
                    const textStr = `${courierName} (${etdText}) — ${formatRupiah(rate.cost)}`;
                    optionsHtml += `<option value="${valueStr}">${textStr}</option>`;
                });
                
                const selectEl = document.getElementById('shipping_rate_select');
                selectEl.innerHTML = optionsHtml;
                
                // Hide status, show select wrapper
                statusDiv.style.display = 'none';
                wrapperDiv.style.display = 'block';

                // Auto-select the first (cheapest) rate
                const cheapestRate = sortedRates[0];
                selectEl.value = `${cheapestRate.courier}|${cheapestRate.service}|${cheapestRate.cost}`;
                
                document.getElementById('courier').value = cheapestRate.courier;
                document.getElementById('shipping_service').value = cheapestRate.service;
                document.getElementById('shipping_cost').value = cheapestRate.cost;

                renderSummary(cheapestRate.cost);
                updateWhatsappLink();
            } else {
                const errMsg = res.message || 'Tidak ada layanan kurir yang tersedia.';
                statusDiv.innerHTML = `<p class="text-xs text-neutral-400 uppercase tracking-widest">${errMsg}</p>`;
                statusDiv.style.display = 'block';
                wrapperDiv.style.display = 'none';
                console.error('Failed to calculate shipping:', errMsg);
                enableWhatsappFallback();
            }
        })
        .catch(err => {
            console.error('Error fetching shipping cost:', err);
            statusDiv.innerHTML = '<p class="text-xs text-neutral-400 uppercase tracking-widest">Gagal memuat tarif kurir.</p>';
            statusDiv.style.display = 'block';
            wrapperDiv.style.display = 'none';
            enableWhatsappFallback();
        });
    }

    document.addEventListener('DOMContentLoaded', () => {
        renderSummary();

        // Cek jika keranjang kosong pada saat halaman dimuat
        const cart = getCart();
        if (cart.length === 0) {
            showCustomAlert('Keranjang Kosong', 'Keranjang belanja Anda kosong. Silakan tambahkan produk sebelum melakukan checkout.', 'warning', '<?php echo e(route('shop')); ?>');
            return;
        }

        // Autocomplete Area Search
        const areaSearchInput = document.getElementById('area-search');
        const suggestionsDiv = document.getElementById('area-suggestions');
        let areaSearchTimeout = null;

        if (areaSearchInput) {
            areaSearchInput.addEventListener('input', function() {
                const query = this.value.trim();
                clearTimeout(areaSearchTimeout);
                
                if (query.length < 3) {
                    suggestionsDiv.classList.add('hidden');
                    return;
                }

                areaSearchTimeout = setTimeout(() => {
                    suggestionsDiv.innerHTML = '<div class="p-3 text-xs opacity-60">Mencari wilayah...</div>';
                    suggestionsDiv.classList.remove('hidden');

                    fetch(`/api/biteship/search-areas?input=${encodeURIComponent(query)}`)
                        .then(r => r.json())
                        .then(res => {
                            if (res.success && res.areas && res.areas.length > 0) {
                                let html = '';
                                res.areas.forEach(area => {
                                    const postalMatch = area.name.match(/\.\s*(\d+)$/);
                                    const postalCode = area.postal_code || (postalMatch ? postalMatch[1] : '');
                                    const displayName = area.name.match(/\d{5}$/) ? area.name : `${area.name} (${postalCode})`;
                                    html += `
                                        <div class="suggestion-item p-3 cursor-pointer border-b border-[#E5E7EB]/50 hover:bg-brand-cream text-[#121212] hover:text-brand-accent transition-colors text-xs font-sans" 
                                             data-id="${area.id}" 
                                             data-name="${displayName}"
                                             data-city="${area.administrative_division_level_2_name}"
                                             data-postal="${postalCode}">
                                             ${displayName}
                                        </div>
                                    `;
                                });
                                suggestionsDiv.innerHTML = html;

                                // Add click listeners to items
                                suggestionsDiv.querySelectorAll('.suggestion-item').forEach(item => {
                                    item.addEventListener('click', function() {
                                        const id = this.getAttribute('data-id');
                                        const name = this.getAttribute('data-name');
                                        const city = this.getAttribute('data-city');
                                        const postal = this.getAttribute('data-postal');

                                        document.getElementById('biteship-area-id').value = id;
                                        document.getElementById('biteship-area-name').value = name;
                                        areaSearchInput.value = name;
                                        document.getElementById('city').value = city;
                                        document.getElementById('postal-code').value = postal;

                                        suggestionsDiv.classList.add('hidden');
                                        checkAndFetchShippingCost();
                                    });
                                });
                            } else {
                                suggestionsDiv.innerHTML = '<div class="p-3 text-xs opacity-60 text-neutral-500">Tidak ada wilayah yang cocok.</div>';
                            }
                        })
                        .catch(err => {
                            console.error('Error searching areas:', err);
                            suggestionsDiv.innerHTML = '<div class="p-3 text-xs opacity-60 text-red-500">Gagal memuat hasil.</div>';
                        });
                }, 300);
            });

            // Close suggestions dropdown when clicking outside
            document.addEventListener('click', function(e) {
                if (!areaSearchInput.contains(e.target) && !suggestionsDiv.contains(e.target)) {
                    suggestionsDiv.classList.add('hidden');
                }
            });
        }

        // Global function for toggling delivery method (shipping vs pickup)
        window.toggleDeliveryMethod = function(method) {
            const addressFieldContainer = document.getElementById('address-field-container');
            const areaSearchFieldContainer = document.getElementById('area-search-field-container');
            const shippingServiceContainer = document.getElementById('shipping-service-container');
            const autofillBanner = document.getElementById('autofill-location-banner');
            
            const addressInput = document.getElementById('address');
            const areaSearchInput = document.getElementById('area-search');
            
            if (method === 'pickup') {
                if (autofillBanner) autofillBanner.style.display = 'none';
                if (addressFieldContainer) addressFieldContainer.style.display = 'none';
                if (areaSearchFieldContainer) areaSearchFieldContainer.style.display = 'none';
                if (shippingServiceContainer) shippingServiceContainer.style.display = 'none';
                
                if (addressInput) addressInput.removeAttribute('required');
                if (areaSearchInput) areaSearchInput.removeAttribute('required');
                
                document.getElementById('courier').value = 'pickup';
                document.getElementById('shipping_service').value = 'pickup';
                document.getElementById('shipping_cost').value = '0';
                
                renderSummary(0);
                disableWhatsappFallback();
            } else {
                if (autofillBanner) autofillBanner.style.display = 'flex';
                if (addressFieldContainer) addressFieldContainer.style.display = 'block';
                if (areaSearchFieldContainer) areaSearchFieldContainer.style.display = 'block';
                
                if (addressInput) addressInput.setAttribute('required', 'required');
                if (areaSearchInput) areaSearchInput.setAttribute('required', 'required');
                
                checkAndFetchShippingCost();
            }
            updateWhatsappLink();
        };

        // Function to detect browser GPS location & auto-fill address & area
        window.autofillCurrentLocation = function() {
            const btn = document.getElementById('autofill-btn');
            if (!navigator.geolocation) {
                alert(AppLocale === 'en' ? 'Geolocation is not supported by your browser.' : 'Fitur lokasi tidak didukung oleh browser Anda.');
                return;
            }

            if (btn) {
                btn.disabled = true;
                btn.innerHTML = `<span class="material-symbols-outlined text-base animate-spin">progress_activity</span> <span>${AppLocale === 'en' ? 'Detecting...' : 'Mendeteksi...'}</span>`;
            }

            navigator.geolocation.getCurrentPosition(
                async (position) => {
                    const lat = position.coords.latitude;
                    const lon = position.coords.longitude;
                    
                    try {
                        const response = await fetch(`https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${lat}&lon=${lon}&addressdetails=1`);
                        const data = await response.json();
                        
                        if (data && data.address) {
                            const addr = data.address;
                            const road = addr.road || addr.pedestrian || addr.suburb || addr.neighbourhood || '';
                            const village = addr.village || addr.suburb || addr.town || '';
                            const district = addr.city_district || addr.county || addr.subdistrict || addr.district || '';
                            const city = addr.city || addr.regency || addr.municipality || addr.town || '';
                            const state = addr.state || '';
                            
                            // Ekstraksi kode pos 5 digit presisi
                            let postcode = (addr.postcode || '').toString().trim();
                            const matchPostcode = (data.display_name || '').match(/\b\d{5}\b/);
                            if (matchPostcode && matchPostcode[0]) {
                                postcode = matchPostcode[0];
                            }

                            // Bersihkan pengulangan string alamat (deduplikasi komponen alamat)
                            const rawParts = [road, village, district, city, state, postcode, 'Indonesia'];
                            const cleanParts = [];
                            rawParts.forEach(part => {
                                const clean = part ? part.toString().trim() : '';
                                if (clean && !cleanParts.includes(clean)) {
                                    cleanParts.push(clean);
                                }
                            });
                            const fullAddress = cleanParts.join(', ');

                            const addressTextarea = document.getElementById('address');
                            if (addressTextarea) {
                                addressTextarea.value = fullAddress;
                            }

                            const areaSearchInput = document.getElementById('area-search');
                            if (areaSearchInput && postcode) {
                                // Masukkan HANYA kode pos 5 digit pada kolom search region
                                areaSearchInput.value = postcode;
                                areaSearchInput.dispatchEvent(new Event('input', { bubbles: true }));
                            }
                        }
                    } catch (err) {
                        console.error("Reverse geocoding error:", err);
                        alert(AppLocale === 'en' ? 'Unable to retrieve location details.' : 'Gagal mendapatkan rincian alamat lokasi.');
                    } finally {
                        if (btn) {
                            btn.disabled = false;
                            btn.innerHTML = `<span class="material-symbols-outlined text-base">near_me</span> <span>Autofill</span>`;
                        }
                    }
                },
                (error) => {
                    console.warn("Geolocation error:", error);
                    if (btn) {
                        btn.disabled = false;
                        btn.innerHTML = `<span class="material-symbols-outlined text-base">near_me</span> <span>Autofill</span>`;
                    }
                    if (error.code === error.PERMISSION_DENIED) {
                        alert(AppLocale === 'en' ? 'Location permission was denied by user.' : 'Akses lokasi ditolak oleh pengguna.');
                    } else {
                        alert(AppLocale === 'en' ? 'Failed to detect current location.' : 'Gagal mendeteksi lokasi saat ini.');
                    }
                },
                { enableHighAccuracy: true, timeout: 10000, maximumAge: 0 }
            );
        };

        // Global function for selecting shipping rate card
        window.selectShippingRate = function(courier, service, cost) {
            document.getElementById('courier').value = courier;
            document.getElementById('shipping_service').value = service;
            document.getElementById('shipping_cost').value = cost;
            renderSummary(cost);
            updateWhatsappLink();
        };

        window.handleSelectShippingRate = function(value) {
            if (!value) return;
            const parts = value.split('|');
            if (parts.length === 3) {
                const courier = parts[0];
                const service = parts[1];
                const cost = parseInt(parts[2], 10);
                selectShippingRate(courier, service, cost);
            }
        };

        // Auto-trigger calculation if area ID is already pre-filled (e.g. from user profile or old input)
        const initialAreaId = document.getElementById('biteship-area-id')?.value;
        if (initialAreaId) {
            checkAndFetchShippingCost();
        }

        // Bind input events to dynamically update WhatsApp message draft
        const inputFields = ['first-name', 'last-name', 'email', 'phone', 'address', 'city', 'postal-code', 'area-search'];
        inputFields.forEach(id => {
            const el = document.getElementById(id);
            if (el) {
                el.addEventListener('input', updateWhatsappLink);
            }
        });

        document.getElementsByName('payment').forEach(radio => {
            radio.addEventListener('change', function() {
                updateWhatsappLink();
            });
        });

        // ─── Validasi Nomor HP Indonesia Real-Time & Submit ───
        function isValidIndonesianPhone(phoneStr) {
            if (!phoneStr) return false;
            let cleaned = phoneStr.trim().replace(/[\s-]/g, '');

            // Normalisasi prefix +62 / 62 menjadi 08
            let normalized = cleaned;
            if (normalized.startsWith('+62')) {
                normalized = '0' + normalized.slice(3);
            } else if (normalized.startsWith('62')) {
                normalized = '0' + normalized.slice(2);
            }

            // Harus diawali 08 dan berukuran 10 hingga 14 digit angka
            if (!/^08[1-9][0-9]{7,11}$/.test(normalized)) {
                return false;
            }

            // Tolak deret angka dummy seperti 081234567890, 081111111111, 080000000000
            if (/^08(123456789|00000000|11111111|22222222|33333333|44444444|55555555|66666666|77777777|88888888|99999999)/.test(normalized)) {
                return false;
            }

            return true;
        }

        function validatePhoneInput() {
            const phoneInput = document.getElementById('phone');
            const phoneError = document.getElementById('phone-error-msg');
            if (!phoneInput) return true;

            const val = phoneInput.value.trim();
            if (!val) {
                phoneInput.classList.add('border-red-500');
                if (phoneError) {
                    phoneError.textContent = 'Nomor HP/WhatsApp wajib diisi.';
                    phoneError.classList.remove('hidden');
                }
                return false;
            }

            if (!isValidIndonesianPhone(val)) {
                phoneInput.classList.add('border-red-500');
                if (phoneError) {
                    phoneError.textContent = 'Nomor HP tidak valid. Gunakan nomor HP Indonesia yang benar (contoh: 081234567890 atau 6281234567890).';
                    phoneError.classList.remove('hidden');
                }
                return false;
            }

            phoneInput.classList.remove('border-red-500');
            if (phoneError) {
                phoneError.classList.add('hidden');
                phoneError.textContent = '';
            }
            return true;
        }

        const phoneEl = document.getElementById('phone');
        if (phoneEl) {
            phoneEl.addEventListener('input', () => {
                phoneEl.value = phoneEl.value.replace(/[^\d+]/g, '');
                validatePhoneInput();
            });
            phoneEl.addEventListener('blur', validatePhoneInput);
        }

        const waBtn = document.getElementById('whatsapp-fallback-button');
        if (waBtn) {
            waBtn.addEventListener('click', function(e) {
                if (!validatePhoneInput()) {
                    e.preventDefault();
                    const phoneInput = document.getElementById('phone');
                    if (phoneInput) phoneInput.focus();
                    showCustomAlert('Nomor HP Tidak Valid', 'Format nomor HP/WhatsApp tidak sesuai. Harap masukkan nomor HP Indonesia yang benar (contoh: 081234567890 atau +6281234567890).', 'error');
                    return false;
                }
                updateWhatsappLink();
            });
        }

        // Validasi Kupon Real-Time via AJAX
        const couponInput = document.getElementById('coupon-code');
        const couponFeedback = document.getElementById('coupon-feedback');
        let couponTimeout = null;

        function checkCoupon() {
            const code = couponInput.value.trim();
            if (code.length === 0) {
                globalDiscount = 0;
                if (couponFeedback) {
                    couponFeedback.textContent = 'Diskon diverifikasi ulang di server saat pesanan dibuat.';
                    couponFeedback.className = 'text-[10px] text-neutral-400 uppercase tracking-wider';
                }
                renderSummary();
                return;
            }

            if (couponFeedback) {
                couponFeedback.textContent = 'Memvalidasi kupon...';
                couponFeedback.className = 'text-[10px] text-neutral-500 uppercase tracking-wider font-semibold animate-pulse';
            }

            fetch('/api/validate-coupon', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    coupon_code: code,
                    subtotal: globalSubtotal
                })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    globalDiscount = parseFloat(data.discount);
                    if (couponFeedback) {
                        couponFeedback.textContent = `✓ Kupon diterapkan: ${data.message} (Diskon ${formatRupiah(globalDiscount)})`;
                        couponFeedback.className = 'text-[10px] text-green-600 uppercase tracking-wider font-bold';
                    }
                } else {
                    globalDiscount = 0;
                    if (couponFeedback) {
                        couponFeedback.textContent = data.message;
                        couponFeedback.className = 'text-[10px] text-red-600 uppercase tracking-wider font-bold';
                    }
                }
                renderSummary();
            })
            .catch(err => {
                console.error(err);
                globalDiscount = 0;
                if (couponFeedback) {
                    couponFeedback.textContent = 'Gagal memvalidasi kupon. Silakan coba lagi.';
                    couponFeedback.className = 'text-[10px] text-neutral-500 uppercase tracking-wider';
                }
                renderSummary();
            });
        }

        if (couponInput) {
            couponInput.addEventListener('change', checkCoupon);
            couponInput.addEventListener('input', () => {
                clearTimeout(couponTimeout);
                couponTimeout = setTimeout(checkCoupon, 600);
            });
            if (couponInput.value.trim().length > 0) {
                setTimeout(checkCoupon, 300);
            }
        }

        // Salin data order notes dari local storage ke input form sebelum checkout
        const orderNotesInput = document.getElementById('order-notes-input');
        if (orderNotesInput) {
            orderNotesInput.value = localStorage.getItem('order_notes') || '';
        }

        // --- SISTEM OTOMATIS SIMPAN & PULIHKAN DRAFT CHECKOUT FORM (SESSIONSTORAGE) ---
        const DRAFT_KEY = 'checkout_form_draft';

        function saveFormDraft() {
            const draft = {
                first_name: document.getElementById('first-name')?.value || '',
                last_name: document.getElementById('last-name')?.value || '',
                email: document.getElementById('email')?.value || '',
                phone: document.getElementById('phone')?.value || '',
                address: document.getElementById('address')?.value || '',
                area_search: document.getElementById('area-search')?.value || '',
                biteship_area_id: document.getElementById('biteship-area-id')?.value || '',
                biteship_area_name: document.getElementById('biteship-area-name')?.value || '',
                city: document.getElementById('city')?.value || '',
                postal_code: document.getElementById('postal-code')?.value || '',
                courier: document.getElementById('courier')?.value || '',
                shipping_service: document.getElementById('shipping_service')?.value || '',
                shipping_cost: document.getElementById('shipping_cost')?.value || '',
                coupon_code: document.getElementById('coupon_code')?.value || '',
                delivery_method: document.querySelector('input[name="delivery_method"]:checked')?.value || 'shipping',
                payment_method: document.querySelector('input[name="payment"]:checked')?.value || 'Bank Transfer'
            };
            try {
                sessionStorage.setItem(DRAFT_KEY, JSON.stringify(draft));
            } catch (e) {}
        }

        function restoreFormDraft() {
            try {
                const raw = sessionStorage.getItem(DRAFT_KEY);
                if (!raw) return;
                const draft = JSON.parse(raw);
                if (!draft) return;

                if (draft.first_name && document.getElementById('first-name') && !document.getElementById('first-name').value) {
                    document.getElementById('first-name').value = draft.first_name;
                }
                if (draft.last_name && document.getElementById('last-name') && !document.getElementById('last-name').value) {
                    document.getElementById('last-name').value = draft.last_name;
                }
                if (draft.email && document.getElementById('email') && !document.getElementById('email').value) {
                    document.getElementById('email').value = draft.email;
                }
                if (draft.phone && document.getElementById('phone') && (!document.getElementById('phone').value || document.getElementById('phone').value === '')) {
                    document.getElementById('phone').value = draft.phone;
                }
                if (draft.address && document.getElementById('address') && (!document.getElementById('address').value || document.getElementById('address').value === '')) {
                    document.getElementById('address').value = draft.address;
                }
                if (draft.coupon_code && document.getElementById('coupon_code')) {
                    document.getElementById('coupon_code').value = draft.coupon_code;
                }

                if (draft.delivery_method) {
                    const radio = document.querySelector(`input[name="delivery_method"][value="${draft.delivery_method}"]`);
                    if (radio) {
                        radio.checked = true;
                        if (typeof toggleDeliveryMethod === 'function') {
                            toggleDeliveryMethod(draft.delivery_method);
                        }
                    }
                }

                if (draft.payment_method) {
                    const payRadio = document.querySelector(`input[name="payment"][value="${draft.payment_method}"]`);
                    if (payRadio) {
                        payRadio.checked = true;
                        if (typeof updatePaymentSelectionUI === 'function') {
                            updatePaymentSelectionUI();
                        }
                    }
                }

                if (draft.delivery_method === 'shipping' && draft.biteship_area_id && draft.biteship_area_name) {
                    if (document.getElementById('area-search')) document.getElementById('area-search').value = draft.area_search || draft.biteship_area_name;
                    if (document.getElementById('biteship-area-id')) document.getElementById('biteship-area-id').value = draft.biteship_area_id;
                    if (document.getElementById('biteship-area-name')) document.getElementById('biteship-area-name').value = draft.biteship_area_name;
                    if (document.getElementById('city')) document.getElementById('city').value = draft.city;
                    if (document.getElementById('postal-code')) document.getElementById('postal-code').value = draft.postal_code;

                    if (typeof calculateShippingRates === 'function') {
                        setTimeout(() => {
                            calculateShippingRates(draft.biteship_area_id, draft.postal_code);
                        }, 400);
                    }
                }
            } catch (e) {
                console.error('Error restoring checkout draft:', e);
            }
        }

        function clearFormDraft() {
            try {
                sessionStorage.removeItem(DRAFT_KEY);
            } catch (e) {}
        }

        // Jalankan restore saat pertama dimuat
        restoreFormDraft();

        // Tangkap event submit untuk menyalin cart data ke input tersembunyi
        const form = document.getElementById('checkout-form');
        if (form) {
            form.addEventListener('input', saveFormDraft);
            form.addEventListener('change', saveFormDraft);

            form.addEventListener('submit', function(e) {
                if (!validatePhoneInput()) {
                    e.preventDefault();
                    const phoneInput = document.getElementById('phone');
                    if (phoneInput) phoneInput.focus();
                    showCustomAlert('Nomor HP Tidak Valid', 'Format nomor HP/WhatsApp tidak sesuai. Harap masukkan nomor HP Indonesia yang benar (contoh: 081234567890 atau +6281234567890).', 'error');
                    return;
                }

                const cart = getCart();
                if (cart.length === 0) {
                    e.preventDefault();
                    showCustomAlert('Keranjang Kosong', 'Keranjang belanja Anda kosong. Silakan tambahkan produk sebelum melakukan checkout.', 'warning', '<?php echo e(route('shop')); ?>');
                    return;
                }

                // Check if shipping details are calculated (if not under WhatsApp fallback)
                const isWaActive = !document.getElementById('whatsapp-fallback-button').classList.contains('hidden');
                if (!isWaActive) {
                    const methodRadios = document.getElementsByName('delivery_method');
                    let deliveryMethod = 'shipping';
                    for (let radio of methodRadios) {
                        if (radio.checked) {
                            deliveryMethod = radio.value;
                            break;
                        }
                    }

                    if (deliveryMethod === 'shipping') {
                        const courier = document.getElementById('courier').value;
                        const service = document.getElementById('shipping_service').value;
                        const cost = document.getElementById('shipping_cost').value;
                        const areaId = document.getElementById('biteship-area-id').value;
                        if (!courier || !service || cost === "" || !areaId) {
                            e.preventDefault();
                            showCustomAlert('Pilihan Kurir Belum Lengkap', 'Silakan tentukan wilayah pengiriman dan pilih layanan kurir yang valid terlebih dahulu.');
                            return;
                        }
                    }
                }
                
                document.getElementById('cart-data-input').value = JSON.stringify(cart);

                // Intercept submit with summary modal if not confirmed yet
                if (!window.isCheckoutSummaryConfirmed) {
                    e.preventDefault();
                    openSummaryModal();
                    return;
                }

                // Hapus draft jika form berhasil disubmit
                clearFormDraft();
            });
        }

        // ─── Modal Ringkasan Pemesanan Sebelum Pembayaran ───
        window.isCheckoutSummaryConfirmed = false;

        window.openSummaryModal = function() {
            const modal = document.getElementById('checkout-summary-modal');
            if (!modal) return;

            const firstName = document.getElementById('first-name')?.value || '';
            const lastName = document.getElementById('last-name')?.value || '';
            const phone = document.getElementById('phone')?.value || '';
            const email = document.getElementById('email')?.value || '';
            const address = document.getElementById('address')?.value || '';
            const city = document.getElementById('city')?.value || '';
            const postal = document.getElementById('postal-code')?.value || '';

            document.getElementById('modal-recipient').textContent = `${firstName} ${lastName}`.trim() || 'Pelanggan';
            document.getElementById('modal-contact').textContent = `${phone} ${email ? '• ' + email : ''}`;

            const methodRadios = document.getElementsByName('delivery_method');
            let deliveryMethod = 'shipping';
            for (let radio of methodRadios) {
                if (radio.checked) { deliveryMethod = radio.value; break; }
            }

            if (deliveryMethod === 'pickup') {
                document.getElementById('modal-courier').textContent = 'Ambil di Toko (Local Pickup)';
                document.getElementById('modal-address').textContent = 'Roastery Kutorejo, Tuban';
            } else {
                const courier = document.getElementById('courier')?.value || '';
                const service = document.getElementById('shipping_service')?.value || '';
                document.getElementById('modal-courier').textContent = `${courier.toUpperCase()} (${service.toUpperCase()})`;
                document.getElementById('modal-address').textContent = `${address}, ${city} ${postal}`.trim();
            }

            const paymentRadios = document.getElementsByName('payment');
            let paymentMethod = 'Bank Transfer';
            for (let radio of paymentRadios) {
                if (radio.checked) { paymentMethod = radio.value; break; }
            }
            document.getElementById('modal-payment').textContent = paymentMethod;

            const cart = getCart();
            const itemsListEl = document.getElementById('modal-items-list');
            itemsListEl.innerHTML = '';
            let subtotal = 0;

            cart.forEach(item => {
                const itemSubtotal = item.price * item.quantity;
                subtotal += itemSubtotal;
                const itemEl = document.createElement('div');
                itemEl.className = 'flex justify-between items-center text-xs py-1';
                itemEl.innerHTML = `
                    <div>
                        <span class="font-bold text-neutral-900">${item.name}</span>
                        <span class="text-neutral-500 ml-1">(${item.variant || '100gr'})</span>
                        <span class="text-neutral-400 ml-1">x${item.quantity}</span>
                    </div>
                    <span class="font-bold text-neutral-900">${formatRupiah(itemSubtotal)}</span>
                `;
                itemsListEl.appendChild(itemEl);
            });

            document.getElementById('modal-subtotal').textContent = formatRupiah(subtotal);

            const couponRow = document.getElementById('modal-coupon-row');
            if (globalDiscount > 0) {
                couponRow.classList.remove('hidden');
                document.getElementById('modal-coupon-discount').textContent = '- ' + formatRupiah(globalDiscount);
            } else {
                couponRow.classList.add('hidden');
            }

            let shippingCost = 0;
            if (deliveryMethod === 'shipping') {
                shippingCost = parseInt(document.getElementById('shipping_cost')?.value || '0', 10);
                document.getElementById('modal-shipping-cost').textContent = shippingCost > 0 ? formatRupiah(shippingCost) : 'Gratis / Standard';
            } else {
                document.getElementById('modal-shipping-cost').textContent = 'Gratis (Ambil di Toko)';
            }

            const totalPaid = Math.max(0, subtotal - globalDiscount + shippingCost);
            document.getElementById('modal-total-paid').textContent = formatRupiah(totalPaid);

            modal.classList.remove('opacity-0', 'pointer-events-none');
            const card = modal.querySelector('div');
            if (card) {
                card.classList.remove('scale-95');
                card.classList.add('scale-100');
            }
        };

        window.closeSummaryModal = function() {
            const modal = document.getElementById('checkout-summary-modal');
            if (!modal) return;
            modal.classList.add('opacity-0', 'pointer-events-none');
            const card = modal.querySelector('div');
            if (card) {
                card.classList.remove('scale-100');
                card.classList.add('scale-95');
            }
        };

        window.confirmSummaryAndSubmit = function() {
            window.isCheckoutSummaryConfirmed = true;
            closeSummaryModal();
            const form = document.getElementById('checkout-form');
            if (form) {
                const cart = getCart();
                const cartInput = document.getElementById('cart-data-input');
                if (cartInput) {
                    cartInput.value = JSON.stringify(cart);
                }
                clearFormDraft();
                if (typeof form.requestSubmit === 'function') {
                    form.requestSubmit();
                } else {
                    const submitBtn = form.querySelector('button[type="submit"]');
                    if (submitBtn) submitBtn.click();
                    else form.submit();
                }
            }
        };

        window.triggerCheckoutFormSubmit = function() {
            const form = document.getElementById('checkout-form');
            if (form) {
                if (typeof form.requestSubmit === 'function') {
                    form.requestSubmit();
                } else {
                    const submitBtn = form.querySelector('button[type="submit"]');
                    if (submitBtn) submitBtn.click();
                    else form.submit();
                }
            }
        };

        // Reset Biteship area search input on refresh so customer must re-select location for 100% accurate rates
        const areaSearchEl = document.getElementById('area-search');
        const biteshipAreaIdEl = document.getElementById('biteship-area-id');
        if (areaSearchEl) areaSearchEl.value = '';
        if (biteshipAreaIdEl) biteshipAreaIdEl.value = '';

    });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\ASUS\Project E-Commerce Toko Kopi 9\resources\views/checkout.blade.php ENDPATH**/ ?>