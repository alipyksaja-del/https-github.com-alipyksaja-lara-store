@extends('layouts.app')

@section('content')
    <div class="container">
        <header class="topbar">
            <div class="logo-line">
                <div class="mini-mark">SA</div>
                <div>
                    <div>Admin Produk</div>
                    <span class="muted">Kelola katalog dan gambar produk</span>
                </div>
            </div>
            <div class="nav-actions">
                <a class="button secondary" href="{{ route('admin.dashboard') }}">Dashboard</a>
                <a class="button" href="{{ route('admin.products.create') }}">Tambah Produk</a>
            </div>
        </header>

        <main class="panel">
            @if (session('status'))
                <div class="success">{{ session('status') }}</div>
            @endif

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($products as $product)
                            <tr>
                                <td>
                                    <div class="inline-actions">
                                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" style="width:72px;height:60px;object-fit:cover;border-radius:14px">
                                        <div>
                                            <strong>{{ $product->name }}</strong><br>
                                            <span class="muted">{{ $product->description }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                                <td>{{ $product->stock }}</td>
                                <td><span class="badge">{{ $product->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                                <td>
                                    <div class="inline-actions">
                                        <a class="button secondary" href="{{ route('admin.products.edit', $product) }}">Edit</a>
                                        <form method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('Hapus produk ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="button" type="submit">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5">Belum ada produk.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="toolbar">{{ $products->links() }}</div>
        </main>
    </div>
@endsection