@extends('layouts.app')

@section('title', 'Customer Dashboard | Toko Kopi Sembilan')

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
    .order-row {
        transition: all 0.2s ease;
    }
    .order-row:hover {
        background-color: #F9F9F9;
    }
</style>
@endsection

@section('content')
<main class="mt-32 min-h-screen px-margin-mobile md:px-margin-desktop py-stack-xl max-w-container-max mx-auto text-[#121212]">
    <!-- Header -->
    <header class="mb-stack-lg border-b border-neutral-200 pb-8 flex flex-col md:flex-row md:items-end justify-between gap-6">
        <div>
            <span class="label-tiny text-neutral-500 text-xs block mb-2">{{ __trans('Akun Saya', 'My Account') }}</span>
            <h1 class="font-display text-5xl md:text-7xl uppercase italic leading-none text-[#121212]">Your Dashboard</h1>
            <p class="font-sans text-neutral-500 text-sm mt-4">
                {{ __trans('Halo,', 'Hello,') }} <strong class="text-[#121212]">{{ Auth::user()->name }}</strong>. {{ __trans('Pesanan dan profil pengiriman Anda ada di sini.', 'Your orders and shipping profile are here.') }}
            </p>
        </div>
        <div>
            <form action="{{ route('logout') }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="label-tiny border border-[#121212]/20 text-[#121212] px-6 py-3 hover:bg-[#121212] hover:text-white transition-all duration-300 cursor-pointer rounded-full">
                    LOGOUT
                </button>
            </form>
        </div>
    </header>

    @if (session('welcome'))
        <div class="bg-green-50 border border-green-200 text-green-700 px-6 py-4 mb-8 text-xs uppercase tracking-widest font-bold">
            {{ session('welcome') }}
        </div>
    @endif

    @if (session('status'))
        <div class="bg-green-50 border border-green-200 text-green-700 px-6 py-4 mb-8 text-xs uppercase tracking-widest font-bold">
            {{ session('status') }}
        </div>
    @endif

    <!-- Content Area -->
    <div class="grid grid-cols-12 gap-gutter items-start mt-8">
        <!-- Left Column: Edit Profile & Address -->
        <div class="col-span-12 lg:col-span-4 space-y-6 mb-8 lg:mb-0">
            <h2 class="label-tiny text-neutral-800 font-bold">{{ __trans('Profil Pengiriman', 'Shipping Profile') }}</h2>
            <div class="border border-neutral-200 p-6 bg-[#F9F9F9]">
                <form action="{{ route('customer.profile.update') }}" method="POST" class="space-y-4 font-sans text-sm text-neutral-700">
                    @csrf
                    <div class="flex flex-col gap-1.5">
                        <label class="label-tiny text-[10px] text-neutral-500">{{ __trans('Nama Lengkap', 'Full Name') }}</label>
                        <input type="text" name="name" value="{{ Auth::user()->name }}" class="w-full py-2.5 px-4 outline-none border border-neutral-300 text-[#121212] focus:ring-0 focus:border-[#121212] bg-white transition-all" required>
                        @error('name')
                            <span class="text-xs text-red-500 uppercase tracking-wider">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="flex flex-col gap-1.5">
                        <label class="label-tiny text-[10px] text-neutral-500">{{ __trans('Nomor HP', 'Phone Number') }}</label>
                        <input type="text" name="phone" value="{{ Auth::user()->phone }}" class="w-full py-2.5 px-4 outline-none border border-neutral-300 text-[#121212] focus:ring-0 focus:border-[#121212] bg-white transition-all" placeholder="08XXXXXXXXXX" required>
                        @error('phone')
                            <span class="text-xs text-red-500 uppercase tracking-wider">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="flex flex-col gap-1.5">
                        <label class="label-tiny text-[10px] text-neutral-500">{{ __trans('Alamat Pengiriman', 'Shipping Address') }}</label>
                        <textarea name="address" class="w-full py-2.5 px-4 outline-none border border-neutral-300 text-[#121212] focus:ring-0 focus:border-[#121212] bg-white transition-all resize-none min-h-[80px]">{{ Auth::user()->address }}</textarea>
                        @error('address')
                            <span class="text-xs text-red-500 uppercase tracking-wider">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="flex flex-col gap-1.5 relative">
                        <label class="label-tiny text-[10px] text-neutral-500">{{ __trans('Cari Wilayah (Kecamatan, Kota, atau Kode Pos)', 'Search Region (District, City, or Postal Code)') }}</label>
                        <input id="area-search" type="text" class="w-full py-2.5 px-4 outline-none border border-neutral-300 text-[#121212] focus:ring-0 focus:border-[#121212] bg-white transition-all" placeholder="{{ __trans('Ketik minimal 3 karakter untuk mencari...', 'Type at least 3 characters to search...') }}" autocomplete="off" value="{{ Auth::user()->biteship_area_name ?? '' }}" required>
                        <div id="area-suggestions" class="absolute left-0 right-0 top-[100%] z-50 bg-[#FFFFFF] border border-neutral-300 max-h-48 overflow-y-auto hidden shadow-lg">
                            <!-- suggestions populated dynamically -->
                        </div>
                        <input type="hidden" name="biteship_area_id" id="biteship-area-id" value="{{ Auth::user()->biteship_area_id }}">
                        <input type="hidden" name="biteship_area_name" id="biteship-area-name" value="{{ Auth::user()->biteship_area_name }}">
                        @error('biteship_area_id')
                            <span class="text-xs text-red-500 uppercase tracking-wider">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="flex flex-col gap-1.5">
                        <label class="label-tiny text-[10px] text-neutral-500">{{ __trans('Kota / Kabupaten', 'City / District') }}</label>
                        <input id="city" type="text" name="city" value="{{ Auth::user()->city }}" class="w-full py-2.5 px-4 outline-none border border-neutral-200 text-[#121212] focus:ring-0 bg-neutral-100 transition-all cursor-not-allowed opacity-80" placeholder="{{ __trans('Kota / Kabupaten', 'City / District') }}" required readonly>
                        @error('city')
                            <span class="text-xs text-red-500 uppercase tracking-wider">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="flex flex-col gap-1.5">
                        <label class="label-tiny text-[10px] text-neutral-500">{{ __trans('Kode Pos', 'Postal Code') }}</label>
                        <input id="postal-code" type="text" name="postal_code" value="{{ Auth::user()->postal_code }}" class="w-full py-2.5 px-4 outline-none border border-neutral-200 text-[#121212] focus:ring-0 bg-neutral-100 transition-all cursor-not-allowed opacity-80" placeholder="{{ __trans('Kode Pos', 'Postal Code') }}" required readonly>
                        @error('postal_code')
                            <span class="text-xs text-red-500 uppercase tracking-wider">{{ $message }}</span>
                        @enderror
                    </div>
                    <button type="submit" class="w-full mt-4 bg-[#121212] hover:bg-neutral-800 text-white font-bold text-center py-3.5 uppercase tracking-widest transition-all text-xs label-tiny rounded-full cursor-pointer">
                        {{ __trans('Simpan Perubahan', 'Save Changes') }}
                    </button>
                </form>
            </div>


        </div>

        <!-- Right Column: Order History List -->
        <div class="col-span-12 lg:col-span-8">
            <h2 class="label-tiny text-neutral-800 mb-6 font-bold">{{ __trans('Riwayat Pesanan & Tracking', 'Order History & Tracking') }}</h2>
            
            <div class="border border-neutral-200 bg-white shadow-sm">
                <!-- Table Header (Hanya Desktop) -->
                <div class="hidden md:grid grid-cols-12 gap-4 px-6 py-4 bg-neutral-50 border-b border-neutral-200 label-tiny text-[#121212] text-xs font-bold">
                    <div class="col-span-2">Order ID</div>
                    <div class="col-span-3">Date &amp; Time</div>
                    <div class="col-span-2 text-right">Total Paid</div>
                    <div class="col-span-3 text-center">Fulfillment Status</div>
                    <div class="col-span-2 text-right">Action</div>
                </div>

                <!-- Table Content -->
                <div class="divide-y divide-neutral-100 text-[#121212]">
                    @forelse ($orders as $order)
                        @php
                            $statusStr = (string) $order->status;
                            $statusClass = 'border-neutral-300 text-neutral-500 bg-transparent';
                            if ($statusStr === 'Awaiting Payment') {
                                $statusClass = 'border-[#D7D5D5] text-[#5B5B5B] bg-[#F9F9F9]';
                            } elseif ($statusStr === 'Paid') {
                                $statusClass = 'border-blue-200 text-blue-800 bg-blue-50';
                            } elseif ($statusStr === 'Packing') {
                                $statusClass = 'border-yellow-200 text-yellow-800 bg-yellow-50';
                            } elseif ($statusStr === 'Shipped') {
                                $statusClass = 'border-green-200 text-green-800 bg-green-50';
                            } elseif ($statusStr === 'Delivered') {
                                $statusClass = 'border-emerald-200 text-emerald-800 bg-emerald-50';
                            }

                            $statusLabel = match($statusStr) {
                                'Awaiting Payment' => __trans('Belum Bayar', 'Unpaid'),
                                'Paid'             => __trans('Dibayar', 'Paid'),
                                'Packing'          => __trans('Dikemas', 'Packing'),
                                'Shipped'          => __trans('Dikirim', 'Shipped'),
                                'Delivered'        => __trans('Sampai ✓', 'Delivered ✓'),
                                default            => $statusStr,
                            };
                        @endphp

                        <!-- Tampilan Desktop (Grid Table) -->
                        <div class="hidden md:grid grid-cols-12 gap-4 px-6 py-5 order-row items-center">
                            <!-- Order ID -->
                            <div class="col-span-2 font-mono text-sm font-semibold text-[#121212]">
                                #{{ $order->transaction_id }}
                            </div>
                            
                            <!-- Date & Time -->
                            <div class="col-span-3 text-sm text-neutral-600">
                                {{ $order->created_at->timezone('Asia/Jakarta')->format('M d, Y — H:i') }}
                            </div>
                            
                            <!-- Total Paid -->
                            <div class="col-span-2 text-right font-semibold text-sm text-[#121212]">
                                {{ $order->formatted_total_paid }}
                            </div>
                            
                            <!-- Status -->
                            <div class="col-span-3 flex justify-center">
                                <span class="px-3 py-1 border text-[9px] uppercase font-bold tracking-widest {{ $statusClass }}">
                                    {{ $statusLabel }}
                                </span>
                            </div>
                            
                            <!-- Action Link -->
                            <div class="col-span-2 text-right flex items-center justify-end gap-2">
                                @if ($statusStr === 'Awaiting Payment')
                                    @if ($order->uuid)
                                        <a href="{{ route('order.payment', $order->uuid) }}" class="group inline-flex items-center gap-1.5 bg-white/80 backdrop-blur-md border border-neutral-300/80 text-[#121212] px-3.5 py-1.5 rounded-full text-[10px] font-bold uppercase tracking-widest shadow-sm transition-all duration-300 hover:bg-[#121212] hover:text-white hover:border-[#121212] hover:shadow-[0_0_20px_rgba(18,18,18,0.35)] hover:scale-105 active:scale-95 cursor-pointer">
                                            <span>{{ __trans('BAYAR', 'PAY') }}</span>
                                        </a>
                                        <a href="{{ route('order.invoice.download', $order->uuid) }}?view=1" target="_blank" class="group inline-flex items-center gap-1.5 bg-white/80 backdrop-blur-md border border-neutral-300/80 text-neutral-600 px-3 py-1.5 rounded-full text-[10px] font-bold uppercase tracking-widest shadow-sm transition-all duration-300 hover:bg-[#121212] hover:text-white hover:border-[#121212] hover:shadow-[0_0_20px_rgba(18,18,18,0.35)] hover:scale-105 active:scale-95 cursor-pointer" title="Cetak / Preview Invoice (Ctrl+P)">
                                            <span>INVOICE</span>
                                        </a>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 bg-neutral-100 text-neutral-400 px-3.5 py-1.5 rounded-full text-[10px] font-bold uppercase tracking-widest cursor-not-allowed">
                                            BAYAR
                                        </span>
                                    @endif
                                @else
                                    @if ($order->uuid)
                                        <a href="{{ route('order.tracking', $order->uuid) }}" class="group inline-flex items-center gap-1.5 bg-white/80 backdrop-blur-md border border-neutral-300/80 text-[#121212] px-3.5 py-1.5 rounded-full text-[10px] font-bold uppercase tracking-widest shadow-sm transition-all duration-300 hover:bg-[#121212] hover:text-white hover:border-[#121212] hover:shadow-[0_0_20px_rgba(18,18,18,0.35)] hover:scale-105 active:scale-95 cursor-pointer">
                                            <span>{{ __trans('LACAK', 'TRACK') }}</span>
                                        </a>
                                        <a href="{{ route('order.invoice.download', $order->uuid) }}?view=1" target="_blank" class="group inline-flex items-center gap-1.5 bg-white/80 backdrop-blur-md border border-neutral-300/80 text-neutral-600 px-3 py-1.5 rounded-full text-[10px] font-bold uppercase tracking-widest shadow-sm transition-all duration-300 hover:bg-[#121212] hover:text-white hover:border-[#121212] hover:shadow-[0_0_20px_rgba(18,18,18,0.35)] hover:scale-105 active:scale-95 cursor-pointer" title="Cetak / Preview Invoice (Ctrl+P)">
                                            <span>INVOICE</span>
                                        </a>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 bg-neutral-100 text-neutral-400 px-3.5 py-1.5 rounded-full text-[10px] font-bold uppercase tracking-widest cursor-not-allowed">
                                            LACAK
                                        </span>
                                    @endif
                                @endif
                            </div>
                        </div>

                        <!-- Tampilan Mobile (Card-like layout) -->
                        <div class="block md:hidden p-5 space-y-4 order-row">
                            <div class="flex justify-between items-center">
                                <span class="font-mono text-xs font-bold text-[#121212]">#{{ $order->transaction_id }}</span>
                                <span class="px-2.5 py-0.5 border text-[8px] uppercase font-bold tracking-wider {{ $statusClass }}">
                                    {{ $statusLabel }}
                                </span>
                            </div>
                            
                            <div class="flex justify-between text-xs text-neutral-500">
                                <div>
                                    <p class="text-[9px] uppercase tracking-wider text-neutral-400 font-sans">Date &amp; Time</p>
                                    <p class="font-semibold text-neutral-700 mt-0.5">{{ $order->created_at->timezone('Asia/Jakarta')->format('M d, Y — H:i') }}</p>
                                </div>
                                <div class="text-right">
                                    <p class="text-[9px] uppercase tracking-wider text-neutral-400 font-sans">Total Paid</p>
                                    <p class="font-bold text-[#121212] mt-0.5">{{ $order->formatted_total_paid }}</p>
                                </div>
                            </div>
                            
                            <div class="pt-2 border-t border-neutral-100 flex justify-end gap-2">
                                @if ($statusStr === 'Awaiting Payment')
                                    @if ($order->uuid)
                                        <a href="{{ route('order.payment', $order->uuid) }}" class="group inline-flex items-center gap-1.5 bg-white/80 backdrop-blur-md border border-neutral-300/80 text-[#121212] px-3.5 py-2 rounded-full text-[10px] font-bold uppercase tracking-widest shadow-sm transition-all duration-300 hover:bg-[#121212] hover:text-white hover:border-[#121212] hover:shadow-[0_0_20px_rgba(18,18,18,0.35)] hover:scale-105 active:scale-95 cursor-pointer">
                                            {{ __trans('Bayar', 'PAY') }}
                                        </a>
                                        <a href="{{ route('order.invoice.download', $order->uuid) }}?view=1" target="_blank" class="group inline-flex items-center gap-1.5 bg-white/80 backdrop-blur-md border border-neutral-300/80 text-neutral-600 px-3.5 py-2 rounded-full text-[10px] font-bold uppercase tracking-widest shadow-sm transition-all duration-300 hover:bg-[#121212] hover:text-white hover:border-[#121212] hover:shadow-[0_0_20px_rgba(18,18,18,0.35)] hover:scale-105 active:scale-95 cursor-pointer" title="Cetak / Preview Invoice">
                                            Invoice
                                        </a>
                                    @else
                                        <span class="inline-block bg-neutral-200 text-neutral-400 text-center px-4 py-1.5 rounded-full font-bold text-[9px] uppercase tracking-wider cursor-not-allowed">
                                            {{ __trans('Bayar', 'PAY') }}
                                        </span>
                                    @endif
                                @else
                                    @if ($order->uuid)
                                        <a href="{{ route('order.tracking', $order->uuid) }}" class="group inline-flex items-center gap-1.5 bg-white/80 backdrop-blur-md border border-neutral-300/80 text-[#121212] px-3.5 py-2 rounded-full text-[10px] font-bold uppercase tracking-widest shadow-sm transition-all duration-300 hover:bg-[#121212] hover:text-white hover:border-[#121212] hover:shadow-[0_0_20px_rgba(18,18,18,0.35)] hover:scale-105 active:scale-95 cursor-pointer">
                                            {{ __trans('Lacak', 'TRACK') }}
                                        </a>
                                        <a href="{{ route('order.invoice.download', $order->uuid) }}?view=1" target="_blank" class="group inline-flex items-center gap-1.5 bg-white/80 backdrop-blur-md border border-neutral-300/80 text-neutral-600 px-3.5 py-2 rounded-full text-[10px] font-bold uppercase tracking-widest shadow-sm transition-all duration-300 hover:bg-[#121212] hover:text-white hover:border-[#121212] hover:shadow-[0_0_20px_rgba(18,18,18,0.35)] hover:scale-105 active:scale-95 cursor-pointer" title="Cetak / Preview Invoice">
                                            Invoice
                                        </a>
                                    @else
                                        <span class="inline-block border border-neutral-200 text-neutral-400 text-center px-4 py-1.5 rounded-full font-semibold text-[9px] uppercase tracking-wider cursor-not-allowed">
                                            {{ __trans('Lacak', 'TRACK') }}
                                        </span>
                                    @endif
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="p-16 text-center text-neutral-500 font-sans text-sm">
                            You haven't placed any orders yet. <a href="{{ route('shop') }}" class="text-[#121212] font-semibold underline underline-offset-4">Explore our beans</a>.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</main>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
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
                    suggestionsDiv.innerHTML = '<div class="p-3 text-xs text-neutral-500">Mencari wilayah...</div>';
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
                                        <div class="suggestion-item p-3 cursor-pointer border-b border-neutral-100 hover:bg-neutral-50 text-[#121212] transition-colors text-xs font-sans" 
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
                                    });
                                });
                            } else {
                                suggestionsDiv.innerHTML = '<div class="p-3 text-xs text-neutral-500">Tidak ada wilayah yang cocok.</div>';
                            }
                        })
                        .catch(err => {
                            console.error('Error searching areas:', err);
                            suggestionsDiv.innerHTML = '<div class="p-3 text-xs text-red-500">Gagal memuat hasil.</div>';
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
    });
</script>
@endsection
