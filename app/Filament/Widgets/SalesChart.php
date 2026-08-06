<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use Filament\Widgets\ChartWidget;
use Filament\Widgets\Concerns\InteractsWithPageFilters;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class SalesChart extends ChartWidget
{
    use InteractsWithPageFilters;

    protected static ?string $heading = 'Grafik Hasil Penjualan';

    public function getHeading(): string
    {
        $startDate = $this->filters['startDate'] ?? null;
        $endDate = $this->filters['endDate'] ?? null;

        $start = $startDate ? Carbon::parse($startDate)->startOfDay() : now()->subDays(30)->startOfDay();
        $end = $endDate ? Carbon::parse($endDate)->endOfDay() : now()->endOfDay();

        return $start->diffInDays($end) > 90
            ? 'Grafik Hasil Penjualan (Mingguan)'
            : 'Grafik Hasil Penjualan (Harian)';
    }

    protected int | string | array $columnSpan = [
        'md' => 1,
        'lg' => 1,
    ];

    protected function getData(): array
    {
        $startDate = $this->filters['startDate'] ?? null;
        $endDate = $this->filters['endDate'] ?? null;

        $start = $startDate ? Carbon::parse($startDate)->startOfDay() : now()->subDays(30)->startOfDay();
        $end = $endDate ? Carbon::parse($endDate)->endOfDay() : now()->endOfDay();

        $salesData = Order::query()
            ->select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('SUM(total_paid) as total_sales')
            )
            ->whereIn('status', ['Paid', 'Packing', 'Shipped', 'Delivered'])
            ->whereBetween('created_at', [$start, $end])
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get();

        $dataMap = $salesData->pluck('total_sales', 'date')->toArray();

        // Rentang panjang (> 90 hari): agregasikan per minggu di sisi PHP agar
        // jumlah titik data di chart tetap ringan (tidak sampai ratusan titik).
        $isLargeRange = $start->diffInDays($end) > 90;

        $labels = [];
        $data = [];

        if ($isLargeRange) {
            $buckets = [];
            $current = $start->copy()->startOfWeek();
            while ($current->lte($end)) {
                $weekKey = $current->format('Y-m-d');
                $buckets[$weekKey] = 0;
                $current->addWeek();
            }

            foreach ($dataMap as $dateStr => $total) {
                $weekKey = \Illuminate\Support\Carbon::parse($dateStr)->startOfWeek()->format('Y-m-d');
                if (array_key_exists($weekKey, $buckets)) {
                    $buckets[$weekKey] += (float) $total;
                }
            }

            foreach ($buckets as $weekKey => $total) {
                $labels[] = \Illuminate\Support\Carbon::parse($weekKey)->isoFormat('D MMM');
                $data[] = $total;
            }
        } else {
            $current = $start->copy();
            while ($current->lte($end)) {
                $dateStr = $current->format('Y-m-d');
                $labels[] = $current->isoFormat('D MMM');
                $data[] = $dataMap[$dateStr] ?? 0;
                $current->addDay();
            }
        }

        return [
            'datasets' => [
                [
                    'label' => $isLargeRange ? 'Omzet Mingguan (Rp)' : 'Omzet Harian (Rp)',
                    'data' => $data,
                    'borderColor' => '#D97706',
                    'backgroundColor' => 'rgba(217, 119, 6, 0.1)',
                    'fill' => true,
                    'tension' => 0.3,
                    'pointRadius' => $isLargeRange ? 2 : 3,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getOptions(): array
    {
        return [
            // Matikan animasi Chart.js agar canvas tidak terus-menerus
            // dirender ulang (menyebabkan lag saat halaman di-scroll).
            'animation' => false,
            'plugins' => [
                'legend' => [
                    'display' => true,
                ],
            ],
            'scales' => [
                'y' => [
                    'ticks' => [
                        'callback' => fn ($value) => 'Rp ' . number_format((float) $value, 0, ',', '.'),
                    ],
                ],
            ],
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
