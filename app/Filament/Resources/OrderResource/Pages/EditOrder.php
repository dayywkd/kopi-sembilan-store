<?php

namespace App\Filament\Resources\OrderResource\Pages;

use App\Filament\Resources\OrderResource;
use App\Models\Order;
use App\States\Order\OrderStatus;
use Filament\Actions;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;

class EditOrder extends EditRecord
{
    protected static string $resource = OrderResource::class;

    /**
     * Intercept sebelum data disimpan.
     * Validasi transisi status menggunakan State Machine Spatie.
     * Jika transisi tidak diizinkan, batalkan save dan tampilkan notifikasi error.
     */
    protected function mutateFormDataBeforeSave(array $data): array
    {
        /** @var Order $record */
        $record = $this->getRecord();

        $newStatus = $data['status'] ?? null;

        // Validasi Wajib Isi Resi untuk Status 'Shipped' (Ekspedisi Kurir)
        $courier = $data['courier'] ?? $record->courier;
        $trackingNumber = trim($data['tracking_number'] ?? '');
        $isPickup = ($courier === 'pickup') || str_contains(strtolower($record->shipping_address ?? ''), 'ambil di toko');

        if ($newStatus === 'Shipped' && !$isPickup && empty($trackingNumber)) {
            Notification::make()
                ->title('Nomor Resi Wajib Diisi')
                ->body('Nomor resi pengiriman kurir wajib diisi terlebih dahulu sebelum Anda dapat mengubah status pesanan menjadi **Dikirim (Shipped)**.')
                ->danger()
                ->persistent()
                ->send();

            $this->halt();
        }

        // Ambil status saat ini sebagai string
        $currentStatusString = (string) $record->status;

        if ($newStatus && $newStatus !== $currentStatusString) {
            try {
                // transitionableStates() mengembalikan array nama state yang diizinkan
                // Misal: ['Awaiting Verification', 'Cancelled']
                $allowedTransitions = $record->status->transitionableStates();

                if (!in_array($newStatus, $allowedTransitions)) {
                    Notification::make()
                        ->title('Transisi Status Tidak Diizinkan')
                        ->body(
                            "Status tidak bisa diubah dari **\"{$currentStatusString}\"** menjadi **\"{$newStatus}\"**.\n\n" .
                            "Status yang diizinkan dari sini: " .
                            (count($allowedTransitions) ? implode(', ', $allowedTransitions) : 'Tidak ada (status final)')
                        )
                        ->danger()
                        ->persistent()
                        ->send();

                    $this->halt();
                }
            } catch (\Throwable $e) {
                // Jika state belum terpetakan (misal data lama di DB), log dan lanjutkan
                \Illuminate\Support\Facades\Log::warning(
                    'State machine validation warning pada order #' . $record->transaction_id . ': ' . $e->getMessage()
                );
            }
        }

        return $data;
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('viewCustomerTracking')
                ->label('Lihat Halaman Pelanggan')
                ->icon('heroicon-o-eye')
                ->color('success')
                ->url(fn (Order $record): string => route('order.tracking', ['uuid' => $record->uuid]), shouldOpenInNewTab: true),

            Actions\Action::make('printReceipt')
                ->label('Cetak Invoice')
                ->icon('heroicon-o-printer')
                ->color('info')
                ->url(fn (Order $record): string => route('admin.order.print', $record->transaction_id), shouldOpenInNewTab: true),

            Actions\Action::make('createBiteshipOrder')
                ->label('Order Kurir Biteship')
                ->icon('heroicon-o-truck')
                ->color('primary')
                ->visible(fn (Order $record): bool => 
                    $record->courier !== 'pickup' && 
                    empty($record->biteship_order_id) && 
                    empty($record->tracking_number) && 
                    !in_array((string) $record->status, ['Shipped', 'Delivered', 'Cancelled'])
                )
                ->requiresConfirmation()
                ->modalHeading('Order Kurir via Biteship')
                ->modalDescription('Apakah Anda yakin ingin memproses order pengiriman kurir melalui API Biteship?')
                ->action(function () {
                    /** @var Order $record */
                    $record = $this->getRecord();
                    
                    $res = \App\Services\BiteshipService::createOrder($record);

                    if (!empty($res['success'])) {
                        Notification::make()
                            ->title('Order Biteship Berhasil Diproses')
                            ->body($res['message'] ?? 'Order kurir berhasil dikirim ke Biteship.')
                            ->success()
                            ->send();

                        $this->refreshFormData(['tracking_number', 'status']);
                    } else {
                        Notification::make()
                            ->title('Gagal Order Biteship')
                            ->body($res['message'] ?? 'Terjadi kesalahan saat menghubungi API Biteship.')
                            ->danger()
                            ->persistent()
                            ->send();
                    }
                }),

            Actions\Action::make('openBiteshipDashboard')
                ->label('Buka Dashboard Biteship')
                ->icon('heroicon-o-arrow-top-right-on-square')
                ->color('gray')
                ->url('https://dashboard.biteship.com', shouldOpenInNewTab: true),

            Actions\DeleteAction::make(),
        ];
    }
}
