@extends('layouts.app')

@section('content')
    <div class="container">
        <header class="topbar">
            <div class="logo-line">
                <div class="mini-mark">SA</div>
                <div>
                    <div>Katalog Produk</div>
                    <span class="muted">Cari produk, tambah ke keranjang, atau checkout sekarang</span>
                </div>
            </div>
            <div class="nav-actions">
                <a class="button secondary" href="{{ route('user.dashboard') }}">Dashboard</a>
                <a class="button" href="{{ route('user.cart') }}">Keranjang</a>
            </div>
        </header>

        <main class="panel">
            @if (session('status'))
                <div class="success">{{ session('status') }}</div>
            @endif

            @if ($errors->any())
                <div class="error">{{ $errors->first() }}</div>
            @endif

            <form method="GET" action="{{ route('user.catalog') }}" style="margin-bottom: 24px;">
                <div class="toolbar">
                    <div class="field" style="flex: 1; margin-top: 0;">
                        <label for="search">Cari Produk</label>
                        <input
                            id="search"
                            type="text"
                            name="search"
                            value="{{ $search ?? '' }}"
                            placeholder="Cari nama produk atau deskripsi..."
                        >
                    </div>

                    <div class="inline-actions" style="align-self: end;">
                        <button class="button" type="submit">Cari</button>

                        @if (!empty($search))
                            <a class="button secondary" href="{{ route('user.catalog') }}">Reset</a>
                        @endif
                    </div>
                </div>
            </form>

            @if (!empty($search))
                <p class="muted">
                    Hasil pencarian untuk:
                    <strong>"{{ $search }}"</strong>
                </p>
            @endif

            <div class="grid">
                @forelse ($products as $product)
                    <article class="product-card">
                        <img class="product-image" src="{{ $product->image_url }}" alt="{{ $product->name }}">

                        <div class="product-body">
                            <span class="badge">Stok {{ $product->stock }}</span>

                            <h3>{{ $product->name }}</h3>

                            <p class="muted">{{ $product->description }}</p>

                            <div class="price">
                                Rp {{ number_format($product->price, 0, ',', '.') }}
                            </div>

                            <form method="POST" action="{{ route('user.cart.add', $product) }}">
                                @csrf

                                <div class="field">
                                    <label>Jumlah</label>
                                    <input
                                        type="number"
                                        name="quantity"
                                        value="1"
                                        min="1"
                                        max="{{ $product->stock }}"
                                        required
                                    >
                                </div>

                                <div class="toolbar">
                                    <button class="button secondary" type="submit">
                                        Tambah Keranjang
                                    </button>

                                    <button class="button" name="checkout_now" value="1" type="submit">
                                        Checkout Sekarang
                                    </button>
                                </div>
                            </form>
                        </div>
                    </article>
                @empty
                    <div class="demo-box">
                        Produk tidak ditemukan.
                    </div>
                @endforelse
            </div>
        </main>
    </div>
@endsection