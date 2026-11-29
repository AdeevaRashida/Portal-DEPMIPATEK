<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin | AKSARA DEPMIPATEK')</title>
    <link rel="icon" href="{{ asset('images/logo.png') }}" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>

<body class="admin-page">
    @include('partials.navbar-admin')

    <nav class="admin-tabs" aria-label="Menu admin">
        <div class="container">
            <a href="{{ route('admin.users.index') }}" class="admin-tab"
                @if(request()->routeIs('admin.users.*')) aria-current="page" @endif>Pengguna</a>
            <a href="{{ route('admin.services.index') }}" class="admin-tab"
                @if(request()->routeIs('admin.services.*')) aria-current="page" @endif>Layanan</a>
        </div>
    </nav>

    <main>
        <section class="section">
            <div class="container">
                @include('partials.admin-alerts')
                @yield('content')
            </div>
        </section>
    </main>

    @include('partials.footer')

    <script src="{{ asset('js/admin.js') }}" defer></script>
</body>

</html>
