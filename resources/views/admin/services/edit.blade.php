@extends('layouts.admin')

@section('title', 'Ubah Layanan | AKSARA DEPMIPATEK')

@section('content')

<div class="admin-head">
    <h1 class="section-heading">Ubah Layanan</h1>
</div>

@include('admin.services.form', ['action' => route('admin.services.update', $service)])

@endsection
