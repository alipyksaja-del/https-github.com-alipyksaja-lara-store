@extends('layouts.app')

@section('content')
    <div class="container">
        <header class="topbar">
            <div class="logo-line">
                <div class="mini-mark">SA</div>
                <div>
                    <div>Proses Pesanan</div>
                    <span class="muted">{{ $order->invoice_number }}</span>
                </div>
            </div>
            <a class="button secondary" href="{{ route('kasir.orders.index') }}">Kembali</a>
        </header>

        <main class="panel">
            @if (session('status'))
                <div class="success">{{ session('status') }}</div>
            @endif

            <section class="hero">
                <div>
                    <span class="eyebrow">Pelanggan</span>
                    <h2>{{ $order->user->name }}</h2>
                    <p class="muted">{{ $order->user->email }}</p>
                </div>
                <span class="role-pill">{{ str_replace('_', ' ', $order->status) }}</span>
            </section>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>Harga</th>
                            <th>Jumlah</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($order->items as $item)
                            <tr>
                                <td>{{ $item->product_name }}</td>
                                <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                <td>{{ $item->quantity }}</td>
                                <td>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <section class="stats">
                <article class="stat">
                    <strong>Rp {{ number_format($order->total, 0, ',', '.') }}</strong>
                    <span class="muted">Total</span>
                </article>
                <article class="stat">
                    <strong>Rp {{ number_format($order->paid_amount, 0, ',', '.') }}</strong>
                    <span class="muted">Dibayar</span>
                </article>
                <article class="stat">
                    <strong>Rp {{ number_format($order->change_amount, 0, ',', '.') }}</strong>
                    <span class="muted">Kembalian</span>
                </article>
            </section>

            <form method="POST" action="{{ route('kasir.orders.update', $order) }}">
                @csrf
                @method('PATCH')
                <div class="form-grid">
                    <div class="field">
                        <label>Status Pesanan</label>
                        <select name="status" required>
                            <option value="diproses" @selected($order->status === 'diproses')>Diproses</option>
                            <option value="selesai" @selected($order->status === 'selesai')>Selesai</option>
                            <option value="dibatalkan" @selected($order->status === 'dibatalkan')>Dibatalkan</option>
                        </select>
                    </div>
                </div>
                <div class="toolbar">
                    <button class="button" type="submit">Update Status Pesanan</button>
                </div>
            </form>
        </main>
    </div>
@endsection