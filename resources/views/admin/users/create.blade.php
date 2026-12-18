@extends('layouts.admin')

@section('title', 'Tambah Pengguna | DEPMIPATEK')

@section('content')

<div class="admin-head">
    <h1 class="section-heading">Tambah Pengguna</h1>
</div>

@include('admin.users.form', ['action' => route('admin.users.store')])

@endsection
