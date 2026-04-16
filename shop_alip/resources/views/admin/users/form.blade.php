@extends('layouts.app')

@section('content')
    <div class="container">
        <header class="topbar">
            <div class="logo-line">
                <div class="mini-mark">SA</div>
                <div>
                    <div>{{ $title }}</div>
                    <span class="muted">Atur akses pengguna toko</span>
                </div>
            </div>
            <a class="button secondary" href="{{ route('admin.users.index') }}">Kembali</a>
        </header>

        <main class="panel">
            @if ($errors->any())
                <div class="error">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ $action }}">
                @csrf
                @if ($method === 'PUT')
                    @method('PUT')
                @endif

                <div class="form-grid">
                    <div class="field">
                        <label>Nama</label>
                        <input name="name" value="{{ old('name', $managedUser->name) }}" required>
                    </div>
                    <div class="field">
                        <label>Email</label>
                        <input type="email" name="email" value="{{ old('email', $managedUser->email) }}" required>
                    </div>
                    <div class="field">
                        <label>Role</label>
                        <select name="role" required>
                            <option value="user" @selected(old('role', $managedUser->role) === 'user')>User</option>
                            <option value="kasir" @selected(old('role', $managedUser->role) === 'kasir')>Kasir</option>
                            <option value="admin" @selected(old('role', $managedUser->role) === 'admin')>Admin</option>
                        </select>
                    </div>
                    <div class="field">
                        <label>Password {{ $managedUser->exists ? 'Baru' : '' }}</label>
                        <input type="password" name="password" {{ $managedUser->exists ? '' : 'required' }}>
                    </div>
                </div>

                <div class="toolbar">
                    <button class="button" type="submit">Simpan User</button>
                </div>
            </form>
        </main>
    </div>
@endsection