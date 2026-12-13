<?php

namespace App\Http\Controllers;

class HomeController extends Controller
{
    public function index()
    {
        $features = [
            ['icon' => 'stock',   'title' => 'Cek stok pasti',       'text' => 'Lihat ketersediaan barang sebelum berangkat ke toko.'],
            ['icon' => 'chat',    'title' => 'Komunikasi langsung',  'text' => 'Tanya dan pesan langsung ke pemilik toko.'],
            ['icon' => 'restock', 'title' => 'Info restock',         'text' => 'Dapatkan kabar saat barang favorit tersedia lagi.'],
            ['icon' => 'bag',     'title' => 'Belanja praktis',      'text' => 'Pesan dari rumah, ambil di toko saat siap.'],
        ];

        $steps = [
            ['title' => 'Cari toko atau barang', 'text' => 'Ketik nama toko atau kata kunci, lalu pilih toko terdekat.'],
            ['title' => 'Cek stok dan pesan',    'text' => 'Pastikan barangnya ada, lalu kirim pesanan ke pemilik toko.'],
            ['title' => 'Ambil di toko',         'text' => 'Datang saat pesanan siap dan bayar langsung di toko.'],
        ];

        return view('home', compact('features', 'steps'));
    }
}
