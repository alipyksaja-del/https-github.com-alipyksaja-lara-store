<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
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
                ['label' => 'Total Produk', 'value' => Product::count()],
                ['label' => 'Total User', 'value' => User::count()],
                ['label' => 'Total Pesanan', 'value' => Order::count()],
            ],
            'actions' => [
                ['label' => 'CRUD Produk', 'url' => route('admin.products.index')],
                ['label' => 'CRUD User', 'url' => route('admin.users.index')],
                ['label' => 'Pantau dashboard', 'url' => route('admin.dashboard')],
            ],
        ]);
    }

    public function kasir(): View
    {
        return view('dashboard', [
            'title' => 'Dashboard Kasir',
            'subtitle' => 'Proses transaksi penjualan dan pantau pembayaran pelanggan.',
            'role' => 'kasir',
            'stats' => [
                ['label' => 'Menunggu Diproses', 'value' => Order::where('status', 'menunggu_kasir')->count()],
                ['label' => 'Sedang Diproses', 'value' => Order::where('status', 'diproses')->count()],
                ['label' => 'Selesai', 'value' => Order::where('status', 'selesai')->count()],
            ],
            'actions' => [
                ['label' => 'Proses pesanan user', 'url' => route('kasir.orders.index')],
                ['label' => 'Pesanan selesai', 'url' => route('kasir.orders.index', ['status' => 'selesai'])],
                ['label' => 'Pesanan dibatalkan', 'url' => route('kasir.orders.index', ['status' => 'dibatalkan'])],
            ],
        ]);
    }

    public function user(): View
    {
        return view('dashboard', [
            'title' => 'Dashboard User',
            'subtitle' => 'Lihat informasi akun, status pesanan, dan riwayat pembelian.',
            'role' => 'user',
            'stats' => [
                ['label' => 'Produk Tersedia', 'value' => Product::where('is_active', true)->count()],
                ['label' => 'Keranjang', 'value' => array_sum(array_column(session('cart', []), 'quantity'))],
                ['label' => 'Pesanan Saya', 'value' => Order::where('user_id', auth()->id())->count()],
            ],
            'actions' => [
                ['label' => 'Lihat katalog produk', 'url' => route('user.catalog')],
                ['label' => 'Buka keranjang', 'url' => route('user.cart')],
                ['label' => 'Riwayat pesanan & struk', 'url' => route('user.orders')],
            ],
        ]);
    }
}