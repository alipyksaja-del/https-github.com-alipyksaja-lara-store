<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        return redirect()->route($request->user()->role.'.dashboard');
    }

    public function admin(): View
    {
        return view('dashboard', [
            'title' => 'Dashboard Admin',
            'subtitle' => 'Kelola pengguna, laporan penjualan, produk, dan pengaturan toko.',
            'role' => 'admin',
            'stats' => [
                ['label' => 'Total Produk', 'value' => '128'],
                ['label' => 'Transaksi Hari Ini', 'value' => '36'],
                ['label' => 'Kasir Aktif', 'value' => '4'],
            ],
            'actions' => ['Kelola data produk', 'Lihat laporan transaksi', 'Atur akun kasir dan user'],
        ]);
    }

    public function kasir(): View
    {
        return view('dashboard', [
            'title' => 'Dashboard Kasir',
            'subtitle' => 'Proses transaksi penjualan dan pantau pembayaran pelanggan.',
            'role' => 'kasir',
            'stats' => [
                ['label' => 'Transaksi Saya', 'value' => '18'],
                ['label' => 'Pendapatan Shift', 'value' => 'Rp 2.450.000'],
                ['label' => 'Produk Terjual', 'value' => '74'],
            ],
            'actions' => ['Buat transaksi baru', 'Cetak struk pembayaran', 'Cek riwayat penjualan'],
        ]);
    }

    public function user(): View
    {
        return view('dashboard', [
            'title' => 'Dashboard User',
            'subtitle' => 'Lihat informasi akun, status pesanan, dan riwayat pembelian.',
            'role' => 'user',
            'stats' => [
                ['label' => 'Pesanan Aktif', 'value' => '2'],
                ['label' => 'Riwayat Belanja', 'value' => '11'],
                ['label' => 'Poin Member', 'value' => '320'],
            ],
            'actions' => ['Lihat pesanan saya', 'Perbarui profil', 'Cek riwayat pembayaran'],
        ]);
    }
}