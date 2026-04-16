@extends('layouts.app')

@section('content')
    <div class="container">
        <header class="topbar">
            <div class="logo-line">
                <div class="mini-mark">SA</div>
                <div>
                    <div>Admin User</div>
                    <span class="muted">Kelola akun user, kasir, dan admin</span>
                </div>
            </div>
            <div class="nav-actions">
                <a class="button secondary" href="{{ route('admin.dashboard') }}">Dashboard</a>
                <a class="button" href="{{ route('admin.users.create') }}">Tambah User</a>
            </div>
        </header>

        <main class="panel">
            @if (session('status'))
                <div class="success">{{ session('status') }}</div>
            @endif
            @if ($errors->any())
                <div class="error">{{ $errors->first() }}</div>
            @endif

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $managedUser)
                            <tr>
                                <td>{{ $managedUser->name }}</td>
                                <td>{{ $managedUser->email }}</td>
                                <td><span class="badge">{{ $managedUser->role }}</span></td>
                                <td>
                                    <div class="inline-actions">
                                        <a class="button secondary" href="{{ route('admin.users.edit', $managedUser) }}">Edit</a>
                                        <form method="POST" action="{{ route('admin.users.destroy', $managedUser) }}" onsubmit="return confirm('Hapus user ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="button" type="submit">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="toolbar">{{ $users->links() }}</div>
        </main>
    </div>
@endsection