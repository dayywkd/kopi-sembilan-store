<?php

namespace App\Filament\Resources\ProductResource\Pages;

use App\Filament\Resources\ProductResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateProduct extends CreateRecord
{
    protected static string $resource = ProductResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Pastikan harga utama terisi dari varian pertama jika ada
        if (isset($data['sizes']) && is_array($data['sizes']) && count($data['sizes']) > 0) {
            $first = reset($data['sizes']);
            if (isset($first['price'])) {
                $clean = (float) str_replace(['.', ','], '', (string) $first['price']);
                if ($clean > 0 && $clean < 1000) $clean *= 1000;
                $data['price'] = $clean;
            }
        }

        if (!isset($data['price'])) {
            $data['price'] = 0;
        }

        return $data;
    }
}
