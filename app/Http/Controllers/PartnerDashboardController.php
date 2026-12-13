<?php

namespace App\Http\Controllers;

use App\Exports\SalesReportExport;
use App\Models\RestockRequest;
use App\Services\SalesReport;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class PartnerDashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $totalProducts = $user->products()->count();

        // Habis = stok 0 atau status ditandai tidak tersedia
        $outOfStock = $user->products()
            ->where(fn($q) => $q->where('stock', 0)->orWhere('is_available', false))
            ->count();

        // Permintaan restock yang belum dikirim notifikasinya
        $pendingRestock = RestockRequest::whereNull('notified_at')
            ->whereHas('product', fn($q) => $q->where('user_id', $user->id))
            ->count();

        // Jumlah pesanan yang dibuat hari ini oleh pelanggan untuk mitra
        $ordersToday = \App\Models\Order::where('partner_id', $user->id)
            ->whereDate('created_at', today())
            ->count();

        $unreadMessages = \App\Models\Message::whereNull('read_at')
            ->where('sender_id', '!=', $user->id)
            ->whereHas('conversation', fn($q) => $q->where('partner_id', $user->id))
            ->count();

        // Laporan penjualan + produk sering habis
        $report      = SalesReport::build($user->id, $request->query('period', 'hari'));
        $frequentOut = SalesReport::frequentlyOutOfStock($user->id, 5);

        return view('partner.dashboard', compact(
            'totalProducts',
            'outOfStock',
            'pendingRestock',
            'ordersToday',
            'unreadMessages',
            'report',
            'frequentOut'
        ));
    }

    public function export(Request $request, string $format)
    {
        $user   = $request->user();
        $report = SalesReport::build($user->id, $request->query('period', 'bulan'));
        $out    = SalesReport::frequentlyOutOfStock($user->id, 10);
        $name   = 'laporan-penjualan-' . $report['period'] . '-' . now()->format('Ymd');

        if ($format === 'pdf') {
            return Pdf::loadView('partner.reports.sales-pdf', compact('report', 'out', 'user'))
                ->download($name . '.pdf');
        }

        return Excel::download(new SalesReportExport($report, $out, $user), $name . '.xlsx');
    }
}
