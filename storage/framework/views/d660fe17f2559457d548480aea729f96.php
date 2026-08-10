<nav class="fixed top-0 left-0 w-full z-50 bg-transparent border-b border-transparent h-20 transition-[background-color,border-color,box-shadow] duration-300" 
     id="main-nav" 
     <?php if(Route::is('about')): ?> data-theme-default="dark" <?php endif; ?>>
    <!-- Kontainer Navbar Menggunakan Flexbox Responsif untuk Alignment yang Sempurna -->
    <div class="flex lg:grid lg:grid-cols-3 justify-between items-center w-full px-6 md:px-8 lg:px-10 h-full" id="main-nav-container">
        
        <!-- Kolom 1 (Kiri): Logo Brand Toko Kopi 9 -->
        <div class="flex items-center justify-start">
            <a href="<?php echo e(route('home')); ?>" class="flex items-center">
                <img id="nav-logo" alt="Toko Kopi Sembilan Logo" class="h-12 md:h-[52px] w-auto object-contain transition-all duration-300 hover:scale-101" src="<?php echo e(asset('images/logo_toko_kopi_9.png')); ?>"/>
            </a>
        </div>

        <!-- Kolom 2 (Tengah Presisi): Menu Navigasi Utama (SHOP, ABOUT, WHOLESALE) -->
        <div id="nav-menu-center" class="hidden lg:flex items-center justify-center gap-16 h-full text-[#111111] transition-colors duration-300" style="font-family: 'Inter', 'Hanken Grotesk', sans-serif;">
            <a class="text-[15px] font-medium tracking-[0.08em] uppercase pb-1 border-b-2 <?php echo e(Route::is('shop') ? 'border-current font-semibold' : 'border-transparent hover:border-current transition-all duration-200 ease-in-out opacity-90 hover:opacity-100'); ?>" href="<?php echo e(route('shop')); ?>"><?php echo e(__trans('Belanja', 'Shop')); ?></a>
            <a class="text-[15px] font-medium tracking-[0.08em] uppercase pb-1 border-b-2 <?php echo e(Route::is('about') ? 'border-current font-semibold' : 'border-transparent hover:border-current transition-all duration-200 ease-in-out opacity-90 hover:opacity-100'); ?>" href="<?php echo e(route('about')); ?>"><?php echo e(__trans('Tentang', 'About')); ?></a>
            <a class="text-[15px] font-medium tracking-[0.08em] uppercase pb-1 border-b-2 <?php echo e(Route::is('wholesale') ? 'border-current font-semibold' : 'border-transparent hover:border-current transition-all duration-200 ease-in-out opacity-90 hover:opacity-100'); ?>" href="<?php echo e(route('wholesale')); ?>"><?php echo e(__trans('Kemitraan', 'Wholesale')); ?></a>
        </div>

        <!-- Kolom 3 (Kanan): Ikon Utility (Search, Account, Cart) -->
        <div id="nav-menu-right" class="flex items-center justify-end gap-6 text-[#111111] transition-colors duration-300">
            <!-- Language Switcher (Desktop) -->
            <div class="hidden md:flex items-center gap-1 text-[10px] font-bold tracking-[0.1em]" style="font-family: 'Inter', sans-serif;">
                <a href="<?php echo e(route('lang.switch', 'id')); ?>" class="<?php echo e(App::getLocale() === 'id' ? 'text-black underline underline-offset-4' : 'text-neutral-400 hover:text-black transition-colors'); ?>">ID</a>
                <span class="text-neutral-300">/</span>
                <a href="<?php echo e(route('lang.switch', 'en')); ?>" class="<?php echo e(App::getLocale() === 'en' ? 'text-black underline underline-offset-4' : 'text-neutral-400 hover:text-black transition-colors'); ?>">EN</a>
            </div>

            <!-- Ikon Pencarian -->
            <button onclick="openSearchOverlay()" class="material-symbols-outlined text-[22px] font-light leading-none hover:opacity-70 transition-opacity duration-200 cursor-pointer" style="font-variation-settings: 'wght' 300, 'opsz' 24; font-size: 22px;">
                search
            </button>

            <!-- Ikon Akun -->
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->guard()->check()): ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(Auth::user()->role === 'admin'): ?>
                    <a href="/admin" class="material-symbols-outlined text-[22px] font-light leading-none hover:opacity-70 transition-opacity duration-200" style="font-variation-settings: 'wght' 300, 'opsz' 24; font-size: 22px;">person</a>
                <?php else: ?>
                    <a href="<?php echo e(route('customer.dashboard')); ?>" class="material-symbols-outlined text-[22px] font-light leading-none hover:opacity-70 transition-opacity duration-200" style="font-variation-settings: 'wght' 300, 'opsz' 24; font-size: 22px;">person</a>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <?php else: ?>
                <a href="<?php echo e(route('login')); ?>" class="material-symbols-outlined text-[22px] font-light leading-none hover:opacity-70 transition-opacity duration-200" style="font-variation-settings: 'wght' 300, 'opsz' 24; font-size: 22px;">person</a>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <a id="cart-icon-btn" href="<?php echo e(route('cart.index')); ?>" class="material-symbols-outlined text-[22px] font-light leading-none hover:opacity-70 transition-opacity duration-200 relative inline-block" style="font-variation-settings: 'wght' 300, 'opsz' 24; font-size: 22px;">
                shopping_bag
                <span id="cart-count" class="absolute -top-2.5 -right-2.5 bg-[#111111] text-white text-[10px] font-bold border border-[#FFFFFF] leading-none flex-shrink-0 aspect-square" style="box-sizing: border-box; width: 20px; height: 20px; min-width: 20px; min-height: 20px; border-radius: 50%; display: none; align-items: center; justify-content: center; padding: 0; line-height: 1;">0</span>
            </a>

            <!-- Hamburger Menu Mobile (Hanya tampil di layar < lg) -->
            <button onclick="toggleMobileMenu()" class="lg:hidden material-symbols-outlined text-[22px] font-light leading-none hover:opacity-70 transition-opacity duration-200 z-50" style="font-variation-settings: 'wght' 300, 'opsz' 24; font-size: 22px;">menu</button>
        </div>

    </div>
