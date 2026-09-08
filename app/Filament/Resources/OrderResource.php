<?php

namespace App\Filament\Resources;

use App\Filament\Resources\OrderResource\Pages;
use App\Filament\Resources\OrderResource\RelationManagers;
use App\Models\Order;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Pesanan & Status')
                    ->schema([
                        Forms\Components\TextInput::make('courier')
                            ->disabled()
                            ->label('Metode Pengiriman')
                            ->dehydrated(false)
                            ->formatStateUsing(fn ($state, $record) => $record ? $record->courier_display : ($state ?: 'Kirim Kurir')),
                        Forms\Components\Select::make('status')
                            ->formatStateUsing(fn ($state) => $state instanceof \App\States\Order\OrderStatus ? (string) $state : (string) $state)
                            ->dehydrateStateUsing(fn ($state) => (string) $state)
                            ->options(function ($get, $record) {
                                $courier = $get('courier') ?? ($record ? $record->courier : null);
                                $address = $record ? $record->shipping_address : '';
                                $isPickup = ($courier === 'pickup') || str_contains(strtolower($address ?? ''), 'ambil di toko');

                                return $isPickup ? [
                                    'Awaiting Payment'      => 'Awaiting Payment (Menunggu Pembayaran)',
                                    'Awaiting Verification' => 'Awaiting Verification (Menunggu Verifikasi)',
                                    'Paid'                  => 'Paid (Lunas)',
                                    'Packing'               => 'Sedang Dibuat (Pesanan Diproses Barista)',
                                    'Shipped'               => 'Siap Diambil (Ready For Pickup)',
                                    'Delivered'             => 'Selesai / Telah Diambil (Picked Up)',
                                    'Cancelled'             => 'Cancelled (Dibatalkan)',
                                ] : [
                                    'Awaiting Payment'      => 'Awaiting Payment (Menunggu Pembayaran)',
                                    'Awaiting Verification' => 'Awaiting Verification (Menunggu Verifikasi)',
                                    'Paid'                  => 'Paid (Lunas)',
                                    'Packing'               => 'Dikemas (Sedang Dikemas)',
                                    'Shipped'               => 'Dikirim (Dalam Pengiriman Kurir)',
                                    'Delivered'             => 'Sampai (Pesanan Tiba / Selesai)',
                                    'Cancelled'             => 'Cancelled (Dibatalkan)',
                                ];
                            })
                            ->required(),
                        Forms\Components\Select::make('payment_method')
                            ->options([
                                'Transfer BCA' => 'Transfer BCA',
                                'Transfer BRI' => 'Transfer BRI',
                                'QRIS' => 'QRIS',
                                'Bank Transfer' => 'Bank Transfer (Lama)',
                            ])
                            ->label('Metode Pembayaran')
                            ->required(),
                        Forms\Components\TextInput::make('tracking_number')
                            ->maxLength(255)
                            ->label('Nomor Resi / Waybill ID')
                            ->validationAttribute('Nomor Resi')
                            ->required(fn ($get, $record) => $get('status') === 'Shipped' && ($get('courier') !== 'pickup' && ($record ? $record->courier !== 'pickup' : true)))
                            ->placeholder('Contoh: JNE-123456789 atau ID Resi Biteship')
                            ->helperText('Diisi otomatis jika memakai Biteship, atau dapat diketik manual untuk pengiriman sendiri.')
                            ->hidden(fn ($get, $record) => ($get('courier') === 'pickup') || ($record && $record->courier === 'pickup')),
                        Forms\Components\Placeholder::make('biteship_resi_guide')
                            ->hiddenLabel()
                            ->content(function () {
                                return new \Illuminate\Support\HtmlString('
                                    <style>
                                        .dark .fi-biteship-guide { background-color: #111827 !important; border-color: #374151 !important; color: #ffffff !important; }
                                        .dark .fi-biteship-guide strong, .dark .fi-biteship-guide span, .dark .fi-biteship-guide li { color: #ffffff !important; }
                                        .dark .fi-biteship-guide a { color: #60a5fa !important; }
                                    </style>
                                    <div class="fi-biteship-guide p-4 bg-gray-100 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 rounded-xl space-y-3 mt-2 text-xs sm:text-sm text-gray-900 dark:text-white">
                                        <div class="flex items-center gap-2 font-bold text-sm text-gray-900 dark:text-white">
                                            <svg class="w-5 h-5 text-blue-600 dark:text-blue-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                            </svg>
                                            <span>Panduan Mode Resi & Pengiriman</span>
                                        </div>
                                        <ul class="list-disc pl-5 space-y-1.5 text-gray-800 dark:text-white leading-relaxed">
                                            <li><strong class="text-gray-900 dark:text-white">Mode Otomatis (Biteship API):</strong> Gunakan tombol <em>"Order Kurir Biteship"</em> pada bagian kanan atas untuk memesan kurir secara otomatis. Nomor resi dan status lacak akan ter-update otomatis via webhook.</li>
                                            <li><strong class="text-gray-900 dark:text-white">Mode Manual (Input Resi):</strong> Jika pengiriman JNE/J&T/Sicepat ke konter manual, GoSend Manual atau yang lain masukkan nomor resi pada kolom <em>Nomor Resi / Waybill ID</em> di atas lalu klik Simpan Perubahan.</li>
                                        </ul>
                                        <div class="pt-2.5 border-t border-gray-200 dark:border-gray-700 flex flex-wrap items-center justify-between gap-2">
                                            <span class="text-gray-700 dark:text-gray-200">Lacak paket, cek tarif, atau top up saldo Biteship:</span>
                                            <a href="https://dashboard.biteship.com" target="_blank" rel="noopener noreferrer" class="font-bold text-blue-600 dark:text-blue-400 hover:underline">
                                                Buka Dashboard Biteship &rarr;
                                            </a>
                                        </div>
                                    </div>
                                ');
                            })
                            ->columnSpanFull(),
                    ])->columns(2),

                Forms\Components\Section::make('Detail Produk Yang Dibeli')
                    ->description('Daftar item produk, varian ukuran, jumlah, dan rincian subtotal pembayaran.')
                    ->schema([
                        Forms\Components\Placeholder::make('items_detail')
                            ->hiddenLabel()
                            ->content(fn ($record) => view('filament.order_items_detail', ['record' => $record]))
                    ]),

                Forms\Components\Section::make('Bukti Pembayaran')
                    ->description('Preview foto bukti transfer/QRIS yang diunggah pembeli beserta opsi unduh.')
                    ->schema([
                        Forms\Components\Placeholder::make('payment_proof')
                            ->hiddenLabel()
                            ->content(fn ($record) => view('filament.payment_proof_preview', ['record' => $record]))
                    ])
                    ->collapsible()
                    ->visible(fn ($record) => $record && filled($record->payment_proof_path)),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('transaction_id')
                    ->label('Order ID')
                    ->searchable()
                    ->sortable()
                    ->fontFamily(\Filament\Support\Enums\FontFamily::Mono),
                Tables\Columns\TextColumn::make('first_name')
                    ->label('Nama')
                    ->searchable(query: function (Builder $query, string $search): Builder {
                        return $query->where(function ($q) use ($search) {
                            $q->where('first_name', 'like', "%{$search}%")
                              ->orWhere('last_name', 'like', "%{$search}%");
                        });
                    })
                    ->sortable()
                    ->formatStateUsing(fn ($record) => trim($record->first_name . ' ' . $record->last_name)),
                Tables\Columns\TextColumn::make('email')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('total_paid')
                    ->numeric(decimalPlaces: 0, decimalSeparator: ',', thousandsSeparator: '.')
                    ->prefix('Rp ')
                    ->sortable(),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->formatStateUsing(function (string $state, $record): string {
                        $isPickup = ($record->courier === 'pickup') || str_contains(strtolower($record->shipping_address ?? ''), 'ambil di toko');
                        if ($isPickup) {
                            return match ($state) {
                                'Packing' => 'Sedang Dibuat',
                                'Shipped' => 'Siap Diambil',
                                'Delivered' => 'Telah Diambil',
                                default => $state
                            };
                        }
                        return match ($state) {
                            'Packing' => 'Dikemas',
                            'Shipped' => 'Dikirim',
                            'Delivered' => 'Sampai',
                            default => $state
                        };
                    })

                    ->color(fn (string $state): string => match ($state) {
                        'Awaiting Payment' => 'danger',
                        'Awaiting Verification' => 'warning',
                        'Paid' => 'info',
                        'Packing' => 'gray',
                        'Shipped' => 'primary',
                        'Delivered' => 'success',
                        'Cancelled' => 'danger',
                        default => 'neutral'
                    })
                    ->sortable(),
                Tables\Columns\TextColumn::make('courier')
                    ->label('Metode / Kurir')
                    ->badge()
                    ->formatStateUsing(fn (?string $state, Order $record): string => $record->courier_display)
                    ->color(fn (?string $state, Order $record): string => str_contains(strtolower($record->courier_display), 'ambil di toko') ? 'success' : 'primary')
                    ->sortable(),
                Tables\Columns\TextColumn::make('payment_method')
                    ->label('Metode Bayar')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Transfer BCA' => 'info',
                        'Transfer BRI' => 'success',
                        'QRIS' => 'warning',
                        'Bank Transfer' => 'gray',
                        default => 'neutral'
                    })
                    ->sortable(),
                Tables\Columns\TextColumn::make('phone')
                    ->label('No. Telepon / WA')
                    ->icon('heroicon-m-phone')
                    ->url(function (?string $state): ?string {
                        if (empty($state)) return null;
                        $clean = preg_replace('/[^0-9]/', '', $state);
                        if (str_starts_with($clean, '0')) {
                            $clean = '62' . substr($clean, 1);
                        }
                        return 'https://wa.me/' . $clean;
                    })
                    ->openUrlInNewTab()
                    ->color('success')
                    ->searchable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Tanggal Order')
                    ->formatStateUsing(fn ($state) => $state ? \Illuminate\Support\Carbon::parse($state)->timezone('Asia/Jakarta')->format('d M Y, H:i:s') . ' WIB' : '-')
                    ->sortable(),
                Tables\Columns\IconColumn::make('payment_proof_path')
                    ->label('Bukti Bayar')
                    ->boolean()
                    ->getStateUsing(fn (Order $record): bool => filled($record->payment_proof_path)),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'Awaiting Payment' => 'Awaiting Payment',
                        'Paid' => 'Paid',
                        'Packing' => 'Packing',
                        'Shipped' => 'Shipped',
                        'Delivered' => 'Delivered',
                        'Cancelled' => 'Cancelled',
                    ]),
                Tables\Filters\SelectFilter::make('delivery_method')
                    ->label('Metode Pengiriman')
                    ->options([
                        'courier' => 'Kirim Kurir',
                        'pickup' => 'Ambil di Toko',
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        if (empty($data['value'])) {
                            return $query;
                        }

                        if ($data['value'] === 'pickup') {
                            return $query->where('courier', 'pickup');
                        }

                        return $query->where(function ($q) {
                            $q->where('courier', '!=', 'pickup')
                              ->orWhereNull('courier')
                              ->orWhere('courier', '');
                        });
                    }),
                Tables\Filters\SelectFilter::make('payment_method')
                    ->label('Metode Bayar')
                    ->options([
                        'Transfer BCA' => 'Transfer BCA',
                        'Transfer BRI' => 'Transfer BRI',
                        'QRIS' => 'QRIS',
                        'Bank Transfer' => 'Bank Transfer (Lama)',
                    ])
            ])
            ->actions([
                Tables\Actions\Action::make('createBiteshipOrder')
                    ->label('Kirim via Biteship')
                    ->icon('heroicon-o-truck')
                    ->visible(fn (Order $record): bool => 
                        $record->courier !== 'pickup' && 
                        empty($record->biteship_order_id) && 
                        empty($record->tracking_number) && 
                        !in_array((string) $record->status, ['Shipped', 'Delivered', 'Cancelled'])
                    )
                    ->modalHeading(fn (Order $record) => 'Buat Order Pengiriman Biteship - #' . $record->transaction_id)
                    ->modalDescription('Tindakan ini akan mendaftarkan pengiriman ke API Biteship dan mengambil nomor resi kurir secara otomatis.')
                    ->action(function (Order $record) {
                        $result = \App\Services\BiteshipService::createOrder($record);
                        if ($result['success']) {
                            \Filament\Notifications\Notification::make()
                                ->title('Pengiriman Biteship Berhasil!')
                                ->body($result['message'])
                                ->success()
                                ->send();
                        } else {
                            \Filament\Notifications\Notification::make()
                                ->title('Gagal Membuat Order Biteship')
                                ->body($result['message'])
                                ->danger()
                                ->send();
                        }
                    }),
                Tables\Actions\Action::make('viewCustomerTracking')
                    ->label('Halaman Pelanggan')
                    ->icon('heroicon-o-eye')
                    ->color('success')
                    ->url(fn (Order $record): string => route('order.tracking', ['uuid' => $record->uuid]))
                    ->openUrlInNewTab(),
                Tables\Actions\Action::make('printReceipt')
                    ->label('Cetak Resi')
                    ->icon('heroicon-o-printer')
                    ->color('info')
                    ->url(fn (Order $record): string => route('admin.order.print', $record->transaction_id))
                    ->openUrlInNewTab(),
                Tables\Actions\Action::make('viewPaymentProof')
                    ->label('Lihat Bukti')
                    ->icon('heroicon-o-document-magnifying-glass')
                    ->color('warning')
                    ->visible(fn (Order $record): bool => filled($record->payment_proof_path))
                    ->modalHeading(fn (Order $record): string => 'Preview Bukti Pembayaran - #' . $record->transaction_id)
                    ->modalContent(fn (Order $record) => view('filament.payment_proof_preview', ['record' => $record]))
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel('Tutup'),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListOrders::route('/'),
            'create' => Pages\CreateOrder::route('/create'),
            'edit' => Pages\EditOrder::route('/{record}/edit'),
        ];
    }
}
