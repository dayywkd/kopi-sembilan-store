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
                            ->formatStateUsing(fn ($state) => $state === 'pickup' ? 'Ambil di Toko (Local Pickup)' : (empty($state) ? 'Kirim Kurir' : 'Kirim Kurir (' . strtoupper($state) . ')')),
                        Forms\Components\Select::make('status')
                            ->options(function ($get, $record) {
                                $courier = $get('courier') ?? ($record ? $record->courier : null);
                                $address = $record ? $record->shipping_address : '';
                                $isPickup = ($courier === 'pickup') || str_contains(strtolower($address), 'ambil di toko');

                                $allLabels = $isPickup ? [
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

                                // Jika sedang mengedit record, filter opsi dropdown berdasarkan State Machine
                                if ($record && $record->status instanceof \App\States\Order\OrderStatus) {
                                    try {
                                        $currentStatus = (string) $record->status;
                                        $allowedNext = $record->status->transitionableStates();
                                        $validKeys = array_unique(array_merge([$currentStatus], $allowedNext));

                                        return array_intersect_key($allLabels, array_flip($validKeys));
                                    } catch (\Throwable $e) {
                                        // Fallback ke semua label jika terjadi kegagalan pembacaan state
                                    }
                                }

                                return $allLabels;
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
                            ->label('Nomor Resi / Tracking Number')
                            ->hidden(fn ($get, $record) => ($get('courier') === 'pickup') || ($record && $record->courier === 'pickup')),
                    ])->columns(2),

                Forms\Components\Section::make('Detail Produk Yang Dibeli')
                    ->description('Daftar item produk, varian gilingan, jumlah, dan rincian subtotal pembayaran.')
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
                    ->formatStateUsing(function (?string $state): string {
                        if (empty($state)) {
                            return 'Kirim Kurir';
                        }
                        return $state === 'pickup' ? 'Ambil di Toko' : 'Kirim Kurir (' . strtoupper($state) . ')';
                    })
                    ->color(fn (?string $state): string => $state === 'pickup' ? 'success' : 'primary')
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
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Tanggal Order')
                    ->dateTime()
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
                    ->color('success')
                    ->visible(fn (Order $record): bool => $record->courier !== 'pickup' && empty($record->biteship_order_id))
                    ->requiresConfirmation()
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
