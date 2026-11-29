@extends('layouts.admin')

@section('title', 'Tambah Layanan | AKSARA DEPMIPATEK')

@section('content')

<div class="admin-head">
    <h1 class="section-heading">Tambah Layanan</h1>
</div>

@include('admin.services.form', ['action' => route('admin.services.store')])

@endsection
