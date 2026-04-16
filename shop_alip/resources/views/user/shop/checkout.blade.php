@extends('layouts.app')

@section('content')
    <div class="container">
        <header class="topbar">
            <div class="logo-line">
                <div class="mini-mark">SA</div>
                <div>
                    <div>Checkout</div>
                    <span class="muted">Pilih pembayaran dan selesaikan pesanan</span>
                </div>
            </div>
            <a class="button secondary" href="{{ route('user.cart') }}">Kembali</a>
        </header>

        <main class="panel">
            @if ($errors->any())
                <div class="error">{{ $errors->first() }}</div>
            @endif

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>Jumlah</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($cart as $item)
                            <tr>
                                <td>{{ $item['name'] }}</td>
                                <td>{{ $item['quantity'] }}</td>
                                <td>Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <form method="POST" action="{{ route('user.checkout.process') }}">
                @csrf
                <div class="form-grid">
                    <div class="field">
                        <label>Metode Pembayaran</label>
                        <select name="payment_method" required>
                            <option value="tunai">Tunai</option>
                            <option value="transfer">Transfer Bank</option>
                            <option value="e_wallet">E-Wallet</option>
                        </select>
                    </div>
                    <div class="field">
                        <label>Nominal Bayar</label>
                        <input type="number" name="paid_amount" value="{{ old('paid_amount', $total) }}" min="{{ $total }}" step="100" required>
                    </div>
                    <div class="field full">
                        <label>Catatan Pesanan</label>
                        <textarea name="notes">{{ old('notes') }}</textarea>
                    </div>
                </div>
                <div class="toolbar">
                    <h2>Total Rp {{ number_format($total, 0, ',', '.') }}</h2>
                    <button class="button" type="submit">Bayar & Checkout</button>
                </div>
            </form>
        </main>
    </div>
@endsection