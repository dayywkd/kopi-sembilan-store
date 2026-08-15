<?php $__env->startSection('title', __trans('Belanja | Toko Kopi Sembilan', 'Shop | Toko Kopi Sembilan')); ?>
<?php $__env->startSection('meta_description', __trans('Jelajahi koleksi biji kopi pilihan (single origin & blend) terbaik kami di Toko Kopi Sembilan. Roasting fresh setiap minggu untuk kesegaran rasa kopi terbaik Anda.', 'Explore our selection of the finest specialty coffee beans (single origin & blends) at Toko Kopi Sembilan. Freshly roasted weekly for your ultimate coffee flavor.')); ?>

<?php $__env->startSection('styles'); ?>
<style>
    .label-tiny {
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 0.22em;
        text-transform: uppercase;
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
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>


<main class="pt-32 pb-24 min-h-screen bg-white">
    <div class="max-w-7xl mx-auto px-6 sm:px-12">
        
        <!-- Header Section (La Solana Centered Editorial Header) -->
        <div class="text-center mb-16 pb-10 border-b border-neutral-200">
            <nav class="text-xs text-neutral-400 mb-4 uppercase tracking-widest flex items-center justify-center gap-2">
                <a href="<?php echo e(route('home')); ?>" class="hover:text-[#121212] transition-colors"><?php echo e(__trans('Beranda', 'Home')); ?></a>
                <span>&middot;</span>
                <span class="text-[#121212] font-semibold">Specialty Coffee</span>
            </nav>
            <h1 class="font-display text-4xl md:text-6xl italic font-bold text-[#121212] mb-4">
                <?php echo e(__trans('Koleksi Biji Kopi.', 'Coffee Bean Collection.')); ?>

            </h1>
            <p class="text-neutral-500 text-sm max-w-xl mx-auto font-light leading-relaxed">
                <?php echo e(__trans('Dikurasi dan disangrai secara presisi dengan standar SCA Certified Roastery di Tuban, Jawa Timur.', 'Curated and precisely roasted to SCA Certified Roastery standards in Tuban, East Java.')); ?>

            </p>
        </div>

        <!-- Premium Text-Only Category Navigation (Dynamic Architectural Pills) -->
        <div class="flex flex-wrap items-center justify-center gap-3 md:gap-4 my-10 font-sans">
            <?php
                $isAllActive = !request()->filled('category') || request('category') === 'ALL';
                $allUrl = route('shop', request()->except('category'));
            ?>
            <!-- 'Semua' Option -->
            <a href="<?php echo e($allUrl); ?>" 
               class="px-6 py-3 text-xs tracking-[0.18em] uppercase font-bold transition-all duration-300 border rounded-full <?php echo e($isAllActive ? 'bg-[#121212] text-white border-[#121212] shadow-lg scale-105' : 'bg-white text-neutral-500 border-neutral-200 hover:border-[#121212] hover:text-[#121212] hover:scale-102'); ?>">
                <?php echo e(__trans('SEMUA', 'ALL')); ?>

            </a>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                    $isActive = (string)request('category') === (string)$cat->id;
                    $targetUrl = $isActive 
                        ? route('shop', request()->except('category')) 
                        : route('shop', array_merge(request()->except('category'), ['category' => $cat->id]));
                    
                    $displayName = strtoupper($cat->name);
                ?>
                <a href="<?php echo e($targetUrl); ?>" 
                   class="px-6 py-3 text-xs tracking-[0.18em] uppercase font-bold transition-all duration-300 border rounded-full <?php echo e($isActive ? 'bg-[#121212] text-white border-[#121212] shadow-lg scale-105' : 'bg-white text-neutral-500 border-neutral-200 hover:border-[#121212] hover:text-[#121212] hover:scale-102'); ?>">
                    <?php echo e($displayName); ?>

                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>

        <!-- Filter & Sort Bar (Clean Architectural Line) -->
        <div class="flex justify-between items-center py-6 border-y border-neutral-200 mb-12">
            <div class="label-tiny text-[#121212] font-bold">
                <?php echo e($products->count()); ?> <?php echo e(__trans('PRODUK', 'PRODUCTS')); ?>

            </div>
            <button onclick="openFilterDrawer()" class="flex items-center justify-between border border-[#121212] px-6 py-3 hover:bg-[#121212] hover:text-white transition-all duration-300 label-tiny text-[11px] font-bold w-48">
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-sm">tune</span>
                    <span><?php echo e(__trans('FILTER & URUTAN', 'FILTER & SORT')); ?></span>
                </div>
                <span class="material-symbols-outlined text-sm">add</span>
            </button>
        </div>

        <!-- Active Search Indicator -->
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(request()->filled('search')): ?>
            <div class="bg-neutral-50 border border-neutral-200 px-6 py-4 flex justify-between items-center mb-8">
                <div class="text-xs text-neutral-600">
                    <?php echo e(__trans('Hasil pencarian untuk:', 'Search results for:')); ?> <span class="font-bold text-[#121212]">"<?php echo e(request('search')); ?>"</span>
                </div>
                <a href="<?php echo e(route('shop', request()->except('search'))); ?>" class="text-xs text-neutral-500 hover:text-[#121212] flex items-center gap-1 font-semibold uppercase tracking-widest">
                    <span class="material-symbols-outlined text-sm">close</span> <?php echo e(__trans('Hapus Pencarian', 'Clear Search')); ?>

                </a>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <!-- Product Grid (La Solana Exhibition Layout) -->
        <div id="product-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="product-card-lasolana flex flex-col justify-between p-6">
                    <div>
                        <!-- Image Container -->
                        <a href="<?php echo e(route('product.show', $product->slug)); ?>" class="block aspect-square overflow-hidden bg-neutral-50 mb-6 border border-neutral-100 relative">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($product->image_path): ?>
                                <img src="<?php echo e($product->image_url); ?>" alt="<?php echo e($product->name); ?>" class="w-full h-full object-cover" loading="lazy" decoding="async">
                            <?php else: ?>
                                <div class="w-full h-full flex items-center justify-center text-neutral-300 text-xs tracking-widest font-mono">NO IMAGE</div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($product->is_best_seller): ?>
                                <span class="absolute top-3 left-3 bg-[#121212] text-white text-[9px] font-bold px-2.5 py-1 tracking-widest uppercase">BEST SELLER</span>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </a>
                        
                        <!-- Metadata -->
                        <span class="text-[10px] text-neutral-400 uppercase tracking-widest block font-mono mb-1"><?php echo e($product->category->name); ?></span>
                        <h2 class="text-lg font-bold text-[#121212] hover:text-neutral-600 transition-colors leading-tight mb-2">
                            <a href="<?php echo e(route('product.show', $product->slug)); ?>"><?php echo e($product->name); ?></a>
                        </h2>
                        
                        <!-- Price & Rating -->
                        <div class="flex items-center justify-between mb-4">
                            <p class="text-sm font-bold text-[#121212]">Rp <?php echo e(number_format($product->price, 0, ',', '.')); ?></p>
                            <div class="flex items-center gap-1">
                                <span class="material-symbols-outlined text-xs text-[#121212]" style="font-variation-settings: 'FILL' 1;">star</span>
                                <span class="text-[10px] font-mono font-bold text-[#121212]"><?php echo e(number_format($product->average_rating, 1)); ?></span>
                                <span class="text-[10px] text-neutral-400 font-mono">(<?php echo e($product->reviews_count); ?>)</span>
                            </div>
                        </div>
                        
                        <!-- Roastery Spec Line -->
                        <div class="mt-4 border-t border-neutral-100 pt-3 space-y-1 text-xs text-neutral-500">
                            <div class="flex justify-between">
                                <span class="opacity-70 font-mono text-[10px] uppercase">ALTITUDE</span>
                                <span class="font-medium text-[#121212]"><?php echo e($product->altitude ?? '-'); ?></span>
                            </div>
                            <div class="flex justify-between">
                                <span class="opacity-70 font-mono text-[10px] uppercase">ROAST LEVEL</span>
                                <span class="font-medium text-[#121212]"><?php echo e($product->roast_level ?? '-'); ?></span>
                            </div>
                            <p class="mt-2 line-clamp-2 leading-relaxed italic text-neutral-600">"<?php echo e($product->sensory_notes); ?>"</p>
                        </div>
                    </div>
                    
                    <!-- Action -->
                    <div class="pt-6">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($product->stock <= 0 || $product->status === 'SOLD OUT'): ?>
                            <button disabled class="w-full py-3.5 bg-neutral-200 text-neutral-400 label-tiny text-[10px] font-bold cursor-not-allowed border border-neutral-300">
                                <?php echo e(__trans('HABIS', 'SOLD OUT')); ?>

                            </button>
                        <?php else: ?>
                            <button onclick="addToBag(<?php echo e($product->id); ?>, '<?php echo e($product->name); ?>', <?php echo e($product->price); ?>, '<?php echo e((is_array($product->sizes) && count($product->sizes) > 0) ? $product->sizes[0]['size'] : '100gr'); ?>', '<?php echo e($product->image_url); ?>', '<?php echo e($product->slug); ?>')" class="w-full py-3.5 btn-lasolana-dark label-tiny text-[10px] font-bold">
                                <?php echo e(__trans('TAMBAH KE KERANJANG', 'ADD TO BAG')); ?>

                            </button>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="col-span-full text-center py-16 bg-neutral-50 border border-dashed border-neutral-200">
                    <p class="label-tiny text-neutral-400"><?php echo e(__trans('Tidak ada produk kopi yang sesuai dengan filter Anda.', 'No coffee products match your selected filter.')); ?></p>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </div>
</main>

<!-- Drawer Overlay -->
<div id="filter-drawer-overlay" class="fixed inset-0 bg-black/40 backdrop-blur-sm z-[60] transition-opacity duration-300 hidden opacity-0" onclick="closeFilterDrawer()"></div>

<!-- Slide-Over Filter Drawer -->
<div id="filter-drawer" class="fixed top-0 right-0 h-full w-full max-w-sm sm:max-w-md bg-white z-[65] shadow-2xl transform translate-x-full transition-transform duration-300 flex flex-col overflow-hidden">
    <div class="p-6 border-b border-neutral-200 flex items-center justify-between">
        <div>
            <h2 class="font-display text-2xl font-bold text-[#121212] italic"><?php echo e(__trans('Filter & Urutan', 'Filter & Sort')); ?></h2>
            <p class="label-tiny text-neutral-400 mt-1"><?php echo e($products->count()); ?> <?php echo e(__trans('PRODUK', 'PRODUCTS')); ?></p>
        </div>
        <button onclick="closeFilterDrawer()" class="text-neutral-400 hover:text-[#121212] transition-colors">
            <span class="material-symbols-outlined text-2xl">close</span>
        </button>
    </div>

    <form id="filter-form" action="<?php echo e(route('shop')); ?>" method="GET" class="flex-grow overflow-y-auto p-6 space-y-6">
        <div>
            <label class="block label-tiny text-neutral-500 mb-2"><?php echo e(__trans('URUTKAN BERDASARKAN', 'SORT BY')); ?></label>
            <select name="sort" class="w-full py-3 px-4 outline-none text-xs uppercase bg-white border border-neutral-300 text-[#121212] focus:border-[#121212]">
                <option value="best_seller" <?php echo e($defaultSort === 'best_seller' ? 'selected' : ''); ?>><?php echo e(__trans('Terlaris / Pilihan', 'Best Seller / Featured')); ?></option>
                <option value="newest" <?php echo e($defaultSort === 'newest' ? 'selected' : ''); ?>><?php echo e(__trans('Terbaru', 'Newest')); ?></option>
                <option value="price_asc" <?php echo e($defaultSort === 'price_asc' ? 'selected' : ''); ?>><?php echo e(__trans('Harga: Termurah', 'Price: Low to High')); ?></option>
                <option value="price_desc" <?php echo e($defaultSort === 'price_desc' ? 'selected' : ''); ?>><?php echo e(__trans('Harga: Termahal', 'Price: High to Low')); ?></option>
            </select>
        </div>

        <div class="border-t border-neutral-200 pt-4">
            <button type="button" onclick="toggleSection('category-filters')" class="w-full flex items-center justify-between label-tiny text-[#121212] font-bold py-2">
                <span><?php echo e(__trans('KATEGORI', 'CATEGORY')); ?></span>
                <span id="category-filters-chevron" class="material-symbols-outlined text-sm transition-transform duration-200">expand_more</span>
            </button>
            <div id="category-filters" class="mt-3 space-y-2.5 pl-1 transition-all duration-300">
                <label class="flex items-center gap-3 cursor-pointer">
                    <input type="radio" name="category" value="ALL" <?php echo e($defaultCategory === 'ALL' ? 'checked' : ''); ?> class="text-[#121212] focus:ring-[#121212] border-neutral-300">
                    <span class="text-xs font-semibold text-neutral-600 uppercase tracking-wider"><?php echo e(__trans('Semua Kopi', 'All Coffees')); ?></span>
                </label>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $displayName = $category->slug === 'espresso' ? __trans('ESPRESSO', 'ESPRESSO') : ($category->slug === 'filter' ? __trans('FILTER', 'FILTER') : $category->name);
                    ?>
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="radio" name="category" value="<?php echo e($category->id); ?>" <?php echo e((string)$defaultCategory === (string)$category->id ? 'checked' : ''); ?> class="text-[#121212] focus:ring-[#121212] border-neutral-300">
                        <span class="text-xs font-semibold text-neutral-600 uppercase tracking-wider"><?php echo e($displayName); ?></span>
                    </label>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>

        <div class="border-t border-neutral-200 pt-4">
            <button type="button" onclick="toggleSection('weight-filters')" class="w-full flex items-center justify-between label-tiny text-[#121212] font-bold py-2">
                <span><?php echo e(__trans('UKURAN / BERAT', 'SIZE / WEIGHT')); ?></span>
                <span id="weight-filters-chevron" class="material-symbols-outlined text-sm transition-transform duration-200">expand_more</span>
            </button>
            <div id="weight-filters" class="mt-3 space-y-2.5 pl-1 transition-all duration-300">
                <label class="flex items-center gap-3 cursor-pointer">
                    <input type="radio" name="weight" value="ALL" <?php echo e($defaultWeight === 'ALL' ? 'checked' : ''); ?> class="text-[#121212] focus:ring-[#121212] border-neutral-300">
                    <span class="text-xs font-semibold text-neutral-600 uppercase tracking-wider"><?php echo e(__trans('Semua Ukuran', 'All Sizes')); ?></span>
                </label>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = ['100g', '200g', '250g', '500g', '1kg']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $wOption): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="radio" name="weight" value="<?php echo e($wOption); ?>" <?php echo e($defaultWeight === $wOption ? 'checked' : ''); ?> class="text-[#121212] focus:ring-[#121212] border-neutral-300">
                        <span class="text-xs font-semibold text-neutral-600 uppercase tracking-wider"><?php echo e($wOption); ?></span>
                    </label>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
    </form>

    <div class="p-6 border-t border-neutral-200 bg-white space-y-4">
        <button type="submit" form="filter-form" class="w-full py-4 btn-lasolana-dark label-tiny text-[11px] font-bold rounded-full">
            <?php echo e(__trans('TERAPKAN FILTER', 'APPLY FILTER')); ?>

        </button>
        <div class="text-center">
            <a href="<?php echo e(route('shop')); ?>" class="label-tiny text-xs text-neutral-500 hover:text-[#121212] transition-colors underline">
                <?php echo e(__trans('HAPUS SEMUA FILTER', 'RESET ALL FILTERS')); ?>

            </a>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script>
    function openFilterDrawer() {
        const overlay = document.getElementById('filter-drawer-overlay');
        const drawer = document.getElementById('filter-drawer');
        overlay.classList.remove('hidden');
        setTimeout(() => {
            overlay.classList.remove('opacity-0');
            drawer.classList.remove('translate-x-full');
        }, 10);
    }

    function closeFilterDrawer() {
        const overlay = document.getElementById('filter-drawer-overlay');
        const drawer = document.getElementById('filter-drawer');
        overlay.classList.add('opacity-0');
        drawer.classList.add('translate-x-full');
        setTimeout(() => {
            overlay.classList.add('hidden');
        }, 300);
    }

    function toggleSection(id) {
        const section = document.getElementById(id);
        const chevron = document.getElementById(id + '-chevron');
        if (section.classList.contains('hidden')) {
            section.classList.remove('hidden');
            chevron.classList.remove('rotate-180');
        } else {
            section.classList.add('hidden');
            chevron.classList.add('rotate-180');
        }
    }

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') closeFilterDrawer();
    });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\ASUS\Project E-Commerce Toko Kopi 9\resources\views/shop.blade.php ENDPATH**/ ?>