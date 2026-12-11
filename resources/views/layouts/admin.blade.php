<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') | ASPIRA</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <link rel="stylesheet" href="{{ asset('css/ui.css') }}">
</head>
<body>
<div class="app">
    <aside class="side">
        <img src="{{ asset('images/aspira-logo-white.webp') }}" alt="ASPIRA">
        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.*') ? 'on' : '' }}">Laporan Masuk</a>
        <div class="sp"></div>
        <form action="{{ route('logout') }}" method="POST">@csrf<button type="submit">Keluar</button></form>
    </aside>
    <main class="main">
        @if(session('success'))<div class="alert ok">{{ session('success') }}</div>@endif
        @if($errors->any())<div class="alert err">{{ $errors->first() }}</div>@endif
        @yield('content')
    </main>
</div>
@include('layouts.partials.motion')
</body>
</html>
