@extends('layouts.app')

@section('content')
    <div class="container">
        <header class="topbar">
            <div class="logo-line">
                <div class="mini-mark">SA</div>
                <div>
                    <div>Keranjang Belanja</div>
                    <span class="muted">Periksa jumlah produk sebelum checkout</span>
                </div>
            </div>
            <div class="nav-actions">
                <a class="button secondary" href="{{ route('user.catalog') }}">Katalog</a>
                <a class="button" href="{{ route('user.checkout') }}">Checkout</a>
            </div>
        </header>

        <main class="panel">
            @if (session('status'))
                <div class="success">{{ session('status') }}</div>
            @endif
            @if ($errors->any())
                <div class="error">{{ $errors->first() }}</div>
            @endif

            @if ($cart === [])
                <p>Keranjang masih kosong.</p>
            @else
                <form method="POST" action="{{ route('user.cart.update') }}">
                    @csrf
                    @method('PATCH')
                    <div class="table-wrap">
                        <table>
                            <thead>
                                <tr>
                                    <th>Produk</th>
                                    <th>Harga</th>
                                    <th>Jumlah</th>
                                    <th>Subtotal</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($cart as $productId => $item)
                                    <tr>
                                        <td>
                                            <div class="inline-actions">
                                                <img src="{{ asset($item['image_path']) }}" alt="{{ $item['name'] }}" style="width:72px;height:60px;object-fit:cover;border-radius:14px">
                                                <strong>{{ $item['name'] }}</strong>
                                            </div>
                                        </td>
                                        <td>Rp {{ number_format($item['price'], 0, ',', '.') }}</td>
                                        <td><input type="number" name="quantities[{{ $productId }}]" value="{{ $item['quantity'] }}" min="1" style="max-width:110px" required></td>
                                        <td>Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}</td>
                                        <td>
                                            <button class="button secondary" form="remove-{{ $productId }}" type="submit">Hapus</button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="toolbar">
                        <h2>Total Rp {{ number_format($total, 0, ',', '.') }}</h2>
                        <div class="inline-actions">
                            <button class="button secondary" type="submit">Update Keranjang</button>
                            <a class="button" href="{{ route('user.checkout') }}">Lanjut Checkout</a>
                        </div>
                    </div>
                </form>

                @foreach ($cart as $productId => $item)
                    <form id="remove-{{ $productId }}" method="POST" action="{{ route('user.cart.remove', $productId) }}">
                        @csrf
                        @method('DELETE')
                    </form>
                @endforeach
            @endif
        </main>
    </div>
@endsection