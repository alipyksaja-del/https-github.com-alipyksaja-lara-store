@extends('layouts.app')

@section('content')
    <div class="container">
        <header class="topbar">
            <div class="logo-line">
                <div class="mini-mark">SA</div>
                <div>
                    <div>Pesanan Saya</div>
                    <span class="muted">Riwayat checkout dan struk pembelian</span>
                </div>
            </div>
            <a class="button secondary" href="{{ route('user.catalog') }}">Katalog</a>
        </header>

        <main class="panel">
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Invoice</th>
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
                                <td><span class="badge">{{ str_replace('_', ' ', $order->status) }}</span></td>
                                <td>{{ strtoupper(str_replace('_', ' ', $order->payment_method)) }}</td>
                                <td>Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                                <td><a class="button secondary" href="{{ route('user.receipt', $order) }}">Cetak Struk</a></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5">Belum ada pesanan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="toolbar">{{ $orders->links() }}</div>
        </main>
    </div>
@endsection