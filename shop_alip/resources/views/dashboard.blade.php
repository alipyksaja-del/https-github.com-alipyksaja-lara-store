@extends('layouts.app')

@section('content')
    <div class="container">
        <header class="topbar">
            <div class="logo-line">
                <div class="mini-mark">SA</div>
                <div>
                    <div>Shop Alip</div>
                    <span class="muted">{{ auth()->user()->name }} — {{ auth()->user()->email }}</span>
                </div>
            </div>

            <div class="nav-actions">
                <a class="button secondary" href="{{ route('dashboard') }}">Dashboard</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="button" type="submit">Logout</button>
                </form>
            </div>
        </header>

        <main class="panel">
            <section class="hero">
                <div>
                    <span class="eyebrow">Akses {{ $role }}</span>
                    <h2>{{ $title }}</h2>
                    <p class="muted">{{ $subtitle }}</p>
                </div>
                <span class="role-pill">{{ $role }}</span>
            </section>

            <section class="stats">
                @foreach ($stats as $stat)
                    <article class="stat">
                        <strong>{{ $stat['value'] }}</strong>
                        <span class="muted">{{ $stat['label'] }}</span>
                    </article>
                @endforeach
            </section>

            <section>
                <span class="eyebrow">Menu utama</span>
                <div class="actions">
                    @foreach ($actions as $action)
                        <a class="action" href="{{ $action['url'] }}">{{ $action['label'] }}</a>
                    @endforeach
                </div>
            </section>
        </main>
    </div>
@endsection