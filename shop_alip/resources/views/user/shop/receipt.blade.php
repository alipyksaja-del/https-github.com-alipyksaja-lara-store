@extends('layouts.app')

@section('content')
    <div class="no-print container">
        <header class="topbar">
            <div class="logo-line">
                <div class="mini-mark">SA</div>
                <div>
                    <div>Struk Pembayaran</div>
                    <span class="muted">{{ $order->invoice_number }}</span>
                </div>
            </div>
            <div class="nav-actions">
                <a class="button secondary" href="{{ route('user.orders') }}">Pesanan</a>
                <button class="button" onclick="window.print()">Cetak Struk</button>
            </div>
        </header>
    </div>

    <main class="receipt">
        <h2>Shop Alip</h2>
        <p class="muted">Struk pembayaran resmi</p>
        <div class="receipt-line"><span>Invoice</span><strong>{{ $order->invoice_number }}</strong></div>
        <div class="receipt-line"><span>Pelanggan</span><strong>{{ $order->user->name }}</strong></div>
        <div class="receipt-line"><span>Status</span><strong>{{ str_replace('_', ' ', $order->status) }}</strong></div>
        <div class="receipt-line"><span>Metode</span><strong>{{ strtoupper(str_replace('_', ' ', $order->payment_method)) }}</strong></div>

        <h3>Item</h3>
        @foreach ($order->items as $item)
            <div class="receipt-line">
                <span>{{ $item->product_name }} x {{ $item->quantity }}</span>
                <strong>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</strong>
            </div>
        @endforeach

        <div class="receipt-line"><span>Total</span><strong>Rp {{ number_format($order->total, 0, ',', '.') }}</strong></div>
        <div class="receipt-line"><span>Dibayar</span><strong>Rp {{ number_format($order->paid_amount, 0, ',', '.') }}</strong></div>
        <div class="receipt-line"><span>Kembalian</span><strong>Rp {{ number_format($order->change_amount, 0, ',', '.') }}</strong></div>
        <p class="muted">Terima kasih sudah berbelanja di Shop Alip.</p>
    </main>
@endsection