<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class SalesReport
{
    /**
     * SESUAIKAN dengan tabel Anda.
     * - PAID_STATUSES : status pesanan yang dihitung sebagai pendapatan
     * - TOTAL_COLUMN  : nama kolom total harga di tabel orders
     */
    public const PAID_STATUSES = ['selesai'];
    public const TOTAL_COLUMN = 'total';

    public const PERIODS = [
        'hari'   => 'Hari ini',
        'minggu' => 'Minggu ini',
        'bulan'  => 'Bulan ini',
        'tahun'  => 'Tahun ini',
    ];

    private const DAYS   = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];
    private const MONTHS = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

    public static function range(string $period): array
    {
        $now = now();

        return match ($period) {
            'minggu' => [$now->copy()->startOfWeek(), $now->copy()->endOfWeek()],
            'bulan'  => [$now->copy()->startOfMonth(), $now->copy()->endOfMonth()],
            'tahun'  => [$now->copy()->startOfYear(), $now->copy()->endOfYear()],
            default  => [$now->copy()->startOfDay(), $now->copy()->endOfDay()],
        };
    }

    public static function build(int $partnerId, string $period): array
    {
        $period = array_key_exists($period, self::PERIODS) ? $period : 'hari';
        $col = self::TOTAL_COLUMN;

        // Satu query untuk seluruh tahun ini, lalu disaring di PHP
        [$yearFrom, $yearTo] = self::range('tahun');
        $yearOrders = Order::where('partner_id', $partnerId)
            ->whereIn('status', self::PAID_STATUSES)
            ->whereBetween('created_at', [$yearFrom, $yearTo])
            ->get(['id', 'created_at', $col]);

        $between = fn(Collection $c, Carbon $a, Carbon $b) => $c->filter(
            fn($o) => $o->created_at->between($a, $b)
        );

        $summary = [];
        foreach (array_keys(self::PERIODS) as $key) {
            [$a, $b] = self::range($key);
            $summary[$key] = (float) $between($yearOrders, $a, $b)->sum($col);
        }

        [$from, $to] = self::range($period);
        $orders = $between($yearOrders, $from, $to);
        $total  = (float) $orders->sum($col);
        $count  = $orders->count();

        return [
            'period'  => $period,
            'label'   => self::PERIODS[$period],
            'from'    => $from,
            'to'      => $to,
            'total'   => $total,
            'count'   => $count,
            'average' => $count ? $total / $count : 0,
            'chart'   => self::chart($period, $from, $to, $orders),
            'summary' => $summary,
        ];
    }

    /** Data grafik: [['label' => ..., 'value' => ...], ...] */
    private static function chart(string $period, Carbon $from, Carbon $to, Collection $orders): array
    {
        $col = self::TOTAL_COLUMN;
        $rows = [];

        if ($period === 'hari') {
            $by = $orders->groupBy(fn($o) => $o->created_at->hour);
            for ($h = 0; $h < 24; $h++) {
                $rows[] = ['label' => sprintf('%02d', $h), 'value' => (float) ($by[$h] ?? collect())->sum($col)];
            }
        } elseif ($period === 'tahun') {
            $by = $orders->groupBy(fn($o) => $o->created_at->month);
            foreach (self::MONTHS as $i => $name) {
                $rows[] = ['label' => $name, 'value' => (float) ($by[$i + 1] ?? collect())->sum($col)];
            }
        } else {
            $by = $orders->groupBy(fn($o) => $o->created_at->format('Y-m-d'));
            for ($d = $from->copy(); $d->lte($to); $d->addDay()) {
                $label = $period === 'minggu' ? self::DAYS[$d->dayOfWeekIso - 1] : $d->format('j');
                $rows[] = ['label' => $label, 'value' => (float) ($by[$d->format('Y-m-d')] ?? collect())->sum($col)];
            }
        }

        return $rows;
    }

    /** Produk yang paling sering kehabisan stok */
    public static function frequentlyOutOfStock(int $partnerId, int $limit = 5): Collection
    {
        return Product::where('user_id', $partnerId)
            ->where('stockout_count', '>', 0)
            ->orderByDesc('stockout_count')
            ->orderBy('stock')
            ->limit($limit)
            ->get();
    }
}
