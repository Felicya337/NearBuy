<?php

namespace App\Services;

use App\Models\Order;
use App\Models\StockOutEvent;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class SalesReport
{
    /** Status pesanan yang dihitung sebagai pendapatan. SESUAIKAN dengan data Anda. */
    public const REVENUE_STATUSES = ['selesai'];

    /** Nama kolom total harga pada tabel orders. SESUAIKAN jika berbeda. */
    public const TOTAL_COLUMN = 'subtotal';

    public const PERIODS = [
        'hari'   => 'Hari Ini',
        'minggu' => 'Minggu Ini',
        'bulan'  => 'Bulan Ini',
        'tahun'  => 'Tahun Ini',
    ];

    public static function build(int $partnerId, string $period = 'hari'): array
    {
        $period = array_key_exists($period, self::PERIODS) ? $period : 'hari';
        $now = Carbon::now()->locale('id');

        switch ($period) {
            case 'minggu':
                $from = $now->copy()->startOfWeek();
                $to = $now->copy()->endOfWeek();
                $keyFmt = 'Y-m-d';
                $labelFmt = 'D';
                $step = '1 day';
                break;
            case 'bulan':
                $from = $now->copy()->startOfMonth();
                $to = $now->copy()->endOfMonth();
                $keyFmt = 'Y-m-d';
                $labelFmt = 'j';
                $step = '1 day';
                break;
            case 'tahun':
                $from = $now->copy()->startOfYear();
                $to = $now->copy()->endOfYear();
                $keyFmt = 'Y-m';
                $labelFmt = 'M';
                $step = '1 month';
                break;
            default:
                $from = $now->copy()->startOfDay();
                $to = $now->copy()->endOfDay();
                $keyFmt = 'H';
                $labelFmt = 'H';
                $step = '1 hour';
        }

        // Siapkan semua bucket supaya grafik tidak bolong
        $buckets = [];
        for ($d = $from->copy(); $d <= $to; $d = $d->copy()->modify('+' . $step)) {
            $buckets[$d->format($keyFmt)] = [
                'label' => $d->translatedFormat($labelFmt),
                'total' => 0,
                'count' => 0,
            ];
        }

        $orders = Order::where('partner_id', $partnerId)
            ->whereBetween('created_at', [$from, $to])
            ->whereIn('status', self::REVENUE_STATUSES)
            ->get(['id', 'created_at', self::TOTAL_COLUMN]);

        foreach ($orders as $o) {
            $k = $o->created_at->format($keyFmt);
            if (isset($buckets[$k])) {
                $buckets[$k]['total'] += (float) $o->{self::TOTAL_COLUMN};
                $buckets[$k]['count']++;
            }
        }

        $revenue = (float) $orders->sum(self::TOTAL_COLUMN);
        $count   = $orders->count();
        $chart   = array_values($buckets);

        return [
            'period'  => $period,
            'label'   => self::PERIODS[$period],
            'range'   => $from->translatedFormat('d M Y') . ($period === 'hari' ? '' : ' - ' . $to->translatedFormat('d M Y')),
            'revenue' => $revenue,
            'orders'  => $count,
            'average' => $count ? $revenue / $count : 0,
            'chart'   => $chart,
            'max'     => max(array_column($chart, 'total') ?: [0]),
        ];
    }

    /** Produk yang paling sering habis dalam 90 hari terakhir. */
    public static function frequentlyOutOfStock(int $partnerId, int $limit = 5): array
    {
        return StockOutEvent::where('user_id', $partnerId)
            ->where('occurred_at', '>=', now()->subDays(90))
            ->select('product_id', DB::raw('COUNT(*) as times'), DB::raw('MAX(occurred_at) as last_at'))
            ->groupBy('product_id')
            ->orderByDesc('times')
            ->limit($limit)
            ->with('product:id,name,stock,is_available')
            ->get()
            ->filter(fn($e) => $e->product)
            ->map(fn($e) => [
                'name'   => $e->product->name,
                'times'  => (int) $e->times,
                'last_at' => Carbon::parse($e->last_at)->locale('id')->translatedFormat('d M Y H:i'),
                'is_out' => $e->product->stock <= 0 || ! $e->product->is_available,
            ])
            ->values()
            ->all();
    }
}
