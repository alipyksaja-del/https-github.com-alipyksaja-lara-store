@extends('layouts.app')

@section('content')
    <div class="container">
        <header class="topbar">
            <div class="logo-line">
                <div class="mini-mark">SA</div>
                <div>
                    <div>{{ $title }}</div>
                    <span class="muted">Produk wajib memiliki gambar</span>
                </div>
            </div>
            <a class="button secondary" href="{{ route('admin.products.index') }}">Kembali</a>
        </header>

        <main class="panel">
            @if ($errors->any())
                <div class="error">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ $action }}" enctype="multipart/form-data">
                @csrf
                @if ($method === 'PUT')
                    @method('PUT')
                @endif

                <div class="form-grid">
                    <div class="field">
                        <label>Nama Produk</label>
                        <input name="name" value="{{ old('name', $product->name) }}" required>
                    </div>
                    <div class="field">
                        <label>Harga</label>
                        <input type="number" name="price" value="{{ old('price', $product->price) }}" min="0" step="100" required>
                    </div>
                    <div class="field">
                        <label>Stok</label>
                        <input type="number" name="stock" value="{{ old('stock', $product->stock ?? 0) }}" min="0" required>
                    </div>
                    <div class="field">
                        <label>Gambar Produk</label>
                        <input type="file" name="image" accept="image/*" {{ $product->exists ? '' : 'required' }}>
                    </div>
                    <div class="field full">
                        <label>Deskripsi</label>
                        <textarea name="description">{{ old('description', $product->description) }}</textarea>
                    </div>
                    <div class="field full">
                        <label>
                            <input type="checkbox" name="is_active" value="1" style="width:auto;min-height:auto" @checked(old('is_active', $product->exists ? $product->is_active : true))>
                            Produk aktif
                        </label>
                    </div>
                </div>

                @if ($product->exists)
                    <div class="toolbar">
                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" style="width:180px;border-radius:20px">
                    </div>
                @endif

                <div class="toolbar">
                    <button class="button" type="submit">Simpan Produk</button>
                </div>
            </form>
        </main>
    </div>
@endsection