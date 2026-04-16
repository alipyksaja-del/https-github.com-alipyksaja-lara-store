<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function catalog(Request $request): View
{
    $search = $request->query('search');

    $products = Product::where('is_active', true)
        ->when($search, function ($query, $search) {
            $query->where(function ($subQuery) use ($search) {
                $subQuery->where('name', 'like', '%' . $search . '%')
                    ->orWhere('description', 'like', '%' . $search . '%');
            });
        })
        ->latest()
        ->get();

    return view('user.shop.catalog', [
        'products' => $products,
        'search' => $search,
    ]);
}

    public function cart(): View
    {
        return view('user.shop.cart', [
            'cart' => session('cart', []),
            'total' => $this->cartTotal(),
        ]);
    }

    public function addToCart(Request $request, Product $product): RedirectResponse
    {
        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        if (! $product->is_active || $product->stock < $data['quantity']) {
            return back()->withErrors(['cart' => 'Stok produk tidak mencukupi.']);
        }

        $cart = session('cart', []);
        $currentQuantity = $cart[$product->id]['quantity'] ?? 0;
        $newQuantity = $currentQuantity + $data['quantity'];

        if ($newQuantity > $product->stock) {
            return back()->withErrors(['cart' => 'Jumlah di keranjang melebihi stok tersedia.']);
        }

        $cart[$product->id] = [
            'product_id' => $product->id,
            'name' => $product->name,
            'price' => (float) $product->price,
            'quantity' => $newQuantity,
            'image_path' => $product->image_path,
        ];

        session(['cart' => $cart]);

        if ($request->boolean('checkout_now')) {
            return redirect()->route('user.checkout');
        }

        return redirect()->route('user.cart')->with('status', 'Produk ditambahkan ke keranjang.');
    }

    public function updateCart(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'quantities' => ['required', 'array'],
            'quantities.*' => ['required', 'integer', 'min:1'],
        ]);

        $cart = session('cart', []);

        foreach ($data['quantities'] as $productId => $quantity) {
            $product = Product::find($productId);
            if (! $product || $quantity > $product->stock) {
                return back()->withErrors(['cart' => 'Jumlah produk tidak valid atau stok tidak cukup.']);
            }

            if (isset($cart[$productId])) {
                $cart[$productId]['quantity'] = $quantity;
            }
        }

        session(['cart' => $cart]);

        return redirect()->route('user.cart')->with('status', 'Keranjang berhasil diperbarui.');
    }

    public function removeFromCart(int $productId): RedirectResponse
    {
        $cart = session('cart', []);
        unset($cart[$productId]);
        session(['cart' => $cart]);

        return redirect()->route('user.cart')->with('status', 'Produk dihapus dari keranjang.');
    }

    public function checkout(): View|RedirectResponse
    {
        $cart = session('cart', []);
        if ($cart === []) {
            return redirect()->route('user.catalog')->withErrors(['cart' => 'Keranjang masih kosong.']);
        }

        return view('user.shop.checkout', [
            'cart' => $cart,
            'total' => $this->cartTotal(),
        ]);
    }

    public function processCheckout(Request $request): RedirectResponse
    {
        $cart = session('cart', []);
        if ($cart === []) {
            return redirect()->route('user.catalog')->withErrors(['cart' => 'Keranjang masih kosong.']);
        }

        $data = $request->validate([
            'payment_method' => ['required', 'in:tunai,transfer,e_wallet'],
            'paid_amount' => ['required', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string'],
        ]);

        $total = $this->cartTotal();
        if ($data['paid_amount'] < $total) {
            return back()->withErrors(['paid_amount' => 'Nominal pembayaran kurang dari total belanja.'])->withInput();
        }

        $order = DB::transaction(function () use ($cart, $data, $total) {
            foreach ($cart as $item) {
                $product = Product::lockForUpdate()->find($item['product_id']);
                if (! $product || $product->stock < $item['quantity']) {
                    abort(422, 'Stok produk berubah. Silakan perbarui keranjang.');
                }
                $product->decrement('stock', $item['quantity']);
            }

            $order = Order::create([
                'invoice_number' => 'INV-'.now()->format('YmdHis').'-'.auth()->id(),
                'user_id' => auth()->id(),
                'status' => 'menunggu_kasir',
                'payment_method' => $data['payment_method'],
                'payment_status' => 'lunas',
                'total' => $total,
                'paid_amount' => $data['paid_amount'],
                'change_amount' => $data['paid_amount'] - $total,
                'notes' => $data['notes'] ?? null,
            ]);

            foreach ($cart as $item) {
                $order->items()->create([
                    'product_id' => $item['product_id'],
                    'product_name' => $item['name'],
                    'price' => $item['price'],
                    'quantity' => $item['quantity'],
                    'subtotal' => $item['price'] * $item['quantity'],
                ]);
            }

            return $order;
        });

        session()->forget('cart');

        return redirect()->route('user.receipt', $order)->with('status', 'Checkout berhasil. Pesanan menunggu diproses kasir.');
    }

    public function orders(): View
    {
        return view('user.shop.orders', [
            'orders' => Order::with('items')->where('user_id', auth()->id())->latest()->paginate(10),
        ]);
    }

    public function receipt(Order $order): View
    {
        abort_unless($order->user_id === auth()->id(), 403);

        return view('user.shop.receipt', [
            'order' => $order->load('items', 'user', 'cashier'),
        ]);
    }

    private function cartTotal(): float
    {
        return collect(session('cart', []))->sum(fn (array $item) => $item['price'] * $item['quantity']);
    }
}