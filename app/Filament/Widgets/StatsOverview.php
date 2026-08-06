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

        // Satu query agregat untuk pendapatan + jumlah pesanan
        $ordersQuery = Order::query()
            ->whereIn('status', ['Paid', 'Packing', 'Shipped', 'Delivered']);

        if ($startDate) {
            $ordersQuery->where('created_at', '>=', Carbon::parse($startDate)->startOfDay());
        }

        if ($endDate) {
            $ordersQuery->where('created_at', '<=', Carbon::parse($endDate)->endOfDay());
        }

        $aggregate = (clone $ordersQuery)
            ->selectRaw('COALESCE(SUM(total_paid), 0) as revenue, COUNT(*) as total_orders')
            ->first();

        $totalRevenue = (float) ($aggregate->revenue ?? 0);
        $totalOrders = (int) ($aggregate->total_orders ?? 0);

        // Total QTY produk terjual via subquery (JOIN), tidak perlu memuat
        // seluruh ID order ke memori seperti pluck()->whereIn() sebelumnya.
        $totalProductsSold = OrderItem::query()
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->whereIn('orders.status', ['Paid', 'Packing', 'Shipped', 'Delivered'])
            ->when($startDate, fn ($q) => $q->where('orders.created_at', '>=', Carbon::parse($startDate)->startOfDay()))
            ->when($endDate, fn ($q) => $q->where('orders.created_at', '<=', Carbon::parse($endDate)->endOfDay()))
            ->sum('order_items.quantity');

        return [
            Stat::make('Pendapatan Penjualan', 'Rp. ' . number_format($totalRevenue, 0, ',', '.'))
                ->description('Total omzet dari pesanan lunas/selesai')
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
        ];
    }
}
