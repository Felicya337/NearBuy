<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class SalesReportExport implements FromArray, WithTitle, ShouldAutoSize, WithStyles
{
    public function __construct(private array $report, private array $out, private $user) {}

    public function array(): array
    {
        $r = $this->report;
        $rows = [
            ['Laporan Penjualan - ' . ($this->user->store_name ?: $this->user->name)],
            ['Periode', $r['label'] . ' (' . $r['range'] . ')'],
            ['Total Pendapatan', $r['revenue']],
            ['Jumlah Pesanan', $r['orders']],
            ['Rata-rata per Pesanan', round($r['average'])],
            [],
            ['Rincian', 'Pendapatan (Rp)', 'Pesanan'],
        ];
        foreach ($r['chart'] as $c) {
            $rows[] = [$c['label'], $c['total'], $c['count']];
        }
        $rows[] = [];
        $rows[] = ['Produk Sering Habis (90 hari)', 'Kali Habis', 'Terakhir Habis'];
        foreach ($this->out as $o) {
            $rows[] = [$o['name'], $o['times'], $o['last_at']];
        }
        return $rows;
    }

    public function title(): string
    {
        return 'Laporan Penjualan';
    }

    public function styles(Worksheet $sheet): array
    {
        return [1 => ['font' => ['bold' => true, 'size' => 14]], 7 => ['font' => ['bold' => true]]];
    }
}
