<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use App\Models\OrderItem;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Filament\Widgets\Concerns\InteractsWithPageFilters;
use Illuminate\Support\Carbon;

class StatsOverview extends BaseWidget
{
    use InteractsWithPageFilters;

    protected function getStats(): array
    {
        $startDate = $this->filters['startDate'] ?? null;
        $endDate = $this->filters['endDate'] ?? null;

        $query = Order::query()
            ->whereIn('status', ['Paid', 'Packing', 'Shipped', 'Delivered']);

        if ($startDate) {
            $query->where('created_at', '>=', Carbon::parse($startDate)->startOfDay());
        }

        if ($endDate) {
            $query->where('created_at', '<=', Carbon::parse($endDate)->endOfDay());
        }

        // Pendapatan Murni Penjualan Produk (Subtotal dikurangi Diskon, Tanpa Ongkir)
        $totalRevenue = (clone $query)->selectRaw('SUM(subtotal - discount_amount) as total')->value('total') ?? 0;
        $totalOrders = (clone $query)->count();

        // Total QTY produk terjual dalam rentang tanggal
        $orderIds = (clone $query)->pluck('id');
        $totalProductsSold = OrderItem::whereIn('order_id', $orderIds)->sum('quantity');

        // Breakdown Per Metode Pembayaran (Penjualan Produk Murni Tanpa Ongkir)
        $qrisQuery = (clone $query)->where('payment_method', 'QRIS');
        $qrisRevenue = $qrisQuery->selectRaw('SUM(subtotal - discount_amount) as total')->value('total') ?? 0;
        $qrisCount = $qrisQuery->count();

        $bcaQuery = (clone $query)->where('payment_method', 'Transfer BCA');
        $bcaRevenue = $bcaQuery->selectRaw('SUM(subtotal - discount_amount) as total')->value('total') ?? 0;
        $bcaCount = $bcaQuery->count();

        $briQuery = (clone $query)->where('payment_method', 'Transfer BRI');
        $briRevenue = $briQuery->selectRaw('SUM(subtotal - discount_amount) as total')->value('total') ?? 0;
        $briCount = $briQuery->count();

        return [
            Stat::make('Pendapatan Penjualan', 'Rp ' . number_format($totalRevenue, 0, ',', '.'))
                ->description('Omzet murni produk (tanpa ongkos kirim)')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('success'),
            Stat::make('Produk Terjual', number_format($totalProductsSold, 0, ',', '.'))
                ->description('Total unit kopi/barang terjual')
                ->descriptionIcon('heroicon-m-shopping-bag')
                ->color('info'),
            Stat::make('Total Transaksi', number_format($totalOrders, 0, ',', '.'))
                ->description('Total pesanan lunas/selesai')
                ->descriptionIcon('heroicon-m-clipboard-document-check')
                ->color('primary'),

            // Breakdown Spesifik Metode Pembayaran (Murni Penjualan Produk)
            Stat::make('Pembayaran QRIS', 'Rp ' . number_format($qrisRevenue, 0, ',', '.'))
                ->description($qrisCount . ' transaksi lunas via QRIS (omzet produk)')
                ->descriptionIcon('heroicon-m-qr-code')
                ->color('emerald'),
            Stat::make('Pembayaran Transfer BCA', 'Rp ' . number_format($bcaRevenue, 0, ',', '.'))
                ->description($bcaCount . ' transaksi lunas via BCA (omzet produk)')
                ->descriptionIcon('heroicon-m-building-library')
                ->color('blue'),
            Stat::make('Pembayaran Transfer BRI', 'Rp ' . number_format($briRevenue, 0, ',', '.'))
                ->description($briCount . ' transaksi lunas via BRI (omzet produk)')
                ->descriptionIcon('heroicon-m-building-office')
                ->color('amber'),
        ];
    }
}
