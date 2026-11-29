@extends('layouts.admin')

@section('title', 'Kelola Layanan | AKSARA DEPMIPATEK')

@section('content')

<div class="admin-head">
    <h1 class="section-heading">Kelola Layanan</h1>
    <a href="{{ route('admin.services.create') }}" class="btn btn-primary">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <line x1="12" y1="5" x2="12" y2="19"></line>
            <line x1="5" y1="12" x2="19" y2="12"></line>
        </svg>
        Tambah Layanan
    </a>
</div>

<div class="admin-card">
    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Judul</th>
                    <th>URL</th>
                    <th class="admin-col-action">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($services as $service)
                <tr>
                    <td>{{ $service->title }}</td>
                    <td><div class="admin-cell-url">{{ $service->url }}</div></td>
                    <td class="admin-col-action">
                        <a href="{{ route('admin.services.edit', $service) }}" class="admin-btn-small">Ubah</a>
                        <button type="button" class="admin-btn-small admin-btn-small-danger"
                            data-delete-url="{{ route('admin.services.destroy', $service) }}"
                            data-delete-name="{{ $service->title }}">Hapus</button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" class="admin-empty">Belum ada layanan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{ $services->links('partials.pagination') }}

@include('partials.admin-delete-dialog')

@endsection
