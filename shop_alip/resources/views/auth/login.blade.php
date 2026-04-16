@extends('layouts.app')

@section('content')
    <main class="auth-shell">
        <section class="login-card">
            <div class="brand-side">
                <div>
                    <div class="brand-mark">SA</div>
                    <h1>Shop Alip</h1>
                    <p>Sistem login toko untuk tiga akses berbeda: pelanggan, kasir, dan admin. Setiap akun diarahkan ke dashboard sesuai rolenya.</p>
                </div>
                <p>Gunakan akun demo yang tersedia, lalu pilih role yang sesuai sebelum masuk.</p>
            </div>

            <div class="login-form">
                <span class="eyebrow">Login sistem</span>
                <h2>Masuk akun</h2>
                <p class="muted">Pilih role, masukkan email dan password untuk membuka dashboard.</p>

                @if (session('status'))
                    <div class="success">{{ session('status') }}</div>
                @endif

                @if ($errors->any())
                    <div class="error">{{ $errors->first() }}</div>
                @endif

                <form method="POST" action="{{ route('login.process') }}">
                    @csrf

                    <div class="field">
                        <label for="role">Login sebagai</label>
                        <select id="role" name="role" required>
                            <option value="user" @selected(old('role') === 'user')>User</option>
                            <option value="kasir" @selected(old('role') === 'kasir')>Kasir</option>
                            <option value="admin" @selected(old('role') === 'admin')>Admin</option>
                        </select>
                    </div>

                    <div class="field">
                        <label for="email">Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="admin@shopalip.test" required autofocus>
                    </div>

                    <div class="field">
                        <label for="password">Password</label>
                        <input id="password" type="password" name="password" placeholder="password" required>
                    </div>

                    <div class="field">
                        <button class="button" type="submit">Masuk dashboard</button>
                    </div>
                </form>

                <div class="demo-box">
                    <strong>Akun demo</strong><br>
                    Admin: admin@shopalip.test<br>
                    Kasir: kasir@shopalip.test<br>
                    User: user@shopalip.test<br>
                    Password semua akun: password
                </div>
            </div>
        </section>
    </main>
@endsection