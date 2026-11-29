@extends('layouts.admin')

@section('title', 'Ubah Pengguna | AKSARA DEPMIPATEK')

@section('content')

<div class="admin-head">
    <h1 class="section-heading">Ubah Pengguna</h1>
</div>

@include('admin.users.form', ['action' => route('admin.users.update', $account)])

@endsection
