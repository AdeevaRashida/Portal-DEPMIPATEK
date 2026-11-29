@extends('layouts.admin')

@section('title', 'Kelola Pengguna | AKSARA DEPMIPATEK')

@section('content')

<div class="admin-head">
    <h1 class="section-heading">Kelola Pengguna</h1>
    <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <line x1="12" y1="5" x2="12" y2="19"></line>
            <line x1="5" y1="12" x2="19" y2="12"></line>
        </svg>
        Tambah Pengguna
    </a>
</div>

<form method="GET" action="{{ route('admin.users.index') }}" class="admin-search" role="search">
    <input type="search" name="q" value="{{ $search }}" class="admin-input" placeholder="Cari username" aria-label="Cari username">
    <button type="submit" class="btn btn-ghost-dark">Cari</button>
    @if($search !== '')
    <a href="{{ route('admin.users.index') }}" class="admin-link">Reset</a>
    @endif
</form>

<div class="admin-card">
    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Username</th>
                    <th>Role</th>
                    <th>Dibuat</th>
                    <th class="admin-col-action">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $account)
                <tr>
                    <td>{{ $account->username }}</td>
                    <td>
                        <span class="admin-badge admin-badge-{{ $account->role->value }}">{{ $account->role->label() }}</span>
                    </td>
                    <td>{{ $account->created_at->format('d/m/Y') }}</td>
                    <td class="admin-col-action">
                        @can('update', $account)
                        <a href="{{ route('admin.users.edit', $account) }}" class="admin-btn-small">Ubah</a>
                        @endcan
                        @can('delete', $account)
                        <button type="button" class="admin-btn-small admin-btn-small-danger"
                            data-delete-url="{{ route('admin.users.destroy', $account) }}"
                            data-delete-name="{{ $account->username }}">Hapus</button>
                        @endcan
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="admin-empty">
                        {{ $search !== '' ? 'Tidak ada pengguna yang cocok.' : 'Belum ada pengguna.' }}
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{ $users->links('partials.pagination') }}

@include('partials.admin-delete-dialog')

@endsection
