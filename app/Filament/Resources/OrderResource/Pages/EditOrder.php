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

        // Ambil status saat ini sebagai string
        $currentStatusString = (string) $record->status;

        if ($newStatus && $newStatus !== $currentStatusString) {
            try {
                // transitionableStates() mengembalikan array nama state yang diizinkan
                // Misal: ['Awaiting Verification', 'Cancelled']
                $allowedTransitions = $record->status->transitionableStates();

                if (!in_array($newStatus, $allowedTransitions)) {
                    Notification::make()
                        ->title('Transisi Status Tidak Diizinkan ⛔')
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
            Actions\DeleteAction::make(),
        ];
    }
}
