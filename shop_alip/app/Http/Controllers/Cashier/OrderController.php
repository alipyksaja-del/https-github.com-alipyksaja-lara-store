<?php

namespace App\Http\Controllers\Cashier;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status');
        $orders = Order::with('user', 'items')
            ->when($status, fn ($query) => $query->where('status', $status))
            ->latest()
            ->paginate(12);

        return view('cashier.orders.index', [
            'orders' => $orders,
            'status' => $status,
        ]);
    }

    public function show(Order $order): View
    {
        return view('cashier.orders.show', [
            'order' => $order->load('user', 'items', 'cashier'),
        ]);
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:diproses,selesai,dibatalkan'],
        ]);

        DB::transaction(function () use ($order, $data) {
            if ($data['status'] === 'dibatalkan' && $order->status !== 'dibatalkan') {
                foreach ($order->items as $item) {
                    if ($item->product_id) {
                        Product::whereKey($item->product_id)->increment('stock', $item->quantity);
                    }
                }
            }

            $order->update([
                'status' => $data['status'],
                'cashier_id' => auth()->id(),
                'processed_at' => now(),
            ]);
        });

        return redirect()->route('kasir.orders.show', $order)->with('status', 'Status pesanan berhasil diperbarui.');
    }
}