</nav>

<!-- Mobile Navigation Drawer & Background Overlay -->
<div id="mobile-menu-overlay" class="fixed inset-0 bg-black/50 z-[52] hidden opacity-0 transition-opacity duration-300" onclick="toggleMobileMenu()"></div>

<div id="mobile-menu" class="fixed top-0 right-0 h-full w-full sm:w-[380px] bg-[#FFFFFF] text-[#121212] z-[55] flex flex-col p-0 transition-transform duration-500 translate-x-full shadow-2xl border-l border-neutral-100">

    <!-- Header Drawer -->
    <div class="flex justify-between items-center px-8 py-5 border-b border-neutral-200 shrink-0">
        <span class="label-tiny tracking-[0.22em] opacity-50">MENU</span>
        <button onclick="toggleMobileMenu()" class="material-symbols-outlined text-xl hover:opacity-50 transition-opacity text-[#121212]" style="font-size:20px;">close</button>
    </div>

    <!-- Nav Links — mulai dari atas, rapat ke header -->
    <div class="flex flex-col px-8 pt-6 pb-4 gap-0 shrink-0">
        <a onclick="toggleMobileMenu()" href="<?php echo e(route('shop')); ?>"
           class="font-display italic text-[2rem] font-bold text-[#121212] py-4 border-b border-neutral-100 hover:pl-2 transition-all duration-200 <?php echo e(Route::is('shop') ? 'opacity-100' : 'opacity-80 hover:opacity-100'); ?>">
            <?php echo e(__trans('Belanja', 'Shop')); ?>

        </a>
        <a onclick="toggleMobileMenu()" href="<?php echo e(route('about')); ?>"
           class="font-display italic text-[2rem] font-bold text-[#121212] py-4 border-b border-neutral-100 hover:pl-2 transition-all duration-200 <?php echo e(Route::is('about') ? 'opacity-100' : 'opacity-80 hover:opacity-100'); ?>">
            <?php echo e(__trans('Tentang', 'About')); ?>

        </a>
        <a onclick="toggleMobileMenu()" href="<?php echo e(route('wholesale')); ?>"
           class="font-display italic text-[2rem] font-bold text-[#121212] py-4 hover:pl-2 transition-all duration-200 <?php echo e(Route::is('wholesale') ? 'opacity-100' : 'opacity-80 hover:opacity-100'); ?>">
            <?php echo e(__trans('Kemitraan', 'Wholesale')); ?>

        </a>
    </div>

    <!-- Spacer: dorong footer ke bawah -->
    <div class="flex-1"></div>

    <!-- Footer Drawer -->
    <div class="px-8 pb-8 shrink-0 space-y-4 border-t border-neutral-200 pt-5">
        <!-- Account + Cart -->
        <div class="flex justify-between items-center">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->guard()->check()): ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(Auth::user()->role === 'admin'): ?>
                    <a onclick="toggleMobileMenu()" href="/admin"
                       class="label-tiny flex items-center gap-2 text-[#121212] opacity-60 hover:opacity-100 transition-opacity">
                        <span class="material-symbols-outlined text-base" style="font-size:16px;">person</span>
                        <?php echo e(__trans('Panel Admin', 'Admin Panel')); ?>

                    </a>
                <?php else: ?>
                    <a onclick="toggleMobileMenu()" href="<?php echo e(route('customer.dashboard')); ?>"
                       class="label-tiny flex items-center gap-2 text-[#121212] opacity-60 hover:opacity-100 transition-opacity">
                        <span class="material-symbols-outlined text-base" style="font-size:16px;">person</span>
                        <?php echo e(__trans('Akun', 'Account')); ?>

                    </a>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <?php else: ?>
                <a onclick="toggleMobileMenu()" href="<?php echo e(route('login')); ?>"
                   class="label-tiny flex items-center gap-2 text-[#121212] opacity-60 hover:opacity-100 transition-opacity">
                    <span class="material-symbols-outlined text-base" style="font-size:16px;">person</span>
                    <?php echo e(__trans('Masuk', 'Login')); ?>

                </a>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <a onclick="toggleMobileMenu()" href="<?php echo e(route('cart.index')); ?>"
               class="label-tiny flex items-center gap-2 text-[#121212] opacity-60 hover:opacity-100 transition-opacity">
                <span class="material-symbols-outlined text-base" style="font-size:16px;">shopping_bag</span>
                <?php echo e(__trans('Keranjang', 'Bag')); ?>

            </a>
        </div>

        <!-- Language Switcher -->
        <div class="flex items-center gap-3 text-[10px] font-bold tracking-[0.18em] uppercase" style="font-family: 'Inter', sans-serif;">
            <a href="<?php echo e(route('lang.switch', 'id')); ?>"
               class="<?php echo e(App::getLocale() === 'id' ? 'text-black underline underline-offset-4' : 'text-neutral-400 hover:text-black transition-colors'); ?>">
                Bahasa
            </a>
            <span class="text-neutral-300">/</span>
            <a href="<?php echo e(route('lang.switch', 'en')); ?>"
               class="<?php echo e(App::getLocale() === 'en' ? 'text-black underline underline-offset-4' : 'text-neutral-400 hover:text-black transition-colors'); ?>">
                English
            </a>
        </div>
    </div>
