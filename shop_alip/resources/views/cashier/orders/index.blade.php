@extends('layouts.app')

@section('content')
    <div class="container">
        <header class="topbar">
            <div class="logo-line">
                <div class="mini-mark">SA</div>
                <div>
                    <div>Pesanan User</div>
                    <span class="muted">Kasir memproses pesanan dari checkout user</span>
                </div>
            </div>
            <div class="nav-actions">
                <a class="button secondary" href="{{ route('kasir.dashboard') }}">Dashboard</a>
                <a class="button secondary" href="{{ route('kasir.orders.index') }}">Semua</a>
                <a class="button" href="{{ route('kasir.orders.index', ['status' => 'menunggu_kasir']) }}">Menunggu</a>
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
                            <th>Invoice</th>
                            <th>User</th>
                            <th>Status</th>
                            <th>Pembayaran</th>
                            <th>Total</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($orders as $order)
                            <tr>
                                <td>{{ $order->invoice_number }}</td>
                                <td>{{ $order->user->name }}</td>
                                <td><span class="badge">{{ str_replace('_', ' ', $order->status) }}</span></td>
                                <td>{{ strtoupper(str_replace('_', ' ', $order->payment_method)) }}</td>
                                <td>Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                                <td><a class="button secondary" href="{{ route('kasir.orders.show', $order) }}">Proses</a></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6">Belum ada pesanan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="toolbar">{{ $orders->withQueryString()->links() }}</div>
        </main>
    </div>
@endsection