</div>

<!-- Search Overlay (Redesain ala Origin Coffee Style) -->
<div id="search-overlay" class="fixed inset-0 bg-[#FFFFFF] z-[100] flex flex-col justify-center px-6 md:px-20 transition-opacity duration-300 hidden opacity-0">
    <!-- Tombol Close di Pojok Kanan Atas -->
    <button onclick="closeSearchOverlay()" class="absolute top-8 right-8 md:right-20 material-symbols-outlined text-2xl text-[#111111] hover:opacity-60 transition-opacity cursor-pointer">
        close
    </button>
    
    <div class="max-w-5xl w-full mx-auto px-4">
        <!-- Layout Utama: Judul Kiri & Input Kapsul Kanan -->
        <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-6 md:gap-12">
            <!-- Teks Judul Kiri (Menggunakan Font Sans-Serif Minimalis Premium) -->
            <div class="text-left">
                <h2 class="font-sans text-xl md:text-2xl font-semibold uppercase tracking-[0.15em] text-[#111111]">
                    <?php echo e(__trans('Cari Kopi Sembilan', 'Search Kopi Sembilan')); ?>

                </h2>
            </div>
            
            <!-- Form Input Pencarian Kapsul Kanan (Hilangkan focus ring biru bawaan forms plugin) -->
            <form action="<?php echo e(route('shop')); ?>" method="GET" class="relative w-full md:max-w-[550px] flex-grow font-sans">
                <input type="text" name="search" id="search-overlay-input" placeholder="<?php echo e(__trans('Apa yang sedang Anda cari?', 'What is it you\'re looking for?')); ?>" class="w-full py-3.5 pl-6 pr-12 text-sm border border-neutral-300 rounded-full outline-none text-[#111111] bg-[#FFFFFF] focus:ring-0 focus:border-[#111111] transition-all placeholder:text-neutral-400 font-medium">
                <button type="submit" class="absolute right-5 top-1/2 -translate-y-1/2 material-symbols-outlined text-xl text-[#111111] hover:opacity-60 transition-opacity cursor-pointer">
                    search
                </button>
            </form>
        </div>
    </div>
</div>
<?php /**PATH C:\Users\ASUS\Project E-Commerce Toko Kopi 9\resources\views/components/navbar.blade.php ENDPATH**/ ?>